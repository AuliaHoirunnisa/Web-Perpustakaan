<x-public-layout title="Koleksi E-book — Perpustakaan Desa Kampung Taman Barang">
    <div
        x-data="{
            ebooks: @js($ebooks),
            search: @js($initialSearch ?? ''),
            selectedCategory: 'semua',
            sortBy: 'judul_asc',
            currentPage: 1,
            perPage: window.innerWidth < 640 ? 9 : 24,
            detailModal: false,
            readerModal: false,
            activeEbook: null,
            updatePerPage() {
                const target = window.innerWidth < 640 ? 9 : 24;
                if (this.perPage !== target) {
                    this.perPage = target;
                    if (this.currentPage > this.totalPages) {
                        this.currentPage = 1;
                    }
                }
            },
            init() {
                this.updatePerPage();
                window.addEventListener('resize', () => this.updatePerPage());
                this.$watch('search', () => { this.currentPage = 1; });
                this.$watch('selectedCategory', () => { this.currentPage = 1; });
                this.$watch('sortBy', () => { this.currentPage = 1; });
                const initialDetail = @js($selectedId);
                if (initialDetail) {
                    const found = this.ebooks.find(item => String(item.id) === String(initialDetail));
                    if (found) {
                        this.openDetail(found);
                    }
                }
            },
            get totalPages() {
                return Math.max(1, Math.ceil(this.filteredEbooks.length / this.perPage));
            },
            get pageItems() {
                const total = this.totalPages;
                const current = this.currentPage;
                if (total <= 7) {
                    return Array.from({ length: total }, (_, i) => i + 1);
                }
                if (current <= 3) {
                    return [1, 2, 3, 4, '...', total];
                }
                if (current >= total - 2) {
                    return [1, '...', total - 3, total - 2, total - 1, total];
                }
                return [1, '...', current - 1, current, current + 1, '...', total];
            },
            get visibleEbooks() {
                const start = (this.currentPage - 1) * this.perPage;
                return this.filteredEbooks.slice(start, start + this.perPage);
            },
            goToPage(page) {
                if (typeof page !== 'number') return;
                this.currentPage = Math.min(this.totalPages, Math.max(1, page));
                this.$nextTick(() => {
                    document.getElementById('ebook-filter-section')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            },
            get filteredEbooks() {
                const q = this.search.trim().toLowerCase();
                let list = this.ebooks.filter(item => {
                    const matchCategory = this.selectedCategory === 'semua' || item.kategori === this.selectedCategory;
                    const matchQuery = !q
                        || item.judul.toLowerCase().includes(q)
                        || item.penulis.toLowerCase().includes(q)
                        || item.kategori.toLowerCase().includes(q)
                        || item.ringkasan.toLowerCase().includes(q);
                    return matchCategory && matchQuery;
                });

                list = [...list].sort((a, b) => {
                    if (this.sortBy === 'judul_asc') return a.judul.localeCompare(b.judul);
                    if (this.sortBy === 'judul_desc') return b.judul.localeCompare(a.judul);
                    if (this.sortBy === 'terbaru') return b.tahun_terbit - a.tahun_terbit;
                    return 0;
                });

                return list;
            },
            openDetail(ebook) {
                this.activeEbook = ebook;
                this.detailModal = true;
            },
            openReader(ebook) {
                this.activeEbook = ebook;
                this.detailModal = false;
                this.readerModal = true;
            },
            resetFilters() {
                this.search = '';
                this.selectedCategory = 'semua';
                this.sortBy = 'judul_asc';
                this.currentPage = 1;
            }
        }"
        class="pb-24 sm:pb-16 paper-dots"
    >
        {{-- Header Rak Digital Cerah --}}
        <section class="hero-tanah-pattern text-tinta border-b-4 border-terakota">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 py-8 sm:py-12 grid grid-cols-1 md:grid-cols-12 gap-5 sm:gap-6 items-center">
                <div class="md:col-span-8 space-y-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="rounded-full bg-white px-4 py-1 text-xs font-extrabold uppercase tracking-wider text-tinta shadow-sm">
                            Rak Koleksi Digital
                        </span>
                        <span class="rounded-full bg-tinta/10 px-3.5 py-1 text-xs font-bold text-tinta">
                            {{ count($ebooks) }} Koleksi &bull; Siap Baca Penuh di Browser
                        </span>
                    </div>
                    <h1 class="font-serif text-3xl sm:text-5xl font-bold text-tinta">
                        Koleksi E-book Perpustakaan
                    </h1>
                    <p class="text-base sm:text-lg font-medium leading-relaxed text-tinta/85 max-w-2xl">
                        Jelajahi bacaan cerita anak, buku sekolah, kamus bahasa, serta panduan umum berbahasa Indonesia yang legal dan dapat dibaca langsung di halaman ini.
                    </p>
                </div>
                <div class="md:col-span-4 flex justify-center md:justify-end">
                    <div class="rounded-3xl bg-white p-3.5 sm:p-5 shadow-buku">
                        <x-library-illustration variant="open-book" class="w-28 sm:w-40 h-auto" />
                    </div>
                </div>
            </div>

        </section>

        {{-- Kontrol Pencarian, Filter Kategori, dan Urutan --}}
        <section id="ebook-filter-section" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 pt-6 sm:pt-8 space-y-5">
            <div class="surface-card p-4 sm:p-6 grid grid-cols-1 md:grid-cols-12 gap-3.5 sm:gap-4 items-end">
                <div class="md:col-span-5">
                    <label for="ebook-search" class="block text-xs font-extrabold uppercase tracking-wide text-tinta-abu mb-1.5">
                        Cari Judul atau Kata Kunci
                    </label>
                    <input
                        id="ebook-search"
                        type="search"
                        x-model="search"
                        placeholder="Contoh: tata surya, hewan, cerita..."
                        class="input-editorial"
                    >
                </div>

                <div class="md:col-span-4">
                    <label for="ebook-category" class="block text-xs font-extrabold uppercase tracking-wide text-tinta-abu mb-1.5">
                        Kategori Bacaan
                    </label>
                    <select id="ebook-category" x-model="selectedCategory" class="input-editorial">
                        <option value="semua">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}">{{ $category }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label for="ebook-sort" class="block text-xs font-extrabold uppercase tracking-wide text-tinta-abu mb-1.5">
                        Urutkan Daftar
                    </label>
                    <select id="ebook-sort" x-model="sortBy" class="input-editorial">
                        <option value="judul_asc">Judul (A – Z)</option>
                        <option value="judul_desc">Judul (Z – A)</option>
                        <option value="terbaru">Tahun Terbit Terbaru</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
                <p class="text-sm sm:text-base font-semibold text-tinta-abu">
                    <template x-if="filteredEbooks.length > 0">
                        <span>
                            Menampilkan
                            <strong class="text-tinta" x-text="((currentPage - 1) * perPage) + 1"></strong>–<strong class="text-tinta" x-text="Math.min(currentPage * perPage, filteredEbooks.length)"></strong>
                            dari <strong class="text-tinta" x-text="filteredEbooks.length"></strong> E-book.
                        </span>
                    </template>
                    <template x-if="filteredEbooks.length === 0">
                        <span>Menampilkan <strong class="text-tinta">0</strong> E-book.</span>
                    </template>
                </p>

                <div class="flex flex-wrap items-center gap-4">
                    <a
                        x-show="search.trim().length > 0"
                        x-cloak
                        :href="`{{ route('public.assistant') }}?pertanyaan=${encodeURIComponent(search.trim())}`"
                        class="text-sm font-bold text-pinus-dark underline underline-offset-4 hover:text-pinus"
                    >
                        Cek buku fisik di Tanya Petra &rarr;
                    </a>
                    <button
                        type="button"
                        x-show="search || selectedCategory !== 'semua'"
                        @click="resetFilters()"
                        class="text-sm font-bold text-terakota-dark underline underline-offset-4 hover:text-terakota"
                    >
                        Reset filter
                    </button>
                </div>
            </div>
        </section>

        {{-- Rak Koleksi E-book --}}
        <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 pt-6 space-y-6">
            <div x-show="filteredEbooks.length > 0" class="bookshelf-plank pb-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                    <template x-for="ebook in visibleEbooks" :key="ebook.id">
                        <article class="group surface-card overflow-hidden flex flex-col justify-between transition-all hover:shadow-buku-hover hover:-translate-y-1">
                            <div class="p-4 sm:p-6 flex gap-3.5 sm:gap-5">
                                <div class="relative w-24 h-36 sm:w-28 sm:h-40 shrink-0 rounded-r-xl rounded-l-sm border border-tinta/15 overflow-hidden shadow-buku bg-kertas-gading">
                                    <template x-if="ebook.cover_url">
                                        <img
                                            :src="ebook.cover_url"
                                            :alt="`Sampul ${ebook.judul}`"
                                            loading="lazy"
                                            class="h-full w-full object-cover object-top transition-transform duration-300 group-hover:scale-105"
                                        >
                                    </template>
                                    <template x-if="!ebook.cover_url">
                                        <div
                                            class="relative h-full w-full p-3 pl-4 flex flex-col justify-between text-white"
                                            :style="`background-color: ${ebook.sampul_aksen}`"
                                            aria-hidden="true"
                                        >
                                            <span class="font-mono text-[11px] font-bold opacity-95" x-text="ebook.kode_ebook"></span>
                                            <span class="font-serif text-xs font-bold leading-tight line-clamp-5" x-text="ebook.judul"></span>
                                        </div>
                                    </template>
                                    <span class="pointer-events-none absolute inset-y-0 left-0 w-1.5 bg-gradient-to-r from-black/25 to-transparent"></span>
                                    <span class="pointer-events-none absolute inset-y-0 left-1.5 w-px bg-white/45"></span>
                                </div>

                                <div class="min-w-0 flex-1 flex flex-col justify-between gap-2">
                                    <div class="space-y-1.5">
                                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-pinus-dark line-clamp-1" x-text="ebook.kategori"></p>
                                        <h2 class="font-serif text-lg sm:text-xl font-bold leading-snug text-tinta line-clamp-3" x-text="ebook.judul"></h2>
                                        <p class="text-xs sm:text-sm font-medium text-tinta-abu line-clamp-1">
                                            <span x-text="ebook.penulis"></span> &middot; <span x-text="ebook.tahun_terbit"></span>
                                        </p>
                                    </div>
                                    <div class="pt-1 flex flex-wrap items-center gap-1.5">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-bold"
                                            :class="ebook.status_file === 'tersedia_pdf'
                                                ? 'bg-status-tersediaBg text-status-tersedia border-status-tersedia/30'
                                                : (ebook.status_file === 'belum_tersedia'
                                                    ? 'bg-status-kosongBg text-status-kosong border-status-kosong/30'
                                                    : 'bg-tanah-soft text-tanah-tua border-tanah/50')"
                                        >
                                            <span x-text="ebook.status_file === 'tersedia_pdf' ? 'PDF Siap Baca' : (ebook.status_file === 'belum_tersedia' ? 'File Belum Tersedia' : 'Pratinjau Bacaan')"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-kertas-garis bg-kertas-gading/50 px-4 sm:px-6 py-3 sm:py-3.5 flex items-center justify-between gap-2.5 sm:gap-3">
                                <button
                                    type="button"
                                    @click="openDetail(ebook)"
                                    class="btn-secondary py-2 px-4 text-sm flex-1"
                                >
                                    Detail
                                </button>
                                <button
                                    type="button"
                                    @click="openReader(ebook)"
                                    class="btn-primary py-2 px-4 text-sm flex-1"
                                >
                                    Baca
                                </button>
                            </div>
                        </article>
                    </template>
                </div>
            </div>

            {{-- Paginasi Angka Tunggal di Bawah Daftar E-book --}}
            <nav
                x-show="totalPages > 1"
                x-cloak
                aria-label="Navigasi halaman koleksi E-book"
                class="flex flex-wrap items-center justify-center gap-2 pt-2"
            >
                <button
                    type="button"
                    @click="goToPage(currentPage - 1)"
                    :disabled="currentPage === 1"
                    aria-label="Halaman sebelumnya"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-kertas-garis bg-kertas-putih text-tinta transition-colors hover:bg-kertas-gading disabled:opacity-40 disabled:cursor-not-allowed"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M15.5 5.5 9 12l6.5 6.5V5.5Z" />
                    </svg>
                </button>

                <template x-for="(item, idx) in pageItems" :key="`${item}-${idx}`">
                    <div>
                        <template x-if="item === '...'">
                            <span class="inline-flex h-9 min-w-[2.25rem] items-center justify-center rounded-xl border border-kertas-garis bg-kertas-putih px-2 text-sm font-bold text-tinta-abu select-none">
                                ...
                            </span>
                        </template>
                        <template x-if="item !== '...'">
                            <button
                                type="button"
                                @click="goToPage(item)"
                                :aria-current="currentPage === item ? 'page' : false"
                                :class="currentPage === item
                                    ? 'bg-pinus border-pinus text-white shadow-sm'
                                    : 'bg-kertas-putih border-kertas-garis text-tinta hover:bg-kertas-gading'"
                                class="inline-flex h-9 min-w-[2.25rem] items-center justify-center rounded-xl border px-2.5 text-sm font-bold transition-colors"
                                x-text="item"
                            ></button>
                        </template>
                    </div>
                </template>

                <button
                    type="button"
                    @click="goToPage(currentPage + 1)"
                    :disabled="currentPage === totalPages"
                    aria-label="Halaman berikutnya"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-kertas-garis bg-kertas-putih text-tinta transition-colors hover:bg-kertas-gading disabled:opacity-40 disabled:cursor-not-allowed"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M8.5 5.5 15 12l-6.5 6.5V5.5Z" />
                    </svg>
                </button>
            </nav>

            <div x-show="filteredEbooks.length === 0" x-cloak>
                <x-empty-state
                    title="E-book yang dicari belum ditemukan"
                    description="Tidak ada judul E-book yang cocok dengan kata kunci atau kategori yang dipilih."
                >
                    <button type="button" @click="resetFilters()" class="btn-secondary">
                        Tampilkan Semua E-book
                    </button>
                </x-empty-state>
            </div>
        </section>

        {{-- Modal Detail E-book --}}
        <x-modal name="detailModal" title="Detail Koleksi E-book">
            <template x-if="activeEbook">
                <div class="space-y-5">
                    <div class="flex flex-col sm:flex-row gap-5">
                        <div class="relative w-32 h-44 mx-auto sm:mx-0 shrink-0 rounded-r-xl rounded-l-sm border border-tinta/15 overflow-hidden shadow-buku bg-kertas-gading">
                            <template x-if="activeEbook.cover_url">
                                <img
                                    :src="activeEbook.cover_url"
                                    :alt="`Sampul ${activeEbook.judul}`"
                                    class="h-full w-full object-cover object-top"
                                >
                            </template>
                            <template x-if="!activeEbook.cover_url">
                                <div
                                    class="relative h-full w-full p-3 pl-4 flex flex-col justify-between text-white"
                                    :style="`background-color: ${activeEbook.sampul_aksen}`"
                                    aria-hidden="true"
                                >
                                    <span class="font-mono text-xs font-bold opacity-95" x-text="activeEbook.kode_ebook"></span>
                                    <span class="font-serif text-sm font-bold leading-snug" x-text="activeEbook.judul"></span>
                                </div>
                            </template>
                            <span class="pointer-events-none absolute inset-y-0 left-0 w-1.5 bg-gradient-to-r from-black/25 to-transparent"></span>
                            <span class="pointer-events-none absolute inset-y-0 left-1.5 w-px bg-white/45"></span>
                        </div>

                        <div class="space-y-2.5">
                            <p class="text-xs font-extrabold uppercase tracking-wider text-pinus-dark" x-text="activeEbook.kategori"></p>
                            <h3 class="font-serif text-2xl font-bold text-tinta" x-text="activeEbook.judul"></h3>
                            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-sm pt-1">
                                <div>
                                    <dt class="text-xs font-bold text-tinta-abu">Penulis</dt>
                                    <dd class="font-bold text-tinta" x-text="activeEbook.penulis"></dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-bold text-tinta-abu">Tahun Terbit</dt>
                                    <dd class="font-bold text-tinta" x-text="activeEbook.tahun_terbit"></dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-bold text-tinta-abu">Perkiraan Halaman</dt>
                                    <dd class="font-bold text-tinta" x-text="`${activeEbook.halaman} halaman`"></dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-bold text-tinta-abu">Status Berkas</dt>
                                    <dd class="font-bold text-tinta" x-text="activeEbook.format"></dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <div class="border-t border-kertas-garis pt-4 space-y-1.5">
                        <h4 class="text-xs font-extrabold uppercase tracking-wide text-tinta-abu">Ringkasan</h4>
                        <p class="text-base leading-relaxed text-tinta" x-text="activeEbook.ringkasan"></p>
                    </div>

                    <div class="flex flex-wrap justify-end gap-3 border-t border-kertas-garis pt-4">
                        <button type="button" @click="detailModal = false" class="btn-secondary">Tutup</button>
                        <button type="button" @click="openReader(activeEbook)" class="btn-primary">Buka Tampilan Baca</button>
                    </div>
                </div>
            </template>
        </x-modal>

        {{-- Modal Pembaca E-book --}}
        <x-modal name="readerModal" title="Ruang Baca E-book" max-width="max-w-3xl">
            <template x-if="activeEbook">
                <div class="space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-kertas-garis pb-3">
                        <div>
                            <h3 class="font-serif text-xl font-bold text-tinta" x-text="activeEbook.judul"></h3>
                            <p class="text-sm font-semibold text-tinta-abu">
                                <span x-text="activeEbook.penulis"></span> &middot; <span x-text="activeEbook.kode_ebook"></span>
                            </p>
                        </div>
                        <span
                            class="inline-flex items-center rounded-full border px-3 py-0.5 text-xs font-bold"
                            :class="activeEbook.status_file === 'tersedia_pdf'
                                ? 'bg-status-tersediaBg text-status-tersedia border-status-tersedia/30'
                                : 'bg-tanah-soft text-tanah-tua border-tanah/50'"
                            x-text="activeEbook.status_file === 'tersedia_pdf' ? 'PDF Tersedia' : 'Pratinjau'"
                        ></span>
                    </div>

                    <template x-if="activeEbook.status_file === 'belum_tersedia'">
                        <div class="rounded-xl border border-status-kosong/40 bg-status-kosongBg p-5 space-y-2">
                            <p class="text-base font-bold text-tinta">Berkas E-book belum tersedia</p>
                            <p class="text-base leading-relaxed text-tinta-abu">
                                Judul ini sudah tercatat pada daftar katalog contoh, tetapi file PDF atau bahan bacaan digitalnya belum diunggah ke sistem.
                            </p>
                        </div>
                    </template>

                    <template x-if="readerModal && activeEbook && activeEbook.status_file === 'tersedia_pdf' && activeEbook.pdf_url">
                        <div x-data="inlinePdfReader(activeEbook.pdf_url)" class="space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-pinus/25 bg-pinus-soft px-3.5 py-2.5 text-xs sm:text-sm">
                                <span class="font-semibold text-pinus-dark">
                                    <span x-show="loading">Memuat halaman PDF...</span>
                                    <span x-show="!loading && !error" x-cloak>
                                        <span x-text="totalPages"></span> halaman siap dibaca (gulir ke bawah)
                                    </span>
                                    <span x-show="error" x-cloak class="text-status-kosong">Gagal memuat pratinjau langsung</span>
                                </span>

                                <div class="flex items-center gap-2">
                                    <div x-show="!loading && !error" x-cloak class="inline-flex items-center rounded-lg border border-pinus/25 bg-white px-1 py-0.5 text-xs font-bold text-tinta">
                                        <button type="button" @click="setZoom(zoom - 0.2)" class="px-1.5 py-0.5 hover:bg-kertas-gading rounded" aria-label="Perkecil halaman">&minus;</button>
                                        <button type="button" @click="setZoom(1)" class="px-1.5 py-0.5 hover:bg-kertas-gading rounded" x-text="`${Math.round(zoom * 100)}%`"></button>
                                        <button type="button" @click="setZoom(zoom + 0.2)" class="px-1.5 py-0.5 hover:bg-kertas-gading rounded" aria-label="Perbesar halaman">+</button>
                                    </div>
                                    <a :href="activeEbook.pdf_url" target="_blank" rel="noopener" class="font-bold text-pinus-dark underline underline-offset-2 whitespace-nowrap">
                                        Buka PDF di Tab Baru
                                    </a>
                                </div>
                            </div>

                            <div
                                x-show="!error"
                                x-ref="pagesContainer"
                                class="w-full h-[65vh] sm:h-[29rem] overflow-auto rounded-xl border border-kertas-garis bg-[#E8E4DA] p-2.5 sm:p-4 space-y-3"
                            ></div>

                            <div x-show="error" x-cloak class="rounded-xl border border-status-kosong/35 bg-status-kosongBg p-4 text-sm text-tinta space-y-2">
                                <p x-text="error"></p>
                                <a :href="activeEbook.pdf_url" target="_blank" rel="noopener" class="btn-primary py-2 px-4 text-xs sm:text-sm">
                                    Buka PDF Sekarang
                                </a>
                            </div>
                        </div>
                    </template>

                    <template x-if="activeEbook.status_file === 'pratinjau_teks'">
                        <div class="space-y-4">
                            <div class="rounded-xl border border-tanah/50 bg-tanah-soft px-4 py-3 text-sm leading-relaxed text-tinta">
                                <strong>Pratinjau Bacaan:</strong> Berkas PDF penuh belum diunggah; bagian di bawah ini menampilkan ringkasan bab awal.
                            </div>
                            <div class="rounded-xl border border-kertas-garis bg-kertas p-6 space-y-4 max-h-80 overflow-y-auto">
                                <template x-for="(paragraf, idx) in activeEbook.pratinjau_bab" :key="idx">
                                    <p class="text-base leading-relaxed text-tinta" x-text="paragraf"></p>
                                </template>
                            </div>
                        </div>
                    </template>

                    <div class="flex justify-end gap-3 border-t border-kertas-garis pt-4">
                        <button type="button" @click="readerModal = false" class="btn-secondary">Tutup Pembaca</button>
                    </div>
                </div>
            </template>
        </x-modal>
    </div>
</x-public-layout>
