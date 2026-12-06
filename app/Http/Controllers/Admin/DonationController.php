<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function index(): View
    {
        $donations = Donation::orderByDesc('tanggal_donasi')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Donation $d) => [
                'id' => $d->id,
                'nama_donatur' => $d->nama_donatur,
                'judul_buku' => $d->judul_buku,
                'jumlah_buku' => $d->jumlah_buku,
                'tanggal_donasi' => $d->tanggal_donasi?->toDateString(),
                'keterangan' => $d->keterangan,
            ]);

        return view('admin.donations', [
            'donations' => $donations,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateDonation($request);

        Donation::create($validated);

        return redirect()
            ->route('admin.donations')
            ->with('success', 'Catatan donasi buku berhasil disimpan.');
    }

    public function update(Request $request, Donation $donation): RedirectResponse
    {
        $validated = $this->validateDonation($request);

        $donation->update($validated);

        return redirect()
            ->route('admin.donations')
            ->with('success', 'Catatan donasi buku berhasil diperbarui.');
    }

    public function destroy(Donation $donation): RedirectResponse
    {
        $donation->delete();

        return redirect()
            ->route('admin.donations')
            ->with('success', 'Catatan donasi buku berhasil dihapus.');
    }

    private function validateDonation(Request $request): array
    {
        return $request->validate([
            'nama_donatur' => ['required', 'string', 'max:255'],
            'judul_buku' => ['required', 'string', 'max:255'],
            'jumlah_buku' => ['required', 'integer', 'min:1'],
            'tanggal_donasi' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'nama_donatur.required' => 'Nama donatur wajib diisi.',
            'judul_buku.required' => 'Judul buku wajib diisi.',
            'jumlah_buku.required' => 'Jumlah buku wajib diisi.',
            'jumlah_buku.min' => 'Jumlah buku minimal 1 eksemplar.',
            'tanggal_donasi.required' => 'Tanggal donasi wajib diisi.',
        ]);
    }
}
