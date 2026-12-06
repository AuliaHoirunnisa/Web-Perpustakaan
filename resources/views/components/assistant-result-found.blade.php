@props(['alpineItem' => 'msg.payload'])

<div class="rounded-2xl border-2 border-status-tersedia/40 bg-kertas-putih p-4 sm:p-5 space-y-3 shadow-buku">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b-2 border-dashed border-kertas-garis pb-2.5">
        <span class="text-xs font-extrabold uppercase tracking-wider text-pinus-dark">
            Buku Fisik Ditemukan di Rak
        </span>
        <span class="inline-flex items-center gap-1.5 rounded-full border border-status-tersedia/35 bg-status-tersediaBg px-3 py-0.5 text-xs font-bold text-status-tersedia">
            <span class="h-2 w-2 rounded-full bg-status-tersedia" aria-hidden="true"></span>
            <span>Tersedia</span>
            <template x-if="{{ $alpineItem }}.buku_fisik.stok !== null && {{ $alpineItem }}.buku_fisik.stok !== undefined">
                <span x-text="`(${ {{ $alpineItem }}.buku_fisik.stok } eksemplar)`"></span>
            </template>
        </span>
    </div>

    <div class="flex items-start gap-4">
        <div class="hidden sm:flex w-14 h-20 shrink-0 rounded-r-md rounded-l-sm bg-pinus p-2 flex-col justify-between text-kertas-putih border border-tinta/20" aria-hidden="true">
            <span class="h-1 w-full bg-tanah rounded"></span>
            <span class="font-serif text-[10px] font-bold leading-tight">BUKU FISIK</span>
        </div>

        <div class="space-y-1 min-w-0">
            <p class="text-xs font-extrabold text-pinus-dark" x-text="{{ $alpineItem }}.buku_fisik.kategori"></p>
            <h3 class="font-serif text-xl font-bold text-tinta" x-text="{{ $alpineItem }}.buku_fisik.judul"></h3>
            <p class="text-sm font-semibold text-tinta-abu">
                Penulis: <span class="text-tinta" x-text="{{ $alpineItem }}.buku_fisik.penulis"></span>
                <template x-if="{{ $alpineItem }}.buku_fisik.lokasi_rak">
                    <span> &middot; <span x-text="{{ $alpineItem }}.buku_fisik.lokasi_rak"></span></span>
                </template>
            </p>
        </div>
    </div>

    <div class="rounded-xl border border-pinus/20 bg-pinus-soft/45 p-3.5 text-sm leading-relaxed text-tinta">
        <span class="font-extrabold text-pinus-dark">Kenapa buku ini cocok:</span>
        <span x-text="{{ $alpineItem }}.buku_fisik.alasan"></span>
    </div>
</div>
