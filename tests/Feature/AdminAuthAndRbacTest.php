<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthAndRbacTest extends TestCase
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

    private function createUser(string $username, string $role, bool $isActive = true): User
    {
        return User::create([
            'name' => ucfirst($username),
            'username' => $username,
            'email' => "{$username}@perpus.local",
            'password' => Hash::make('password123'),
            'role' => $role,
            'is_active' => $isActive,
        ]);
    }

    public function test_guest_is_redirected_to_admin_login_on_protected_routes(): void
    {
        $protectedRoutes = [
            '/admin/dashboard',
            '/admin/buku',
            '/admin/pengunjung',
            '/admin/peminjaman',
            '/admin/pengembalian',
            '/admin/denda',
            '/admin/donasi',
            '/admin/e-book',
            '/admin/history-asisten',
            '/admin/laporan',
            '/admin/profil-perpustakaan',
            '/admin/pengguna',
        ];

        foreach ($protectedRoutes as $uri) {
            $this->get($uri)->assertRedirect(route('admin.login'));
        }
    }

    public function test_active_user_can_login_with_username_and_logout(): void
    {
        $admin = $this->createUser('admin.utama', 'admin', true);

        $this->post('/admin/login', [
            'username' => 'admin.utama',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        // Guest middleware redirects authenticated user away from /admin/login
        $this->get('/admin/login')->assertRedirect(route('admin.dashboard'));

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();

        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
    }

    public function test_invalid_credentials_or_inactive_user_cannot_login(): void
    {
        $this->createUser('petugas.aktif', 'petugas', true);
        $this->createUser('petugas.nonaktif', 'petugas', false);

        $this->from('/admin/login')
            ->post('/admin/login', [
                'username' => 'petugas.aktif',
                'password' => 'salah',
            ])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('username');

        $this->assertGuest();

        $this->from('/admin/login')
            ->post('/admin/login', [
                'username' => 'petugas.nonaktif',
                'password' => 'password123',
            ])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_petugas_can_access_operational_routes_but_not_admin_only_routes(): void
    {
        $petugas = $this->createUser('petugas.harian', 'petugas', true);

        $this->actingAs($petugas);

        $operationalRoutes = [
            '/admin/dashboard',
            '/admin/buku',
            '/admin/pengunjung',
            '/admin/peminjaman',
            '/admin/pengembalian',
            '/admin/denda',
            '/admin/donasi',
            '/admin/e-book',
            '/admin/history-asisten',
            '/admin/laporan',
        ];

        foreach ($operationalRoutes as $uri) {
            $this->get($uri)->assertOk();
        }

        // Petugas tidak melihat menu khusus Admin di sidebar
        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertDontSee(route('admin.profile'))
            ->assertDontSee(route('admin.users'));

        // Petugas diblokir (403) pada rute khusus Admin
        $this->get('/admin/profil-perpustakaan')->assertForbidden();
        $this->get('/admin/pengguna')->assertForbidden();
    }

    public function test_admin_can_access_admin_only_routes_and_sees_sidebar_links(): void
    {
        $admin = $this->createUser('admin.perpus', 'admin', true);

        $this->actingAs($admin);

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee(route('admin.profile'))
            ->assertSee(route('admin.users'));

        $this->get('/admin/profil-perpustakaan')->assertOk();
        $this->get('/admin/pengguna')->assertOk();
    }
}
