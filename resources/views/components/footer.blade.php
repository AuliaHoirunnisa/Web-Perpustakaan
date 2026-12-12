@php
    $profile = \App\Support\LibrarySampleData::profile();
@endphp

<footer class="mt-20 bg-pinus-dark text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 py-14">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-10 border-b border-white/15">
            <div class="md:col-span-5 space-y-4">
                <div class="flex items-center gap-4">
                    <span class="inline-flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-kertas-putih p-2 shadow-sm">
                        <img
                            src="{{ asset('images/logo-perpustakaan.png') }}"
                            alt="Logo {{ $profile['nama'] }}"
                            class="h-full w-full object-contain"
                        >
                    </span>
                    <div>
                        <p class="font-serif text-xl font-bold text-white">
                            {{ $profile['nama'] }}
                        </p>
                        <p class="text-sm font-bold text-tanah">
                            Ruang Baca Anak & Warga Desa
                        </p>
                    </div>
                </div>
                <p class="text-base leading-relaxed text-white/85 max-w-md">
                    {{ $profile['tagline'] }} Pengunjung dapat membaca di tempat, membuka koleksi E-book, atau bertanya kepada Asisten Perpustakaan tanpa perlu login.
                </p>
                <p class="text-sm font-medium text-white/75">
                    {{ $profile['alamat'] }}
                </p>
            </div>

            <div class="md:col-span-3 space-y-3">
                <h2 class="font-sans text-xs font-extrabold uppercase tracking-wider text-tanah">
                    Jelajahi Perpustakaan
                </h2>
                <ul class="space-y-2.5 text-base font-bold">
                    <li><a href="{{ route('public.home') }}" class="text-white/90 hover:text-tanah">Beranda</a></li>
                    <li><a href="{{ route('public.profile') }}" class="text-white/90 hover:text-tanah">Profil Perpustakaan</a></li>
                    <li><a href="{{ route('public.ebooks') }}" class="text-white/90 hover:text-tanah">Koleksi E-book</a></li>
                    <li><a href="{{ route('public.assistant') }}" class="text-white/90 hover:text-tanah">Tanya Petra (Asisten Perpustakaan)</a></li>
                </ul>
            </div>

            <div class="md:col-span-4 space-y-3">
                <h2 class="font-sans text-xs font-extrabold uppercase tracking-wider text-tanah">
                    Jam Operasional (Setiap Hari)
                </h2>
                <dl class="space-y-2.5 text-sm rounded-2xl bg-white/10 p-5">
                    @foreach($profile['kontak']['jam_operasional'] as $jam)
                        <div class="flex justify-between gap-4 border-b border-white/15 pb-2 last:border-b-0 last:pb-0">
                            <dt class="font-bold text-white/80">{{ $jam['hari'] }}</dt>
                            <dd class="font-bold text-white text-right">{{ $jam['waktu'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-sm font-medium text-white/75">
            <p>
                Perpustakaan Desa Kampung Taman Barang — Ruang Baca &amp; Katalog Digital Warga.
            </p>
        </div>
    </div>
</footer>
