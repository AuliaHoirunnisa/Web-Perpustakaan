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

        $this->assertDatabaseHas('assistant_search_logs', [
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
                'ebook_alternatif' => [
                    'tersedia' => false,
                ],
            ]);

        $this->assertDatabaseHas('assistant_search_logs', [
            'pertanyaan' => 'Ada buku budidaya ikan cupang hias?',
            'alternatif_ebook' => 'Tidak tersedia',
        ]);
    }
}
