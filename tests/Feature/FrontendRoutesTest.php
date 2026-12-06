<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FrontendRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        putenv('DB_CONNECTION=sqlite');
        putenv('DB_DATABASE=:memory:');
        $_ENV['DB_CONNECTION'] = 'sqlite';
        $_ENV['DB_DATABASE'] = ':memory:';
        $_SERVER['DB_CONNECTION'] = 'sqlite';
        $_SERVER['DB_DATABASE'] = ':memory:';

        parent::setUp();
    }

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Perpustakaan Desa')
            ->assertSee('Asisten Perpustakaan')
            ->assertDontSee('Masuk Petugas')
            ->assertDontSee('Halaman Pengelola & Petugas');

        $this->get('/petugas')->assertRedirect(route('admin.login'));
        $this->get('/admin')->assertRedirect(route('admin.login'));

        $this->get('/profil')
            ->assertOk()
            ->assertSee('Profil Lembaga')
            ->assertSee('Sejarah Singkat')
            ->assertSee('Visi')
            ->assertSee('Misi');

        $this->get('/e-book')
            ->assertOk()
            ->assertSee('Koleksi E-book Perpustakaan')
            ->assertSee('Atlas Mini Tata Surya dan Planet');

        $this->get('/asisten')
            ->assertOk()
            ->assertSee('Asisten Perpustakaan')
            ->assertSee('Riwayat Percakapan')
            ->assertSee('Percakapan Baru');
    }

    public function test_admin_login_and_authenticated_admin_pages_render_successfully(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Masuk Admin');

        $admin = User::create([
            'name' => 'Admin Penguji',
            'username' => 'admin.test',
            'email' => 'admin.test@perpus.local',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $routes = [
            '/admin/dashboard' => 'Statistik Peminjaman 6 Bulan Terakhir',
            '/admin/buku' => 'Data Buku',
            '/admin/pengunjung' => 'Data Pengunjung',
            '/admin/peminjaman' => 'Peminjaman Buku',
            '/admin/pengembalian' => 'Pengembalian Buku',
            '/admin/denda' => 'Denda Keterlambatan',
            '/admin/donasi' => 'Donasi Buku',
            '/admin/e-book' => 'Pengelolaan E-book',
            '/admin/history-asisten' => 'History Pencarian Asisten LLM',
            '/admin/laporan' => 'Laporan Aktivitas Perpustakaan',
            '/admin/profil-perpustakaan' => 'Pengelolaan Profil Perpustakaan',
            '/admin/pengguna' => 'Akun Pengguna',
        ];

        $this->actingAs($admin);

        foreach ($routes as $uri => $expectedText) {
            $this->get($uri)
                ->assertOk()
                ->assertSee($expectedText, false);
        }
    }

    public function test_missing_page_returns_custom_404(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertStatus(404)
            ->assertSee('Kode Halaman 404');
    }
}
