@props(['alpineItem' => 'msg.payload'])

<div class="space-y-3">
    <div
        :class="{{ $alpineItem }}.mode === 'anak' ? 'border-tanah/60 bg-white rounded-3xl' : 'border-status-kosong/45 bg-kertas-putih rounded-2xl'"
        class="border-2 p-4 sm:p-5 space-y-3 shadow-buku"
    >
        <div class="flex flex-wrap items-center justify-between gap-2 border-b-2 border-dashed border-kertas-garis pb-2.5">
            <span
                class="text-xs font-extrabold uppercase tracking-wider text-tinta-abu"
                x-text="{{ $alpineItem }}.mode === 'anak' ? 'Bukunya Ada di Daftar Perpus' : 'Buku Fisik Ada di Katalog'"
            ></span>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-status-kosong/40 bg-status-kosongBg px-3 py-0.5 text-xs font-bold text-status-kosong">
                <span class="h-2 w-2 rounded-full bg-status-kosong" aria-hidden="true"></span>
                <span x-text="{{ $alpineItem }}.mode === 'anak' ? 'Lagi Dipinjam (Kosong)' : 'Stok Sedang Kosong (0 eksemplar)'"></span>
            </span>
        </div>

        <div class="space-y-1">
            <p class="text-xs font-extrabold text-langit-dark" x-text="{{ $alpineItem }}.buku_fisik.kategori"></p>
            <h3 class="font-serif text-xl font-bold text-tinta" x-text="{{ $alpineItem }}.buku_fisik.judul"></h3>
            <p class="text-sm font-semibold text-tinta-abu">
                Penulis: <span class="text-tinta" x-text="{{ $alpineItem }}.buku_fisik.penulis"></span>
                <template x-if="{{ $alpineItem }}.buku_fisik.lokasi_rak">
                    <span> &middot; <span x-text="{{ $alpineItem }}.buku_fisik.lokasi_rak"></span></span>
                </template>
            </p>
        </div>

        <p class="text-sm leading-relaxed text-tinta-abu" x-text="{{ $alpineItem }}.buku_fisik.alasan"></p>

        <template x-if="{{ $alpineItem }}.buku_fisik_lainnya && {{ $alpineItem }}.buku_fisik_lainnya.length > 0">
            <div class="border-t border-kertas-garis pt-3 space-y-2">
                <p
                    class="text-xs font-extrabold uppercase tracking-wider text-tinta-abu"
                    x-text="{{ $alpineItem }}.mode === 'anak' ? 'Buku Seru Lainnya yang Bisa Dibaca:' : 'Rekomendasi Koleksi Fisik Terkait Lainnya:'"
                ></p>
                <div class="grid grid-cols-1 gap-2">
                    <template x-for="extra in {{ $alpineItem }}.buku_fisik_lainnya" :key="extra.id">
                        <div
                            :class="{{ $alpineItem }}.mode === 'anak' ? 'rounded-2xl border-2 border-tanah/45 bg-tanah-soft/20 px-3.5 py-2.5' : 'rounded-xl border border-kertas-garis bg-kertas px-3 py-2'"
                            class="space-y-1"
                        >
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-serif text-sm font-bold text-tinta" x-text="extra.judul"></p>
                                    <p class="text-xs text-tinta-abu">
                                        <span x-text="extra.penulis"></span> &bull; Rak <span x-text="extra.lokasi_rak"></span>
                                    </p>
                                </div>
                                <span
                                    class="shrink-0 rounded-full border px-2 py-0.5 text-[11px] font-bold"
                                    :class="extra.stok > 0 ? 'bg-status-tersediaBg text-status-tersedia border-status-tersedia/30' : 'bg-status-kosongBg text-status-kosong border-status-kosong/30'"
                                    x-text="{{ $alpineItem }}.mode === 'anak' ? (extra.stok > 0 ? `Ada (${extra.stok})` : 'Kosong') : (extra.stok > 0 ? `Tersedia (${extra.stok})` : 'Stok Kosong')"
                                ></span>
                            </div>
                            <template x-if="extra.alasan">
                                <p class="text-xs text-tinta-abu leading-relaxed" x-text="extra.alasan"></p>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </template>
    </div>

    {{-- Area Alternatif E-book --}}
    <template x-if="{{ $alpineItem }}.ebook_alternatif && {{ $alpineItem }}.ebook_alternatif.tersedia">
        <div class="rounded-2xl border-2 border-tanah/60 bg-tanah-soft/75 p-4 sm:p-5 space-y-3">
            <div class="flex gap-3.5 items-start">
                <template x-if="{{ $alpineItem }}.ebook_alternatif.cover_url">
                    <img :src="{{ $alpineItem }}.ebook_alternatif.cover_url" :alt="{{ $alpineItem }}.ebook_alternatif.judul" class="w-16 h-22 object-cover rounded-lg border border-tinta/15 shrink-0 shadow-sm">
                </template>
                <div class="min-w-0 flex-1 space-y-1.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="rounded-full bg-tanah px-3 py-0.5 text-xs font-extrabold text-tinta" x-text="{{ $alpineItem }}.mode === 'anak' ? 'Yuk Baca E-book Penggantinya!' : 'Alternatif E-book Tersedia'"></span>
                        <span class="text-xs font-bold text-tinta-abu" x-text="{{ $alpineItem }}.ebook_alternatif.kategori"></span>
                    </div>
                    <h4 class="font-serif text-lg font-bold text-tinta" x-text="{{ $alpineItem }}.ebook_alternatif.judul"></h4>
                    <p class="text-sm font-semibold text-tinta-abu">
                        Penulis: <span class="text-tinta" x-text="{{ $alpineItem }}.ebook_alternatif.penulis"></span>
                    </p>
                    <p class="text-xs leading-relaxed text-tinta-abu" x-text="{{ $alpineItem }}.ebook_alternatif.keterangan"></p>
                    <div class="pt-1">
                        <a
                            :href="`{{ route('public.ebooks') }}?detail=${ {{ $alpineItem }}.ebook_alternatif.id }`"
                            class="btn-primary py-2 px-4 text-xs sm:text-sm"
                        >
                            Baca Alternatif E-book
                        </a>
                    </div>
                </div>
            </div>

            <template x-if="{{ $alpineItem }}.ebook_alternatif_lainnya && {{ $alpineItem }}.ebook_alternatif_lainnya.length > 0">
                <div class="border-t border-tanah/35 pt-3 space-y-2">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-tanah-tua">
                        Pilihan E-book Terkait Lainnya
                    </p>
                    <div class="grid grid-cols-1 gap-2">
                        <template x-for="ebExtra in {{ $alpineItem }}.ebook_alternatif_lainnya" :key="ebExtra.id">
                            <a
                                :href="`{{ route('public.ebooks') }}?detail=${ ebExtra.id }`"
                                class="rounded-xl border border-tanah/40 bg-white p-2.5 flex items-center gap-3 hover:border-pinus transition-colors"
                            >
                                <template x-if="ebExtra.cover_url">
                                    <img :src="ebExtra.cover_url" :alt="ebExtra.judul" class="w-10 h-14 object-cover rounded border border-kertas-garis shrink-0">
                                </template>
                                <div class="min-w-0 flex-1">
                                    <p class="font-serif text-sm font-bold text-tinta line-clamp-1" x-text="ebExtra.judul"></p>
                                    <p class="text-xs text-tinta-abu line-clamp-1" x-text="`${ebExtra.kategori} • ${ebExtra.penulis}`"></p>
                                </div>
                                <span class="shrink-0 text-xs font-bold text-pinus-dark">Baca &rarr;</span>
                            </a>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </template>

    <template x-if="!{{ $alpineItem }}.ebook_alternatif || !{{ $alpineItem }}.ebook_alternatif.tersedia">
        <div class="rounded-xl border-2 border-kertas-garis bg-kertas p-4 text-sm leading-relaxed text-tinta-abu">
            <strong class="font-bold text-tinta">Alternatif E-book belum tersedia:</strong>
            <span x-text="{{ $alpineItem }}.ebook_alternatif?.pesan || 'Belum ada E-book pengganti untuk topik ini di koleksi digital perpustakaan.'"></span>
        </div>
    </template>
</div>
