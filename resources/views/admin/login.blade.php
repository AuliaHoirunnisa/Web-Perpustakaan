<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Pengelola — {{ $profile['nama'] }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-perpustakaan.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=IBM+Plex+Mono:wght@500;600&family=Onest:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen paper-dots bg-kertas text-tinta flex flex-col justify-between">
    <main
        x-data="{
            showPassword: false,
            forgotOpen: false
        }"
        class="flex-1 flex items-center justify-center px-4 sm:px-6 py-10"
    >
        <div class="w-full max-w-4xl surface-card overflow-hidden grid grid-cols-1 md:grid-cols-12">
            {{-- Foto Perpustakaan --}}
            <div class="md:col-span-5 bg-pinus text-kertas-putih p-7 sm:p-8 flex flex-col justify-between gap-6">
                <div class="space-y-3">
                    <a href="{{ route('public.home') }}" class="inline-flex items-center gap-2 text-xs font-bold text-tanah hover:text-kertas-putih underline underline-offset-4">
                        Kembali ke Beranda Pengunjung
                    </a>
                    <h1 class="font-serif text-2xl font-bold leading-snug text-kertas-putih">
                        {{ $profile['nama'] }}
                    </h1>
                    <p class="text-sm leading-relaxed text-kertas/90">
                        Portal khusus Admin dan Petugas untuk mengelola katalog buku, sirkulasi peminjaman, koleksi E-book, dan evaluasi pencarian Asisten Perpustakaan.
                    </p>
                </div>

                <figure class="rounded-2xl bg-white/10 p-2 border border-white/20 shadow-buku overflow-hidden">
                    <img
                        src="{{ asset('images/gedung-perpustakaan.jpg') }}"
                        alt="Bangunan {{ $profile['nama'] }}"
                        class="w-full aspect-[3/2] object-cover rounded-xl"
                    >
                    <figcaption class="pt-2 pb-0.5 text-[11px] font-semibold text-kertas/90 text-center">
                        {{ $profile['nama'] }}
                    </figcaption>
                </figure>
            </div>

            {{-- Formulir Login --}}
            <div class="md:col-span-7 p-7 sm:p-9 space-y-6 bg-kertas-putih">
                <div class="space-y-1.5 border-b-2 border-dashed border-kertas-garis pb-4">
                    <h2 class="font-serif text-2xl font-bold text-tinta">Masuk Admin & Petugas</h2>
                    <p class="text-sm text-tinta-abu">
                        Masukkan username dan password pengelola perpustakaan.
                    </p>
                </div>

                @if(session('status'))
                    <div role="status" class="rounded-xl border-2 border-pinus/30 bg-pinus-soft px-3.5 py-2.5 text-xs font-bold text-pinus-dark">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div role="alert" class="rounded-xl border-2 border-status-terbatas/35 bg-status-terbatasBg px-3.5 py-2.5 text-xs font-bold text-status-terbatas">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                    @csrf

                    <x-form-field label="Username" for="login-username" :required="true">
                        <input
                            id="login-username"
                            name="username"
                            type="text"
                            value="{{ old('username') }}"
                            autocomplete="username"
                            required
                            autofocus
                            placeholder="Masukkan username petugas"
                            class="input-editorial"
                        >
                    </x-form-field>

                    <x-form-field label="Password" for="login-password" :required="true">
                        <div class="relative">
                            <input
                                id="login-password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                autocomplete="current-password"
                                required
                                placeholder="Masukkan password"
                                class="input-editorial pr-24"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 px-3 text-xs font-bold text-pinus-dark hover:text-pinus focus:outline-none focus-visible:ring-2 focus-visible:ring-pinus rounded-r-xl"
                            >
                                <span x-text="showPassword ? 'Sembunyikan' : 'Tampilkan'"></span>
                            </button>
                        </div>
                    </x-form-field>

                    <div class="flex items-center justify-between gap-3 pt-1">
                        <label class="inline-flex items-center gap-2 text-sm font-semibold text-tinta cursor-pointer">
                            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} class="rounded border-kertas-garis text-pinus focus:ring-pinus">
                            <span>Ingat saya</span>
                        </label>

                        <button
                            type="button"
                            @click="forgotOpen = !forgotOpen"
                            class="text-sm font-bold text-pinus-dark hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-pinus rounded"
                        >
                            Lupa password?
                        </button>
                    </div>

                    <div x-show="forgotOpen" x-cloak class="rounded-xl border-2 border-kertas-garis bg-kertas p-3.5 text-xs leading-relaxed text-tinta-abu">
                        Pengaturan ulang password dilakukan oleh Admin Perpustakaan melalui menu Akun & Hak Akses.
                    </div>

                    <div class="pt-1 flex flex-col sm:flex-row gap-3">
                        <button type="submit" class="btn-primary flex-1 py-2.5">
                            Masuk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
