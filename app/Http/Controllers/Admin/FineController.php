<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fine;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FineController extends Controller
{
    public function index(): View
    {
        $fines = Fine::with(['loan.visitor', 'loan.book'])
            ->orderByDesc('id')
            ->get()
            ->map(fn (Fine $fine) => [
                'id' => $fine->id,
                'id_denda' => $fine->id_denda,
                'id_peminjaman' => $fine->loan?->id_peminjaman ?? '-',
                'pengunjung' => $fine->loan?->visitor?->nama ?? '-',
                'judul_buku' => $fine->loan?->book?->judul ?? '-',
                'hari_terlambat' => $fine->hari_terlambat,
                'nominal' => $fine->nominal,
                'status_pembayaran' => $fine->status_pembayaran,
                'tanggal_catat' => $fine->tanggal_catat?->toDateString(),
                'tanggal_lunas' => $fine->tanggal_lunas?->toDateString(),
            ]);

        return view('admin.fines', [
            'fines' => $fines,
        ]);
    }

    public function markPaid(Fine $fine): RedirectResponse
    {
        if ($fine->status_pembayaran === 'lunas') {
            return redirect()
                ->route('admin.fines')
                ->with('success', 'Denda ini sudah berstatus lunas.');
        }

        $fine->update([
            'status_pembayaran' => 'lunas',
            'tanggal_lunas' => now()->toDateString(),
        ]);

        return redirect()
            ->route('admin.fines')
            ->with('success', "Denda {$fine->id_denda} berhasil ditandai lunas.");
    }
}
