<?php

namespace App\Console\Commands;

use App\Services\EbookImportService;
use Illuminate\Console\Command;

class SyncEbooksFolder extends Command
{
    protected $signature = 'ebooks:sync-folder
        {--kategori=Koleksi Digital : Kategori default untuk PDF tanpa subfolder}
        {--penulis=Koleksi Perpustakaan : Nama penulis default}';

    protected $description = 'Pindai folder storage/app/public/ebooks dan daftarkan seluruh file PDF baru ke tabel ebooks';

    public function handle(EbookImportService $importer): int
    {
        $result = $importer->syncStorageFolder(
            (string) $this->option('kategori'),
            (string) $this->option('penulis')
        );
        $coversUpdated = $importer->syncMissingCovers();

        $this->info("Sinkronisasi selesai: {$result['imported']} PDF baru ditambahkan, {$result['skipped']} file sudah terdaftar sebelumnya, {$coversUpdated} sampul ditautkan.");

        return self::SUCCESS;
    }
}
