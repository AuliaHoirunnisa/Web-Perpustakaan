<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use App\Services\EbookImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EbookController extends Controller
{
    public function index(): View
    {
        $ebooks = Ebook::orderBy('kode_ebook')->get();

        return view('admin.ebooks', [
            'ebooks' => $ebooks,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEbook($request);
        $data = $this->preparePayload($request, $validated);

        Ebook::create($data);

        return redirect()
            ->route('admin.ebooks')
            ->with('success', 'Data E-book berhasil ditambahkan.');
    }

    public function update(Request $request, Ebook $ebook): RedirectResponse
    {
        $validated = $this->validateEbook($request, $ebook);
        $data = $this->preparePayload($request, $validated, $ebook);

        $ebook->update($data);

        return redirect()
            ->route('admin.ebooks')
            ->with('success', 'Data E-book berhasil diperbarui.');
    }

    public function destroy(Ebook $ebook): RedirectResponse
    {
        if ($ebook->file_path && Storage::disk('public')->exists($ebook->file_path)) {
            Storage::disk('public')->delete($ebook->file_path);
        }

        if ($ebook->cover_path && Storage::disk('public')->exists($ebook->cover_path)) {
            Storage::disk('public')->delete($ebook->cover_path);
        }

        $ebook->delete();

        return redirect()
            ->route('admin.ebooks')
            ->with('success', 'Data E-book berhasil dihapus.');
    }

    public function syncFolder(Request $request, EbookImportService $importer): RedirectResponse
    {
        $result = $importer->syncStorageFolder(
            (string) $request->input('default_kategori', 'Koleksi Digital'),
            (string) $request->input('default_penulis', 'Koleksi Perpustakaan')
        );
        $coversUpdated = $importer->syncMissingCovers();

        return redirect()
            ->route('admin.ebooks')
            ->with(
                'success',
                "Sinkronisasi folder selesai: {$result['imported']} PDF baru ditambahkan, {$result['skipped']} sudah terdaftar, {$coversUpdated} sampul ditautkan."
            );
    }

    public function bulkUpload(Request $request, EbookImportService $importer): RedirectResponse
    {
        $validated = $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['required', 'file', 'mimes:pdf', 'max:20480'],
            'kategori' => ['required', 'string', 'max:100'],
            'penulis' => ['nullable', 'string', 'max:255'],
        ], [
            'files.required' => 'Pilih minimal satu berkas PDF.',
            'files.*.mimes' => 'Semua berkas yang diunggah harus berformat PDF.',
            'files.*.max' => 'Ukuran setiap berkas PDF maksimal 20 MB.',
            'kategori.required' => 'Kategori wajib diisi.',
        ]);

        $count = $importer->importUploadedFiles(
            $request->file('files', []),
            $validated['kategori'],
            trim((string) ($validated['penulis'] ?? '')) ?: 'Koleksi Perpustakaan'
        );

        return redirect()
            ->route('admin.ebooks')
            ->with('success', "Berhasil mengimpor {$count} berkas PDF E-book.");
    }

    private function validateEbook(Request $request, ?Ebook $ebook = null): array
    {
        return $request->validate([
            'kode_ebook' => [
                'required',
                'string',
                'max:40',
                Rule::unique('ebooks', 'kode_ebook')->ignore($ebook?->id),
            ],
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'tahun_terbit' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'halaman' => ['nullable', 'integer', 'min:1'],
            'sampul_aksen' => ['nullable', 'string', 'max:20'],
            'ringkasan' => ['nullable', 'string'],
            'status_file' => ['required', Rule::in(['tersedia_pdf', 'pratinjau_teks', 'belum_tersedia'])],
            'file_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'kode_ebook.required' => 'Kode E-book wajib diisi.',
            'kode_ebook.unique' => 'Kode E-book sudah digunakan.',
            'judul.required' => 'Judul E-book wajib diisi.',
            'penulis.required' => 'Penulis wajib diisi.',
            'kategori.required' => 'Kategori wajib diisi.',
            'file_pdf.mimes' => 'Berkas E-book harus berformat PDF.',
            'file_pdf.max' => 'Ukuran berkas PDF maksimal 20 MB.',
            'cover_image.image' => 'Sampul E-book harus berupa berkas gambar.',
            'cover_image.mimes' => 'Format sampul harus JPG, PNG, atau WebP.',
            'cover_image.max' => 'Ukuran gambar sampul maksimal 4 MB.',
        ]);
    }

    private function preparePayload(Request $request, array $validated, ?Ebook $existing = null): array
    {
        $filePath = $existing?->file_path;
        $coverPath = $existing?->cover_path;
        $statusFile = $validated['status_file'];
        $format = $existing?->format ?? 'Belum ada file';

        if ($request->hasFile('file_pdf')) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            $filePath = $request->file('file_pdf')->store('ebooks', 'public');
            $statusFile = 'tersedia_pdf';
            $format = 'PDF';
        } elseif ($statusFile === 'tersedia_pdf' && ! $filePath) {
            $statusFile = 'belum_tersedia';
        } elseif ($filePath) {
            $format = 'PDF';
        } elseif ($statusFile === 'pratinjau_teks') {
            $format = 'Pratinjau Teks';
        } else {
            $format = 'Belum ada file';
        }

        if ($request->hasFile('cover_image')) {
            if ($coverPath && Storage::disk('public')->exists($coverPath)) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $request->file('cover_image')->store('ebooks/covers', 'public');
        }

        $statusPublikasi = $statusFile === 'belum_tersedia'
            ? 'Menunggu unggah file'
            : 'Tersedia untuk dibaca';

        return [
            'kode_ebook' => $validated['kode_ebook'],
            'judul' => $validated['judul'],
            'penulis' => $validated['penulis'],
            'kategori' => $validated['kategori'],
            'tahun_terbit' => $validated['tahun_terbit'] ?? null,
            'halaman' => $validated['halaman'] ?? null,
            'sampul_aksen' => $validated['sampul_aksen'] ?? ($existing?->sampul_aksen ?? '#48829E'),
            'ringkasan' => $validated['ringkasan'] ?? null,
            'file_path' => $filePath,
            'cover_path' => $coverPath,
            'format' => $format,
            'status_file' => $statusFile,
            'status_publikasi' => $statusPublikasi,
            'pratinjau_bab' => $existing?->pratinjau_bab ?? [],
        ];
    }
}
