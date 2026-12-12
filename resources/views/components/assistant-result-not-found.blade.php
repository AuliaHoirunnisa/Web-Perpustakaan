@props(['alpineItem' => 'msg.payload'])

<div class="space-y-3">
    <div
        :class="{{ $alpineItem }}.mode === 'anak' ? 'border-tanah/50 bg-white rounded-3xl' : 'border-kertas-garis bg-kertas rounded-2xl'"
        class="border-2 p-4 sm:p-5 space-y-2"
    >
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span
                class="text-xs font-extrabold uppercase tracking-wider text-tinta-abu"
                x-text="{{ $alpineItem }}.mode === 'anak' ? 'Cek Buku di Rak' : 'Hasil Pencarian Koleksi Fisik'"
            ></span>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-kertas-garis bg-kertas-putih px-3 py-0.5 text-xs font-bold text-tinta-abu">
                <span class="h-2 w-2 rounded-full bg-tinta-abu" aria-hidden="true"></span>
                <span x-text="{{ $alpineItem }}.mode === 'anak' ? 'Belum Ada di Rak' : 'Belum Ditemukan'"></span>
            </span>
        </div>
        <p
            class="text-sm font-medium leading-relaxed text-tinta"
            x-text="{{ $alpineItem }}.mode === 'anak'
                ? 'Buku cetak yang cocok dengan pertanyaanmu belum ada di rak perpustakaan saat ini.'
                : 'Buku fisik yang cocok dengan pertanyaan Anda belum ditemukan di rak Perpustakaan Desa Kampung Taman Barang saat ini.'"
        ></p>
    </div>

    <template x-if="{{ $alpineItem }}.ebook_alternatif && {{ $alpineItem }}.ebook_alternatif.tersedia">
        <div class="rounded-2xl border-2 border-tanah/60 bg-tanah-soft/75 p-4 sm:p-5 space-y-3">
            <div class="flex gap-3.5 items-start">
                <template x-if="{{ $alpineItem }}.ebook_alternatif.cover_url">
                    <img :src="{{ $alpineItem }}.ebook_alternatif.cover_url" :alt="{{ $alpineItem }}.ebook_alternatif.judul" class="w-16 h-22 object-cover rounded-lg border border-tinta/15 shrink-0 shadow-sm">
                </template>
                <div class="min-w-0 flex-1 space-y-1.5">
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
        <div class="rounded-xl border-2 border-kertas-garis bg-kertas-putih p-4 text-sm leading-relaxed text-tinta-abu">
            <strong class="font-bold text-tinta">E-book alternatif juga belum tersedia.</strong>
            <span x-text="{{ $alpineItem }}.ebook_alternatif?.pesan || 'Coba pakai kata kunci lain atau tanyakan langsung ke petugas perpustakaan.'"></span>
        </div>
    </template>
</div>
