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
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSchemaAndSeederTest extends TestCase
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

    public function test_database_migrations_seeders_and_relationships_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(2, User::count());
        $this->assertTrue(User::where('username', 'admin')->firstOrFail()->isAdmin());
        $this->assertFalse(User::where('username', 'petugas1')->firstOrFail()->isAdmin());

        $profile = LibraryProfile::first();
        $this->assertNotNull($profile);
        $this->assertSame('Perpustakaan Desa Kampung Taman Barang', $profile->nama);
        $this->assertIsArray($profile->jam_operasional);

        $this->assertSame(438, Book::count());
        $this->assertSame(811, (int) Book::sum('stok'));
        $sampleBook = Book::where('kode_buku', '20250001')->firstOrFail();
        $this->assertSame('tersedia', $sampleBook->status);

        $this->assertSame(309, Ebook::count());
        $this->assertSame(5, Visitor::count());
        $this->assertSame(3, Loan::count());
        $this->assertSame(2, Fine::count());
        $this->assertSame(2, Donation::count());
        $this->assertSame(3, AssistantSearchLog::count());

        $loan = Loan::with(['visitor', 'book', 'petugas', 'fine'])
            ->where('id_peminjaman', 'PJM-2026-001')
            ->firstOrFail();

        $this->assertNotNull($loan->visitor);
        $this->assertNotNull($loan->book);
        $this->assertNotNull($loan->petugas);
        $this->assertNotNull($loan->fine);
        $this->assertSame(3000, $loan->fine->nominal);

        // Pastikan seeder idempoten ketika dijalankan ulang
        $this->seed(DatabaseSeeder::class);
        $this->assertSame(438, Book::count());
        $this->assertSame(309, Ebook::count());
        $this->assertSame(2, User::count());
        $this->assertSame(3, Loan::count());
    }
}
