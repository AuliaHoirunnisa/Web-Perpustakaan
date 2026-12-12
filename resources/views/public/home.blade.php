@php
    $openStatus = \App\Models\LibraryProfile::openStatusNow($profile);
@endphp
<x-public-layout title="Beranda — Perpustakaan Desa Kampung Taman Barang">
    {{-- Hero Beranda Terpusat dengan Background Ilustrasi Buku Bernuansa Pinus --}}
    <section class="relative overflow-hidden hero-pinus-pattern text-white border-b-4 border-tanah">
        {{-- Ilustrasi Buku & Ruang Baca sebagai Latar Penuh Menyesuaikan Warna Tema --}}
        <div class="pointer-events-none select-none absolute inset-0 flex items-center justify-center overflow-hidden" aria-hidden="true">
            <x-library-illustration variant="hero-backdrop" class="w-full min-w-[900px] max-w-7xl h-full object-cover" />
        </div>

        <div class="relative z-10 mx-auto max-w-5xl px-4 sm:px-6 lg:px-10 py-14 sm:py-20 text-center space-y-6">
            <div class="flex flex-wrap items-center justify-center gap-2.5">
                <span class="inline-flex items-center gap-2 rounded-full bg-tanah px-4 py-1.5 text-xs sm:text-sm font-extrabold uppercase tracking-wider text-tinta shadow-sm">
                    Ruang Baca Kampung Taman Barang
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/10 px-3.5 py-1.5 text-xs font-bold text-white/95 backdrop-blur-sm">
                    <span class="h-2 w-2 rounded-full bg-tanah"></span>
                    {{ $stats['books'] ?? count($books) }} Buku Fisik &bull; {{ $stats['ebooks'] ?? 0 }} E-book
                </span>
            </div>

            <h1 class="font-serif text-4xl sm:text-5xl lg:text-[3.35rem] font-bold leading-[1.12] text-white max-w-4xl mx-auto">
                Yuk, temukan buku cerita dan pengetahuan seru di perpustakaan desa!
            </h1>

            <p class="text-lg sm:text-xl font-medium leading-relaxed text-white/90 max-w-2xl mx-auto">
                Selamat datang di {{ $profile['nama'] }}. Anak-anak, pelajar, dan warga desa bisa langsung mencari buku favorit, membaca E-book, atau bertanya kepada Tanya Petra (Asisten Perpustakaan) tanpa perlu login.
            </p>

            {{-- Keyword Pencarian Cepat (Ditempatkan di Atas Search Bar) --}}
            <div class="pt-1 space-y-2.5">
                <p class="text-xs font-extrabold uppercase tracking-wider text-tanah">
                    Klik kata kunci populer atau ketik di kolom pencarian:
                </p>
                <div class="flex flex-wrap items-center justify-center gap-2">
                    @foreach(array_slice($quickQuestions, 0, 3) as $item)
                        <a
                            href="{{ route('public.assistant', ['contoh' => $item['scenario_key']]) }}"
                            class="rounded-xl border border-white/25 bg-pinus-dark/65 px-3.5 py-2 text-xs sm:text-sm font-bold text-white transition-all hover:bg-white hover:text-pinus-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-tanah"
                        >
                            "{{ $item['label'] }}"
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Search Bar Tengah Berukuran Sedang --}}
            <div
                x-data="{
                    mode: 'ebooks',
                    query: ''
                }"
                class="max-w-xl mx-auto space-y-2.5"
            >
                <form
                    :action="mode === 'ebooks' ? @js(route('public.ebooks')) : @js(route('public.assistant'))"
                    method="GET"
                    role="search"
                    aria-label="Cari buku dan dongeng di beranda"
                    class="flex items-center gap-2 rounded-2xl bg-kertas-putih p-1.5 pl-4 shadow-buku-hover border-2 border-white/80 focus-within:ring-4 focus-within:ring-tanah/40"
                >
                    <svg class="h-5 w-5 shrink-0 text-pinus-dark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                    </svg>
                    <input
                        type="search"
                        x-model="query"
                        :name="mode === 'ebooks' ? 'q' : 'pertanyaan'"
                        placeholder="Cari judul dongeng, fabel, atau topik buku..."
                        class="w-full border-0 bg-transparent px-1 py-2 text-sm sm:text-base font-medium text-tinta placeholder:text-tinta-abu/75 focus:outline-none focus:ring-0"
                    >
                    <button
                        type="submit"
                        class="shrink-0 rounded-xl bg-tanah px-5 py-2.5 text-sm font-extrabold text-tinta shadow-sm transition-colors hover:bg-[#F7B546]"
                    >
                        Cari
                    </button>
                </form>

                <div class="flex flex-wrap items-center justify-center gap-2 text-xs font-bold text-white/90">
                    <span>Cari di:</span>
                    <button
                        type="button"
                        @click="mode = 'ebooks'"
                        :class="mode === 'ebooks' ? 'bg-white text-pinus-dark' : 'bg-pinus-dark/60 text-white hover:bg-pinus-dark'"
                        class="rounded-full px-3 py-1 transition-colors"
                    >
                        Koleksi E-book PDF
                    </button>
                    <button
                        type="button"
                        @click="mode = 'assistant'"
                        :class="mode === 'assistant' ? 'bg-white text-pinus-dark' : 'bg-pinus-dark/60 text-white hover:bg-pinus-dark'"
                        class="rounded-full px-3 py-1 transition-colors"
                    >
                        Semua Buku &amp; Rak (Tanya Petra)
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- Papan Jadwal Buka Perpustakaan (Tepat di Bawah Hero Hijau & Search Bar) --}}
    <section class="bg-kertas-gading/70 border-b border-kertas-garis py-6 sm:py-7">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10">
            <div class="surface-card p-5 sm:p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2.5 border-b border-kertas-garis/80 pb-3">
                    <span class="rounded-lg bg-langit-soft px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-langit-dark">
                        Jadwal Buka Perpustakaan
                    </span>
                    <x-open-status-badge :status="$openStatus" prefix="Saat ini " />
                </div>

                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <p class="text-sm font-medium text-tinta-abu">
                        <strong class="font-bold text-tinta">Alamat:</strong> {{ $profile['alamat'] }}
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 shrink-0">
                        @foreach($profile['kontak']['jam_operasional'] as $jam)
                            <div class="rounded-xl border border-kertas-garis bg-kertas px-4 py-2.5 text-center sm:text-left">
                                <p class="text-xs font-bold uppercase tracking-wide text-tinta-abu">{{ $jam['hari'] }}</p>
                                <p class="mt-0.5 text-sm sm:text-base font-extrabold text-tinta">{{ $jam['waktu'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Jelajah Topik Bacaan Anak & Warga (Warna Cerah Penuh) --}}
    <section class="bg-kertas-putih border-b border-kertas-garis py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <span class="inline-block rounded-lg bg-terakota-soft px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-terakota-dark">
                        Pilih Topik Kesukaanmu
                    </span>
                    <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-bold text-tinta">
                        Mau membaca tentang apa hari ini?
                    </h2>
                </div>
                <p class="text-base font-semibold text-tinta-abu">Klik kartu topik untuk mencoba pencarian contoh.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <a href="{{ route('public.assistant', ['contoh' => 'cerita_sd']) }}" class="group rounded-2xl bg-gradient-to-br from-terakota to-[#DC5835] text-white p-6 space-y-3 shadow-buku transition-all hover:-translate-y-1.5 hover:shadow-buku-hover">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-white/25 backdrop-blur-sm">
                            <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20" />
                            </svg>
                        </span>
                        <span class="text-xs font-extrabold uppercase tracking-wide bg-white/20 rounded-full px-3 py-1 group-hover:bg-white group-hover:text-terakota-dark transition-colors">Jelajahi</span>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-white">Cerita &amp; Dongeng Anak</h3>
                    <p class="text-sm sm:text-base leading-relaxed text-white/90">Kisah persahabatan, fabel hewan, dan cerita rakyat seru untuk anak.</p>
                </a>

                <a href="{{ route('public.assistant', ['contoh' => 'hewan']) }}" class="group rounded-2xl bg-gradient-to-br from-daun to-[#2B874B] text-white p-6 space-y-3 shadow-buku transition-all hover:-translate-y-1.5 hover:shadow-buku-hover">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-white/25 backdrop-blur-sm">
                            <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                            </svg>
                        </span>
                        <span class="text-xs font-extrabold uppercase tracking-wide bg-white/20 rounded-full px-3 py-1 group-hover:bg-white group-hover:text-daun transition-colors">Jelajahi</span>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-white">Hewan &amp; Alam Sekitar</h3>
                    <p class="text-sm sm:text-base leading-relaxed text-white/90">Mengenal satwa Nusantara, serangga kebun, dan alam pedesaan.</p>
                </a>

                <a href="{{ route('public.assistant', ['contoh' => 'tata_surya']) }}" class="group rounded-2xl bg-gradient-to-br from-langit to-[#1C719E] text-white p-6 space-y-3 shadow-buku transition-all hover:-translate-y-1.5 hover:shadow-buku-hover">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-white/25 backdrop-blur-sm">
                            <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                                <circle cx="12" cy="12" r="5" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 14.5c2.5 2.5 7 2 11.5-1s7-7 7.5-9.5" />
                            </svg>
                        </span>
                        <span class="text-xs font-extrabold uppercase tracking-wide bg-white/20 rounded-full px-3 py-1 group-hover:bg-white group-hover:text-langit-dark transition-colors">Jelajahi</span>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-white">Tata Surya &amp; Sains</h3>
                    <p class="text-sm sm:text-base leading-relaxed text-white/90">Mengenal matahari, planet, eksperimen, dan pengetahuan pelajar.</p>
                </a>

                <a href="{{ route('public.assistant', ['contoh' => 'sejarah']) }}" class="group rounded-2xl bg-gradient-to-br from-tanah to-[#E59318] text-tinta p-6 space-y-3 shadow-buku transition-all hover:-translate-y-1.5 hover:shadow-buku-hover">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-tinta/10">
                            <svg class="h-6 w-6 text-tinta" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                                <circle cx="12" cy="12" r="9" />
                                <polygon points="15.5 8.5 13.5 13.5 8.5 15.5 10.5 10.5 15.5 8.5" />
                            </svg>
                        </span>
                        <span class="text-xs font-extrabold uppercase tracking-wide bg-tinta/10 rounded-full px-3 py-1 group-hover:bg-tinta group-hover:text-white transition-colors">Jelajahi</span>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-tinta">Sejarah &amp; Budaya</h3>
                    <p class="text-sm sm:text-base leading-relaxed text-tinta/85">Bacaan sejarah, budaya daerah, pertanian, dan wawasan warga.</p>
                </a>
            </div>
        </div>
    </section>

    {{-- Galeri Sampul E-book & Dongeng Terbaru --}}
    @if(! empty($featuredEbooks))
        <section class="paper-dots border-b border-kertas-garis py-14 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 space-y-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="space-y-2">
                        <span class="inline-block rounded-lg bg-tanah-soft border border-tanah/40 px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-tanah-tua">
                            Rak Digital
                        </span>
                        <h2 class="font-serif text-3xl sm:text-4xl font-bold text-tinta">
                            Dongeng &amp; E-book Terbaru Siap Baca
                        </h2>
                        <p class="text-base font-medium text-tinta-abu max-w-2xl">
                            Langsung pilih sampul cerita favorit anak atau panduan umum di bawah ini untuk membacanya secara penuh di browser.
                        </p>
                    </div>
                    <a href="{{ route('public.ebooks') }}" class="btn-primary shrink-0">
                        Lihat Semua {{ $stats['ebooks'] ?? '' }} E-book
                    </a>
                </div>

                <div class="bookshelf-plank pb-7">
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-5">
                        @foreach($featuredEbooks as $eb)
                            <a
                                href="{{ route('public.ebooks', ['detail' => $eb['id']]) }}"
                                class="group surface-card p-3 flex flex-col gap-3 transition-all hover:-translate-y-1.5 hover:shadow-buku-hover"
                            >
                                <div class="relative aspect-[3/4] w-full rounded-r-xl rounded-l-sm overflow-hidden border border-tinta/15 bg-kertas-gading shadow-sm">
                                    <img
                                        src="{{ $eb['cover_url'] }}"
                                        alt="Sampul {{ $eb['judul'] }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover object-top transition-transform duration-300 group-hover:scale-105"
                                    >
                                    <span class="pointer-events-none absolute inset-y-0 left-0 w-1.5 bg-gradient-to-r from-black/25 to-transparent"></span>
                                </div>
                                <div class="space-y-1 min-w-0">
                                    <p class="text-[11px] font-extrabold uppercase tracking-wide text-pinus-dark line-clamp-1">{{ $eb['kategori'] }}</p>
                                    <h3 class="font-serif text-sm font-bold leading-snug text-tinta line-clamp-2 group-hover:text-pinus-dark transition-colors">
                                        {{ $eb['judul'] }}
                                    </h3>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Rak Buku Pilihan --}}
    <section class="bg-langit-soft/45 border-b border-kertas-garis py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="rounded-lg bg-langit px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-white">Katalog Buku Fisik</span>
                        <span class="rounded-full bg-white border border-langit/30 px-3 py-0.5 text-xs font-bold text-langit-dark">
                            {{ $stats['books'] ?? count($books) }} Judul Tercatat
                        </span>
                    </div>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-tinta">
                        Intip sebagian koleksi buku di rak kami
                    </h2>
                    <p class="text-base font-medium text-tinta-abu max-w-2xl">
                        Setiap buku dilengkapi penanda status ketersediaan yang jelas agar pengunjung langsung tahu buku masih ada di rak atau sedang dipinjam.
                    </p>
                </div>
                <a href="{{ route('public.assistant') }}" class="btn-secondary shrink-0">
                    Cari Judul via Tanya Petra
                </a>
            </div>

            <div class="bookshelf-plank pb-7">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach(array_slice($books, 0, 3) as $book)
                        <x-book-card :book="$book" />
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Layanan Perpustakaan & Peraturan Perpustakaan --}}
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 py-14 sm:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-7 space-y-6">
                <div class="space-y-2">
                    <span class="inline-block rounded-lg bg-daun-soft px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-daun">Layanan Ruang Baca</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-tinta">
                        Yang dapat dilakukan di perpustakaan
                    </h2>
                </div>

                @php
                    $cardThemes = [
                        ['bg' => 'bg-pinus-soft/65 border-pinus/25', 'badge' => 'bg-pinus text-white'],
                        ['bg' => 'bg-tanah-soft/75 border-tanah/35', 'badge' => 'bg-tanah text-tinta'],
                        ['bg' => 'bg-langit-soft/75 border-langit/25', 'badge' => 'bg-langit text-white'],
                        ['bg' => 'bg-terakota-soft/75 border-terakota/25', 'badge' => 'bg-terakota text-white'],
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @foreach($profile['layanan'] as $index => $layanan)
                        @php $t = $cardThemes[$index % 4]; @endphp
                        <div class="rounded-2xl border p-6 space-y-3 {{ $t['bg'] }}">
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl font-mono text-sm font-bold {{ $t['badge'] }}">
                                0{{ $index + 1 }}
                            </span>
                            <h3 class="font-serif text-xl font-bold text-tinta">{{ $layanan['judul'] }}</h3>
                            <p class="text-base leading-relaxed text-tinta-abu">
                                {{ $layanan['deskripsi'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Peraturan Perpustakaan (Di Samping Layanan Ruang Baca) --}}
            <div class="lg:col-span-5">
                <div class="surface-card overflow-hidden">
                    <div class="bg-terakota px-6 py-5 flex items-center justify-between gap-2 text-white">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-wider text-tanah-soft">Tata Tertib Bersama</p>
                            <h2 class="font-serif text-2xl font-bold text-white">Peraturan Perpustakaan</h2>
                        </div>
                        <span class="rounded-lg bg-terakota-dark px-3 py-1 text-xs font-bold text-white">Nyaman &amp; Tertib</span>
                    </div>

                    <ol class="p-6 space-y-4 text-sm sm:text-base">
                        <li class="flex items-start gap-3">
                            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-pinus-soft font-mono text-xs font-extrabold text-pinus-dark">1</span>
                            <span class="leading-relaxed text-tinta">Menjaga ketenangan, kesopanan, dan kebersihan ruang baca bersama.</span>
                        </li>
                        <li class="flex items-start gap-3 border-t border-kertas-garis pt-3">
                            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-pinus-soft font-mono text-xs font-extrabold text-pinus-dark">2</span>
                            <span class="leading-relaxed text-tinta">Merawat buku yang dibaca—tidak melipat, mencoret, atau merusak halaman.</span>
                        </li>
                        <li class="flex items-start gap-3 border-t border-kertas-garis pt-3">
                            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-pinus-soft font-mono text-xs font-extrabold text-pinus-dark">3</span>
                            <span class="leading-relaxed text-tinta">Meletakkan kembali buku pada meja baca atau rak semula setelah selesai membaca.</span>
                        </li>
                        <li class="flex items-start gap-3 border-t border-kertas-garis pt-3">
                            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-pinus-soft font-mono text-xs font-extrabold text-pinus-dark">4</span>
                            <span class="leading-relaxed text-tinta">Peminjaman buku pulang dicatat melalui petugas dan dikembalikan tepat waktu.</span>
                        </li>
                        <li class="flex items-start gap-3 border-t border-kertas-garis pt-3">
                            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-pinus-soft font-mono text-xs font-extrabold text-pinus-dark">5</span>
                            <span class="leading-relaxed text-tinta">Tidak membawa makanan atau minuman basah ke dekat rak buku dan perangkat baca.</span>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
