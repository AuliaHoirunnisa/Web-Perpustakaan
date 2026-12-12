<?php

namespace Database\Seeders;

use App\Models\AssistantSearchLog;
use App\Models\Book;
use App\Models\Donation;
use App\Models\Ebook;
use App\Models\Fine;
use App\Models\Loan;
use App\Models\User;
use App\Models\Visitor;
use App\Support\LibrarySampleData;
use Illuminate\Database\Seeder;

class LibraryDemoDataSeeder extends Seeder
{
    /**
     * Seeder data awal untuk modul yang belum memiliki data riil (E-book, pengunjung, sirkulasi, donasi, log asisten).
     */
    public function run(): void
    {
        if (Ebook::count() === 0) {
            foreach (LibrarySampleData::ebooks() as $eb) {
                Ebook::updateOrCreate(
                    ['kode_ebook' => $eb['kode_ebook']],
                    [
                        'judul' => $eb['judul'],
                        'penulis' => $eb['penulis'],
                        'kategori' => $eb['kategori'],
                        'tahun_terbit' => $eb['tahun_terbit'],
                        'halaman' => $eb['halaman'],
                        'format' => $eb['format'],
                        'file_path' => null,
                        'sampul_aksen' => $eb['sampul_aksen'],
                        'ringkasan' => $eb['ringkasan'],
                        'status_file' => $eb['status_file'],
                        'status_publikasi' => $eb['status_publikasi'],
                        'pratinjau_bab' => $eb['pratinjau_bab'],
                    ]
                );
            }
        }

        $visitorsByCode = [];
        foreach (LibrarySampleData::visitors() as $v) {
            $visitorsByCode[$v['kode']] = Visitor::updateOrCreate(
                ['kode' => $v['kode']],
                [
                    'nama' => $v['nama'],
                    'jenis_kelamin' => $v['jenis_kelamin'],
                    'alamat' => $v['alamat'],
                    'telepon' => $v['telepon'],
                    'tanggal_daftar' => $v['tanggal_daftar'],
                ]
            );
        }

        $petugas = User::where('username', 'petugas1')->first() ?? User::first();
        $sampleBooks = Book::orderBy('id')->take(5)->get();

        if ($petugas && $sampleBooks->isNotEmpty() && count($visitorsByCode) >= 3) {
            $loan1 = Loan::updateOrCreate(
                ['id_peminjaman' => 'PJM-2026-001'],
                [
                    'visitor_id' => $visitorsByCode['PGJ-001']->id,
                    'book_id' => $sampleBooks[0]->id,
                    'petugas_id' => $petugas->id,
                    'tanggal_pinjam' => '2026-11-18',
                    'tanggal_kembali_rencana' => '2026-11-25',
                    'tanggal_dikembalikan' => null,
                    'status' => 'terlambat',
                    'keterangan' => 'Contoh transaksi melewati jatuh tempo',
                ]
            );

            Loan::updateOrCreate(
                ['id_peminjaman' => 'PJM-2026-002'],
                [
                    'visitor_id' => $visitorsByCode['PGJ-002']->id,
                    'book_id' => ($sampleBooks[1] ?? $sampleBooks[0])->id,
                    'petugas_id' => $petugas->id,
                    'tanggal_pinjam' => '2026-11-24',
                    'tanggal_kembali_rencana' => '2026-12-01',
                    'tanggal_dikembalikan' => null,
                    'status' => 'dipinjam',
                    'keterangan' => 'Contoh peminjaman aktif',
                ]
            );

            $loanReturned = Loan::updateOrCreate(
                ['id_peminjaman' => 'PJM-2026-000B'],
                [
                    'visitor_id' => ($visitorsByCode['PGJ-005'] ?? $visitorsByCode['PGJ-003'])->id,
                    'book_id' => ($sampleBooks[2] ?? $sampleBooks[0])->id,
                    'petugas_id' => $petugas->id,
                    'tanggal_pinjam' => '2026-11-05',
                    'tanggal_kembali_rencana' => '2026-11-12',
                    'tanggal_dikembalikan' => '2026-11-14',
                    'status' => 'dikembalikan',
                    'keterangan' => 'Contoh pengembalian terlambat 2 hari',
                ]
            );

            Fine::updateOrCreate(
                ['id_denda' => 'DND-001'],
                [
                    'loan_id' => $loanReturned->id,
                    'hari_terlambat' => 2,
                    'nominal' => 2000,
                    'status_pembayaran' => 'lunas',
                    'tanggal_catat' => '2026-11-14',
                    'tanggal_lunas' => '2026-11-14',
                ]
            );

            Fine::updateOrCreate(
                ['id_denda' => 'DND-002'],
                [
                    'loan_id' => $loan1->id,
                    'hari_terlambat' => 3,
                    'nominal' => 3000,
                    'status_pembayaran' => 'belum_dibayar',
                    'tanggal_catat' => '2026-11-28',
                    'tanggal_lunas' => null,
                ]
            );
        }

        foreach (LibrarySampleData::donations() as $d) {
            Donation::firstOrCreate(
                [
                    'nama_donatur' => $d['nama_donatur'],
                    'judul_buku' => $d['judul_buku'],
                    'tanggal_donasi' => $d['tanggal_donasi'],
                ],
                [
                    'jumlah_buku' => $d['jumlah_buku'],
                    'keterangan' => $d['keterangan'],
                ]
            );
        }

        foreach (LibrarySampleData::llmSearchHistory() as $log) {
            AssistantSearchLog::firstOrCreate(
                [
                    'tanggal' => $log['tanggal'],
                    'pertanyaan' => $log['pertanyaan'],
                ],
                [
                    'kata_kunci' => $log['kata_kunci'],
                    'hasil_fisik' => $log['hasil_fisik'],
                    'alternatif_ebook' => $log['alternatif_ebook'],
                    'status_tindak_lanjut' => $log['status'],
                    'catatan_petugas' => $log['catatan_petugas'] ?: null,
                ]
            );
        }
    }
}
