<x-public-layout title="Beranda — Perpustakaan Desa Kampung Taman Barang">
    {{-- Hero Full-Bleed Berwarna Pinus Hangat & Ceria --}}
    <section class="bg-pinus text-white border-b-4 border-tanah">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 py-14 sm:py-18 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 rounded-full bg-tanah px-4 py-1.5 text-xs sm:text-sm font-extrabold uppercase tracking-wider text-tinta">
                        <span>Ruang Baca Kampung Taman Barang</span>
                    </div>

                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-[3.35rem] font-bold leading-[1.12] text-white">
                        Yuk, temukan buku cerita dan pengetahuan seru di perpustakaan desa!
                    </h1>

                    <p class="text-lg sm:text-xl font-medium leading-relaxed text-white/90 max-w-2xl">
                        Selamat datang di {{ $profile['nama'] }}. Anak-anak, pelajar, dan warga desa bisa langsung mencari buku favorit, membaca E-book, atau bertanya kepada Tanya Petra (Asisten Perpustakaan) tanpa perlu login.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('public.assistant') }}" class="btn-accent text-base sm:text-lg px-7 py-3.5">
                            Tanya Petra
                        </a>
                        <a href="{{ route('public.ebooks') }}" class="inline-flex items-center justify-center rounded-xl bg-white px-7 py-3.5 text-base sm:text-lg font-bold text-pinus-dark shadow-sm transition-all hover:bg-tanah-soft hover:-translate-y-0.5">
                            Buka Rak E-book
                        </a>
                        <a href="{{ route('public.profile') }}" class="px-3 py-2 text-base font-bold text-tanah underline decoration-2 underline-offset-4 hover:text-white">
                            Profil & Jam Buka
                        </a>
                    </div>

                    {{-- Contoh Pertanyaan Cepat Ramah Anak --}}
                    <div class="pt-3 space-y-3">
                        <p class="text-xs sm:text-sm font-extrabold uppercase tracking-wider text-tanah">
                            Bingung mau cari apa? Klik salah satu pertanyaan ini:
                        </p>
                        <div class="flex flex-wrap gap-2.5">
                            @foreach(array_slice($quickQuestions, 0, 3) as $item)
                                <a
                                    href="{{ route('public.assistant', ['contoh' => $item['scenario_key']]) }}"
                                    class="rounded-xl border border-white/25 bg-pinus-dark/70 px-4 py-2.5 text-sm sm:text-base font-bold text-white transition-all hover:bg-white hover:text-pinus-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-tanah"
                                >
                                    "{{ $item['label'] }}"
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Kartu Ilustrasi Ruang Baca --}}
                <div class="lg:col-span-5">
                    <div class="rounded-3xl bg-kertas-putih p-6 sm:p-7 shadow-buku-hover space-y-5 text-tinta">
                        <x-library-illustration variant="reading-nook" class="w-full h-auto" />
                        <div class="rounded-2xl bg-tanah-soft p-4 flex items-center justify-between gap-3 border border-tanah/40">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ asset('images/petra-avatar.png') }}" alt="Ikon Tanya Petra" class="h-14 w-14 shrink-0 object-contain drop-shadow-sm">
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold text-langit-dark uppercase tracking-wide">Tanya Petra</p>
                                    <p class="text-sm sm:text-base font-bold text-tinta">Bantu cek stok buku fisik atau cari E-book</p>
                                </div>
                            </div>
                            <a href="{{ route('public.assistant') }}" class="shrink-0 rounded-xl bg-langit-dark px-4 py-2.5 text-sm font-bold text-white hover:bg-langit">
                                Coba
                            </a>
                        </div>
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
                <a href="{{ route('public.assistant', ['contoh' => 'cerita_sd']) }}" class="group rounded-2xl bg-terakota text-white p-6 space-y-3 shadow-buku transition-all hover:-translate-y-1 hover:shadow-buku-hover">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-white/20 font-serif text-xl font-bold">A</span>
                        <span class="text-xs font-extrabold uppercase tracking-wide bg-white/20 rounded-lg px-2.5 py-1">Buka</span>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-white">Cerita & Dongeng Anak</h3>
                    <p class="text-sm sm:text-base leading-relaxed text-white/90">Kisah persahabatan dan cerita rakyat seru untuk siswa SD.</p>
                </a>

                <a href="{{ route('public.assistant', ['contoh' => 'hewan']) }}" class="group rounded-2xl bg-daun text-white p-6 space-y-3 shadow-buku transition-all hover:-translate-y-1 hover:shadow-buku-hover">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-white/20 font-serif text-xl font-bold">B</span>
                        <span class="text-xs font-extrabold uppercase tracking-wide bg-white/20 rounded-lg px-2.5 py-1">Buka</span>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-white">Hewan & Alam Sekitar</h3>
                    <p class="text-sm sm:text-base leading-relaxed text-white/90">Mengenal satwa Nusantara, serangga kebun, dan alam desa.</p>
                </a>

                <a href="{{ route('public.assistant', ['contoh' => 'tata_surya']) }}" class="group rounded-2xl bg-langit text-white p-6 space-y-3 shadow-buku transition-all hover:-translate-y-1 hover:shadow-buku-hover">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-white/20 font-serif text-xl font-bold">C</span>
                        <span class="text-xs font-extrabold uppercase tracking-wide bg-white/20 rounded-lg px-2.5 py-1">Buka</span>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-white">Tata Surya & Sains</h3>
                    <p class="text-sm sm:text-base leading-relaxed text-white/90">Mengenal matahari, delapan planet, dan pengetahuan pelajar.</p>
                </a>

                <a href="{{ route('public.assistant', ['contoh' => 'sejarah']) }}" class="group rounded-2xl bg-tanah text-tinta p-6 space-y-3 shadow-buku transition-all hover:-translate-y-1 hover:shadow-buku-hover">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-tinta/10 font-serif text-xl font-bold">D</span>
                        <span class="text-xs font-extrabold uppercase tracking-wide bg-tinta/10 rounded-lg px-2.5 py-1">Buka</span>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-tinta">Sejarah & Budaya</h3>
                    <p class="text-sm sm:text-base leading-relaxed text-tinta/85">Bacaan sejarah Indonesia dan tokoh pendidikan nasional.</p>
                </a>
            </div>
        </div>
    </section>

    {{-- Rak Buku Pilihan --}}
    <section class="bg-langit-soft/55 border-b border-kertas-garis py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="rounded-lg bg-langit px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-white">Rak Katalog Contoh</span>
                        <x-status-badge variant="pratinjau">Data Contoh</x-status-badge>
                    </div>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-tinta">
                        Intip sebagian koleksi buku di rak kami
                    </h2>
                    <p class="text-base font-medium text-tinta-abu max-w-2xl">
                        Setiap buku dilengkapi penanda status ketersediaan yang jelas agar pengunjung langsung tahu buku masih ada di rak atau sedang dipinjam.
                    </p>
                </div>
                <a href="{{ route('public.ebooks') }}" class="btn-primary shrink-0">
                    Lihat Semua E-book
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

    {{-- Layanan Perpustakaan & Papan Jam Buka --}}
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

            {{-- Papan Jadwal Operasional --}}
            <div class="lg:col-span-5">
                <div class="surface-card overflow-hidden">
                    <div class="bg-langit px-6 py-5 flex items-center justify-between gap-2 text-white">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-wider text-tanah-soft">Papan Informasi</p>
                            <h2 class="font-serif text-2xl font-bold text-white">Jam Buka Ruang Baca</h2>
                        </div>
                        <span class="rounded-lg bg-langit-dark px-3 py-1 text-xs font-bold text-white">Buka Setiap Hari</span>
                    </div>

                    <div class="p-6 space-y-5">
                        <dl class="space-y-3 text-base">
                            @foreach($profile['kontak']['jam_operasional'] as $jam)
                                <div class="flex items-baseline justify-between gap-4 border-b border-kertas-garis pb-2.5">
                                    <dt class="font-bold text-tinta-abu">{{ $jam['hari'] }}</dt>
                                    <dd class="font-bold text-tinta text-right">{{ $jam['waktu'] }}</dd>
                                </div>
                            @endforeach
                        </dl>

                        <div class="rounded-xl bg-tanah-soft p-4 text-sm leading-relaxed text-tinta">
                            <strong class="font-extrabold">Alamat:</strong> {{ $profile['alamat'] }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Informasi Kegiatan Warga (Placeholder) --}}
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 pb-8">
        <div class="rounded-3xl bg-beri-soft border border-beri/20 p-6 sm:p-10 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-beri/20 pb-4">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-beri">Agenda Literasi Desa</span>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-tinta">Kegiatan Perpustakaan</h2>
                </div>
                <x-status-badge variant="neutral">Placeholder Kegiatan</x-status-badge>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($profile['kegiatan'] as $kegiatan)
                    <article class="rounded-2xl bg-kertas-putih border border-kertas-garis p-6 space-y-2 shadow-sm">
                        <p class="text-sm font-bold text-pinus-dark">{{ $kegiatan['jadwal'] }}</p>
                        <h3 class="font-serif text-xl font-bold text-tinta">{{ $kegiatan['judul'] }}</h3>
                        <p class="text-base leading-relaxed text-tinta-abu">{{ $kegiatan['ringkasan'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-public-layout>
