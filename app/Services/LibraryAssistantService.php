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
        'ada', 'apakah', 'apa', 'aja', 'saja', 'yang', 'buku', 'bukunya', 'tentang',
        'mengenai', 'untuk', 'buat', 'saya', 'aku', 'kamu', 'kami', 'mau', 'ingin',
        'pengen', 'lagi', 'cari', 'carikan', 'cariin', 'nyari', 'mencari', 'bisa',
        'tolong', 'dong', 'rekomendasi', 'rekomendasikan', 'rekomendasinya', 'rekomen',
        'kasih', 'pilihin', 'pilihkan', 'punya', 'tersedia', 'masih', 'atau', 'dan',
        'di', 'ke', 'dari', 'pada', 'dengan', 'dalam', 'perpus', 'perpustakaan',
        'sini', 'gak', 'ga', 'tidak', 'nggak', 'ya', 'nih', 'sih', 'kak', 'pak', 'bu',
        'dasar', 'pengantar', 'panduan', 'lengkap', 'mudah', 'praktis', 'baca', 'bacaan',
        'judul', 'judulnya',
    ];

    private const MOOD_WORDS = [
        'seru', 'menarik', 'asyik', 'asik', 'bagus', 'keren', 'menghibur',
        'kocak', 'lucu', 'favorit', 'populer', 'terbaik', 'rame', 'bingung',
        'santai', 'ringan', 'menyenangkan', 'hebat',
    ];

    private const STORY_APPEAL_KEYWORDS = [
        'petualangan', 'misteri', 'misterius', 'teka', 'rahasia', 'aksi',
        'pulau', 'kucing', 'kura', 'impian', 'hantu', 'haunted', 'legenda',
        'fakta', 'unik', 'dunia', 'satwa', 'binatang', 'kisah', 'cerita',
        'jejak', 'ajaib', 'detektif', 'sahabat', 'penjelajah', 'drone',
    ];

    private const ENGAGING_CATEGORIES = [
        'fiksi', 'fiksi indonesia', 'komik', 'cerita anak', 'dongeng', 'zoologi',
    ];

    private const SYNONYM_MAP = [
        'hewan' => ['satwa', 'binatang', 'zoologi', 'kucing', 'anjing', 'kelinci', 'monyet', 'ikan', 'buaya', 'singa', 'semut', 'kura', 'lebah', 'gagak', 'kancil', 'kobra', 'dinosaurus'],
        'binatang' => ['hewan', 'satwa', 'zoologi', 'kucing', 'kelinci', 'singa', 'kancil'],
        'satwa' => ['hewan', 'binatang', 'zoologi'],
        'cerita' => ['dongeng', 'fiksi', 'kisah', 'legenda', 'komik'],
        'ceritanya' => ['cerita', 'dongeng', 'fiksi', 'kisah', 'komik'],
        'kisahnya' => ['kisah', 'cerita', 'dongeng', 'fiksi'],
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
     *
     * @param  'anak'|'umum'  $mode
     */
    public function answer(string $rawQuestion, string $mode = 'umum'): array
    {
        $question = trim($rawQuestion);
        $mode = strtolower(trim($mode)) === 'anak' ? 'anak' : 'umum';
        [$keywords, $expandedTerms, $keywordSummary, $moodTerms] = $this->extractKeywords($question);
        $isMoodRequest = ! empty($moodTerms) || ($keywords === [] && $this->isOpenRecommendationQuestion($question));

        if ($keywords !== []) {
            $candidates = $this->searchPhysicalBooks($keywords, $expandedTerms, $question, $isMoodRequest);
        } elseif ($isMoodRequest) {
            $candidates = $this->searchEngagingBooksForMood($moodTerms);
        } else {
            $candidates = $this->searchPhysicalBooks($keywords, $expandedTerms, $question, false);
        }

        // Cabang "Buku fisik ditemukan? -> Tidak" (Flowchart Gambar 3)
        // Hanya jika seluruh buku fisik yang diminta benar-benar tidak tersedia di katalog
        if ($candidates->isEmpty()) {
            $ebooks = $this->searchEbookAlternatives($keywords, $expandedTerms, $question);
            $primaryEbook = $ebooks->first();
            $extraEbooks = $ebooks->slice(1)->values();

            $this->recordMissingSearchLog($question, $keywordSummary, $primaryEbook);

            $introNotFound = match (true) {
                $primaryEbook && $extraEbooks->isNotEmpty() && $mode === 'anak' => 'Buku cetaknya belum ada di rak nih, tapi ada beberapa E-book seru yang bisa langsung kamu baca!',
                $primaryEbook && $extraEbooks->isNotEmpty() => 'Buku fisik yang sesuai belum ditemukan di rak perpustakaan saat ini. Namun, kami menemukan beberapa pilihan E-book relevan yang dapat langsung Anda baca.',
                $primaryEbook && $mode === 'anak' => 'Buku cetaknya belum ada di rak, tapi ada E-book yang mirip ceritamu lho!',
                $primaryEbook => 'Buku fisik yang sesuai belum ditemukan di rak perpustakaan saat ini, namun tersedia alternatif E-book yang mendekati topik pencarian Anda.',
                $mode === 'anak' => 'Yah, buku yang kamu cari belum ada di perpustakaan saat ini dan E-book yang mirip juga belum tersedia.',
                default => 'Maaf, koleksi buku fisik maupun alternatif E-book yang sesuai dengan pencarian Anda belum tersedia pada katalog perpustakaan kami saat ini.',
            };

            $ebookFoundNote = $mode === 'anak'
                ? 'Yuk baca E-book ini langsung dari halaman Koleksi E-book!'
                : 'Alternatif E-book ini dicari langsung dari katalog digital perpustakaan berdasarkan topik pertanyaan Anda.';

            $ebookExtraNote = $mode === 'anak'
                ? 'E-book seru lainnya yang cocok buat kamu!'
                : 'Alternatif E-book lain yang masih relevan dengan topik pencarian Anda.';

            $ebookMissingNote = $mode === 'anak'
                ? 'E-book yang cocok juga belum ada nih. Pertanyaanmu sudah dicatat supaya petugas bisa menambah bukunya nanti!'
                : 'Alternatif E-book yang sesuai juga belum tersedia saat ini. Pertanyaan Anda telah dicatat pada History Pencarian Admin sebagai bahan pertimbangan pengadaan koleksi baru.';

            return [
                'kondisi' => 3,
                'source' => 'catalog_not_found',
                'mode' => $mode,
                'pertanyaan' => $question,
                'spesifik_judul' => $extraEbooks->isEmpty() && $primaryEbook !== null,
                'jawaban_pengantar' => $introNotFound,
                'buku_fisik' => null,
                'buku_fisik_lainnya' => [],
                'ebook_alternatif' => $this->formatEbookAlternative(
                    $primaryEbook,
                    $ebookFoundNote,
                    $ebookMissingNote
                ),
                'ebook_alternatif_lainnya' => $extraEbooks
                    ->map(fn (Ebook $eb) => $this->formatEbookAlternative($eb, $ebookExtraNote, ''))
                    ->values()
                    ->all(),
            ];
        }

        $isSpecificTitle = $this->isSpecificTitleQuery($question, $candidates, $keywords);

        // Jika pengguna menanyakan judul spesifik, jangan ikut terpengaruh mode mood
        if ($isSpecificTitle) {
            $isMoodRequest = false;
        }

        // Pastikan selalu ada kandidat rekomendasi lain dari kategori/topik terkait jika koleksi lain tersedia
        $primaryCandidate = $candidates->first();
        $relatedBooks = $this->findRelatedBookRecommendations($primaryCandidate, $candidates, 4);
        $llmCandidates = $candidates->concat($relatedBooks)->unique('id')->take(16)->values();

        // Cabang "Buku fisik ditemukan? -> Ya" (Susun prompt sesuai mode -> Groq API -> Validasi database)
        $llmResult = $this->askLlmWithCandidates($question, $llmCandidates, $isSpecificTitle, $isMoodRequest, $mode);
        $selectedBook = null;
        $recommendedExtras = collect();
        $intro = null;
        $reason = null;
        $llmReasonsMap = [];
        $source = 'database_fallback';

        if ($llmResult !== null) {
            $matched = $llmCandidates->firstWhere('id', (int) ($llmResult['selected_book_id'] ?? 0));
            if ($matched) {
                $selectedBook = $matched;
                $intro = trim((string) ($llmResult['jawaban_pengantar'] ?? ''));
                $reason = trim((string) ($llmResult['alasan'] ?? ''));
                $source = 'groq_verified';

                if (! empty($llmResult['recommended_reasons']) && is_array($llmResult['recommended_reasons'])) {
                    foreach ($llmResult['recommended_reasons'] as $bookIdKey => $bookReason) {
                        if (is_string($bookReason) && trim($bookReason) !== '') {
                            $llmReasonsMap[(int) $bookIdKey] = trim($bookReason);
                        }
                    }
                }

                if (! empty($llmResult['recommended_book_ids']) && is_array($llmResult['recommended_book_ids'])) {
                    foreach ($llmResult['recommended_book_ids'] as $recId) {
                        $recMatch = $llmCandidates->firstWhere('id', (int) $recId);
                        if ($recMatch && $recMatch->id !== $selectedBook->id && ! $recommendedExtras->contains('id', $recMatch->id)) {
                            $recommendedExtras->push($recMatch);
                        }
                    }
                }
            }
        }

        // Validasi fallback: jika API gagal, tidak ada API key, atau LLM halusinasi ID di luar kandidat
        if (! $selectedBook) {
            $selectedBook = $candidates->first();
            $source = 'database_fallback';
        }

        // Setiap buku yang ditampilkan wajib disertai rekomendasi buku lain (maks 3), selama koleksi lain ada
        $supplementPool = $candidates->concat($this->findRelatedBookRecommendations($selectedBook, $candidates, 6))->unique('id');
        foreach ($supplementPool as $cand) {
            if ($recommendedExtras->count() >= 3) {
                break;
            }
            if ($cand->id !== $selectedBook->id && ! $recommendedExtras->contains('id', $cand->id)) {
                $recommendedExtras->push($cand);
            }
        }

        $isInStock = $selectedBook->stok > 0;

        if (! $intro) {
            if ($isInStock) {
                if ($mode === 'anak') {
                    if ($isMoodRequest) {
                        $intro = 'Wah, ini buku cerita seru di rak buat kamu — plus ada beberapa pilihan seru lainnya di bawah!';
                    } elseif ($isSpecificTitle && $recommendedExtras->isNotEmpty()) {
                        $intro = 'Hore! Buku yang kamu cari ketemu nih! Petra juga pilihkan buku lain yang seru buat kamu baca juga.';
                    } else {
                        $intro = 'Hore! Bukunya ada di rak nih! Yuk cek juga pilihan buku menarik lainnya di bawah.';
                    }
                } else {
                    if ($isMoodRequest) {
                        $intro = 'Berikut rekomendasi utama buku fisik dengan alur cerita menarik beserta daftar koleksi sejenis yang tersedia pada rak perpustakaan kami.';
                    } elseif ($isSpecificTitle && $recommendedExtras->isNotEmpty()) {
                        $intro = 'Judul buku yang Anda cari tersedia dalam katalog kami, disertai beberapa rekomendasi koleksi lain yang relevan sebagai bacaan tambahan.';
                    } else {
                        $intro = 'Berikut hasil pencarian koleksi buku fisik yang paling relevan beserta rekomendasi tambahan yang tercatat pada katalog perpustakaan kami.';
                    }
                }
            } else {
                $intro = $mode === 'anak'
                    ? 'Bukunya ada di daftar perpustakaan, tapi lagi dipinjam teman lain (stok kosong). Coba cek buku lain atau E-book serunya di bawah ya!'
                    : 'Judul buku yang Anda cari tercatat pada katalog perpustakaan kami, namun seluruh eksemplarnya sedang dipinjam (stok 0). Anda dapat melihat rekomendasi koleksi fisik terkait maupun alternatif E-book di bawah ini.';
            }
        }

        if (! $reason) {
            $reason = $this->buildFallbackReason($selectedBook, $keywordSummary, $question, $isMoodRequest, $mode, true);
        }

        $bukuFisik = $this->formatPhysicalBook($selectedBook, $reason);
        $bukuFisikLainnya = $recommendedExtras
            ->map(function (Book $book) use ($llmReasonsMap, $keywordSummary, $question, $isMoodRequest, $mode, $candidates) {
                $isDirectCandidate = $candidates->contains('id', $book->id);
                $fallbackReason = $this->buildFallbackReason($book, $keywordSummary, $question, $isMoodRequest || ! $isDirectCandidate, $mode, false);

                return $this->formatPhysicalBook(
                    $book,
                    $llmReasonsMap[$book->id] ?? $fallbackReason
                );
            })
            ->values()
            ->all();

        // Cabang "Stok tersedia? -> Ya" (Kondisi 1)
        if ($isInStock) {
            return [
                'kondisi' => 1,
                'source' => $source,
                'mode' => $mode,
                'pertanyaan' => $question,
                'spesifik_judul' => $isSpecificTitle,
                'jawaban_pengantar' => $intro,
                'buku_fisik' => $bukuFisik,
                'buku_fisik_lainnya' => $bukuFisikLainnya,
                'ebook_alternatif' => null,
                'ebook_alternatif_lainnya' => [],
            ];
        }

        // Cabang "Stok tersedia? -> Tidak" -> Backend cari E-book alternatif langsung ke database tanpa LLM (Kondisi 2)
        $ebooks = $this->searchEbookAlternatives($keywords, $expandedTerms, $question);
        $primaryEbook = $ebooks->first();
        $extraEbooks = $ebooks->slice(1)->values();

        $cond2FoundNote = $mode === 'anak'
            ? 'Sambil menunggu buku aslinya kembali, yuk baca E-book ini langsung di sini!'
            : 'Alternatif E-book ini diambil langsung dari katalog digital perpustakaan sebagai bacaan pengganti sementara selagi stok fisik kosong.';
        $cond2ExtraNote = $mode === 'anak'
            ? 'E-book lain yang juga seru dibaca!'
            : 'Alternatif E-book lain yang relevan dengan topik pencarian Anda.';
        $cond2MissingNote = $mode === 'anak'
            ? 'E-book penggantinya belum ada saat ini. Nanti bisa tanya petugas kapan bukunya kembali ya!'
            : 'Alternatif E-book untuk topik yang sama belum tersedia di koleksi digital kami. Anda dapat menanyakan estimasi jadwal pengembalian buku fisik ke petugas perpustakaan.';

        return [
            'kondisi' => 2,
            'source' => $source,
            'mode' => $mode,
            'pertanyaan' => $question,
            'spesifik_judul' => $isSpecificTitle,
            'jawaban_pengantar' => $intro,
            'buku_fisik' => $bukuFisik,
            'buku_fisik_lainnya' => $bukuFisikLainnya,
            'ebook_alternatif' => $this->formatEbookAlternative(
                $primaryEbook,
                $cond2FoundNote,
                $cond2MissingNote
            ),
            'ebook_alternatif_lainnya' => $extraEbooks
                ->map(fn (Ebook $eb) => $this->formatEbookAlternative($eb, $cond2ExtraNote, ''))
                ->values()
                ->all(),
        ];
    }

    /**
     * Ekstrak kata kunci topik bersih, sinonim, dan kata suasana/selera dari pertanyaan pengunjung.
     *
     * @return array{0: array<int, string>, 1: array<int, string>, 2: string, 3: array<int, string>}
     */
    private function extractKeywords(string $question): array
    {
        $normalized = mb_strtolower($question);
        $cleaned = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $normalized) ?? '';
        $tokens = preg_split('/\s+/u', trim($cleaned)) ?: [];

        $keywords = [];
        $moodTerms = [];
        foreach ($tokens as $token) {
            if (mb_strlen($token) < 2 || in_array($token, self::STOP_WORDS, true)) {
                continue;
            }
            if (in_array($token, self::MOOD_WORDS, true)) {
                $moodTerms[] = $token;
                continue;
            }
            $keywords[] = $token;
        }

        $keywords = array_values(array_unique($keywords));
        $moodTerms = array_values(array_unique($moodTerms));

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
        if ($summary === '' && ! empty($moodTerms)) {
            $summary = 'rekomendasi ' . implode(' ', array_slice($moodTerms, 0, 3));
        }

        return [$keywords, $expanded, $summary !== '' ? $summary : Str::limit($question, 60, ''), $moodTerms];
    }

    /**
     * Deteksi permintaan rekomendasi terbuka tanpa kata kunci topik spesifik
     * (misalnya "bingung mau baca apa", "rekomendasi buku dong").
     */
    private function isOpenRecommendationQuestion(string $question): bool
    {
        $lower = mb_strtolower($question);

        return str_contains($lower, 'rekomendasi')
            || str_contains($lower, 'rekomen')
            || str_contains($lower, 'apa aja')
            || str_contains($lower, 'pilihin')
            || str_contains($lower, 'pilihkan')
            || str_contains($lower, 'bingung');
    }

    /**
     * Pilih kandidat buku yang ceritanya benar-benar menarik/seru untuk pertanyaan suasana/selera
     * tanpa mengandalkan pencocokan kata "seru" secara literal di judul.
     */
    private function searchEngagingBooksForMood(array $moodTerms): Collection
    {
        $inStock = Book::query()
            ->where('stok', '>', 0)
            ->orderByRaw("CASE WHEN LOWER(kategori) IN ('fiksi', 'fiksi indonesia', 'komik', 'cerita anak', 'dongeng', 'zoologi') THEN 0 ELSE 1 END")
            ->limit(150)
            ->get();

        if ($inStock->isEmpty()) {
            return collect();
        }

        $ranked = $inStock
            ->map(fn (Book $book) => [
                'book' => $book,
                'score' => $this->scoreStoryAppeal($book, $moodTerms),
            ])
            ->sortByDesc('score')
            ->values();

        // Variasikan kategori di urutan teratas agar rekomendasi tidak monoton
        $picked = collect();
        $usedCategories = [];
        foreach ($ranked as $item) {
            $cat = mb_strtolower($item['book']->kategori);
            if (! in_array($cat, $usedCategories, true)) {
                $picked->push($item['book']);
                $usedCategories[] = $cat;
            }
            if ($picked->count() >= 6) {
                break;
            }
        }
        foreach ($ranked as $item) {
            if ($picked->count() >= 16) {
                break;
            }
            if (! $picked->contains('id', $item['book']->id)) {
                $picked->push($item['book']);
            }
        }

        return $picked->values();
    }

    private function scoreStoryAppeal(Book $book, array $moodTerms): int
    {
        $score = 0;
        $judul = mb_strtolower($book->judul);
        $kategori = mb_strtolower($book->kategori);
        $ringkasan = mb_strtolower((string) $book->ringkasan);

        if (in_array($kategori, ['fiksi', 'fiksi indonesia', 'komik', 'cerita anak', 'dongeng'], true)) {
            $score += 24;
        } elseif ($kategori === 'zoologi') {
            $score += 12;
        } elseif ($kategori === 'edukasi') {
            $score += 8;
        }

        foreach (self::STORY_APPEAL_KEYWORDS as $kw) {
            if (str_contains($judul, $kw) || str_contains($ringkasan, $kw)) {
                $score += 8;
            }
        }

        if (in_array('lucu', $moodTerms, true) || in_array('kocak', $moodTerms, true)) {
            if ($kategori === 'komik') {
                $score += 12;
            }
        }

        if ($ringkasan !== '') {
            $score += 5;
        }

        return $score;
    }

    /**
     * Cari kandidat buku fisik yang relevan di database (maksimal 16 kandidat untuk konteks LLM).
     */
    private function searchPhysicalBooks(array $keywords, array $expandedTerms, string $rawQuestion, bool $preferEngaging = false): Collection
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
            ->limit(80)
            ->get();

        if ($candidates->isEmpty()) {
            return collect();
        }

        $phrase = implode(' ', $keywords);

        return $candidates
            ->map(function (Book $book) use ($keywords, $expandedTerms, $phrase, $preferEngaging) {
                $score = 0;
                $judul = mb_strtolower($book->judul);
                $kategori = mb_strtolower($book->kategori);
                $penulis = mb_strtolower($book->penulis);
                $ringkasan = mb_strtolower((string) $book->ringkasan);

                if ($phrase !== '' && str_contains($judul, $phrase)) {
                    $score += 30;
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

                if ($preferEngaging && $book->stok > 0) {
                    $score += (int) round($this->scoreStoryAppeal($book, ['seru']) / 3);
                }

                // Sedikit preferensi bagi stok > 0 jika relevansinya setara
                if ($book->stok > 0) {
                    $score += 2;
                }

                return ['book' => $book, 'score' => $score];
            })
            ->filter(fn (array $item) => $item['score'] > 0)
            ->sortByDesc('score')
            ->take(16)
            ->pluck('book')
            ->values();
    }

    /**
     * Cari hingga 4 alternatif E-book langsung di database MySQL/SQLite tanpa melibatkan LLM.
     *
     * @return Collection<int, Ebook>
     */
    private function searchEbookAlternatives(array $keywords, array $expandedTerms, string $rawQuestion): Collection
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
            return collect();
        }

        return $candidates
            ->sortByDesc(function (Ebook $eb) use ($keywords, $expandedTerms) {
                $score = 0;
                $judul = mb_strtolower($eb->judul);
                $haystack = mb_strtolower($eb->judul . ' ' . $eb->kategori . ' ' . $eb->penulis . ' ' . ($eb->ringkasan ?? ''));

                foreach ($keywords as $kw) {
                    if (str_contains($judul, $kw)) {
                        $score += 14;
                    } elseif (str_contains($haystack, $kw)) {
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
            ->take(4)
            ->values();
    }

    /**
     * Deteksi apakah pengguna bertanya judul spesifik (sehingga cukup 1 rekomendasi)
     * atau bertanya topik/rekomendasi umum (sehingga perlu beberapa pilihan buku).
     */
    private function isSpecificTitleQuery(string $question, Collection $candidates, array $keywords): bool
    {
        // Bila pertanyaan menggunakan tanda kutip judul seperti "Laskar Pelangi"
        if (preg_match('/["“”\'][^"“”\']{4,}["“”\']/', $question)) {
            return true;
        }

        $normalizedQuestion = trim((string) preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', mb_strtolower($question)));
        $normalizedQuestion = preg_replace('/\s+/', ' ', $normalizedQuestion) ?? $normalizedQuestion;
        $genericWords = ['cerita', 'dongeng', 'hewan', 'binatang', 'sains', 'komik', 'fiksi', 'anak', 'sd', 'sejarah', 'budaya'];

        foreach ($candidates as $book) {
            $normalizedTitle = trim((string) preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', mb_strtolower($book->judul)));
            $normalizedTitle = preg_replace('/\s+/', ' ', $normalizedTitle) ?? $normalizedTitle;

            if ($normalizedTitle !== '' && mb_strlen($normalizedTitle) >= 6 && str_contains($normalizedQuestion, $normalizedTitle)) {
                return true;
            }

            if (count($keywords) >= 2) {
                $titleWords = array_values(array_filter(
                    explode(' ', $normalizedTitle),
                    fn (string $w) => mb_strlen($w) >= 2 && ! in_array($w, self::STOP_WORDS, true) && ! in_array($w, self::MOOD_WORDS, true)
                ));
                $nonGenericOverlap = array_diff($titleWords, $genericWords);
                if (count($titleWords) >= 2 && ! empty($nonGenericOverlap)) {
                    $matchedCount = count(array_intersect($titleWords, $keywords));
                    if ($matchedCount === count($titleWords)) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    private function formatPhysicalBook(Book $book, string $reason): array
    {
        $isInStock = $book->stok > 0;

        return [
            'id' => $book->id,
            'kode_buku' => $book->kode_buku,
            'judul' => $book->judul,
            'penulis' => $book->penulis,
            'kategori' => $book->kategori,
            'status' => $isInStock ? 'Tersedia' : 'Stok Kosong',
            'stok' => (int) $book->stok,
            'lokasi_rak' => $book->rak ?: 'Rak Perpustakaan',
            'alasan' => $reason,
        ];
    }

    /**
     * Ambil buku rekomendasi tambahan dari kategori yang sama atau koleksi tersedia lain
     * agar setiap buku yang tampil selalu disertai rekomendasi buku lain.
     */
    private function findRelatedBookRecommendations(Book $primary, Collection $existingCandidates, int $limit = 4): Collection
    {
        $excludeIds = $existingCandidates->pluck('id')->push($primary->id)->unique()->values()->all();

        $sameCategory = Book::query()
            ->whereNotIn('id', $excludeIds)
            ->where('kategori', $primary->kategori)
            ->orderByDesc('stok')
            ->limit($limit)
            ->get();

        if ($sameCategory->count() >= $limit) {
            return $sameCategory;
        }

        $excludeIds = array_merge($excludeIds, $sameCategory->pluck('id')->all());
        $needed = $limit - $sameCategory->count();

        $otherBooks = Book::query()
            ->whereNotIn('id', $excludeIds)
            ->orderByDesc('stok')
            ->orderByRaw("CASE WHEN LOWER(kategori) IN ('fiksi', 'fiksi indonesia', 'komik', 'zoologi') THEN 0 ELSE 1 END")
            ->limit($needed)
            ->get();

        return $sameCategory->concat($otherBooks)->values();
    }

    private function buildFallbackReason(Book $book, string $keywordSummary, string $question, bool $isMoodQuery = false, string $mode = 'umum', bool $isPrimary = true): string
    {
        if ($book->ringkasan) {
            return Str::limit($book->ringkasan, $mode === 'anak' ? 115 : 210);
        }

        if ($isMoodQuery || ! $isPrimary) {
            $judulLower = mb_strtolower($book->judul);
            $katLower = mb_strtolower($book->kategori);

            if ($mode === 'anak') {
                if ($katLower === 'komik') {
                    return "Komik seru dari Kak {$book->penulis}, gambar dan ceritanya asyik dibaca!";
                }
                if (str_contains($judulLower, 'misteri') || str_contains($judulLower, 'hantu') || str_contains($judulLower, 'haunted') || str_contains($judulLower, 'teka')) {
                    return "Cerita teka-teki seru dari Kak {$book->penulis} yang bikin penasaran!";
                }
                if (str_contains($judulLower, 'petualangan') || str_contains($judulLower, 'pulau') || str_contains($judulLower, 'impian')) {
                    return "Cerita petualangan seru dari Kak {$book->penulis}, yuk ikut baca!";
                }
                if (in_array($katLower, ['fiksi', 'fiksi indonesia'], true)) {
                    return "Buku cerita {$book->kategori} dari Kak {$book->penulis} yang seru buat dibaca santai!";
                }

                return "Buku {$book->kategori} dari Kak {$book->penulis} ini punya banyak hal seru yang bikin kamu makin pintar!";
            }

            $rakDetail = $book->rak ? " dan tersimpan pada rak {$book->rak}" : '';

            if ($katLower === 'komik') {
                return "Komik {$book->kategori} karya {$book->penulis}{$rakDetail} dengan alur ringan dan ilustratif sebagai alternatif bacaan.";
            }
            if (str_contains($judulLower, 'misteri') || str_contains($judulLower, 'hantu') || str_contains($judulLower, 'haunted') || str_contains($judulLower, 'teka')) {
                return "Koleksi fiksi bertema misteri dan teka-teki karya {$book->penulis}{$rakDetail} yang relevan sebagai bacaan lanjutan.";
            }
            if (str_contains($judulLower, 'petualangan') || str_contains($judulLower, 'pulau') || str_contains($judulLower, 'impian')) {
                return "Karya fiksi petualangan oleh {$book->penulis}{$rakDetail} dengan alur kisah yang inspiratif untuk dibaca.";
            }

            return "Koleksi kategori {$book->kategori} karya {$book->penulis}{$rakDetail} (kode {$book->kode_buku}) yang relevan untuk melengkapi referensi bacaan Anda.";
        }

        $topic = $keywordSummary !== '' ? $keywordSummary : $question;

        if ($mode === 'anak') {
            return "Pas banget! Buku {$book->kategori} karya {$book->penulis} ini cocok buat kamu yang cari \"{$topic}\".";
        }

        $rakInfo = $book->rak ? " (lokasi rak {$book->rak}, kode {$book->kode_buku})" : " (kode {$book->kode_buku})";

        return sprintf(
            'Buku berkategori %s karya %s%s ini sesuai dengan topik "%s" dan dapat dijadikan referensi utama sesuai kebutuhan pencarian Anda.',
            $book->kategori,
            $book->penulis,
            $rakInfo,
            $topic
        );
    }

    /**
     * Susun prompt sesuai Tabel 7 Proposal (dengan Mode Anak & Mode Umum) dan kirim ke Groq API.
     */
    private function askLlmWithCandidates(string $question, Collection $candidates, bool $isSpecificTitle = false, bool $isMoodRequest = false, string $mode = 'umum'): ?array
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

        $modeRule = $mode === 'anak'
            ? 'ATURAN MODE ANAK: Gunakan bahasa Indonesia yang sederhana, kalimat singkat, penjelasan mudah dipahami, ramah, ceria, dan konten yang sesuai usia anak SD. Jangan meminta maupun memasukkan identitas pribadi anak (nama, usia, alamat, sekolah) ke dalam jawaban.'
            : 'ATURAN MODE UMUM: Gunakan bahasa Indonesia yang jelas, ramah, dan informatif; penjelasan boleh lebih terperinci (sebutkan konteks tema, kategori, penulis, atau lokasi rak bila relevan) sesuai kebutuhan pelajar dan masyarakat umum.';

        if ($isSpecificTitle) {
            $selectionRule = '3. Pengguna menanyakan judul buku yang spesifik: WAJIB pilih SATU buku yang judulnya paling tepat cocok dengan permintaan pengguna sebagai "selected_book_id", DAN pilih hingga 3 ID buku relevan/sejenis lainnya pada "recommended_book_ids" sebagai rekomendasi tambahan (kosongkan [] hanya jika daftar hanya punya 1 buku).';
        } elseif ($isMoodRequest) {
            $selectionRule = '3. Pengguna meminta rekomendasi buku sesuai suasana/selera (seperti buku yang seru, menarik, lucu, atau asyik): pilih buku-buku yang tema, genre, atau ceritanya memang benar-benar seru dan menghibur (misalnya fiksi petualangan, misteri, komik, atau cerita anak). JANGAN memilih buku hanya karena mengandung potongan huruf/kata seperti "seru" secara kebetulan pada judul yang tidak relevan (misalnya "Seruling Bambu"). Pilih 1 buku paling seru sebagai "selected_book_id" dan hingga 3 buku seru lainnya pada "recommended_book_ids", serta jelaskan mengapa ceritanya seru dibaca.';
        } else {
            $selectionRule = '3. Pilih SATU buku utama yang paling relevan sebagai "selected_book_id", dan cantumkan hingga 3 ID buku relevan lainnya dari data pada kunci "recommended_book_ids" (array integer, kosongkan [] jika hanya 1 yang cocok). Buku dengan stok 0 tetap boleh disebut dengan jujur.';
        }

        $systemPrompt = implode("\n", [
            'Anda adalah Asisten Perpustakaan Desa Kampung Taman Barang yang membantu pengunjung mencari informasi dan rekomendasi buku fisik hanya berdasarkan data koleksi yang diberikan oleh sistem.',
            $modeRule,
            'ATURAN KETAT:',
            '1. Gunakan HANYA data buku yang diberikan oleh sistem pada daftar JSON.',
            '2. JANGAN membuat judul, nama penulis, stok, atau informasi buku lain di luar data tersebut.',
            $selectionRule,
            '4. Kembalikan respons HANYA dalam format JSON valid dengan kunci: "selected_book_id" (integer ID buku utama), "recommended_book_ids" (array integer ID buku relevan lainnya), "jawaban_pengantar" (string pembuka sesuai gaya bahasa mode pengguna), "alasan" (string alasan kecocokan atau daya tarik buku utama sesuai gaya bahasa mode pengguna), dan opsional "recommended_reasons" (objek map {"<id>": "<alasan>"} untuk buku lainnya).',
        ]);

        $userPrompt = json_encode([
            'mode_pengguna' => $mode === 'anak' ? 'Mode Anak' : 'Mode Umum',
            'pertanyaan_pengguna' => $question,
            'tipe_permintaan' => $isSpecificTitle ? 'judul_spesifik' : ($isMoodRequest ? 'rekomendasi_selera_atau_seru' : 'pencarian_topik'),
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
            'cover_url' => $ebook->cover_path ? route('public.ebooks.cover', $ebook) : null,
            'keterangan' => $foundNote,
        ];
    }
}
