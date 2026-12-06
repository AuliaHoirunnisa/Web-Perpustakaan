<?php

namespace App\Services;

use App\Models\AssistantSearchLog;
use App\Models\Book;
use App\Models\Ebook;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class LibraryAssistantService
{
    private const STOP_WORDS = [
        'ada', 'apakah', 'apa', 'yang', 'buku', 'tentang', 'mengenai', 'untuk',
        'buat', 'saya', 'aku', 'kamu', 'kami', 'mau', 'ingin', 'cari', 'carikan',
        'mencari', 'bisa', 'tolong', 'dong', 'rekomendasi', 'rekomendasikan',
        'rekomendasinya', 'kasih', 'punya', 'tersedia', 'masih', 'atau', 'dan',
        'di', 'ke', 'dari', 'pada', 'dengan', 'dalam', 'perpus', 'perpustakaan',
        'sini', 'gak', 'ga', 'tidak', 'nggak', 'ya', 'nih', 'sih', 'kak', 'pak', 'bu',
        'dasar', 'pengantar', 'panduan', 'seru', 'lengkap', 'mudah', 'praktis', 'bagus', 'baca', 'bacaan',
    ];

    private const SYNONYM_MAP = [
        'hewan' => ['satwa', 'binatang', 'zoologi', 'kucing', 'anjing', 'kelinci', 'monyet', 'ikan', 'buaya', 'singa', 'semut', 'kura', 'lebah', 'gagak', 'kancil', 'kobra', 'dinosaurus'],
        'binatang' => ['hewan', 'satwa', 'zoologi', 'kucing', 'kelinci', 'singa', 'kancil'],
        'satwa' => ['hewan', 'binatang', 'zoologi'],
        'cerita' => ['dongeng', 'fiksi', 'kisah', 'legenda', 'komik'],
        'dongeng' => ['cerita', 'fiksi', 'legenda', 'kancil', 'rakyat'],
        'sd' => ['anak', 'cerita', 'dongeng', 'komik', 'belajar'],
        'anak' => ['sd', 'cerita', 'dongeng', 'komik', 'parenting'],
        'tanaman' => ['tumbuhan', 'anggrek', 'kebun', 'wortel', 'bertanam', 'morfologi'],
        'berkebun' => ['tanaman', 'anggrek', 'bertanam', 'wortel'],
        'pertanian' => ['tani', 'melon', 'irigasi', 'tanam', 'sayur'],
        'kesehatan' => ['sehat', 'gizi', 'stunting'],
        'ikan' => ['lele', 'maskoki', 'akuakultur', 'hiu', 'lumba'],
        'islam' => ['nabi', 'rasul', 'shalat', 'sholat', 'puasa', 'agama', 'muslim', 'syariah'],
        'agama' => ['islam', 'nabi', 'rasul', 'shalat', 'puasa', 'filsafat'],
        'bisnis' => ['umkm', 'manajemen', 'wirausaha', 'kewirausahaan', 'pemasaran', 'investasi'],
        'hukum' => ['pidana', 'kuhp', 'undang', 'konstitusi', 'cyberlaw'],
        'komputer' => ['virus', 'teknologi', 'informasi', 'cyber', 'internet'],
        'robotika' => ['robot', 'mekanika', 'elektronika', 'mikrokontroler'],
        'pelajaran' => ['tematik', 'sd', 'pancasila', 'kamus'],
        'antariksa' => ['tata surya', 'planet', 'matahari', 'angkasa'],
        'sains' => ['tata surya', 'planet', 'teknologi', 'fisika', 'kimia', 'biokimia'],
    ];

    /**
     * Proses pertanyaan pengunjung sesuai Flowchart Mekanisme Kerja Asisten LLM (Gambar 3).
     */
    public function answer(string $rawQuestion): array
    {
        $question = trim($rawQuestion);
        [$keywords, $expandedTerms, $keywordSummary] = $this->extractKeywords($question);

        $candidates = $this->searchPhysicalBooks($keywords, $expandedTerms, $question);

        // Cabang "Buku fisik ditemukan? -> Tidak" (Flowchart Gambar 3)
        if ($candidates->isEmpty()) {
            $ebook = $this->searchEbookAlternative($keywords, $expandedTerms, $question);

            $this->recordMissingSearchLog($question, $keywordSummary, $ebook);

            return [
                'kondisi' => 3,
                'source' => 'catalog_not_found',
                'pertanyaan' => $question,
                'jawaban_pengantar' => $ebook
                    ? 'Buku fisik yang cocok belum ditemukan di rak perpustakaan saat ini, namun kami menemukan bacaan E-book yang mendekati topik kamu.'
                    : 'Maaf, buku fisik yang sesuai belum ditemukan pada koleksi perpustakaan kami dan alternatif E-book yang cocok juga belum tersedia.',
                'buku_fisik' => null,
                'ebook_alternatif' => $this->formatEbookAlternative(
                    $ebook,
                    'Alternatif E-book ini dicari langsung dari katalog digital perpustakaan berdasarkan topik pertanyaan Anda.',
                    'Alternatif E-book yang sesuai juga belum tersedia saat ini. Pertanyaan Anda telah dicatat pada History Pencarian Admin sebagai bahan pertimbangan pengadaan buku baru.'
                ),
            ];
        }

        // Cabang "Buku fisik ditemukan? -> Ya" (Susun prompt -> Groq API -> Validasi database)
        $llmResult = $this->askLlmWithCandidates($question, $candidates);
        $selectedBook = null;
        $intro = null;
        $reason = null;
        $source = 'database_fallback';

        if ($llmResult !== null) {
            $matched = $candidates->firstWhere('id', (int) ($llmResult['selected_book_id'] ?? 0));
            if ($matched) {
                $selectedBook = $matched;
                $intro = trim((string) ($llmResult['jawaban_pengantar'] ?? ''));
                $reason = trim((string) ($llmResult['alasan'] ?? ''));
                $source = 'groq_verified';
            }
        }

        // Validasi fallback: jika API gagal, tidak ada API key, atau LLM halusinasi ID di luar kandidat
        if (! $selectedBook) {
            $selectedBook = $candidates->first();
            $source = 'database_fallback';
        }

        $isInStock = $selectedBook->stok > 0;

        if (! $intro) {
            $intro = $isInStock
                ? 'Buku yang sesuai ditemukan di koleksi perpustakaan kami dan saat ini tersedia untuk dibaca atau dipinjam.'
                : 'Judul buku yang sesuai tercatat di katalog perpustakaan kami, namun seluruh eksemplarnya sedang dipinjam atau stoknya kosong.';
        }

        if (! $reason) {
            $reason = $selectedBook->ringkasan
                ? Str::limit($selectedBook->ringkasan, 180)
                : sprintf(
                    'Buku berkategori %s karya %s ini sesuai dengan topik "%s" yang kamu cari.',
                    $selectedBook->kategori,
                    $selectedBook->penulis,
                    $keywordSummary !== '' ? $keywordSummary : $question
                );
        }

        $bukuFisik = [
            'id' => $selectedBook->id,
            'kode_buku' => $selectedBook->kode_buku,
            'judul' => $selectedBook->judul,
            'penulis' => $selectedBook->penulis,
            'kategori' => $selectedBook->kategori,
            'status' => $isInStock ? 'Tersedia' : 'Stok Kosong',
            'stok' => (int) $selectedBook->stok,
            'lokasi_rak' => $selectedBook->rak ?: 'Rak Perpustakaan',
            'alasan' => $reason,
        ];

        // Cabang "Stok tersedia? -> Ya" (Kondisi 1)
        if ($isInStock) {
            return [
                'kondisi' => 1,
                'source' => $source,
                'pertanyaan' => $question,
                'jawaban_pengantar' => $intro,
                'buku_fisik' => $bukuFisik,
                'ebook_alternatif' => null,
            ];
        }

        // Cabang "Stok tersedia? -> Tidak" -> Backend cari E-book alternatif langsung ke database tanpa LLM (Kondisi 2)
        $ebook = $this->searchEbookAlternative($keywords, $expandedTerms, $question);

        return [
            'kondisi' => 2,
            'source' => $source,
            'pertanyaan' => $question,
            'jawaban_pengantar' => $intro,
            'buku_fisik' => $bukuFisik,
            'ebook_alternatif' => $this->formatEbookAlternative(
                $ebook,
                'Alternatif E-book ini dicari dari katalog digital perpustakaan sebagai pengganti sementara selagi buku fisik belum tersedia.',
                'Alternatif E-book untuk topik yang sama belum tersedia di koleksi digital kami. Anda dapat menanyakan jadwal pengembalian buku fisik ke petugas perpustakaan.'
            ),
        ];
    }

    /**
     * Ekstrak kata kunci bersih dan perluasan sinonim sederhana dari pertanyaan pengunjung.
     *
     * @return array{0: array<int, string>, 1: array<int, string>, 2: string}
     */
    private function extractKeywords(string $question): array
    {
        $normalized = mb_strtolower($question);
        $cleaned = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $normalized) ?? '';
        $tokens = preg_split('/\s+/u', trim($cleaned)) ?: [];

        $keywords = [];
        foreach ($tokens as $token) {
            if (mb_strlen($token) < 2 || in_array($token, self::STOP_WORDS, true)) {
                continue;
            }
            $keywords[] = $token;
        }

        $keywords = array_values(array_unique($keywords));

        $expanded = $keywords;
        foreach ($keywords as $kw) {
            if (isset(self::SYNONYM_MAP[$kw])) {
                foreach (self::SYNONYM_MAP[$kw] as $syn) {
                    $expanded[] = $syn;
                }
            }
        }
        $expanded = array_values(array_unique($expanded));

        $summary = implode(' ', array_slice($keywords, 0, 5));

        return [$keywords, $expanded, $summary !== '' ? $summary : Str::limit($question, 60, '')];
    }

    /**
     * Cari kandidat buku fisik yang relevan di database (maksimal 8 kandidat untuk konteks LLM).
     */
    private function searchPhysicalBooks(array $keywords, array $expandedTerms, string $rawQuestion): Collection
    {
        $terms = ! empty($expandedTerms) ? $expandedTerms : $keywords;
        if (empty($terms)) {
            $terms = [mb_strtolower(trim($rawQuestion))];
        }

        $candidates = Book::query()
            ->where(function ($query) use ($terms) {
                foreach ($terms as $term) {
                    $like = '%' . $term . '%';
                    $query->orWhere('judul', 'like', $like)
                        ->orWhere('penulis', 'like', $like)
                        ->orWhere('kategori', 'like', $like)
                        ->orWhere('ringkasan', 'like', $like);
                }
            })
            ->limit(60)
            ->get();

        if ($candidates->isEmpty()) {
            return collect();
        }

        $phrase = implode(' ', $keywords);

        return $candidates
            ->map(function (Book $book) use ($keywords, $expandedTerms, $phrase) {
                $score = 0;
                $judul = mb_strtolower($book->judul);
                $kategori = mb_strtolower($book->kategori);
                $penulis = mb_strtolower($book->penulis);
                $ringkasan = mb_strtolower((string) $book->ringkasan);

                if ($phrase !== '' && str_contains($judul, $phrase)) {
                    $score += 25;
                }

                foreach ($keywords as $kw) {
                    if (str_contains($judul, $kw)) {
                        $score += 12;
                    }
                    if (str_contains($kategori, $kw)) {
                        $score += 8;
                    }
                    if (str_contains($penulis, $kw)) {
                        $score += 8;
                    }
                    if (str_contains($ringkasan, $kw)) {
                        $score += 5;
                    }
                }

                foreach ($expandedTerms as $term) {
                    if (in_array($term, $keywords, true)) {
                        continue;
                    }
                    if (str_contains($judul, $term)) {
                        $score += 6;
                    }
                    if (str_contains($kategori, $term)) {
                        $score += 4;
                    }
                    if (str_contains($ringkasan, $term)) {
                        $score += 2;
                    }
                }

                // Sedikit preferensi bagi stok > 0 jika relevansinya setara
                if ($book->stok > 0) {
                    $score += 1;
                }

                return ['book' => $book, 'score' => $score];
            })
            ->filter(fn (array $item) => $item['score'] > 0)
            ->sortByDesc('score')
            ->take(8)
            ->pluck('book')
            ->values();
    }

    /**
     * Cari alternatif E-book langsung di database MySQL/SQLite tanpa melibatkan LLM.
     */
    private function searchEbookAlternative(array $keywords, array $expandedTerms, string $rawQuestion): ?Ebook
    {
        $terms = ! empty($expandedTerms) ? $expandedTerms : $keywords;
        if (empty($terms)) {
            $terms = [mb_strtolower(trim($rawQuestion))];
        }

        $candidates = Ebook::query()
            ->where('status_file', '!=', 'belum_tersedia')
            ->where(function ($query) use ($terms) {
                foreach ($terms as $term) {
                    $like = '%' . $term . '%';
                    $query->orWhere('judul', 'like', $like)
                        ->orWhere('kategori', 'like', $like)
                        ->orWhere('penulis', 'like', $like)
                        ->orWhere('ringkasan', 'like', $like);
                }
            })
            ->get();

        if ($candidates->isEmpty()) {
            return null;
        }

        return $candidates
            ->sortByDesc(function (Ebook $eb) use ($keywords, $expandedTerms) {
                $score = 0;
                $haystack = mb_strtolower($eb->judul . ' ' . $eb->kategori . ' ' . $eb->penulis . ' ' . ($eb->ringkasan ?? ''));

                foreach ($keywords as $kw) {
                    if (str_contains($haystack, $kw)) {
                        $score += 10;
                    }
                }
                foreach ($expandedTerms as $term) {
                    if (str_contains($haystack, $term)) {
                        $score += 4;
                    }
                }
                if ($eb->status_file === 'tersedia_pdf') {
                    $score += 3;
                }

                return $score;
            })
            ->first();
    }

    /**
     * Susun prompt sesuai Tabel 7 Proposal dan kirim ke Groq API (OpenAI-compatible).
     */
    private function askLlmWithCandidates(string $question, Collection $candidates): ?array
    {
        $apiKey = (string) config('services.groq.api_key');
        if ($apiKey === '') {
            return null;
        }

        $booksContext = $candidates->map(fn (Book $b) => [
            'id' => $b->id,
            'judul' => $b->judul,
            'penulis' => $b->penulis,
            'kategori' => $b->kategori,
            'stok' => (int) $b->stok,
            'status_ketersediaan' => $b->stok > 0 ? 'Tersedia' : 'Stok Kosong',
            'lokasi_rak' => $b->rak ?? '-',
            'ringkasan' => $b->ringkasan ?? '',
        ])->values()->all();

        $systemPrompt = implode("\n", [
            'Anda adalah Asisten Perpustakaan Desa Kampung Taman Barang yang membantu pengunjung (termasuk anak-anak SD dan warga umum) mencari informasi dan rekomendasi buku fisik berdasarkan data koleksi yang diberikan oleh sistem.',
            'ATURAN KETAT:',
            '1. Gunakan HANYA data buku yang diberikan oleh sistem pada daftar JSON.',
            '2. JANGAN membuat judul, nama penulis, stok, atau informasi buku lain di luar data tersebut.',
            '3. Pilih SATU buku yang paling relevan dengan pertanyaan pengguna. Buku dengan stok 0 tetap boleh dipilih bila judul/topiknya paling cocok, dengan mencantumkan status stok kosong secara jujur.',
            '4. Kembalikan respons HANYA dalam format JSON valid dengan kunci: "selected_book_id" (integer ID buku dari data), "jawaban_pengantar" (string ramah dan sederhana), dan "alasan" (string singkat alasan kecocokan buku).',
        ]);

        $userPrompt = json_encode([
            'pertanyaan_pengguna' => $question,
            'data_buku_fisik' => $booksContext,
        ], JSON_UNESCAPED_UNICODE);

        try {
            $baseUrl = rtrim((string) config('services.groq.base_url', 'https://api.groq.com/openai/v1'), '/');
            $model = (string) config('services.groq.model', 'llama-3.3-70b-versatile');
            $timeout = (int) config('services.groq.timeout', 15);

            $response = Http::withToken($apiKey)
                ->timeout($timeout)
                ->acceptJson()
                ->post("{$baseUrl}/chat/completions", [
                    'model' => $model,
                    'temperature' => 0.2,
                    'response_format' => ['type' => 'json_object'],
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt],
                    ],
                ]);

            if (! $response->successful()) {
                return null;
            }

            $content = $response->json('choices.0.message.content');
            if (! is_string($content) || trim($content) === '') {
                return null;
            }

            $decoded = json_decode($content, true);

            return is_array($decoded) ? $decoded : null;
        } catch (Throwable) {
            return null;
        }
    }

    private function recordMissingSearchLog(string $question, string $keywordSummary, ?Ebook $ebook): void
    {
        try {
            AssistantSearchLog::create([
                'tanggal' => now()->toDateString(),
                'pertanyaan' => $question,
                'kata_kunci' => $keywordSummary,
                'hasil_fisik' => 'Tidak ditemukan',
                'alternatif_ebook' => $ebook ? "Ditemukan ({$ebook->kode_ebook})" : 'Tidak tersedia',
                'status_tindak_lanjut' => 'Belum ditindaklanjuti',
                'catatan_petugas' => null,
            ]);
        } catch (Throwable) {
            // Jangan gagalkan respons pengunjung jika penulisan log bermasalah
        }
    }

    private function formatEbookAlternative(?Ebook $ebook, string $foundNote, string $missingMessage): array
    {
        if (! $ebook) {
            return [
                'tersedia' => false,
                'pesan' => $missingMessage,
            ];
        }

        return [
            'tersedia' => true,
            'id' => $ebook->id,
            'judul' => $ebook->judul,
            'penulis' => $ebook->penulis,
            'kategori' => $ebook->kategori,
            'keterangan' => $foundNote,
        ];
    }
}
