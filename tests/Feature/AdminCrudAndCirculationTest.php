<?php

namespace Tests\Feature;

use App\Models\AssistantSearchLog;
use App\Models\Book;
use App\Models\Donation;
use App\Models\Ebook;
use App\Models\Fine;
use App\Models\LibraryProfile;
use App\Models\Loan;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudAndCirculationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $petugas;

    protected function setUp(): void
    {
        putenv('DB_CONNECTION=sqlite');
        putenv('DB_DATABASE=:memory:');
        $_ENV['DB_CONNECTION'] = 'sqlite';
        $_ENV['DB_DATABASE'] = ':memory:';
        $_SERVER['DB_CONNECTION'] = 'sqlite';
        $_SERVER['DB_DATABASE'] = ':memory:';

        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Perpus',
            'username' => 'admin.crud',
            'email' => 'admin.crud@perpus.local',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->petugas = User::create([
            'name' => 'Petugas Perpus',
            'username' => 'petugas.crud',
            'email' => 'petugas.crud@perpus.local',
            'password' => Hash::make('password123'),
            'role' => 'petugas',
            'is_active' => true,
        ]);
    }

    public function test_book_crud_operations(): void
    {
        $this->actingAs($this->petugas);

        $this->post('/admin/buku', [
            'kode_buku' => 'BK-001',
            'isbn' => '9786020001111',
            'judul' => 'Ensiklopedia Anak Desa',
            'penulis' => 'Rina Kusuma',
            'penerbit' => 'Pustaka Desa',
            'tahun_terbit' => 2024,
            'kategori' => 'Non-Fiksi',
            'rak' => 'Rak A1',
            'stok' => 3,
            'ringkasan' => 'Ringkasan buku anak.',
        ])->assertRedirect(route('admin.books'));

        $book = Book::where('kode_buku', 'BK-001')->firstOrFail();
        $this->assertSame(3, $book->stok);

        $this->put("/admin/buku/{$book->id}", [
            'kode_buku' => 'BK-001',
            'isbn' => '9786020001111',
            'judul' => 'Ensiklopedia Anak Desa Edisi 2',
            'penulis' => 'Rina Kusuma',
            'kategori' => 'Edukasi',
            'stok' => 5,
        ])->assertRedirect(route('admin.books'));

        $this->assertSame('Ensiklopedia Anak Desa Edisi 2', $book->fresh()->judul);
        $this->assertSame(5, $book->fresh()->stok);

        $this->delete("/admin/buku/{$book->id}")->assertRedirect(route('admin.books'));
        $this->assertDatabaseMissing('buku', ['id' => $book->id]);
    }

    public function test_ebook_pdf_upload_and_public_streaming(): void
    {
        Storage::fake('public');
        $this->actingAs($this->petugas);

        $pdf = UploadedFile::fake()->create('cerita-desa.pdf', 120, 'application/pdf');

        $this->post('/admin/e-book', [
            'kode_ebook' => 'EB-100',
            'judul' => 'Cerita Desa PDF',
            'penulis' => 'Dewi Lestariyani',
            'kategori' => 'Cerita Anak',
            'tahun_terbit' => 2025,
            'halaman' => 20,
            'status_file' => 'tersedia_pdf',
            'file_pdf' => $pdf,
            'ringkasan' => 'Bacaan PDF.',
        ])->assertRedirect(route('admin.ebooks'));

        $ebook = Ebook::where('kode_ebook', 'EB-100')->firstOrFail();
        $this->assertSame('tersedia_pdf', $ebook->status_file);
        $this->assertNotNull($ebook->file_path);
        Storage::disk('public')->assertExists($ebook->file_path);

        // Public PDF endpoint returns 200 and application/pdf
        $this->get(route('public.ebooks.pdf', $ebook))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // Delete removes stored file
        $path = $ebook->file_path;
        $this->delete("/admin/e-book/{$ebook->id}")->assertRedirect(route('admin.ebooks'));
        Storage::disk('public')->assertMissing($path);
        $this->assertDatabaseMissing('ebook', ['id' => $ebook->id]);
    }

    public function test_loan_and_return_circulation_updates_stock_and_creates_fine_when_overdue(): void
    {
        $this->actingAs($this->petugas);

        $visitor = Visitor::create([
            'kode' => 'PGJ-901',
            'nama' => 'Siti Aminah',
            'jenis_kelamin' => 'Perempuan',
            'alamat' => 'Kampung Taman Barang',
            'telepon' => '08123456789',
            'tanggal_daftar' => '2026-11-01',
        ]);

        $book = Book::create([
            'kode_buku' => 'BK-CIR-01',
            'isbn' => '9786029990001',
            'judul' => 'Buku Sirkulasi',
            'penulis' => 'Penulis Uji',
            'kategori' => 'Fiksi',
            'stok' => 1,
        ]);

        // Pinjam 1 eksemplar -> stok turun jadi 0
        $this->post('/admin/peminjaman', [
            'visitor_id' => $visitor->id,
            'book_id' => $book->id,
            'tanggal_pinjam' => '2026-11-10',
            'tanggal_kembali_rencana' => '2026-11-17',
            'keterangan' => 'Pinjam mingguan',
        ])->assertRedirect(route('admin.loans'));

        $this->assertSame(0, $book->fresh()->stok);
        $loan = Loan::firstOrFail();
        $this->assertSame('dipinjam', $loan->status);

        // Pinjam lagi saat stok 0 harus ditolak
        $this->from('/admin/peminjaman')
            ->post('/admin/peminjaman', [
                'visitor_id' => $visitor->id,
                'book_id' => $book->id,
                'tanggal_pinjam' => '2026-11-11',
                'tanggal_kembali_rencana' => '2026-11-18',
            ])
            ->assertRedirect('/admin/peminjaman')
            ->assertSessionHasErrors('book_id');

        // Pengembalian terlambat 3 hari (17 -> 20 Nov) -> stok kembali 1 & denda Rp 3.000
        $this->post('/admin/pengembalian', [
            'loan_id' => $loan->id,
            'tanggal_dikembalikan' => '2026-11-20',
            'keterangan' => 'Kondisi baik',
        ])->assertRedirect(route('admin.returns'));

        $this->assertSame(1, $book->fresh()->stok);
        $this->assertSame('dikembalikan', $loan->fresh()->status);

        $fine = Fine::where('loan_id', $loan->id)->firstOrFail();
        $this->assertSame(3, $fine->hari_terlambat);
        $this->assertSame(3000, $fine->nominal);
        $this->assertSame('belum_dibayar', $fine->status_pembayaran);

        // Tandai denda lunas
        $this->patch("/admin/denda/{$fine->id}/lunas")
            ->assertRedirect(route('admin.fines'));

        $this->assertSame('lunas', $fine->fresh()->status_pembayaran);
        $this->assertNotNull($fine->fresh()->tanggal_lunas);
    }

    public function test_loan_can_be_recorded_by_typing_visitor_name(): void
    {
        $this->actingAs($this->petugas);

        $book = Book::create([
            'kode_buku' => 'BK-NAME-01',
            'isbn' => '9786029990099',
            'judul' => 'Buku Input Nama',
            'penulis' => 'Penulis Uji',
            'kategori' => 'Umum',
            'stok' => 3,
        ]);

        $this->post('/admin/peminjaman', [
            'visitor_name' => 'Rafi Pratama',
            'book_id' => $book->id,
            'tanggal_pinjam' => '2026-12-04',
            'tanggal_kembali_rencana' => '2026-12-11',
        ])->assertRedirect(route('admin.loans'));

        $this->assertDatabaseHas('pengunjung', ['nama' => 'Rafi Pratama']);
        $visitor = Visitor::where('nama', 'Rafi Pratama')->firstOrFail();

        $this->assertDatabaseHas('peminjaman', [
            'visitor_id' => $visitor->id,
            'book_id' => $book->id,
            'status' => 'dipinjam',
        ]);
        $this->assertSame(2, $book->fresh()->stok);

        // Pinjam lagi dengan nama sama (case-insensitive) tidak menggandakan pengunjung
        $this->post('/admin/peminjaman', [
            'visitor_name' => 'rafi pratama',
            'book_id' => $book->id,
            'tanggal_pinjam' => '2026-12-04',
            'tanggal_kembali_rencana' => '2026-12-11',
        ])->assertRedirect(route('admin.loans'));

        $this->assertSame(1, Visitor::where('nama', 'Rafi Pratama')->count());
        $this->assertSame(1, $book->fresh()->stok);
    }

    public function test_visitor_donation_llm_history_profile_and_user_crud_and_reports(): void
    {
        $this->actingAs($this->admin);

        // Visitor CRUD
        $this->post('/admin/pengunjung', [
            'nama' => 'Budi Santoso',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'RT 02 Taman Barang',
            'telepon' => '0811111111',
            'tanggal_daftar' => '2026-11-20',
        ])->assertRedirect(route('admin.visitors'));
        $visitor = Visitor::where('nama', 'Budi Santoso')->firstOrFail();

        // Donation CRUD
        $this->post('/admin/donasi', [
            'nama_donatur' => 'Karang Taruna',
            'judul_buku' => 'Paket Sains SD',
            'jumlah_buku' => 12,
            'tanggal_donasi' => '2026-11-21',
            'keterangan' => 'Hibah warga',
        ])->assertRedirect(route('admin.donations'));
        $this->assertDatabaseHas('donasi', ['nama_donatur' => 'Karang Taruna', 'jumlah_buku' => 12]);

        // LLM History update
        $log = AssistantSearchLog::create([
            'tanggal' => '2026-11-22',
            'pertanyaan' => 'Ada buku hidroponik?',
            'kata_kunci' => 'hidroponik',
            'hasil_fisik' => 'Tidak ditemukan',
            'alternatif_ebook' => 'Tidak tersedia',
        ]);

        $this->patch("/admin/history-asisten/{$log->id}", [
            'status_tindak_lanjut' => 'Sudah ditindaklanjuti',
            'catatan_petugas' => 'Masuk daftar pengadaan Desember.',
        ])->assertRedirect(route('admin.llm-history'));
        $this->assertSame('Sudah ditindaklanjuti', $log->fresh()->status_tindak_lanjut);

        // Profile update (Admin only)
        $this->put('/admin/profil-perpustakaan', [
            'nama' => 'Perpustakaan Desa Kampung Taman Barang',
            'tagline' => 'Tagline Baru',
            'alamat' => 'Desa Sindangsari',
            'telepon' => '081200001111',
            'email' => 'perpus@tamanbarang.desa.id',
            'visi' => 'Visi Baru',
            'misi' => "Misi Satu\nMisi Dua",
            'sejarah' => "Paragraf 1\n\nParagraf 2",
        ])->assertRedirect(route('admin.profile'));
        $this->assertSame('Visi Baru', LibraryProfile::firstOrFail()->visi);

        // User CRUD (Admin only)
        $this->post('/admin/pengguna', [
            'name' => 'Petugas Baru',
            'username' => 'petugas.baru',
            'role' => 'petugas',
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.users'));
        $newUser = User::where('username', 'petugas.baru')->firstOrFail();

        $this->put("/admin/pengguna/{$newUser->id}", [
            'name' => 'Petugas Baru Diedit',
            'role' => 'petugas',
            'is_active' => 0,
        ])->assertRedirect(route('admin.users'));
        $this->assertFalse($newUser->fresh()->is_active);

        $this->delete("/admin/pengguna/{$newUser->id}")->assertRedirect(route('admin.users'));
        $this->assertDatabaseMissing('pengguna', ['id' => $newUser->id]);

        // Dashboard & Reports + Export CSV + Print
        $this->get('/admin/dashboard')->assertOk();
        $this->get('/admin/laporan?start_date=2026-11-01&end_date=2026-11-30&tab=donasi')
            ->assertOk()
            ->assertSee('Karang Taruna');

        $csvResponse = $this->get('/admin/laporan/export-csv?start_date=2026-11-01&end_date=2026-11-30&tab=donasi')
            ->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('content-type'));

        $this->get('/admin/laporan/cetak?start_date=2026-11-01&end_date=2026-11-30&tab=donasi')
            ->assertOk()
            ->assertSee('Karang Taruna');

        // Clean up visitor delete
        $this->delete("/admin/pengunjung/{$visitor->id}")->assertRedirect(route('admin.visitors'));
    }
}
