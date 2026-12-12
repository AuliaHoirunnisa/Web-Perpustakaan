<?php

namespace Tests\Feature;

use App\Models\AssistantSearchLog;
use App\Models\Book;
use App\Models\Ebook;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LibraryAssistantLlmTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        putenv('DB_CONNECTION=sqlite');
        putenv('DB_DATABASE=:memory:');
        $_ENV['DB_CONNECTION'] = 'sqlite';
        $_ENV['DB_DATABASE'] = ':memory:';
        $_SERVER['DB_CONNECTION'] = 'sqlite';
        $_SERVER['DB_DATABASE'] = ':memory:';

        parent::setUp();
    }

    public function test_scenario_found_in_stock_uses_verified_openai_response(): void
    {
        Config::set('services.groq.api_key', 'test-key');

        $book = Book::create([
            'kode_buku' => '20250107',
            'isbn' => '60290031084',
            'judul' => '100 Fakta Unik Dunia Hewan',
            'penulis' => 'Ary Vrhaz',
            'kategori' => 'Zoologi',
            'rak' => '500 ARY f',
            'stok' => 3,
            'ringkasan' => 'Fakta menarik seputar hewan untuk anak.',
        ]);

        Http::fake([
            'https://api.groq.com/openai/v1/chat/completions' => Http::response([
                'choices' => [[
                    'message' => [
                        'content' => json_encode([
                            'selected_book_id' => $book->id,
                            'jawaban_pengantar' => 'Ada nih buku seru tentang dunia hewan di rak kami!',
                            'alasan' => 'Membahas 100 fakta unik berbagai hewan yang mudah dipahami.',
                        ]),
                    ],
                ]],
            ], 200),
        ]);

        $this->postJson('/asisten/tanya', [
            'pertanyaan' => 'Ada buku tentang hewan?',
        ])
            ->assertOk()
            ->assertJson([
                'kondisi' => 1,
                'source' => 'groq_verified',
                'buku_fisik' => [
                    'id' => $book->id,
                    'judul' => '100 Fakta Unik Dunia Hewan',
                    'penulis' => 'Ary Vrhaz',
                    'status' => 'Tersedia',
                    'stok' => 3,
                    'lokasi_rak' => '500 ARY f',
                ],
                'ebook_alternatif' => null,
            ]);

        Http::assertSentCount(1);
        $this->assertSame(0, AssistantSearchLog::count());
    }

    public function test_backend_rejects_hallucinated_llm_book_id_and_falls_back_to_database(): void
    {
        Config::set('services.groq.api_key', 'test-key');

        $book = Book::create([
            'kode_buku' => '20230181',
            'isbn' => '9789790027343',
            'judul' => 'Budidaya Lele Dengan Sistem Total Akuakultur',
            'penulis' => 'Estu Nugroho',
            'kategori' => 'Non-Fiksi',
            'rak' => 'EST b',
            'stok' => 2,
        ]);

        // LLM mengarang ID buku 999999 yang tidak ada di kandidat database
        Http::fake([
            'https://api.groq.com/openai/v1/chat/completions' => Http::response([
                'choices' => [[
                    'message' => [
                        'content' => json_encode([
                            'selected_book_id' => 999999,
                            'jawaban_pengantar' => 'Buku fiktif karangan LLM.',
                            'alasan' => 'Alasan fiktif.',
                        ]),
                    ],
                ]],
            ], 200),
        ]);

        $this->postJson('/asisten/tanya', [
            'pertanyaan' => 'Ada buku budidaya lele?',
        ])
            ->assertOk()
            ->assertJson([
                'kondisi' => 1,
                'source' => 'database_fallback',
                'buku_fisik' => [
                    'id' => $book->id,
                    'judul' => 'Budidaya Lele Dengan Sistem Total Akuakultur',
                    'penulis' => 'Estu Nugroho',
                ],
            ]);
    }

    public function test_scenario_empty_stock_finds_ebook_alternative_from_database_without_llm(): void
    {
        Config::set('services.groq.api_key', 'test-key');

        $book = Book::create([
            'kode_buku' => 'TB-523-02',
            'isbn' => '9786020000028',
            'judul' => 'Perjalanan Mengelilingi Tata Surya',
            'penulis' => 'Bagus Pratama',
            'kategori' => 'Sains & Antariksa',
            'rak' => 'Rak B1',
            'stok' => 0,
        ]);

        $ebook = Ebook::create([
            'kode_ebook' => 'EB-001',
            'judul' => 'Atlas Mini Tata Surya dan Planet',
            'penulis' => 'Bagus Pratama',
            'kategori' => 'Sains & Antariksa',
            'status_file' => 'pratinjau_teks',
            'status_publikasi' => 'Tersedia untuk dibaca',
        ]);

        Http::fake([
            'https://api.groq.com/openai/v1/chat/completions' => Http::response([
                'choices' => [[
                    'message' => [
                        'content' => json_encode([
                            'selected_book_id' => $book->id,
                            'jawaban_pengantar' => 'Buku tata surya ada di katalog, tapi stoknya sedang kosong.',
                            'alasan' => 'Membahas planet di tata surya.',
                        ]),
                    ],
                ]],
            ], 200),
        ]);

        $this->postJson('/asisten/tanya', [
            'pertanyaan' => 'Saya mau cari buku tentang tata surya.',
        ])
            ->assertOk()
            ->assertJson([
                'kondisi' => 2,
                'buku_fisik' => [
                    'id' => $book->id,
                    'status' => 'Stok Kosong',
                    'stok' => 0,
                ],
                'ebook_alternatif' => [
                    'tersedia' => true,
                    'id' => $ebook->id,
                    'judul' => 'Atlas Mini Tata Surya dan Planet',
                ],
            ]);

        // LLM hanya dipanggil 1x untuk buku fisik, bukan untuk E-book
        Http::assertSentCount(1);
    }

    public function test_scenario_physical_book_not_found_logs_search_and_skips_llm(): void
    {
        Config::set('services.groq.api_key', 'test-key');
        Http::fake();

        $ebook = Ebook::create([
            'kode_ebook' => 'EB-003',
            'judul' => 'Dasar-Dasar Mekanika dan Robot Sederhana',
            'penulis' => 'Fajar Nugroho',
            'kategori' => 'Sains & Teknologi',
            'status_file' => 'pratinjau_teks',
            'status_publikasi' => 'Tersedia untuk dibaca',
        ]);

        // Tidak ada buku robotika di tabel books -> tidak memanggil OpenAI API, log tercatat, cari E-book
        $this->postJson('/asisten/tanya', [
            'pertanyaan' => 'Ada buku tentang robotika dasar?',
        ])
            ->assertOk()
            ->assertJson([
                'kondisi' => 3,
                'source' => 'catalog_not_found',
                'buku_fisik' => null,
                'ebook_alternatif' => [
                    'tersedia' => true,
                    'id' => $ebook->id,
                    'judul' => 'Dasar-Dasar Mekanika dan Robot Sederhana',
                ],
            ]);

        Http::assertNothingSent();

        $this->assertDatabaseHas('riwayat_pencarian_asisten', [
            'pertanyaan' => 'Ada buku tentang robotika dasar?',
            'hasil_fisik' => 'Tidak ditemukan',
            'alternatif_ebook' => 'Ditemukan (EB-003)',
            'status_tindak_lanjut' => 'Belum ditindaklanjuti',
        ]);

        // Pertanyaan yang tidak ada di buku fisik maupun E-book
        $this->postJson('/asisten/tanya', [
            'pertanyaan' => 'Ada buku budidaya ikan cupang hias?',
        ])
            ->assertOk()
            ->assertJson([
                'kondisi' => 3,
                'buku_fisik' => null,
                'buku_fisik_lainnya' => [],
                'ebook_alternatif' => [
                    'tersedia' => false,
                ],
            ]);

        $this->assertDatabaseHas('riwayat_pencarian_asisten', [
            'pertanyaan' => 'Ada buku budidaya ikan cupang hias?',
            'alternatif_ebook' => 'Tidak tersedia',
        ]);
    }

    public function test_general_topic_returns_multiple_recommendations_while_specific_title_returns_one(): void
    {
        Config::set('services.groq.api_key', '');

        $b1 = Book::create([
            'kode_buku' => 'BK-H01',
            'isbn' => '978602000101',
            'judul' => '100 Fakta Unik Dunia Hewan',
            'penulis' => 'Ary Vrhaz',
            'kategori' => 'Zoologi',
            'rak' => '500 ARY f',
            'stok' => 2,
        ]);
        Book::create([
            'kode_buku' => 'BK-H02',
            'isbn' => '978602000102',
            'judul' => 'Ensiklopedia Hewan Nusantara',
            'penulis' => 'Rina Sari',
            'kategori' => 'Zoologi',
            'rak' => '500 RIN e',
            'stok' => 1,
        ]);
        Book::create([
            'kode_buku' => 'BK-H03',
            'isbn' => '978602000103',
            'judul' => 'Mengenal Satwa dan Hewan Liar',
            'penulis' => 'Budi Santoso',
            'kategori' => 'Sains',
            'rak' => '500 BUD m',
            'stok' => 3,
        ]);

        // Pertanyaan topik umum -> harus mengembalikan lebih dari 1 buku fisik
        $generalResp = $this->postJson('/asisten/tanya', [
            'pertanyaan' => 'rekomendasi buku tentang hewan',
        ])->assertOk();

        $generalResp->assertJson([
            'kondisi' => 1,
            'spesifik_judul' => false,
        ]);
        $this->assertGreaterThanOrEqual(2, count($generalResp->json('buku_fisik_lainnya')));

        // Pertanyaan judul spesifik -> harus menampilkan buku spesifik DAN tetap disertai rekomendasi lain
        $specificResp = $this->postJson('/asisten/tanya', [
            'pertanyaan' => 'Apakah ada buku 100 Fakta Unik Dunia Hewan?',
        ])->assertOk();

        $specificResp->assertJson([
            'kondisi' => 1,
            'spesifik_judul' => true,
            'buku_fisik' => [
                'id' => $b1->id,
                'judul' => '100 Fakta Unik Dunia Hewan',
            ],
        ]);
        $this->assertNotEmpty($specificResp->json('buku_fisik_lainnya'));
        $this->assertNotSame($b1->id, $specificResp->json('buku_fisik_lainnya.0.id'));
    }

    public function test_mood_query_buku_seru_picks_engaging_stories_not_literal_substring_while_specific_title_matches_exact(): void
    {
        Config::set('services.groq.api_key', '');

        $nonFiksiSeru = Book::create([
            'kode_buku' => 'BK-NF1',
            'isbn' => '978602000201',
            'judul' => 'Seruling Bambu',
            'penulis' => 'R. Darmawan',
            'kategori' => 'Non-Fiksi',
            'rak' => '780 DAR s',
            'stok' => 1,
        ]);
        $fiksi1 = Book::create([
            'kode_buku' => 'BK-F01',
            'isbn' => '978602000202',
            'judul' => 'Misteri Ombak Foughville',
            'penulis' => 'Ayesha Kamila',
            'kategori' => 'Fiksi',
            'rak' => '800 AYE m',
            'stok' => 1,
        ]);
        $komik1 = Book::create([
            'kode_buku' => 'BK-K01',
            'isbn' => '978602000203',
            'judul' => 'Teka Teki Rumah Hantu',
            'penulis' => 'Muthia Fadhila',
            'kategori' => 'Komik',
            'rak' => '741.5 MUT t',
            'stok' => 1,
        ]);

        // Permintaan suasana "buku yang seru" -> tidak memilih "Seruling Bambu", tapi memilih fiksi/komik seru
        $moodResp = $this->postJson('/asisten/tanya', [
            'pertanyaan' => 'aku mau baca buku yang seru dong',
        ])->assertOk();

        $moodResp->assertJson([
            'kondisi' => 1,
            'spesifik_judul' => false,
        ]);
        $this->assertNotSame('Seruling Bambu', $moodResp->json('buku_fisik.judul'));
        $this->assertContains($moodResp->json('buku_fisik.id'), [$fiksi1->id, $komik1->id]);
        $this->assertGreaterThanOrEqual(1, count($moodResp->json('buku_fisik_lainnya')));

        // Permintaan judul spesifik "Seruling Bambu" -> mengembalikan tepat Seruling Bambu DAN tetap disertai rekomendasi buku lain
        $exactResp = $this->postJson('/asisten/tanya', [
            'pertanyaan' => 'Apakah ada buku Seruling Bambu?',
        ])->assertOk();

        $exactResp->assertJson([
            'kondisi' => 1,
            'spesifik_judul' => true,
            'buku_fisik' => [
                'id' => $nonFiksiSeru->id,
                'judul' => 'Seruling Bambu',
            ],
        ]);
        $this->assertNotEmpty($exactResp->json('buku_fisik_lainnya'));
        $this->assertNotSame($nonFiksiSeru->id, $exactResp->json('buku_fisik_lainnya.0.id'));
    }

    public function test_assistant_supports_mode_anak_and_mode_umum_prompts_and_validation(): void
    {
        Config::set('services.groq.api_key', 'test-key');

        $book = Book::create([
            'kode_buku' => 'BK-M01',
            'isbn' => '978602000301',
            'judul' => 'Petualangan Kancil di Hutan',
            'penulis' => 'Tania Sari',
            'kategori' => 'Fiksi',
            'rak' => '800 TAN p',
            'stok' => 2,
        ]);

        Http::fake([
            'https://api.groq.com/openai/v1/chat/completions' => Http::response([
                'choices' => [[
                    'message' => [
                        'content' => json_encode([
                            'selected_book_id' => $book->id,
                            'recommended_book_ids' => [],
                            'jawaban_pengantar' => 'Hai! Buku Kancil yang seru ada di rak nih!',
                            'alasan' => 'Ceritanya pendek, seru, dan gampang dipahami.',
                        ]),
                    ],
                ]],
            ], 200),
        ]);

        // 1. Uji Mode Anak mengirim instruksi Mode Anak ke Groq API
        $this->postJson('/asisten/tanya', [
            'pertanyaan' => 'Ada cerita hewan?',
            'mode' => 'anak',
        ])
            ->assertOk()
            ->assertJson([
                'kondisi' => 1,
                'mode' => 'anak',
                'source' => 'groq_verified',
            ]);

        Http::assertSent(function ($request) {
            $body = json_encode($request->data());

            return str_contains((string) $body, 'ATURAN MODE ANAK')
                && str_contains((string) $body, 'Mode Anak');
        });

        // 2. Uji Mode Umum mengirim instruksi Mode Umum ke Groq API dan fallback membedakan bahasa
        Config::set('services.groq.api_key', '');

        $anakFallback = $this->postJson('/asisten/tanya', [
            'pertanyaan' => 'Ada cerita hewan?',
            'mode' => 'anak',
        ])->assertOk();

        $umumFallback = $this->postJson('/asisten/tanya', [
            'pertanyaan' => 'Ada cerita hewan?',
            'mode' => 'umum',
        ])->assertOk();

        $this->assertSame('anak', $anakFallback->json('mode'));
        $this->assertSame('umum', $umumFallback->json('mode'));
        $this->assertNotSame(
            $anakFallback->json('jawaban_pengantar'),
            $umumFallback->json('jawaban_pengantar')
        );
        $this->assertNotSame(
            $anakFallback->json('buku_fisik.alasan'),
            $umumFallback->json('buku_fisik.alasan')
        );

        // 3. Validasi mode tidak valid ditolak dengan 422
        $this->postJson('/asisten/tanya', [
            'pertanyaan' => 'Ada cerita hewan?',
            'mode' => 'vip',
        ])->assertStatus(422);
    }
}
