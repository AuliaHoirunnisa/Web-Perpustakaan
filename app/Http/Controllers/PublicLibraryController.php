<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Ebook;
use App\Models\LibraryProfile;
use App\Services\LibraryAssistantService;
use App\Support\LibrarySampleData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class PublicLibraryController extends Controller
{
    public function home(): View
    {
        $profile = LibrarySampleData::profile();
        $books = LibrarySampleData::books();
        $featuredEbooks = [];
        $stats = [
            'books' => count($books),
            'ebooks' => count(LibrarySampleData::ebooks()),
        ];

        try {
            if (Schema::hasTable('profil_perpustakaan')) {
                $profile = LibraryProfile::currentOrFallback();
            }

            if (Schema::hasTable('buku')) {
                $totalBooks = Book::count();
                if ($totalBooks > 0) {
                    $stats['books'] = $totalBooks;
                }

                $dbBooks = Book::orderByDesc('stok')->orderBy('judul')->take(6)->get();
                if ($dbBooks->isNotEmpty()) {
                    $books = $dbBooks->map(fn (Book $b) => [
                        'id' => $b->id,
                        'kode_buku' => $b->kode_buku,
                        'isbn' => $b->isbn,
                        'judul' => $b->judul,
                        'penulis' => $b->penulis,
                        'penerbit' => $b->penerbit,
                        'tahun_terbit' => $b->tahun_terbit,
                        'kategori' => $b->kategori,
                        'rak' => $b->rak ?? '-',
                        'stok' => $b->stok,
                        'status' => $b->status,
                        'ringkasan' => $b->ringkasan ?? 'Koleksi bacaan Perpustakaan Desa Kampung Taman Barang.',
                    ])->all();
                }
            }

            if (Schema::hasTable('ebook')) {
                $totalEbooks = Ebook::count();
                if ($totalEbooks > 0) {
                    $stats['ebooks'] = $totalEbooks;
                }

                $dbFeatured = Ebook::where('status_file', 'tersedia_pdf')
                    ->whereNotNull('cover_path')
                    ->orderByDesc('id')
                    ->take(6)
                    ->get();

                $featuredEbooks = $dbFeatured->map(fn (Ebook $e) => [
                    'id' => $e->id,
                    'judul' => $e->judul,
                    'penulis' => $e->penulis,
                    'kategori' => $e->kategori,
                    'cover_url' => route('public.ebooks.cover', $e),
                ])->all();
            }
        } catch (Throwable) {
            // Gunakan fallback contoh bila database belum siap
        }

        return view('public.home', [
            'profile' => $profile,
            'books' => $books,
            'featuredEbooks' => $featuredEbooks,
            'stats' => $stats,
            'quickQuestions' => LibrarySampleData::assistantQuickQuestions(),
        ]);
    }

    public function profile(): View
    {
        $profile = LibrarySampleData::profile();

        try {
            if (Schema::hasTable('profil_perpustakaan')) {
                $profile = LibraryProfile::currentOrFallback();
            }
        } catch (Throwable) {
            // Fallback bila database belum siap
        }

        return view('public.profile', [
            'profile' => $profile,
        ]);
    }

    public function ebooks(Request $request): View
    {
        $ebooks = LibrarySampleData::ebooks();

        try {
            if (Schema::hasTable('ebook')) {
                $dbEbooks = Ebook::orderBy('judul')->get();
                if ($dbEbooks->isNotEmpty()) {
                    $ebooks = $dbEbooks->map(fn (Ebook $e) => [
                        'id' => $e->id,
                        'kode_ebook' => $e->kode_ebook,
                        'judul' => $e->judul,
                        'penulis' => $e->penulis,
                        'kategori' => $e->kategori,
                        'tahun_terbit' => $e->tahun_terbit ?? '-',
                        'halaman' => $e->halaman ?? '-',
                        'format' => $e->format ?? ($e->file_path ? 'PDF' : 'Belum ada file'),
                        'status_file' => $e->status_file,
                        'status_publikasi' => $e->status_publikasi,
                        'sampul_aksen' => $e->sampul_aksen,
                        'ringkasan' => $e->ringkasan ?? '',
                        'pratinjau_bab' => $e->pratinjau_bab ?? [],
                        'pdf_url' => $e->file_path ? route('public.ebooks.pdf', $e) : null,
                        'cover_url' => $e->cover_path ? route('public.ebooks.cover', $e) : null,
                    ])->all();
                }
            }
        } catch (Throwable) {
            // Fallback bila database belum siap
        }

        $categories = collect($ebooks)->pluck('kategori')->filter()->unique()->values()->all();

        return view('public.ebooks', [
            'ebooks' => $ebooks,
            'categories' => $categories,
            'selectedId' => $request->query('detail'),
            'initialSearch' => (string) $request->query('q', ''),
        ]);
    }

    public function streamEbookPdf(Ebook $ebook)
    {
        if (! $ebook->file_path || ! Storage::disk('public')->exists($ebook->file_path)) {
            abort(404, 'Berkas PDF E-book belum tersedia.');
        }

        $filename = Str::slug($ebook->judul) . '.pdf';

        return Storage::disk('public')->response($ebook->file_path, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function streamEbookCover(Ebook $ebook)
    {
        if (! $ebook->cover_path || ! Storage::disk('public')->exists($ebook->cover_path)) {
            abort(404, 'Gambar sampul E-book tidak tersedia.');
        }

        $ext = strtolower(pathinfo($ebook->cover_path, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };

        return Storage::disk('public')->response($ebook->cover_path, null, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=604800',
        ]);
    }

    public function assistant(Request $request): View
    {
        return view('public.assistant', [
            'quickQuestions' => LibrarySampleData::assistantQuickQuestions(),
            'scenarios' => LibrarySampleData::assistantScenarios(),
            'initialScenario' => $request->query('contoh'),
            'initialQuestion' => $request->query('pertanyaan'),
            'llmConfigured' => filled(config('services.groq.api_key')),
        ]);
    }

    public function askAssistant(Request $request, LibraryAssistantService $assistantService): JsonResponse
    {
        $validated = $request->validate([
            'pertanyaan' => ['required', 'string', 'min:2', 'max:500'],
            'mode' => ['nullable', 'string', 'in:anak,umum'],
        ], [
            'pertanyaan.required' => 'Silakan tulis pertanyaan atau judul buku terlebih dahulu.',
            'pertanyaan.min' => 'Pertanyaan terlalu singkat.',
            'mode.in' => 'Mode asisten harus bernilai anak atau umum.',
        ]);

        $mode = $validated['mode'] ?? 'umum';
        $result = $assistantService->answer($validated['pertanyaan'], $mode);

        return response()->json($result);
    }
}
