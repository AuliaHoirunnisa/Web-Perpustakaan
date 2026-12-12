<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LibraryProfile;
use App\Support\LibrarySampleData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $record = LibraryProfile::first();
        $fallback = LibrarySampleData::profile();

        $profile = $record ? [
            'nama' => $record->nama,
            'singkatan' => $record->singkatan ?? $fallback['singkatan'],
            'tagline' => $record->tagline ?? '',
            'identitas' => array_replace($fallback['identitas'], $record->identitas ?? []),
            'alamat' => $record->alamat ?? '',
            'visi' => $record->visi ?? '',
            'misi' => $record->misi ?? [],
            'sejarah' => $record->sejarah ?? [],
            'kontak' => [
                'telepon' => $record->telepon ?? '',
                'email' => $record->email ?? '',
                'jam_operasional' => $record->jam_operasional ?? $fallback['kontak']['jam_operasional'],
            ],
            'foto_gedung' => $record->foto_gedung,
        ] : $fallback;

        return view('admin.profile', [
            'profile' => $profile,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'status_lembaga' => ['nullable', 'string', 'max:255'],
            'tahun_berdiri' => ['nullable', 'string', 'max:255'],
            'pengelola' => ['nullable', 'string'],
            'npsn_npp' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'telepon' => ['nullable', 'string', 'max:60'],
            'email' => ['nullable', 'string', 'max:120'],
            'visi' => ['nullable', 'string'],
            'misi' => ['nullable', 'string'],
            'sejarah' => ['nullable', 'string'],
            'foto_gedung' => ['nullable', 'image', 'max:4096'],
        ], [
            'nama.required' => 'Nama perpustakaan wajib diisi.',
            'foto_gedung.image' => 'Foto gedung harus berupa file gambar.',
            'foto_gedung.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        $fallback = LibrarySampleData::profile();
        $profile = LibraryProfile::first() ?? new LibraryProfile([
            'singkatan' => $fallback['singkatan'],
            'identitas' => $fallback['identitas'],
            'layanan' => $fallback['layanan'],
            'jam_operasional' => $fallback['kontak']['jam_operasional'],
            'kegiatan' => $fallback['kegiatan'],
        ]);

        $sejarahParagraphs = collect(preg_split("/\r\n|\n|\r/", (string) ($validated['sejarah'] ?? '')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $misiItems = collect(preg_split("/\r\n|\n|\r/", (string) ($validated['misi'] ?? '')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        if ($request->hasFile('foto_gedung')) {
            if ($profile->foto_gedung && Storage::disk('public')->exists($profile->foto_gedung)) {
                Storage::disk('public')->delete($profile->foto_gedung);
            }
            $profile->foto_gedung = $request->file('foto_gedung')->store('profile', 'public');
        }

        $existingIdentitas = array_replace($fallback['identitas'], $profile->identitas ?? []);
        $identitas = [
            'status_lembaga' => array_key_exists('status_lembaga', $validated) && filled($validated['status_lembaga'])
                ? trim((string) $validated['status_lembaga'])
                : $existingIdentitas['status_lembaga'],
            'tahun_berdiri' => array_key_exists('tahun_berdiri', $validated) && filled($validated['tahun_berdiri'])
                ? trim((string) $validated['tahun_berdiri'])
                : $existingIdentitas['tahun_berdiri'],
            'pengelola' => array_key_exists('pengelola', $validated) && filled($validated['pengelola'])
                ? trim((string) preg_replace("/\r\n|\r/", "\n", (string) $validated['pengelola']))
                : $existingIdentitas['pengelola'],
            'npsn_npp' => array_key_exists('npsn_npp', $validated) && filled($validated['npsn_npp'])
                ? trim((string) $validated['npsn_npp'])
                : $existingIdentitas['npsn_npp'],
        ];

        $profile->fill([
            'nama' => $validated['nama'],
            'tagline' => $validated['tagline'] ?? null,
            'identitas' => $identitas,
            'alamat' => $validated['alamat'] ?? null,
            'telepon' => $validated['telepon'] ?? null,
            'email' => $validated['email'] ?? null,
            'visi' => $validated['visi'] ?? null,
            'misi' => ! empty($misiItems) ? $misiItems : ($profile->misi ?? $fallback['misi']),
            'sejarah' => ! empty($sejarahParagraphs) ? $sejarahParagraphs : ($profile->sejarah ?? []),
        ]);
        $profile->save();

        return redirect()
            ->route('admin.profile')
            ->with('success', 'Profil perpustakaan berhasil diperbarui.');
    }
}
