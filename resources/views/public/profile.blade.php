@php
    $openStatus = \App\Models\LibraryProfile::openStatusNow($profile);
    $layananThemes = [
        ['card' => 'bg-pinus-soft/60 border-pinus/25', 'badge' => 'bg-pinus text-white'],
        ['card' => 'bg-tanah-soft/75 border-tanah/35', 'badge' => 'bg-tanah text-tinta'],
        ['card' => 'bg-langit-soft/70 border-langit/25', 'badge' => 'bg-langit text-white'],
        ['card' => 'bg-terakota-soft/70 border-terakota/25', 'badge' => 'bg-terakota text-white'],
    ];
@endphp
<x-public-layout title="Profil Perpustakaan — Perpustakaan Desa Kampung Taman Barang">
    <article class="pb-2 paper-dots">
        {{-- Header Foto Gedung Ukuran Semula dengan Latar Teks Kontras Jelas --}}
        <header class="relative overflow-hidden bg-tinta text-white border-b-4 border-tanah min-h-[340px] sm:min-h-[420px] flex items-center">
            <img
                src="{{ asset('images/gedung-perpustakaan.jpg') }}"
                alt="Bangunan {{ $profile['nama'] }}"
                class="absolute inset-0 h-full w-full object-cover object-center"
            >
            <div
                class="absolute inset-0 bg-gradient-to-r from-tinta/85 via-tinta/60 to-pinus-dark/45"
                aria-hidden="true"
            ></div>
            <div class="relative z-10 w-full mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 py-14 sm:py-20">
                <div class="max-w-2xl rounded-2xl bg-tinta/70 backdrop-blur-sm border border-white/15 p-6 sm:p-8 shadow-lg space-y-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="rounded-full bg-tanah px-4 py-1 text-xs font-extrabold uppercase tracking-wider text-tinta shadow-sm">
                            Profil Lembaga
                        </span>
                        <span class="rounded-full bg-white/15 border border-white/25 px-3 py-1 text-xs font-bold text-white">
                            Terbuka Gratis untuk Anak &amp; Warga Desa
                        </span>
                    </div>
                    <h1 class="font-serif text-3xl sm:text-5xl font-bold leading-tight text-white">
                        {{ $profile['nama'] }}
                    </h1>
                    <p class="text-lg sm:text-xl font-medium leading-relaxed text-white/95">
                        {{ $profile['tagline'] }}
                    </p>
                </div>
            </div>
        </header>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 pt-7 space-y-8">
            {{-- Identitas Perpustakaan (Kiri) Seimbang dengan Sejarah & Visi (Kanan) --}}
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <aside class="lg:col-span-5 surface-card overflow-hidden flex flex-col">
                    <div class="bg-pinus px-5 py-3.5 text-white flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-kertas-putih p-1 shadow-sm">
                            <img src="{{ asset('images/logo-perpustakaan.png') }}" alt="Logo {{ $profile['nama'] }}" class="h-full w-full object-contain">
                        </span>
                        <div>
                            <p class="text-[11px] font-extrabold uppercase tracking-wider text-tanah-soft">Data Resmi</p>
                            <h2 class="font-serif text-xl font-bold text-white">Identitas Perpustakaan</h2>
                        </div>
                    </div>
                    <dl class="p-5 space-y-2.5 text-sm flex-1 flex flex-col justify-between">
                        <div>
                            <dt class="text-[11px] font-extrabold uppercase tracking-wide text-tinta-abu">Nama Resmi</dt>
                            <dd class="mt-0.5 text-base font-bold text-tinta">{{ $profile['nama'] }}</dd>
                        </div>
                        <div class="border-t border-kertas-garis pt-2.5">
                            <dt class="text-[11px] font-extrabold uppercase tracking-wide text-tinta-abu">Status Lembaga</dt>
                            <dd class="mt-0.5 text-tinta">{{ $profile['identitas']['status_lembaga'] }}</dd>
                        </div>
                        <div class="border-t border-kertas-garis pt-2.5 grid grid-cols-2 gap-3">
                            <div>
                                <dt class="text-[11px] font-extrabold uppercase tracking-wide text-tinta-abu">Tahun Berdiri</dt>
                                <dd class="mt-0.5 font-semibold text-tinta">{{ $profile['identitas']['tahun_berdiri'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-extrabold uppercase tracking-wide text-tinta-abu">Nomor Pokok (NPP)</dt>
                                <dd class="mt-0.5 font-mono text-sm font-bold text-pinus-dark">{{ $profile['identitas']['npsn_npp'] }}</dd>
                            </div>
                        </div>
                        <div class="border-t border-kertas-garis pt-2.5">
                            <dt class="text-[11px] font-extrabold uppercase tracking-wide text-tinta-abu">Pengelola</dt>
                            <dd class="mt-1.5 text-[13px] leading-snug text-tinta">
                                @php
                                    $pengelolaLines = collect(preg_split("/\r\n|\n|\r/", (string) ($profile['identitas']['pengelola'] ?? '')))
                                        ->map(fn ($line) => trim($line))
                                        ->filter()
                                        ->values();
                                    $pengelolaHeadings = $pengelolaLines->filter(fn ($line) => ! str_contains($line, ':'));
                                    $pengelolaRows = $pengelolaLines->filter(fn ($line) => str_contains($line, ':'));
                                @endphp
                                @foreach($pengelolaHeadings as $heading)
                                    <div class="inline-block rounded-lg bg-pinus-soft/80 px-2.5 py-0.5 text-xs font-extrabold text-pinus-dark mb-1.5">
                                        {{ $heading }}
                                    </div>
                                @endforeach
                                @if($pengelolaRows->isNotEmpty())
                                    <table class="w-full border-collapse text-[13px] leading-snug">
                                        <tbody>
                                            @foreach($pengelolaRows as $line)
                                                @php
                                                    [$jabatan, $namaPengelola] = array_pad(explode(':', $line, 2), 2, '');
                                                @endphp
                                                <tr class="border-b border-dashed border-kertas-garis/75 last:border-b-0">
                                                    <td class="w-[42%] py-1 pr-2 align-top font-semibold text-tinta">{{ trim($jabatan) }}</td>
                                                    <td class="w-3 py-1 align-top text-center font-semibold text-tinta">:</td>
                                                    <td class="py-1 pl-1.5 align-top text-left text-tinta-abu">{{ trim($namaPengelola) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </aside>

                <div class="lg:col-span-7 flex flex-col gap-5">
                    {{-- Sejarah Singkat (1 Kartu Utuh + Tonggak Waktu) --}}
                    <div class="surface-card p-5 sm:p-6 space-y-4 flex-1 flex flex-col justify-between">
                        <div class="space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-kertas-garis pb-3">
                                <div>
                                    <span class="inline-block rounded-lg bg-terakota-soft px-2.5 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-terakota-dark">Kisah Ruang Baca</span>
                                    <h2 class="mt-1 font-serif text-2xl sm:text-3xl font-bold text-tinta">Sejarah Singkat</h2>
                                </div>
                                <span class="rounded-full bg-kertas-gading border border-kertas-garis px-3 py-1 text-xs font-bold text-tinta-abu">
                                    Desa Sindangsari, Pabuaran
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                <div class="rounded-xl border border-pinus/20 bg-pinus-soft/50 px-3.5 py-2.5">
                                    <p class="text-[11px] font-extrabold uppercase tracking-wide text-pinus-dark">Tahun 2022</p>
                                    <p class="mt-0.5 text-xs font-bold text-tinta">Perpustakaan Desa berdiri</p>
                                </div>
                                <div class="rounded-xl border border-terakota/20 bg-terakota-soft/55 px-3.5 py-2.5">
                                    <p class="text-[11px] font-extrabold uppercase tracking-wide text-terakota-dark">17 Agt 2023</p>
                                    <p class="mt-0.5 text-xs font-bold text-tinta">Peresmian Kampung Literasi</p>
                                </div>
                                <div class="rounded-xl border border-langit/20 bg-langit-soft/65 px-3.5 py-2.5">
                                    <p class="text-[11px] font-extrabold uppercase tracking-wide text-langit-dark">29 Sep 2023</p>
                                    <p class="mt-0.5 text-xs font-bold text-tinta">Dukungan Internet Untirta</p>
                                </div>
                            </div>

                            <p class="text-sm sm:text-base leading-relaxed text-tinta">
                                {{ collect($profile['sejarah'] ?? [])->map(fn ($p) => trim((string) $p))->filter()->implode(' ') }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-kertas-gading/70 border border-kertas-garis/80 px-4 py-2.5 text-xs font-semibold text-tinta-abu flex flex-wrap items-center justify-between gap-2">
                            <span>Kolaborasi warga desa, pemerintah desa, Untirta, dan Kemenko PMK RI.</span>
                            <a href="{{ route('public.ebooks') }}" class="font-extrabold text-pinus-dark hover:underline">Jelajahi E-book &rarr;</a>
                        </div>
                    </div>

                    {{-- Visi Perpustakaan --}}
                    <div class="rounded-2xl bg-tanah-soft/85 border border-tanah/45 p-5 sm:p-6 space-y-2 shadow-buku">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-block rounded-lg bg-white/80 px-2.5 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-tanah-tua">Tujuan Bersama</span>
                            <span class="font-serif text-sm font-bold text-tanah-tua">Visi</span>
                        </div>
                        <blockquote class="font-serif text-lg sm:text-xl font-bold leading-relaxed text-tinta">
                            "{{ $profile['visi'] }}"
                        </blockquote>
                    </div>
                </div>
            </section>

            {{-- Misi Perpustakaan (Grid 2 Kolom Seimbang, Tanpa Penomoran Ganda) --}}
            <section class="editorial-rule pt-7 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                    <div>
                        <span class="inline-block rounded-lg bg-pinus-soft px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-pinus-dark">Langkah Nyata</span>
                        <h2 class="mt-1.5 font-serif text-2xl sm:text-3xl font-bold text-tinta">Misi</h2>
                    </div>
                    <p class="text-sm font-semibold text-tinta-abu">Upaya bersama menghadirkan ruang baca yang hangat bagi semua kalangan.</p>
                </div>

                <ol class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($profile['misi'] as $index => $misi)
                        @php
                            $misiClean = preg_replace('/^\d+[\.\)]\s*/', '', trim((string) $misi));
                        @endphp
                        <li class="surface-card p-4 sm:p-5 flex items-start gap-3.5 text-sm sm:text-base leading-relaxed text-tinta">
                            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-pinus text-sm font-extrabold text-white shadow-sm">
                                0{{ $index + 1 }}
                            </span>
                            <span class="pt-0.5 text-tinta-abu font-medium">{{ $misiClean }}</span>
                        </li>
                    @endforeach
                </ol>
            </section>

            {{-- Informasi Layanan --}}
            <section class="editorial-rule pt-7 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                    <div>
                        <span class="inline-block rounded-lg bg-langit-soft px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-langit-dark">Untuk Semua Pengunjung</span>
                        <h2 class="mt-1.5 font-serif text-2xl sm:text-3xl font-bold text-tinta">Informasi Layanan Perpustakaan</h2>
                    </div>
                    <p class="text-sm font-semibold text-tinta-abu">Bisa langsung digunakan anak-anak, pelajar, maupun warga desa.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($profile['layanan'] as $index => $layanan)
                        @php $lt = $layananThemes[$index % 4]; @endphp
                        <div class="rounded-2xl border p-5 space-y-2.5 shadow-buku {{ $lt['card'] }}">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl font-mono text-xs font-extrabold {{ $lt['badge'] }}">
                                0{{ $index + 1 }}
                            </span>
                            <h3 class="font-serif text-lg sm:text-xl font-bold text-tinta">{{ $layanan['judul'] }}</h3>
                            <p class="text-sm leading-relaxed text-tinta-abu">{{ $layanan['deskripsi'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Alamat, Kontak, dan Jadwal Operasional (Seimbang Tinggi Kiri-Kanan) --}}
            <section class="editorial-rule pt-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <div class="lg:col-span-6 flex flex-col gap-3.5">
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-tinta">Alamat dan Kontak</h2>
                    <dl class="surface-card p-5 space-y-3.5 text-sm sm:text-base flex-1 flex flex-col justify-between">
                        <div>
                            <dt class="text-[11px] font-extrabold uppercase tracking-wide text-tinta-abu">Alamat Lengkap</dt>
                            <dd class="mt-1 leading-relaxed font-semibold text-tinta">{{ $profile['alamat'] }}</dd>
                        </div>
                        <div class="border-t border-kertas-garis pt-3 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <dt class="text-[11px] font-extrabold uppercase tracking-wide text-tinta-abu">Telepon / WhatsApp Petugas</dt>
                                <dd class="mt-1 font-bold text-pinus-dark">{{ $profile['kontak']['telepon'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-extrabold uppercase tracking-wide text-tinta-abu">Email Resmi</dt>
                                <dd class="mt-1 font-semibold text-tinta break-all">{{ $profile['kontak']['email'] }}</dd>
                            </div>
                        </div>
                    </dl>
                </div>

                <div class="lg:col-span-6 flex flex-col gap-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-serif text-2xl sm:text-3xl font-bold text-tinta">Jadwal Operasional</h2>
                        <x-open-status-badge :status="$openStatus" prefix="Saat ini " />
                    </div>
                    <div class="surface-card overflow-hidden flex-1 flex flex-col justify-between">
                        <table class="w-full text-left text-sm sm:text-base">
                            <thead class="bg-kertas-gading text-xs font-extrabold uppercase tracking-wider text-tinta-abu">
                                <tr>
                                    <th class="px-5 py-3">Hari</th>
                                    <th class="px-5 py-3 text-right">Jam Layanan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kertas-garis">
                                @foreach($profile['kontak']['jam_operasional'] as $jam)
                                    <tr>
                                        <td class="px-5 py-3 font-bold text-tinta">{{ $jam['hari'] }}</td>
                                        <td class="px-5 py-3 text-right font-semibold text-tinta-abu">{{ $jam['waktu'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="bg-pinus-soft/50 border-t border-kertas-garis px-5 py-2.5 text-xs font-semibold text-pinus-dark">
                            Datang langsung ke ruang baca atau jelajahi koleksi E-book kapan saja secara gratis.
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </article>
</x-public-layout>
