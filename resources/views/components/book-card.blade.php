@props(['book'])

@php
    $spineColors = [
        'Pengetahuan Alam & Hewan' => ['bg' => '#1E7A66', 'badge' => 'bg-pinus-soft text-pinus-dark'],
        'Sains & Antariksa' => ['bg' => '#2B8CBE', 'badge' => 'bg-langit-soft text-langit-dark'],
        'Cerita Anak' => ['bg' => '#EA6A47', 'badge' => 'bg-terakota-soft text-terakota-dark'],
        'Sejarah & Budaya' => ['bg' => '#F4A62A', 'badge' => 'bg-tanah-soft text-tanah-tua'],
        'Keterampilan & Pertanian' => ['bg' => '#3BA160', 'badge' => 'bg-daun-soft text-daun'],
    ];
    $theme = $spineColors[$book['kategori']] ?? ['bg' => '#1E7A66', 'badge' => 'bg-pinus-soft text-pinus-dark'];
@endphp

<article class="surface-card overflow-hidden flex flex-col justify-between transition-all hover:shadow-buku-hover hover:-translate-y-1">
    <div class="h-3 w-full" style="background-color: {{ $theme['bg'] }}" aria-hidden="true"></div>

    <div class="p-6 flex-1 flex flex-col justify-between gap-4">
        <div class="space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="rounded-lg px-3 py-1 text-xs font-extrabold {{ $theme['badge'] }}">
                    {{ $book['kategori'] }}
                </span>
                @if(($book['stok'] ?? 0) > 0)
                    <x-status-badge variant="tersedia">
                        Tersedia ({{ $book['stok'] }} eks)
                    </x-status-badge>
                @else
                    <x-status-badge variant="kosong">
                        Stok Kosong
                    </x-status-badge>
                @endif
            </div>

            <div>
                <h3 class="font-serif text-xl font-bold leading-snug text-tinta">
                    {{ $book['judul'] }}
                </h3>
                <p class="mt-1.5 text-sm font-bold text-tinta-abu">
                    Oleh {{ $book['penulis'] }} &middot; {{ $book['tahun_terbit'] }}
                </p>
            </div>

            <p class="text-base leading-relaxed text-tinta-abu">
                {{ $book['ringkasan'] }}
            </p>
        </div>

        <div class="pt-3.5 border-t border-kertas-garis flex items-center justify-between gap-2 text-xs font-bold text-tinta-abu">
            <span>{{ $book['rak'] }}</span>
            <span class="font-mono">{{ $book['kode_buku'] }} &middot; Contoh</span>
        </div>
    </div>
</article>
