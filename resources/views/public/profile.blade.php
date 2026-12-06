<x-public-layout title="Profil Perpustakaan — Perpustakaan Desa Kampung Taman Barang">
    <article class="pb-12">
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
                <div class="max-w-3xl space-y-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="rounded-full bg-tanah px-4 py-1 text-xs font-extrabold uppercase tracking-wider text-tinta shadow-sm">
                            Profil Lembaga
                        </span>
                    </div>
                    <h1 class="font-serif text-3xl sm:text-5xl font-bold leading-tight text-white drop-shadow-sm">
                        {{ $profile['nama'] }}
                    </h1>
                    <p class="text-lg sm:text-xl font-medium leading-relaxed text-white/95 drop-shadow-sm">
                        {{ $profile['tagline'] }}
                    </p>
                </div>
            </div>
        </header>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 pt-8 space-y-12">
            <div class="rounded-2xl border border-tanah/50 bg-tanah-soft px-5 py-4 text-sm sm:text-base leading-relaxed text-tinta">
                <strong>Catatan Data:</strong> {{ $profile['catatan_placeholder'] }}
            </div>

            {{-- Identitas & Sejarah Singkat --}}
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <aside class="lg:col-span-4 surface-card overflow-hidden">
                    <div class="bg-pinus px-6 py-4 text-white">
                        <h2 class="font-serif text-xl font-bold text-white">Identitas Perpustakaan</h2>
                    </div>
                    <dl class="p-6 space-y-4 text-base">
                        <div>
                            <dt class="text-xs font-extrabold uppercase tracking-wide text-tinta-abu">Nama Resmi</dt>
                            <dd class="mt-0.5 font-bold text-tinta">{{ $profile['nama'] }}</dd>
                        </div>
                        <div class="border-t border-kertas-garis pt-3">
                            <dt class="text-xs font-extrabold uppercase tracking-wide text-tinta-abu">Status Lembaga</dt>
                            <dd class="mt-0.5 text-tinta">{{ $profile['identitas']['status_lembaga'] }}</dd>
                        </div>
                        <div class="border-t border-kertas-garis pt-3">
                            <dt class="text-xs font-extrabold uppercase tracking-wide text-tinta-abu">Tahun Berdiri</dt>
                            <dd class="mt-0.5 text-tinta">{{ $profile['identitas']['tahun_berdiri'] }}</dd>
                        </div>
                        <div class="border-t border-kertas-garis pt-3">
                            <dt class="text-xs font-extrabold uppercase tracking-wide text-tinta-abu">Pengelola</dt>
                            <dd class="mt-0.5 text-tinta">{{ $profile['identitas']['pengelola'] }}</dd>
                        </div>
                        <div class="border-t border-kertas-garis pt-3">
                            <dt class="text-xs font-extrabold uppercase tracking-wide text-tinta-abu">Nomor Pokok (NPP)</dt>
                            <dd class="mt-0.5 text-tinta">{{ $profile['identitas']['npsn_npp'] }}</dd>
                        </div>
                    </dl>
                </aside>

                <div class="lg:col-span-8 space-y-5">
                    <div>
                        <span class="inline-block rounded-lg bg-terakota-soft px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-terakota-dark">Kisah Ruang Baca</span>
                        <h2 class="mt-2 font-serif text-3xl font-bold text-tinta">Sejarah Singkat</h2>
                    </div>
                    <div class="space-y-4 text-base sm:text-lg leading-relaxed">
                        @foreach($profile['sejarah'] as $paragraf)
                            <p class="surface-card p-6 text-tinta">
                                {{ $paragraf }}
                            </p>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Visi & Misi --}}
            <section class="editorial-rule pt-12 grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-5 space-y-3">
                    <span class="inline-block rounded-lg bg-tanah-soft px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-tanah-tua">Tujuan Bersama</span>
                    <h2 class="font-serif text-3xl font-bold text-tinta">Visi</h2>
                    <blockquote class="rounded-2xl bg-tanah-soft border border-tanah/40 p-6 text-lg font-semibold leading-relaxed text-tinta">
                        {{ $profile['visi'] }}
                    </blockquote>
                </div>

                <div class="lg:col-span-7 space-y-4">
                    <span class="inline-block rounded-lg bg-pinus-soft px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-pinus-dark">Langkah Nyata</span>
                    <h2 class="font-serif text-3xl font-bold text-tinta">Misi</h2>
                    <ol class="space-y-3">
                        @foreach($profile['misi'] as $index => $misi)
                            <li class="surface-card p-5 flex items-start gap-4 text-base leading-relaxed text-tinta-abu">
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-pinus text-sm font-bold text-white">
                                    0{{ $index + 1 }}
                                </span>
                                <span>{{ $misi }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>

            {{-- Informasi Layanan --}}
            <section class="editorial-rule pt-12 space-y-6">
                <div>
                    <span class="inline-block rounded-lg bg-langit-soft px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-langit-dark">Untuk Semua Pengunjung</span>
                    <h2 class="mt-2 font-serif text-3xl font-bold text-tinta">Informasi Layanan Perpustakaan</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($profile['layanan'] as $layanan)
                        <div class="surface-card p-6 space-y-2">
                            <h3 class="font-serif text-xl font-bold text-tinta">{{ $layanan['judul'] }}</h3>
                            <p class="text-base leading-relaxed text-tinta-abu">{{ $layanan['deskripsi'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Alamat, Kontak, dan Jadwal Operasional --}}
            <section class="editorial-rule pt-12 grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-6 space-y-4">
                    <h2 class="font-serif text-3xl font-bold text-tinta">Alamat dan Kontak</h2>
                    <dl class="surface-card p-6 space-y-4 text-base">
                        <div>
                            <dt class="text-xs font-extrabold uppercase tracking-wide text-tinta-abu">Alamat Lengkap</dt>
                            <dd class="mt-1 leading-relaxed font-semibold text-tinta">{{ $profile['alamat'] }}</dd>
                        </div>
                        <div class="border-t border-kertas-garis pt-3">
                            <dt class="text-xs font-extrabold uppercase tracking-wide text-tinta-abu">Telepon / WhatsApp Petugas</dt>
                            <dd class="mt-1 font-semibold text-tinta">{{ $profile['kontak']['telepon'] }}</dd>
                        </div>
                        <div class="border-t border-kertas-garis pt-3">
                            <dt class="text-xs font-extrabold uppercase tracking-wide text-tinta-abu">Email</dt>
                            <dd class="mt-1 font-semibold text-tinta">{{ $profile['kontak']['email'] }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="lg:col-span-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-serif text-3xl font-bold text-tinta">Jadwal Operasional</h2>
                        <x-status-badge variant="tersedia">Buka Setiap Hari</x-status-badge>
                    </div>
                    <div class="surface-card overflow-hidden">
                        <table class="w-full text-left text-base">
                            <thead class="bg-kertas-gading text-xs font-extrabold uppercase tracking-wider text-tinta-abu">
                                <tr>
                                    <th class="px-5 py-3.5">Hari</th>
                                    <th class="px-5 py-3.5 text-right">Jam Layanan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kertas-garis">
                                @foreach($profile['kontak']['jam_operasional'] as $jam)
                                    <tr>
                                        <td class="px-5 py-3.5 font-bold text-tinta">{{ $jam['hari'] }}</td>
                                        <td class="px-5 py-3.5 text-right font-semibold text-tinta-abu">{{ $jam['waktu'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </article>
</x-public-layout>
