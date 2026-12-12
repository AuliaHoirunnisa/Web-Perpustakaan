<?php

namespace Tests\Feature;

use App\Models\Ebook;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EbookBulkImportAndSyncTest extends TestCase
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

    public function test_sync_folder_command_imports_pdfs_with_subfolder_categories_and_is_idempotent(): void
    {
        Storage::fake('public');

        $samplePdf = "%PDF-1.4\n1 0 obj << /Type /Page >> endobj\n%%EOF";
        Storage::disk('public')->put('ebooks/panduan-desa-mandiri.pdf', $samplePdf);
        Storage::disk('public')->put('ebooks/cerita-anak/kancil_dan_buaya.pdf', $samplePdf);
        Storage::disk('public')->put('ebooks/catatan.txt', 'bukan file pdf');

        $this->artisan('ebooks:sync-folder')
            ->assertExitCode(0);

        $this->assertDatabaseCount('ebook', 2);

        $this->assertDatabaseHas('ebook', [
            'file_path' => 'ebooks/panduan-desa-mandiri.pdf',
            'kategori' => 'Koleksi Digital',
            'status_file' => 'tersedia_pdf',
            'status_publikasi' => 'Tersedia untuk dibaca',
            'format' => 'PDF',
        ]);

        $this->assertDatabaseHas('ebook', [
            'file_path' => 'ebooks/cerita-anak/kancil_dan_buaya.pdf',
            'kategori' => 'Cerita Anak',
            'status_file' => 'tersedia_pdf',
            'status_publikasi' => 'Tersedia untuk dibaca',
            'format' => 'PDF',
        ]);

        // Jalankan ulang harus tetap idempoten (tidak menggandakan data).
        $this->artisan('ebooks:sync-folder')
            ->assertExitCode(0);

        $this->assertDatabaseCount('ebook', 2);
    }

    public function test_sync_folder_applies_optional_metadata_manifest(): void
    {
        Storage::fake('public');

        $relativePath = 'ebooks/cerita-anak/kumpulan-dongeng.pdf';
        Storage::disk('public')->put($relativePath, "%PDF-1.4\n1 0 obj << /Type /Page >> endobj\n%%EOF");
        Storage::disk('public')->put('ebooks/_metadata.json', json_encode([
            $relativePath => [
                'judul' => 'Kumpulan Dongeng Nusantara',
                'penulis' => 'Kemendikbud RI',
                'kategori' => 'Cerita Anak',
                'tahun_terbit' => 2022,
                'ringkasan' => 'Dongeng berlisensi terbuka untuk bacaan anak desa.',
            ],
        ]));

        $this->artisan('ebooks:sync-folder')
            ->assertExitCode(0);

        $this->assertDatabaseHas('ebook', [
            'file_path' => $relativePath,
            'judul' => 'Kumpulan Dongeng Nusantara',
            'penulis' => 'Kemendikbud RI',
            'kategori' => 'Cerita Anak',
            'tahun_terbit' => 2022,
            'ringkasan' => 'Dongeng berlisensi terbuka untuk bacaan anak desa.',
            'status_file' => 'tersedia_pdf',
        ]);
    }

    public function test_admin_can_trigger_sync_folder_from_web_route(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('ebooks/sains-populer/roket-air.pdf', "%PDF-1.4\n%%EOF");
        Storage::disk('public')->put('ebooks/covers/roket-air.jpg', 'fake-jpeg-bytes');

        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->post(route('admin.ebooks.sync-folder'));

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('ebook', [
            'file_path' => 'ebooks/sains-populer/roket-air.pdf',
            'cover_path' => 'ebooks/covers/roket-air.jpg',
            'kategori' => 'Sains Populer',
            'status_file' => 'tersedia_pdf',
        ]);

        $ebook = Ebook::where('file_path', 'ebooks/sains-populer/roket-air.pdf')->firstOrFail();
        $this->get(route('public.ebooks.cover', $ebook))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg');
    }

    public function test_admin_can_upload_ebook_with_cover_image(): void
    {
        Storage::fake('public');

        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->post(route('admin.ebooks.store'), [
            'kode_ebook' => 'EB-901',
            'judul' => 'Kisah Kancil Bergambar',
            'penulis' => 'Balai Bahasa',
            'kategori' => 'Cerita Anak',
            'tahun_terbit' => 2024,
            'status_file' => 'tersedia_pdf',
            'file_pdf' => UploadedFile::fake()->create('kancil.pdf', 120, 'application/pdf'),
            'cover_image' => UploadedFile::fake()->createWithContent(
                'kancil-cover.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==')
            ),
        ]);

        $response->assertRedirect(route('admin.ebooks'));
        $response->assertSessionHasNoErrors();

        $ebook = Ebook::where('kode_ebook', 'EB-901')->firstOrFail();
        $this->assertNotNull($ebook->cover_path);
        Storage::disk('public')->assertExists($ebook->cover_path);

        $this->get(route('public.ebooks.cover', $ebook))->assertOk();
    }

    public function test_admin_can_bulk_upload_multiple_pdfs_and_stream_them(): void
    {
        Storage::fake('public');

        $admin = $this->createAdminUser();

        $files = [
            UploadedFile::fake()->create('dongeng-nusantara.pdf', 120, 'application/pdf'),
            UploadedFile::fake()->create('budidaya-lele.pdf', 200, 'application/pdf'),
        ];

        $response = $this->actingAs($admin)->post(route('admin.ebooks.bulk-upload'), [
            'files' => $files,
            'kategori' => 'Bacaan Umum',
            'penulis' => 'Tim Literasi Desa',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $ebooks = Ebook::all();
        $this->assertCount(2, $ebooks);

        foreach ($ebooks as $ebook) {
            $this->assertSame('tersedia_pdf', $ebook->status_file);
            $this->assertSame('Tersedia untuk dibaca', $ebook->status_publikasi);
            $this->assertSame('PDF', $ebook->format);
            $this->assertSame('Bacaan Umum', $ebook->kategori);
            $this->assertSame('Tim Literasi Desa', $ebook->penulis);
            Storage::disk('public')->assertExists($ebook->file_path);

            $streamResponse = $this->get(route('public.ebooks.pdf', $ebook));
            $streamResponse->assertOk();
        }
    }

    public function test_public_ebook_cover_and_pdf_fallback_to_public_assets_and_remote_release(): void
    {
        Storage::fake('public');
        Config::set('services.ebooks.remote_base_url', 'https://releases.example.test/ebooks-v1');

        Http::fake([
            'https://releases.example.test/ebooks-v1/kumpulan-buku-cerita-anak-kemendikbud.pdf' => Http::response(
                '%PDF-1.4 remote-test-bytes',
                200,
                ['Content-Type' => 'application/pdf']
            ),
        ]);

        $ebook = Ebook::create([
            'kode_ebook' => 'EB-REM-01',
            'judul' => 'Kumpulan Buku Cerita Anak Kemendikbud',
            'penulis' => 'Kemendikbud RI',
            'kategori' => 'Cerita Anak',
            'file_path' => 'ebooks/cerita-anak/kumpulan-buku-cerita-anak-kemendikbud.pdf',
            'cover_path' => 'ebooks/covers/kumpulan-buku-cerita-anak-kemendikbud.jpg',
            'status_file' => 'tersedia_pdf',
            'status_publikasi' => 'Tersedia untuk dibaca',
        ]);

        // Cover belum ada di Storage::disk('public'), harus fallback ke public/ebooks/covers/...
        $this->get(route('public.ebooks.cover', $ebook))
            ->assertOk()
            ->assertHeader('content-type', 'image/jpeg');

        // PDF belum ada di Storage::disk('public'), harus stream dari remote_base_url
        $pdfResp = $this->get(route('public.ebooks.pdf', $ebook))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertSame('%PDF-1.4 remote-test-bytes', $pdfResp->streamedContent());
    }

    private function createAdminUser(): User
    {
        return User::create([
            'name' => 'Admin Penguji',
            'username' => 'admin_test',
            'email' => 'admin_test@tamanbarang.desa.id',
            'password' => Hash::make('rahasia123'),
            'role' => 'admin',
            'is_active' => true,
        ]);
    }
}
