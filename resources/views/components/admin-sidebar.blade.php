@php
    $isAdmin = auth()->user()?->isAdmin() ?? false;

    $settingsItems = [
        ['title' => 'History Pencarian LLM', 'route' => 'admin.llm-history', 'active' => request()->routeIs('admin.llm-history')],
        ['title' => 'Laporan Aktivitas', 'route' => 'admin.reports', 'active' => request()->routeIs('admin.reports')],
    ];

    if ($isAdmin) {
        $settingsItems[] = ['title' => 'Profil Perpustakaan', 'route' => 'admin.profile', 'active' => request()->routeIs('admin.profile')];
        $settingsItems[] = ['title' => 'Akun & Hak Akses', 'route' => 'admin.users', 'active' => request()->routeIs('admin.users')];
    }

    $menuGroups = [
        [
            'label' => 'Ringkasan',
            'items' => [
                ['title' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
            ],
        ],
        [
            'label' => 'Katalog & Pengunjung',
            'items' => [
                ['title' => 'Data Buku', 'route' => 'admin.books', 'active' => request()->routeIs('admin.books')],
                ['title' => 'Data Pengunjung', 'route' => 'admin.visitors', 'active' => request()->routeIs('admin.visitors')],
                ['title' => 'Pengelolaan E-book', 'route' => 'admin.ebooks', 'active' => request()->routeIs('admin.ebooks')],
            ],
        ],
        [
            'label' => 'Sirkulasi & Donasi',
            'items' => [
                ['title' => 'Peminjaman Buku', 'route' => 'admin.loans', 'active' => request()->routeIs('admin.loans')],
                ['title' => 'Pengembalian Buku', 'route' => 'admin.returns', 'active' => request()->routeIs('admin.returns')],
                ['title' => 'Denda', 'route' => 'admin.fines', 'active' => request()->routeIs('admin.fines')],
                ['title' => 'Donasi Buku', 'route' => 'admin.donations', 'active' => request()->routeIs('admin.donations')],
            ],
        ],
        [
            'label' => 'Evaluasi & Pengaturan',
            'items' => $settingsItems,
        ],
    ];
@endphp

<div>
    {{-- Latar gelap mobile --}}
    <div
        x-show="sidebarOpen"
        x-cloak
        @click="sidebarOpen = false"
        class="fixed inset-0 z-30 bg-tinta/45 lg:hidden"
        aria-hidden="true"
    ></div>

    <aside
        :class="[
            sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
            sidebarCollapsed ? 'lg:w-20' : 'lg:w-64'
        ]"
        class="fixed inset-y-0 left-0 z-40 w-64 flex flex-col border-r border-kertas-garis bg-kertas-putih transition-all duration-200 lg:static lg:min-h-screen"
        aria-label="Navigasi Administrasi"
    >
        <div class="h-16 px-4 border-b border-kertas-garis flex items-center justify-between gap-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-pinus text-kertas-putih" aria-hidden="true">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 0 1 6.5 3H12v18H6.5A2.5 2.5 0 0 1 4 18.5v-13Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 5.5A2.5 2.5 0 0 0 17.5 3H12v18h5.5A2.5 2.5 0 0 0 20 18.5v-13Z" />
                    </svg>
                </span>
                <span x-show="!sidebarCollapsed" class="truncate">
                    <span class="block font-serif text-sm font-semibold text-tinta leading-tight">Perpusdes Taman Barang</span>
                    <span class="block text-[11px] text-tinta-abu">Panel Pengelola</span>
                </span>
            </a>

            <button
                type="button"
                @click="sidebarOpen = false"
                class="lg:hidden rounded p-1.5 text-tinta-abu hover:bg-kertas-gading"
                aria-label="Tutup menu samping"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5">
            @foreach($menuGroups as $group)
                <div class="space-y-1">
                    <p
                        x-show="!sidebarCollapsed"
                        class="px-2.5 text-[11px] font-semibold uppercase tracking-wider text-tinta-abu"
                    >
                        {{ $group['label'] }}
                    </p>
                    <ul class="space-y-0.5">
                        @foreach($group['items'] as $item)
                            <li>
                                <a
                                    href="{{ route($item['route']) }}"
                                    title="{{ $item['title'] }}"
                                    @class([
                                        'flex items-center gap-2.5 rounded-md px-2.5 py-2 text-sm transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-pinus',
                                        'bg-pinus text-kertas-putih font-medium' => $item['active'],
                                        'text-tinta hover:bg-kertas-gading/80' => !$item['active'],
                                    ])
                                    @if($item['active']) aria-current="page" @endif
                                >
                                    <span class="h-1.5 w-1.5 rounded-full shrink-0 {{ $item['active'] ? 'bg-tanah' : 'bg-tinta-abu/40' }}" aria-hidden="true"></span>
                                    <span x-show="!sidebarCollapsed" class="truncate">{{ $item['title'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>

        <div class="border-t border-kertas-garis p-3 space-y-2">
            <a
                href="{{ route('public.home') }}"
                class="flex items-center justify-center rounded-md border border-kertas-garis bg-kertas px-3 py-2 text-xs font-medium text-tinta hover:bg-kertas-gading"
            >
                <span x-show="!sidebarCollapsed">Lihat Halaman Pengunjung</span>
                <span x-show="sidebarCollapsed" x-cloak>Publik</span>
            </a>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button
                    type="submit"
                    class="w-full flex items-center justify-center rounded-md px-3 py-1.5 text-xs font-medium text-tinta-abu hover:bg-status-terbatasBg hover:text-status-terbatas transition-colors"
                >
                    <span x-show="!sidebarCollapsed">Keluar</span>
                    <span x-show="sidebarCollapsed" x-cloak>Keluar</span>
                </button>
            </form>
        </div>
    </aside>
</div>
