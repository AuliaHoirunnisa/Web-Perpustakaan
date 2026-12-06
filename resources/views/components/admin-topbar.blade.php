@props(['heading' => 'Dashboard Pengelola'])

@php
    $user = auth()->user();
    $roleLabel = $user?->isAdmin() ? 'Admin' : 'Petugas';
@endphp

<header class="sticky top-0 z-20 border-b border-kertas-garis bg-kertas-putih/95 backdrop-blur-sm">
    <div class="px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 min-w-0">
            <button
                type="button"
                @click="sidebarOpen = !sidebarOpen"
                class="lg:hidden rounded-md border border-kertas-garis p-2 text-tinta hover:bg-kertas-gading focus:outline-none focus-visible:ring-2 focus-visible:ring-pinus"
                aria-label="Buka atau tutup sidebar"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <button
                type="button"
                @click="sidebarCollapsed = !sidebarCollapsed"
                class="hidden lg:inline-flex rounded-md border border-kertas-garis p-2 text-tinta-abu hover:bg-kertas-gading hover:text-tinta focus:outline-none focus-visible:ring-2 focus-visible:ring-pinus"
                aria-label="Ciutkan atau lebarkan sidebar"
                title="Buka/Tutup Sidebar"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h16" />
                </svg>
            </button>

            <div class="min-w-0">
                <h1 class="font-serif text-lg sm:text-xl font-semibold text-tinta truncate">
                    {{ $heading }}
                </h1>
            </div>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            @if($user)
                <span class="hidden sm:inline-flex items-center rounded-md border border-pinus/25 bg-pinus-soft px-2.5 py-1 text-xs font-semibold text-pinus-dark">
                    {{ $roleLabel }}
                </span>
                <span class="rounded-md border border-kertas-garis bg-kertas px-3 py-1.5 text-xs font-medium text-tinta">
                    {{ $user->name }}
                </span>
            @endif
        </div>
    </div>
</header>
