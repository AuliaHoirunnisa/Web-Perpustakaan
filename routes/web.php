<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\DonationController;
use App\Http\Controllers\Admin\EbookController;
use App\Http\Controllers\Admin\FineController;
use App\Http\Controllers\Admin\LlmHistoryController;
use App\Http\Controllers\Admin\LoanController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReturnController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VisitorController;
use App\Http\Controllers\AdminLibraryController;
use App\Http\Controllers\PublicLibraryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Pengunjung (Publik — Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicLibraryController::class, 'home'])->name('public.home');
Route::get('/profil', [PublicLibraryController::class, 'profile'])->name('public.profile');
Route::get('/e-book', [PublicLibraryController::class, 'ebooks'])->name('public.ebooks');
Route::get('/e-book/{ebook}/pdf', [PublicLibraryController::class, 'streamEbookPdf'])->name('public.ebooks.pdf');
Route::get('/e-book/{ebook}/cover', [PublicLibraryController::class, 'streamEbookCover'])->name('public.ebooks.cover');
Route::get('/asisten', [PublicLibraryController::class, 'assistant'])->name('public.assistant');
Route::post('/asisten/tanya', [PublicLibraryController::class, 'askAssistant'])->name('public.assistant.ask');

/*
|--------------------------------------------------------------------------
| Rute Admin & Petugas (Akses Terpisah, Autentikasi & Hak Akses Peran)
|--------------------------------------------------------------------------
*/
Route::get('/petugas', fn () => auth()->check() ? redirect()->route('admin.dashboard') : redirect()->route('admin.login'))
    ->name('petugas.portal');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => auth()->check() ? redirect()->route('admin.dashboard') : redirect()->route('admin.login'));

    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/dashboard', [AdminLibraryController::class, 'dashboard'])->name('dashboard');

        // Katalog Buku Fisik
        Route::get('/buku', [BookController::class, 'index'])->name('books');
        Route::post('/buku', [BookController::class, 'store'])->name('books.store');
        Route::put('/buku/{book}', [BookController::class, 'update'])->name('books.update');
        Route::delete('/buku/{book}', [BookController::class, 'destroy'])->name('books.destroy');

        // Pengunjung
        Route::get('/pengunjung', [VisitorController::class, 'index'])->name('visitors');
        Route::post('/pengunjung', [VisitorController::class, 'store'])->name('visitors.store');
        Route::put('/pengunjung/{visitor}', [VisitorController::class, 'update'])->name('visitors.update');
        Route::delete('/pengunjung/{visitor}', [VisitorController::class, 'destroy'])->name('visitors.destroy');

        // Peminjaman & Pengembalian
        Route::get('/peminjaman', [LoanController::class, 'index'])->name('loans');
        Route::post('/peminjaman', [LoanController::class, 'store'])->name('loans.store');

        Route::get('/pengembalian', [ReturnController::class, 'index'])->name('returns');
        Route::post('/pengembalian', [ReturnController::class, 'store'])->name('returns.store');

        // Denda Keterlambatan
        Route::get('/denda', [FineController::class, 'index'])->name('fines');
        Route::patch('/denda/{fine}/lunas', [FineController::class, 'markPaid'])->name('fines.mark-paid');

        // Donasi Buku
        Route::get('/donasi', [DonationController::class, 'index'])->name('donations');
        Route::post('/donasi', [DonationController::class, 'store'])->name('donations.store');
        Route::put('/donasi/{donation}', [DonationController::class, 'update'])->name('donations.update');
        Route::delete('/donasi/{donation}', [DonationController::class, 'destroy'])->name('donations.destroy');

        // E-book
        Route::get('/e-book', [EbookController::class, 'index'])->name('ebooks');
        Route::post('/e-book', [EbookController::class, 'store'])->name('ebooks.store');
        Route::post('/e-book/sync-folder', [EbookController::class, 'syncFolder'])->name('ebooks.sync-folder');
        Route::post('/e-book/bulk-upload', [EbookController::class, 'bulkUpload'])->name('ebooks.bulk-upload');
        Route::put('/e-book/{ebook}', [EbookController::class, 'update'])->name('ebooks.update');
        Route::delete('/e-book/{ebook}', [EbookController::class, 'destroy'])->name('ebooks.destroy');

        // History Asisten LLM
        Route::get('/history-asisten', [LlmHistoryController::class, 'index'])->name('llm-history');
        Route::patch('/history-asisten/{assistantSearchLog}', [LlmHistoryController::class, 'update'])->name('llm-history.update');

        // Laporan & Ekspor
        Route::get('/laporan', [AdminLibraryController::class, 'reports'])->name('reports');
        Route::get('/laporan/export-csv', [AdminLibraryController::class, 'exportReportCsv'])->name('reports.export-csv');
        Route::get('/laporan/cetak', [AdminLibraryController::class, 'printReport'])->name('reports.print');

        // Khusus Admin Perpustakaan
        Route::middleware('role:admin')->group(function () {
            Route::get('/profil-perpustakaan', [ProfileController::class, 'edit'])->name('profile');
            Route::put('/profil-perpustakaan', [ProfileController::class, 'update'])->name('profile.update');

            Route::get('/pengguna', [UserController::class, 'index'])->name('users');
            Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
            Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
            Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        });
    });
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
