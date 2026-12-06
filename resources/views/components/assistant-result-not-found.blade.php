@props(['alpineItem' => 'msg.payload'])

<div class="space-y-3">
    <div class="rounded-2xl border-2 border-kertas-garis bg-kertas p-4 sm:p-5 space-y-2">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="text-xs font-extrabold uppercase tracking-wider text-tinta-abu">
                Hasil Pencarian Koleksi Fisik
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-kertas-garis bg-kertas-putih px-3 py-0.5 text-xs font-bold text-tinta-abu">
                <span class="h-2 w-2 rounded-full bg-tinta-abu" aria-hidden="true"></span>
                Belum Ditemukan
            </span>
        </div>
        <p class="text-sm font-medium leading-relaxed text-tinta">
            Buku fisik yang cocok dengan pertanyaanmu belum ditemukan di rak Perpustakaan Desa Kampung Taman Barang saat ini.
        </p>
    </div>

    <template x-if="{{ $alpineItem }}.ebook_alternatif && {{ $alpineItem }}.ebook_alternatif.tersedia">
        <div class="rounded-2xl border-2 border-tanah/60 bg-tanah-soft/75 p-4 sm:p-5 space-y-2.5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="rounded-full bg-tanah px-3 py-0.5 text-xs font-extrabold text-tinta">
                    Alternatif E-book yang Mendekati Topik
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
                    Buka di Koleksi E-book
                </a>
            </div>
        </div>
    </template>

    <template x-if="!{{ $alpineItem }}.ebook_alternatif || !{{ $alpineItem }}.ebook_alternatif.tersedia">
        <div class="rounded-xl border-2 border-kertas-garis bg-kertas-putih p-4 text-sm leading-relaxed text-tinta-abu">
            <strong class="font-bold text-tinta">E-book alternatif juga belum tersedia.</strong>
            <span x-text="{{ $alpineItem }}.ebook_alternatif?.pesan || 'Coba pakai kata kunci lain atau tanyakan langsung ke petugas perpustakaan.'"></span>
        </div>
    </template>
</div>
