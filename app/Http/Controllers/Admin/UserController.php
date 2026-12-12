<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::orderBy('id')->get()->map(fn (User $u) => [
            'id' => $u->id,
            'nama' => $u->name,
            'username' => $u->username,
            'email' => $u->email,
            'peran' => $u->role === 'admin' ? 'Admin' : 'Petugas',
            'role' => $u->role,
            'hak_akses' => $u->role === 'admin'
                ? 'Kelola seluruh data, laporan, profil, dan akun petugas'
                : 'Kelola buku, pengunjung, peminjaman, pengembalian, donasi, E-book',
            'is_active' => (bool) $u->is_active,
            'status' => $u->is_active ? 'Aktif' : 'Nonaktif',
        ]);

        return view('admin.users', [
            'users' => $users,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:60', Rule::unique('pengguna', 'username')],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('pengguna', 'email')],
            'role' => ['required', Rule::in(['admin', 'petugas'])],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah terdaftar.',
            'password.required' => 'Password awal wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $email = $validated['email'] ?? ($validated['username'] . '@perpus-tamanbarang.local');
        if (User::where('email', $email)->exists()) {
            $email = $validated['username'] . '.' . now()->timestamp . '@perpus-tamanbarang.local';
        }

        User::create([
            'name' => $validated['name'],
            'username' => trim($validated['username']),
            'email' => $email,
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.users')
            ->with('success', 'Akun pengelola berhasil ditambahkan.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', Rule::in(['admin', 'petugas'])],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
        ]);

        if ((int) $user->id === (int) $request->user()->id && (! $validated['is_active'] || $validated['role'] !== 'admin')) {
            return back()->withErrors([
                'user' => 'Anda tidak dapat menonaktifkan atau menurunkan peran akun Anda sendiri.',
            ]);
        }

        $payload = [
            'name' => $validated['name'],
            'role' => $validated['role'],
            'is_active' => (bool) $validated['is_active'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return redirect()
            ->route('admin.users')
            ->with('success', 'Akun pengelola berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ((int) $user->id === (int) $request->user()->id) {
            return back()->withErrors([
                'user' => 'Anda tidak dapat menghapus akun yang sedang digunakan.',
            ]);
        }

        $user->delete();

        return redirect()
            ->route('admin.users')
            ->with('success', 'Akun pengelola berhasil dihapus.');
    }
}
