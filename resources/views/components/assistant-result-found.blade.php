@props(['alpineItem' => 'msg.payload'])

<div
    :class="{{ $alpineItem }}.mode === 'anak'
        ? 'border-4 border-tanah bg-gradient-to-br from-[#FFFDF7] to-[#FFF2D4] rounded-3xl'
        : 'border border-pinus/40 bg-white rounded-xl'"
    class="p-4 sm:p-5 space-y-3.5 shadow-buku transition-all"
>
    <div class="flex flex-wrap items-center justify-between gap-2 border-b-2 border-dashed border-kertas-garis pb-2.5">
        <span
            :class="{{ $alpineItem }}.mode === 'anak' ? 'text-terakota-dark text-sm' : 'text-pinus-dark text-xs'"
            class="font-extrabold uppercase tracking-wider"
            x-text="{{ $alpineItem }}.mode === 'anak' ? 'Asyik! Bukunya Ada di Rak!' : 'Hasil Katalog Buku Fisik (Utama)'"
        ></span>
        <span class="inline-flex items-center gap-1.5 rounded-full border border-status-tersedia/35 bg-status-tersediaBg px-3 py-0.5 text-xs font-bold text-status-tersedia">
            <span class="h-2 w-2 rounded-full bg-status-tersedia" aria-hidden="true"></span>
            <span x-text="{{ $alpineItem }}.mode === 'anak' ? `Siap Dibaca (${ {{ $alpineItem }}.buku_fisik.stok ?? 0 } buku)` : `Tersedia (${ {{ $alpineItem }}.buku_fisik.stok ?? 0 } eksemplar)`"></span>
        </span>
    </div>

    <div class="flex items-start gap-4">
        <div
            :class="{{ $alpineItem }}.mode === 'anak'
                ? 'bg-gradient-to-b from-terakota to-tanah rounded-xl'
                : 'bg-pinus-dark rounded-r-md rounded-l-sm'"
            class="hidden sm:flex w-14 h-20 shrink-0 p-2 flex-col justify-between text-kertas-putih border border-tinta/20"
            aria-hidden="true"
        >
            <span class="h-1 w-full bg-tanah rounded"></span>
            <span class="font-serif text-[10px] font-bold leading-tight" x-text="{{ $alpineItem }}.mode === 'anak' ? 'BUKU SERU' : ({{ $alpineItem }}.buku_fisik.kode_buku || 'KATALOG')">BUKU FISIK</span>
        </div>

        <div class="space-y-1.5 min-w-0 flex-1">
            <p
                :class="{{ $alpineItem }}.mode === 'anak' ? 'text-terakota-dark' : 'text-pinus-dark'"
                class="text-xs font-extrabold uppercase tracking-wide"
                x-text="{{ $alpineItem }}.buku_fisik.kategori"
            ></p>
            <h3
                :class="{{ $alpineItem }}.mode === 'anak' ? 'text-xl sm:text-2xl' : 'text-lg sm:text-xl'"
                class="font-serif font-bold text-tinta leading-snug"
                x-text="{{ $alpineItem }}.buku_fisik.judul"
            ></h3>

            <template x-if="{{ $alpineItem }}.mode === 'anak'">
                <p class="text-sm sm:text-base font-semibold text-tinta-abu">
                    Ditulis oleh <span class="text-tinta font-bold" x-text="{{ $alpineItem }}.buku_fisik.penulis"></span>
                    <template x-if="{{ $alpineItem }}.buku_fisik.lokasi_rak">
                        <span> &bull; Cari di Rak <strong class="text-terakota-dark" x-text="{{ $alpineItem }}.buku_fisik.lokasi_rak"></strong></span>
                    </template>
                </p>
            </template>

            <template x-if="{{ $alpineItem }}.mode !== 'anak'">
                <dl class="mt-2 grid grid-cols-2 sm:grid-cols-4 gap-2 rounded-lg border border-kertas-garis bg-kertas px-3 py-2 text-xs">
                    <div>
                        <dt class="text-[10px] font-bold uppercase text-tinta-abu">Kode Buku</dt>
                        <dd class="font-mono font-bold text-tinta" x-text="{{ $alpineItem }}.buku_fisik.kode_buku || '-'"></dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase text-tinta-abu">Penulis</dt>
                        <dd class="font-semibold text-tinta truncate" x-text="{{ $alpineItem }}.buku_fisik.penulis"></dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase text-tinta-abu">Lokasi Rak</dt>
                        <dd class="font-bold text-pinus-dark" x-text="{{ $alpineItem }}.buku_fisik.lokasi_rak || '-'"></dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase text-tinta-abu">Status Stok</dt>
                        <dd class="font-bold text-status-tersedia" x-text="`${ {{ $alpineItem }}.buku_fisik.stok ?? 0 } eksemplar`"></dd>
                    </div>
                </dl>
            </template>
        </div>
    </div>

    <div
        :class="{{ $alpineItem }}.mode === 'anak'
            ? 'border-2 border-tanah/60 bg-white text-base rounded-2xl'
            : 'border-l-4 border-pinus bg-pinus-soft/45 text-sm rounded-r-lg'"
        class="p-3.5 leading-relaxed text-tinta"
    >
        <span
            :class="{{ $alpineItem }}.mode === 'anak' ? 'text-terakota-dark' : 'text-pinus-dark'"
            class="font-extrabold"
            x-text="{{ $alpineItem }}.mode === 'anak' ? 'Kenapa buku ini seru:' : 'Ringkasan & Relevansi Koleksi:'"
        ></span>
        <span x-text="{{ $alpineItem }}.buku_fisik.alasan"></span>
    </div>

    <template x-if="{{ $alpineItem }}.buku_fisik_lainnya && {{ $alpineItem }}.buku_fisik_lainnya.length > 0">
        <div class="border-t border-kertas-garis pt-3 space-y-2.5">
            <p
                :class="{{ $alpineItem }}.mode === 'anak' ? 'text-terakota-dark' : 'text-pinus-dark'"
                class="text-xs font-extrabold uppercase tracking-wider"
                x-text="{{ $alpineItem }}.mode === 'anak' ? 'Rekomendasi Buku Seru Lainnya Buat Kamu:' : 'Rekomendasi Koleksi Terkait Lainnya:'"
            ></p>
            <div class="grid grid-cols-1 gap-2.5">
                <template x-for="extra in {{ $alpineItem }}.buku_fisik_lainnya" :key="extra.id">
                    <div
                        :class="{{ $alpineItem }}.mode === 'anak'
                            ? 'rounded-2xl border-2 border-tanah/50 bg-white px-4 py-3'
                            : 'rounded-lg border border-kertas-garis bg-kertas px-3.5 py-2.5'"
                        class="space-y-1.5"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p
                                    :class="{{ $alpineItem }}.mode === 'anak' ? 'text-base' : 'text-sm'"
                                    class="font-serif font-bold text-tinta leading-snug"
                                    x-text="extra.judul"
                                ></p>
                                <p class="text-xs font-medium text-tinta-abu mt-0.5">
                                    <span x-text="extra.penulis"></span> &bull; <span x-text="extra.kategori"></span>
                                    <template x-if="extra.lokasi_rak">
                                        <span> &bull; Rak <span x-text="extra.lokasi_rak"></span></span>
                                    </template>
                                    <template x-if="{{ $alpineItem }}.mode !== 'anak' && extra.kode_buku">
                                        <span> &bull; <span class="font-mono" x-text="extra.kode_buku"></span></span>
                                    </template>
                                </p>
                            </div>
                            <span
                                class="shrink-0 inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-bold"
                                :class="extra.stok > 0
                                    ? 'bg-status-tersediaBg text-status-tersedia border-status-tersedia/30'
                                    : 'bg-status-kosongBg text-status-kosong border-status-kosong/30'"
                                x-text="{{ $alpineItem }}.mode === 'anak'
                                    ? (extra.stok > 0 ? `Ada (${extra.stok})` : 'Kosong')
                                    : (extra.stok > 0 ? `Tersedia (${extra.stok} eks)` : 'Stok Kosong')"
                            ></span>
                        </div>
                        <template x-if="extra.alasan">
                            <p
                                :class="{{ $alpineItem }}.mode === 'anak' ? 'text-xs sm:text-sm text-tinta' : 'text-xs text-tinta-abu'"
                                class="leading-relaxed"
                                x-text="extra.alasan"
                            ></p>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </template>
</div>
