<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VisitorController extends Controller
{
    public function index(): View
    {
        $visitors = Visitor::orderByDesc('id')->get()->map(fn (Visitor $v) => [
            'id' => $v->id,
            'kode' => $v->kode,
            'nama' => $v->nama,
            'jenis_kelamin' => $v->jenis_kelamin,
            'alamat' => $v->alamat,
            'telepon' => $v->telepon,
            'tanggal_daftar' => $v->tanggal_daftar?->toDateString(),
        ]);

        return view('admin.visitors', [
            'visitors' => $visitors,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['nullable', 'string', 'max:30', Rule::unique('pengunjung', 'kode')],
            'nama' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['Perempuan', 'Laki-laki'])],
            'alamat' => ['required', 'string'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'tanggal_daftar' => ['required', 'date'],
        ], [
            'nama.required' => 'Nama lengkap pengunjung wajib diisi.',
            'alamat.required' => 'Alamat pengunjung wajib diisi.',
            'tanggal_daftar.required' => 'Tanggal pendaftaran wajib diisi.',
        ]);

        if (empty($validated['kode'])) {
            $nextNumber = ((int) Visitor::max('id')) + 1;
            $validated['kode'] = sprintf('PGJ-%03d', $nextNumber);
            while (Visitor::where('kode', $validated['kode'])->exists()) {
                $nextNumber++;
                $validated['kode'] = sprintf('PGJ-%03d', $nextNumber);
            }
        }

        Visitor::create($validated);

        return redirect()
            ->route('admin.visitors')
            ->with('success', 'Data pengunjung berhasil ditambahkan.');
    }

    public function update(Request $request, Visitor $visitor): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['Perempuan', 'Laki-laki'])],
            'alamat' => ['required', 'string'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'tanggal_daftar' => ['required', 'date'],
        ], [
            'nama.required' => 'Nama lengkap pengunjung wajib diisi.',
            'alamat.required' => 'Alamat pengunjung wajib diisi.',
        ]);

        $visitor->update($validated);

        return redirect()
            ->route('admin.visitors')
            ->with('success', 'Data pengunjung berhasil diperbarui.');
    }

    public function destroy(Visitor $visitor): RedirectResponse
    {
        if ($visitor->loans()->exists()) {
            return back()->withErrors([
                'visitor' => 'Pengunjung tidak dapat dihapus karena memiliki riwayat peminjaman.',
            ]);
        }

        $visitor->delete();

        return redirect()
            ->route('admin.visitors')
            ->with('success', 'Data pengunjung berhasil dihapus.');
    }
}
