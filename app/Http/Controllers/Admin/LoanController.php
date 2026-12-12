<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Visitor;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();

        $loans = Loan::with(['visitor', 'book'])
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->orderByDesc('id')
            ->get()
            ->map(function (Loan $loan) use ($today) {
                $overdueDays = $loan->tanggal_kembali_rencana && $today->gt($loan->tanggal_kembali_rencana)
                    ? $loan->tanggal_kembali_rencana->diffInDays($today)
                    : 0;

                return [
                    'id' => $loan->id,
                    'id_peminjaman' => $loan->id_peminjaman,
                    'pengunjung' => $loan->visitor?->nama ?? '-',
                    'kode_pengunjung' => $loan->visitor?->kode ?? '-',
                    'judul_buku' => $loan->book?->judul ?? '-',
                    'kode_buku' => $loan->book?->kode_buku ?? '-',
                    'tanggal_pinjam' => $loan->tanggal_pinjam?->toDateString(),
                    'tanggal_kembali' => $loan->tanggal_kembali_rencana?->toDateString(),
                    'hari_terlambat' => $overdueDays,
                    'status' => $overdueDays > 0 ? 'Terlambat' : 'Dipinjam',
                    'keterangan' => $loan->keterangan,
                ];
            });

        $visitors = Visitor::orderBy('nama')->get(['id', 'kode', 'nama']);
        $books = Book::where('stok', '>', 0)->orderBy('judul')->get(['id', 'kode_buku', 'judul', 'stok']);

        return view('admin.loans', [
            'loans' => $loans,
            'visitors' => $visitors,
            'books' => $books,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'visitor_id' => ['nullable', 'required_without:visitor_name', 'integer', 'exists:pengunjung,id'],
            'visitor_name' => ['nullable', 'required_without:visitor_id', 'string', 'max:255'],
            'book_id' => ['required', 'integer', 'exists:buku,id'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali_rencana' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'visitor_id.required_without' => 'Nama pengunjung wajib diisi.',
            'visitor_name.required_without' => 'Nama pengunjung wajib diisi.',
            'visitor_name.max' => 'Nama pengunjung maksimal 255 karakter.',
            'book_id.required' => 'Buku wajib dipilih.',
            'tanggal_pinjam.required' => 'Tanggal pinjam wajib diisi.',
            'tanggal_kembali_rencana.required' => 'Tanggal pengembalian wajib diisi.',
            'tanggal_kembali_rencana.after_or_equal' => 'Tanggal pengembalian tidak boleh sebelum tanggal pinjam.',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $book = Book::whereKey($validated['book_id'])->lockForUpdate()->firstOrFail();

            if ($book->stok <= 0) {
                throw ValidationException::withMessages([
                    'book_id' => 'Stok buku "' . $book->judul . '" sedang kosong dan tidak dapat dipinjam.',
                ]);
            }

            $book->decrement('stok');

            $visitorId = ! empty($validated['visitor_id'])
                ? (int) $validated['visitor_id']
                : $this->resolveOrCreateVisitor((string) $validated['visitor_name'], $validated['tanggal_pinjam'])->id;

            $year = Carbon::parse($validated['tanggal_pinjam'])->format('Y');
            $nextNumber = ((int) Loan::max('id')) + 1;
            $code = sprintf('PJM-%s-%03d', $year, $nextNumber);
            while (Loan::where('id_peminjaman', $code)->exists()) {
                $nextNumber++;
                $code = sprintf('PJM-%s-%03d', $year, $nextNumber);
            }

            Loan::create([
                'id_peminjaman' => $code,
                'visitor_id' => $visitorId,
                'book_id' => $book->id,
                'petugas_id' => $request->user()?->id,
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali_rencana' => $validated['tanggal_kembali_rencana'],
                'status' => 'dipinjam',
                'keterangan' => $validated['keterangan'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.loans')
            ->with('success', 'Transaksi peminjaman berhasil dicatat dan stok buku telah diperbarui.');
    }

    private function resolveOrCreateVisitor(string $rawName, string $tanggalPinjam): Visitor
    {
        $cleanName = trim(preg_replace('/\s+/', ' ', $rawName) ?? $rawName);

        if ($cleanName === '') {
            throw ValidationException::withMessages([
                'visitor_name' => 'Nama pengunjung wajib diisi.',
            ]);
        }

        $existing = Visitor::whereRaw('LOWER(nama) = ?', [mb_strtolower($cleanName)])->first();
        if ($existing) {
            return $existing;
        }

        $nextNumber = ((int) Visitor::max('id')) + 1;
        $kode = sprintf('PGJ-%03d', $nextNumber);
        while (Visitor::where('kode', $kode)->exists()) {
            $nextNumber++;
            $kode = sprintf('PGJ-%03d', $nextNumber);
        }

        return Visitor::create([
            'kode' => $kode,
            'nama' => $cleanName,
            'jenis_kelamin' => 'Belum diisi',
            'alamat' => 'Kampung Taman Barang',
            'telepon' => null,
            'tanggal_daftar' => $tanggalPinjam,
        ]);
    }
}
