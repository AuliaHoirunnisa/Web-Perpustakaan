<?php

namespace Database\Seeders;

use App\Models\Ebook;
use Illuminate\Database\Seeder;
use RuntimeException;

class EbookSeeder extends Seeder
{
    /**
     * Import koleksi E-book beserta tautan sampul dari database/seeders/data/ebooks_catalog.json.
     */
    public function run(): void
    {
        $jsonPath = database_path('seeders/data/ebooks_catalog.json');

        if (! is_file($jsonPath)) {
            throw new RuntimeException("File katalog E-book tidak ditemukan di: {$jsonPath}");
        }

        $items = json_decode((string) file_get_contents($jsonPath), true);

        if (! is_array($items)) {
            throw new RuntimeException("Format JSON katalog E-book tidak valid: {$jsonPath}");
        }

        foreach ($items as $item) {
            $kodeEbook = trim((string) ($item['kode_ebook'] ?? ''));

            if ($kodeEbook === '') {
                continue;
            }

            Ebook::updateOrCreate(
                ['kode_ebook' => $kodeEbook],
                [
                    'judul' => (string) ($item['judul'] ?? $kodeEbook),
                    'penulis' => (string) ($item['penulis'] ?? 'Tim Literasi'),
                    'kategori' => (string) ($item['kategori'] ?? 'Koleksi Digital'),
                    'tahun_terbit' => $item['tahun_terbit'] ?? null,
                    'halaman' => $item['halaman'] ?? null,
                    'format' => $item['format'] ?? 'PDF',
                    'file_path' => $item['file_path'] ?? null,
                    'cover_path' => $item['cover_path'] ?? null,
                    'sampul_aksen' => (string) ($item['sampul_aksen'] ?? '#48829E'),
                    'ringkasan' => $item['ringkasan'] ?? null,
                    'status_file' => (string) ($item['status_file'] ?? 'belum_tersedia'),
                    'status_publikasi' => (string) ($item['status_publikasi'] ?? 'Menunggu unggah file'),
                    'pratinjau_bab' => $item['pratinjau_bab'] ?? [],
                ]
            );
        }
    }
}
