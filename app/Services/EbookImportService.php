<?php

namespace App\Services;

use App\Models\Ebook;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EbookImportService
{
    private const COVER_PALETTE = [
        '#48829E',
        '#648E4D',
        '#D56C50',
        '#A9691E',
        '#2F6B5E',
    ];

    /**
     * Pindai folder storage/app/public/ebooks dan daftarkan PDF yang belum tercatat di database.
     *
     * @return array{imported: int, skipped: int}
     */
    public function syncStorageFolder(string $defaultCategory = 'Koleksi Digital', string $defaultAuthor = 'Koleksi Perpustakaan'): array
    {
        $disk = Storage::disk('public');
        $disk->makeDirectory('ebooks');

        $metadataMap = $this->loadMetadataManifest($disk);
        $files = $disk->allFiles('ebooks');
        $existingPaths = Ebook::whereNotNull('file_path')
            ->pluck('file_path')
            ->flip()
            ->all();

        $imported = 0;
        $skipped = 0;

        foreach ($files as $relativePath) {
            if (! str_ends_with(strtolower($relativePath), '.pdf')) {
                continue;
            }

            if (isset($existingPaths[$relativePath])) {
                $skipped++;
                continue;
            }

            $meta = $metadataMap[$relativePath] ?? [];
            $category = Str::limit(
                (string) ($meta['kategori'] ?? $this->resolveCategoryFromPath($relativePath, $defaultCategory)),
                95,
                ''
            );
            $title = Str::limit(
                (string) ($meta['judul'] ?? $this->titleFromFilename(pathinfo($relativePath, PATHINFO_FILENAME))),
                250,
                ''
            );
            $author = Str::limit((string) ($meta['penulis'] ?? $defaultAuthor), 250, '');
            $year = $this->normalizeYear($meta['tahun_terbit'] ?? null);
            $summary = isset($meta['ringkasan']) && is_string($meta['ringkasan']) && trim($meta['ringkasan']) !== ''
                ? trim($meta['ringkasan'])
                : null;
            $coverPath = $this->resolveCoverPath($disk, $relativePath, $meta['cover_path'] ?? null);
            $pages = $this->estimatePdfPages($disk->path($relativePath));

            $this->createEbookRecord($relativePath, $title, $author, $category, $pages, $imported, $year, $summary, $coverPath);
            $existingPaths[$relativePath] = true;
            $imported++;
        }

        return [
            'imported' => $imported,
            'skipped' => $skipped,
        ];
    }

    /**
     * Tautkan gambar sampul dari folder ebooks/covers atau manifes _metadata.json untuk E-book yang belum punya cover_path.
     */
    public function syncMissingCovers(): int
    {
        $disk = Storage::disk('public');
        $metadataMap = $this->loadMetadataManifest($disk);
        $updated = 0;

        Ebook::whereNull('cover_path')->each(function (Ebook $ebook) use ($disk, $metadataMap, &$updated): void {
            $metaCover = $ebook->file_path ? ($metadataMap[$ebook->file_path]['cover_path'] ?? null) : null;
            $coverPath = $this->resolveCoverPath($disk, (string) $ebook->file_path, $metaCover, $ebook->kode_ebook);
            if ($coverPath) {
                $ebook->update(['cover_path' => $coverPath]);
                $updated++;
            }
        });

        return $updated;
    }

    /**
     * Unggah dan daftarkan banyak file PDF sekaligus dari form Admin.
     *
     * @param  array<int, UploadedFile>  $uploadedFiles
     */
    public function importUploadedFiles(array $uploadedFiles, string $category = 'Koleksi Digital', string $author = 'Koleksi Perpustakaan'): int
    {
        $imported = 0;

        foreach ($uploadedFiles as $file) {
            if (! $file instanceof UploadedFile || ! $file->isValid()) {
                continue;
            }

            $storedPath = $file->store('ebooks', 'public');
            $title = $this->titleFromFilename(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            $pages = $this->estimatePdfPages(Storage::disk('public')->path($storedPath));

            $this->createEbookRecord($storedPath, $title, $author, $category, $pages, $imported);
            $imported++;
        }

        return $imported;
    }

    private function createEbookRecord(
        string $filePath,
        string $title,
        string $author,
        string $category,
        ?int $pages,
        int $offset,
        ?int $year = null,
        ?string $summary = null,
        ?string $coverPath = null
    ): Ebook {
        $kode = $this->generateNextCode();
        $accent = self::COVER_PALETTE[(Ebook::count() + $offset) % count(self::COVER_PALETTE)];

        return Ebook::create([
            'kode_ebook' => $kode,
            'judul' => $title,
            'penulis' => $author,
            'kategori' => $category,
            'tahun_terbit' => $year ?? (int) date('Y'),
            'halaman' => $pages,
            'format' => 'PDF',
            'file_path' => $filePath,
            'cover_path' => $coverPath,
            'sampul_aksen' => $accent,
            'ringkasan' => $summary ?? "E-book PDF {$title} pada kategori {$category}.",
            'status_file' => 'tersedia_pdf',
            'status_publikasi' => 'Tersedia untuk dibaca',
            'pratinjau_bab' => [],
        ]);
    }

    /**
     * Cari gambar sampul dari manifes atau folder ebooks/covers berdasarkan nama berkas PDF atau kode E-book.
     *
     * @param  \Illuminate\Contracts\Filesystem\Filesystem  $disk
     */
    private function resolveCoverPath($disk, string $relativePdfPath, mixed $manifestCover = null, ?string $kodeEbook = null): ?string
    {
        if (is_string($manifestCover) && $manifestCover !== '' && $disk->exists($manifestCover)) {
            return $manifestCover;
        }

        $candidates = [];
        if ($relativePdfPath !== '') {
            $stem = pathinfo($relativePdfPath, PATHINFO_FILENAME);
            foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                $candidates[] = "ebooks/covers/{$stem}.{$ext}";
            }
        }

        if ($kodeEbook) {
            $slugKode = Str::slug($kodeEbook);
            foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                $candidates[] = "ebooks/covers/{$slugKode}.{$ext}";
            }
        }

        foreach ($candidates as $candidate) {
            if ($disk->exists($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Muat metadata opsional dari storage/app/public/ebooks/_metadata.json jika tersedia.
     *
     * @param  \Illuminate\Contracts\Filesystem\Filesystem  $disk
     * @return array<string, array<string, mixed>>
     */
    private function loadMetadataManifest($disk): array
    {
        if (! $disk->exists('ebooks/_metadata.json')) {
            return [];
        }

        $decoded = json_decode((string) $disk->get('ebooks/_metadata.json'), true);

        return is_array($decoded) ? $decoded : [];
    }

    private function normalizeYear(mixed $value): int
    {
        $year = is_numeric($value) ? (int) $value : 0;
        $maxYear = (int) date('Y') + 1;

        return ($year >= 1800 && $year <= $maxYear) ? $year : (int) date('Y');
    }

    private function generateNextCode(): string
    {
        $nextNumber = ((int) Ebook::max('id')) + 1;
        $code = sprintf('EB-%03d', $nextNumber);

        while (Ebook::where('kode_ebook', $code)->exists()) {
            $nextNumber++;
            $code = sprintf('EB-%03d', $nextNumber);
        }

        return $code;
    }

    private function resolveCategoryFromPath(string $relativePath, string $defaultCategory): string
    {
        $trimmed = Str::after($relativePath, 'ebooks/');
        if (! str_contains($trimmed, '/')) {
            return $defaultCategory;
        }

        $folder = Str::before($trimmed, '/');
        $clean = trim(str_replace(['-', '_'], ' ', $folder));

        return $clean !== '' ? Str::title($clean) : $defaultCategory;
    }

    private function titleFromFilename(string $filename): string
    {
        $clean = preg_replace('/[-_]+/', ' ', $filename) ?? $filename;
        $clean = preg_replace('/\s+/', ' ', trim($clean)) ?? trim($filename);

        return $clean !== '' ? Str::title($clean) : 'E-book Perpustakaan';
    }

    private function estimatePdfPages(string $absolutePath): ?int
    {
        if (! is_file($absolutePath) || filesize($absolutePath) > 25 * 1024 * 1024) {
            return null;
        }

        $content = @file_get_contents($absolutePath);
        if ($content === false) {
            return null;
        }

        $count = preg_match_all('/\/Type\s*\/Page\b(?!s)/', $content);

        return $count > 0 ? $count : null;
    }
}
