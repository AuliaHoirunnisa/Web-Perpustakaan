<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Fine;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReturnController extends Controller
{
    public const FINE_PER_DAY = 1000;

    public function index(): View
    {
        $today = Carbon::today();

        $activeLoans = Loan::with(['visitor', 'book'])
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
                    'judul_buku' => $loan->book?->judul ?? '-',
                    'tanggal_pinjam' => $loan->tanggal_pinjam?->toDateString(),
                    'tanggal_kembali' => $loan->tanggal_kembali_rencana?->toDateString(),
                    'hari_terlambat' => $overdueDays,
                    'estimasi_denda' => $overdueDays * self::FINE_PER_DAY,
                ];
            });

        $returns = Loan::with(['visitor', 'book', 'fine'])
            ->where('status', 'dikembalikan')
            ->orderByDesc('tanggal_dikembalikan')
            ->orderByDesc('id')
            ->get()
            ->map(function (Loan $loan) {
                $overdueDays = $loan->fine?->hari_terlambat ?? 0;

                return [
                    'id_peminjaman' => $loan->id_peminjaman,
                    'pengunjung' => $loan->visitor?->nama ?? '-',
                    'judul_buku' => $loan->book?->judul ?? '-',
                    'tanggal_dikembalikan' => $loan->tanggal_dikembalikan?->toDateString(),
                    'hari_terlambat' => $overdueDays,
                    'status_keterlambatan' => $overdueDays > 0 ? "Terlambat {$overdueDays} hari" : 'Tepat waktu',
                    'nominal_denda' => $loan->fine?->nominal ?? 0,
                ];
            });

        return view('admin.returns', [
            'activeLoans' => $activeLoans,
            'returns' => $returns,
            'finePerDay' => self::FINE_PER_DAY,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'loan_id' => ['required', 'integer', 'exists:peminjaman,id'],
            'tanggal_dikembalikan' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'loan_id.required' => 'Transaksi peminjaman wajib dipilih.',
            'tanggal_dikembalikan.required' => 'Tanggal pengembalian wajib diisi.',
        ]);

        $message = DB::transaction(function () use ($validated) {
            $loan = Loan::lockForUpdate()->findOrFail($validated['loan_id']);

            if ($loan->status === 'dikembalikan') {
                throw ValidationException::withMessages([
                    'loan_id' => 'Transaksi peminjaman ini sudah dikembalikan sebelumnya.',
                ]);
            }

            $returnDate = Carbon::parse($validated['tanggal_dikembalikan'])->startOfDay();

            if ($returnDate->lt($loan->tanggal_pinjam->copy()->startOfDay())) {
                throw ValidationException::withMessages([
                    'tanggal_dikembalikan' => 'Tanggal pengembalian tidak boleh lebih awal dari tanggal pinjam.',
                ]);
            }

            $book = Book::whereKey($loan->book_id)->lockForUpdate()->firstOrFail();
            $book->increment('stok');

            $dueDate = $loan->tanggal_kembali_rencana->copy()->startOfDay();
            $overdueDays = $returnDate->gt($dueDate) ? $dueDate->diffInDays($returnDate) : 0;

            $loan->update([
                'tanggal_dikembalikan' => $returnDate->toDateString(),
                'status' => 'dikembalikan',
                'keterangan' => $validated['keterangan'] ?? $loan->keterangan,
            ]);

            if ($overdueDays > 0) {
                $nextFineNumber = ((int) Fine::max('id')) + 1;
                $fineCode = sprintf('DND-%03d', $nextFineNumber);
                while (Fine::where('id_denda', $fineCode)->exists()) {
                    $nextFineNumber++;
                    $fineCode = sprintf('DND-%03d', $nextFineNumber);
                }

                $nominal = $overdueDays * self::FINE_PER_DAY;

                Fine::create([
                    'id_denda' => $fineCode,
                    'loan_id' => $loan->id,
                    'hari_terlambat' => $overdueDays,
                    'nominal' => $nominal,
                    'status_pembayaran' => 'belum_dibayar',
                    'tanggal_catat' => $returnDate->toDateString(),
                    'tanggal_lunas' => null,
                ]);

                return "Pengembalian dicatat (terlambat {$overdueDays} hari). Denda sebesar Rp " . number_format($nominal, 0, ',', '.') . ' otomatis dibuat.';
            }

            return 'Pengembalian buku tepat waktu berhasil dicatat dan stok buku bertambah.';
        });

        return redirect()
            ->route('admin.returns')
            ->with('success', $message);
    }
}
