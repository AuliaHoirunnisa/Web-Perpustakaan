@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'public.home', 'active' => request()->routeIs('public.home'), 'activeClass' => 'bg-pinus text-white'],
        ['label' => 'Profil', 'route' => 'public.profile', 'active' => request()->routeIs('public.profile'), 'activeClass' => 'bg-langit text-white'],
        ['label' => 'Koleksi E-book', 'route' => 'public.ebooks', 'active' => request()->routeIs('public.ebooks*'), 'activeClass' => 'bg-tanah text-tinta'],
    ];
    $openStatus = \App\Models\LibraryProfile::openStatusNow();
@endphp

<header x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-30 border-b border-kertas-garis/80 bg-kertas-putih/95 backdrop-blur-md shadow-sm">
    {{-- Pita warna cerah di atas navbar --}}
    <div class="h-1.5 w-full flex" aria-hidden="true">
        <div class="flex-1 bg-pinus"></div>
        <div class="flex-1 bg-tanah"></div>
        <div class="flex-1 bg-terakota"></div>
        <div class="flex-1 bg-langit"></div>
        <div class="flex-1 bg-daun"></div>
    </div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10">
        <div class="flex h-16 sm:h-20 items-center justify-between gap-2 sm:gap-4">
            <a href="{{ route('public.home') }}" class="flex items-center gap-2.5 sm:gap-3 min-w-0 group focus:outline-none focus-visible:ring-2 focus-visible:ring-pinus rounded-xl px-1 py-1">
                <img
                    src="{{ asset('images/logo-perpustakaan.png') }}"
                    alt="Logo Perpustakaan Desa Kampung Taman Barang"
                    class="h-10 w-10 sm:h-12 sm:w-12 shrink-0 object-contain drop-shadow-sm transition-transform group-hover:scale-105"
                >
                <span class="flex flex-col min-w-0">
                    <span class="font-serif text-base sm:text-xl font-bold leading-tight text-tinta truncate">
                        Perpustakaan Desa
                    </span>
                    <span class="text-[11px] sm:text-sm font-bold text-pinus leading-tight truncate">
                        Kampung Taman Barang
                    </span>
                </span>
            </a>

            <nav aria-label="Navigasi Pengunjung" class="hidden md:flex items-center gap-1.5 lg:gap-2">
                @foreach($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @class([
                            'px-3.5 lg:px-4 py-2 rounded-xl text-sm lg:text-base font-bold transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-pinus whitespace-nowrap',
                            $item['activeClass'] => $item['active'],
                            'text-tinta-abu hover:text-tinta hover:bg-kertas-gading' => !$item['active'],
                        ])
                        @if($item['active']) aria-current="page" @endif
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            {{-- Search Bar & Status Buka/Tutup di Pojok Kanan Atas --}}
            <div class="hidden md:flex items-center gap-2.5 shrink-0">
                <form
                    action="{{ route('public.ebooks') }}"
                    method="GET"
                    role="search"
                    aria-label="Pencarian cepat koleksi perpustakaan"
                    class="flex items-center w-48 lg:w-56 rounded-xl border border-kertas-garis bg-kertas px-3 py-1.5 transition-all focus-within:border-pinus focus-within:bg-white focus-within:ring-2 focus-within:ring-pinus/20"
                >
                    <svg class="h-4 w-4 shrink-0 text-tinta-abu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                    </svg>
                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari buku atau dongeng..."
                        class="w-full border-0 bg-transparent px-2 py-0.5 text-sm font-medium text-tinta placeholder:text-tinta-abu/75 focus:outline-none focus:ring-0"
                    >
                </form>

                <x-open-status-badge :status="$openStatus" class="py-1.5" />
            </div>

            <div class="md:hidden flex items-center gap-2 shrink-0">
                <x-open-status-badge :status="$openStatus" size="sm" />
                <button
                    type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    :aria-expanded="mobileMenuOpen.toString()"
                    aria-controls="navigasi-mobile"
                    class="inline-flex items-center justify-center rounded-xl border border-kertas-garis bg-kertas-putih p-2 text-tinta hover:bg-kertas-gading focus:outline-none focus-visible:ring-2 focus-visible:ring-pinus"
                >
                    <span class="sr-only">Buka menu navigasi</span>
                    <svg x-show="!mobileMenuOpen" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="navigasi-mobile" x-show="mobileMenuOpen" x-cloak class="md:hidden border-t border-kertas-garis py-3 space-y-2">
            <div class="flex items-center justify-between px-1 pb-1">
                <span class="text-xs font-bold text-tinta-abu">Status Perpustakaan ({{ $openStatus['today_hours'] }})</span>
                <x-open-status-badge :status="$openStatus" size="sm" />
            </div>
            <form action="{{ route('public.ebooks') }}" method="GET" role="search" class="flex items-center gap-2 rounded-xl border border-kertas-garis bg-kertas px-3 py-2">
                <svg class="h-4 w-4 shrink-0 text-tinta-abu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                </svg>
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari buku atau dongeng..."
                    class="w-full border-0 bg-transparent text-sm font-medium text-tinta placeholder:text-tinta-abu/75 focus:outline-none focus:ring-0"
                >
                <button type="submit" class="rounded-lg bg-pinus px-3 py-1 text-xs font-bold text-white">Cari</button>
            </form>
            @foreach($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @class([
                        'block px-4 py-3 rounded-xl text-base font-bold',
                        $item['activeClass'] => $item['active'],
                        'text-tinta hover:bg-kertas-gading' => !$item['active'],
                    ])
                    @if($item['active']) aria-current="page" @endif
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    </div>
</header>
