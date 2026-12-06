@props(['alpineItem' => 'msg.payload'])

<div class="space-y-3">
    <div class="rounded-2xl border-2 border-status-kosong/45 bg-kertas-putih p-4 sm:p-5 space-y-3 shadow-buku">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b-2 border-dashed border-kertas-garis pb-2.5">
            <span class="text-xs font-extrabold uppercase tracking-wider text-tinta-abu">
                Buku Fisik Ada di Katalog
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-status-kosong/40 bg-status-kosongBg px-3 py-0.5 text-xs font-bold text-status-kosong">
                <span class="h-2 w-2 rounded-full bg-status-kosong" aria-hidden="true"></span>
                <span>Stok Sedang Kosong (0 eksemplar)</span>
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
    </div>

    {{-- Area Alternatif E-book (disiapkan untuk pencarian backend Laravel) --}}
    <template x-if="{{ $alpineItem }}.ebook_alternatif && {{ $alpineItem }}.ebook_alternatif.tersedia">
        <div class="rounded-2xl border-2 border-tanah/60 bg-tanah-soft/75 p-4 sm:p-5 space-y-2.5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="rounded-full bg-tanah px-3 py-0.5 text-xs font-extrabold text-tinta">
                    Alternatif E-book Tersedia
                </span>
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
    </template>

    <template x-if="!{{ $alpineItem }}.ebook_alternatif || !{{ $alpineItem }}.ebook_alternatif.tersedia">
        <div class="rounded-xl border-2 border-kertas-garis bg-kertas p-4 text-sm leading-relaxed text-tinta-abu">
            <strong class="font-bold text-tinta">Alternatif E-book belum tersedia:</strong>
            <span x-text="{{ $alpineItem }}.ebook_alternatif?.pesan || 'Belum ada E-book pengganti untuk topik ini di koleksi digital perpustakaan.'"></span>
        </div>
    </template>
</div>
