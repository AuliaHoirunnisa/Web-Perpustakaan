<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LibraryProfile;
use App\Support\LibrarySampleData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        $profile = LibrarySampleData::profile();

        try {
            if (Schema::hasTable('profil_perpustakaan')) {
                $dbProfile = LibraryProfile::first();
                if ($dbProfile) {
                    $profile['nama'] = $dbProfile->nama;
                }
            }
        } catch (Throwable) {
            // Fallback ke data default jika koneksi database belum tersedia
        }

        return view('admin.login', [
            'profile' => $profile,
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt([
            'username' => trim($credentials['username']),
            'password' => $credentials['password'],
        ], $remember)) {
            return back()
                ->withErrors(['username' => 'Username atau password tidak sesuai.'])
                ->onlyInput('username');
        }

        $user = Auth::user();
        if (! $user || ! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['username' => 'Akun Anda sedang dinonaktifkan. Hubungi Admin perpustakaan.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('status', 'Anda berhasil keluar dari panel pengelola.');
    }
}
