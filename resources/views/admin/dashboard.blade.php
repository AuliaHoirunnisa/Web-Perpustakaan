<x-admin-layout title="Dashboard Admin — Perpustakaan Desa Kampung Taman Barang" heading="Dashboard Admin & Petugas">
    {{-- Ringkasan 5 Metrik Utama --}}
    <section aria-label="Ringkasan Data Perpustakaan" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        @foreach($summary['metrics'] as $metric)
            <div class="surface-card p-4 space-y-1.5">
                <p class="text-xs font-medium text-tinta-abu">{{ $metric['label'] }}</p>
                <p class="font-serif text-2xl font-semibold text-tinta">{{ $metric['nilai'] }}</p>
                <p class="text-[11px] text-tanah-tua font-medium">{{ $metric['keterangan'] }}</p>
            </div>
        @endforeach
    </section>

    {{-- Statistik Peminjaman 6 Bulan Terakhir & Kategori Buku Terbanyak --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 surface-card p-5 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-kertas-garis pb-3">
                <div>
                    <h2 class="font-serif text-lg font-semibold text-tinta">Statistik Peminjaman 6 Bulan Terakhir</h2>
                    <p class="text-xs text-tinta-abu">Perbandingan jumlah transaksi peminjaman per bulan</p>
                </div>
            </div>

            @php
                $maxLoan = max(array_column($summary['six_month_loans'], 'jumlah')) ?: 1;
            @endphp

            <div class="grid grid-cols-6 gap-3 items-end h-48 pt-4">
                @foreach($summary['six_month_loans'] as $item)
                    @php
                        $heightPercent = $item['jumlah'] > 0 ? max(8, round(($item['jumlah'] / $maxLoan) * 100)) : 0;
                    @endphp
                    <div class="flex flex-col items-center justify-end h-full gap-2">
                        <span class="font-mono text-xs font-medium text-tinta">{{ $item['jumlah'] }}</span>
                        <div class="w-full max-w-[44px] bg-kertas-gading rounded-t flex items-end h-32 overflow-hidden border border-kertas-garis/70">
                            <div
                                class="w-full bg-pinus transition-all"
                                style="height: {{ $heightPercent }}%"
                                title="{{ $item['bulan'] }}: {{ $item['jumlah'] }} transaksi"
                            ></div>
                        </div>
                        <span class="text-xs font-medium text-tinta-abu">{{ $item['bulan'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-5 surface-card p-5 space-y-4">
            <div class="flex items-center justify-between gap-2 border-b border-kertas-garis pb-3">
                <div>
                    <h2 class="font-serif text-lg font-semibold text-tinta">Kategori Buku Terbanyak</h2>
                    <p class="text-xs text-tinta-abu">Sebaran koleksi berdasarkan kategori</p>
                </div>
            </div>

            <div class="space-y-3.5">
                @forelse($summary['top_categories'] as $cat)
                    <div class="space-y-1">
                        <div class="flex items-center justify-between text-xs sm:text-sm">
                            <span class="font-medium text-tinta">{{ $cat['kategori'] }}</span>
                            <span class="text-tinta-abu">{{ $cat['jumlah_buku'] }} judul ({{ $cat['persen'] }}%)</span>
                        </div>
                        <div class="h-2 w-full rounded bg-kertas-gading overflow-hidden">
                            <div class="h-full bg-tanah" style="width: {{ $cat['persen'] }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-tinta-abu">Belum ada data kategori buku.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Peminjaman Terbaru, Pengembalian Terbaru, dan Jam Operasional --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 surface-card p-5 space-y-4">
            <div class="flex items-center justify-between border-b border-kertas-garis pb-3">
                <h2 class="font-serif text-lg font-semibold text-tinta">Peminjaman Terbaru</h2>
                <a href="{{ route('admin.loans') }}" class="text-xs font-medium text-pinus-dark hover:underline">Kelola</a>
            </div>
            <ul class="divide-y divide-kertas-garis text-sm">
                @forelse($loans as $loan)
                    <li class="py-2.5 space-y-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-xs text-tinta-abu">{{ $loan['id_peminjaman'] }}</span>
                            <span class="text-xs text-tinta-abu">{{ $loan['tanggal_pinjam'] }}</span>
                        </div>
                        <p class="font-medium text-tinta">{{ $loan['judul_buku'] }}</p>
                        <p class="text-xs text-tinta-abu">{{ $loan['pengunjung'] }}</p>
                    </li>
                @empty
                    <li class="py-3 text-xs text-tinta-abu">Belum ada transaksi peminjaman.</li>
                @endforelse
            </ul>
        </div>

        <div class="lg:col-span-4 surface-card p-5 space-y-4">
            <div class="flex items-center justify-between border-b border-kertas-garis pb-3">
                <h2 class="font-serif text-lg font-semibold text-tinta">Pengembalian Terbaru</h2>
                <a href="{{ route('admin.returns') }}" class="text-xs font-medium text-pinus-dark hover:underline">Kelola</a>
            </div>
            <ul class="divide-y divide-kertas-garis text-sm">
                @forelse($returns as $ret)
                    <li class="py-2.5 space-y-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-xs text-tinta-abu">{{ $ret['id_peminjaman'] }}</span>
                            <span class="text-xs text-tinta-abu">{{ $ret['tanggal_dikembalikan'] }}</span>
                        </div>
                        <p class="font-medium text-tinta">{{ $ret['judul_buku'] }}</p>
                        <p class="text-xs text-tinta-abu">{{ $ret['status_keterlambatan'] }}</p>
                    </li>
                @empty
                    <li class="py-3 text-xs text-tinta-abu">Belum ada riwayat pengembalian.</li>
                @endforelse
            </ul>
        </div>

        <div class="lg:col-span-4 surface-card p-5 space-y-4">
            <div class="flex items-center justify-between border-b border-kertas-garis pb-3">
                <h2 class="font-serif text-lg font-semibold text-tinta">Jam Operasional</h2>
                @if(auth()->user()?->isAdmin())
                    <a href="{{ route('admin.profile') }}" class="text-xs font-medium text-pinus-dark hover:underline">Ubah Profil</a>
                @endif
            </div>
            <dl class="space-y-2.5 text-sm">
                @foreach($profile['kontak']['jam_operasional'] as $jam)
                    <div class="flex items-baseline justify-between gap-3 border-b border-kertas-garis/60 pb-2">
                        <dt class="text-tinta-abu">{{ $jam['hari'] }}</dt>
                        <dd class="font-medium text-tinta text-right">{{ $jam['waktu'] }}</dd>
                    </div>
                @endforeach
            </dl>
            <p class="text-xs text-tinta-abu">
                Jadwal layanan ruang baca Perpustakaan Desa Kampung Taman Barang.
            </p>
        </div>
    </section>
</x-admin-layout>
