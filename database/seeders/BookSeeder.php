<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;
use RuntimeException;

class BookSeeder extends Seeder
{
    /**
     * Import koleksi buku fisik bersih dari database/seeders/data/books_clean.csv.
     */
    public function run(): void
    {
        $csvPath = database_path('seeders/data/books_clean.csv');

        if (! is_file($csvPath)) {
            throw new RuntimeException("File CSV buku tidak ditemukan di: {$csvPath}");
        }

        $handle = fopen($csvPath, 'r');
        if ($handle === false) {
            throw new RuntimeException("Gagal membuka file CSV: {$csvPath}");
        }

        try {
            $header = fgetcsv($handle);
            if ($header === false) {
                return;
            }

            // Hilangkan BOM UTF-8 jika ada pada header pertama
            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);

            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) < count($header)) {
                    continue;
                }

                $data = array_combine($header, $row);
                $kodeBuku = trim((string) ($data['kode_buku'] ?? ''));

                if ($kodeBuku === '') {
                    continue;
                }

                $tahun = trim((string) ($data['tahun_terbit'] ?? ''));

                Book::updateOrCreate(
                    ['kode_buku' => $kodeBuku],
                    [
                        'isbn' => trim((string) ($data['isbn'] ?? '')) ?: null,
                        'judul' => trim((string) ($data['judul'] ?? '')),
                        'penulis' => trim((string) ($data['penulis'] ?? 'Anonim / Tanpa Pengarang')),
                        'penerbit' => trim((string) ($data['penerbit'] ?? '')) ?: null,
                        'tahun_terbit' => ctype_digit($tahun) ? (int) $tahun : null,
                        'kategori' => trim((string) ($data['kategori'] ?? 'Non-Fiksi')),
                        'rak' => trim((string) ($data['no_panggil'] ?? '')) ?: null,
                        'stok' => max(0, (int) ($data['stok'] ?? 1)),
                        'ringkasan' => null,
                    ]
                );
            }
        } finally {
            fclose($handle);
        }
    }
}
