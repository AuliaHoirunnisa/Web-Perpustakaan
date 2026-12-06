<x-admin-layout title="Laporan Aktivitas — Administrasi Perpustakaan" heading="Laporan Aktivitas Perpustakaan">
    <div x-data="{ activeTab: @js($activeTab), startDate: @js($startDate), endDate: @js($endDate) }" class="space-y-6">
        <form method="GET" action="{{ route('admin.reports') }}" class="surface-card p-4 sm:p-5 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <input type="hidden" name="tab" :value="activeTab">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <x-form-field label="Dari Tanggal" for="rep-start">
                    <input id="rep-start" name="start_date" type="date" x-model="startDate" class="input-editorial">
                </x-form-field>
                <x-form-field label="Sampai Tanggal" for="rep-end">
                    <input id="rep-end" name="end_date" type="date" x-model="endDate" class="input-editorial">
                </x-form-field>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="submit" class="btn-secondary">
                    Terapkan Filter
                </button>
                <a
                    :href="`{{ route('admin.reports.export-csv') }}?start_date=${startDate}&end_date=${endDate}&tab=${activeTab}`"
                    class="btn-secondary"
                >
                    Unduh Excel (CSV)
                </a>
                <a
                    :href="`{{ route('admin.reports.print') }}?start_date=${startDate}&end_date=${endDate}&tab=${activeTab}`"
                    target="_blank"
                    rel="noopener"
                    class="btn-primary"
                >
                    Cetak / Simpan PDF
                </a>
            </div>
        </form>

        {{-- Tab Jenis Laporan --}}
        <div class="border-b border-kertas-garis flex flex-wrap gap-2" role="tablist" aria-label="Jenis Laporan">
            <button
                type="button"
                role="tab"
                @click="activeTab = 'sirkulasi'"
                :class="activeTab === 'sirkulasi' ? 'border-pinus text-pinus-dark font-semibold' : 'border-transparent text-tinta-abu hover:text-tinta'"
                class="border-b-2 px-4 py-2.5 text-sm"
            >
                Sirkulasi Peminjaman & Pengembalian ({{ count($loans) }})
            </button>
            <button
                type="button"
                role="tab"
                @click="activeTab = 'donasi'"
                :class="activeTab === 'donasi' ? 'border-pinus text-pinus-dark font-semibold' : 'border-transparent text-tinta-abu hover:text-tinta'"
                class="border-b-2 px-4 py-2.5 text-sm"
            >
                Rekap Donasi Buku ({{ count($donations) }})
            </button>
        </div>

        <div x-show="activeTab === 'sirkulasi'" class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-serif text-lg font-semibold text-tinta">Rekap Sirkulasi ({{ $startDate }} s.d. {{ $endDate }})</h2>
                <x-status-badge variant="neutral">{{ count($loans) }} transaksi</x-status-badge>
            </div>
            <x-data-table :headers="['ID Pinjam', 'Pengunjung', 'Judul Buku', 'Tanggal Pinjam', 'Jatuh Tempo', 'Tanggal Kembali', 'Status']">
                @forelse($loans as $loan)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs">{{ $loan['id_peminjaman'] }}</td>
                        <td class="px-4 py-3">{{ $loan['pengunjung'] }}</td>
                        <td class="px-4 py-3 font-medium">{{ $loan['judul_buku'] }}</td>
                        <td class="px-4 py-3 text-tinta-abu">{{ $loan['tanggal_pinjam'] }}</td>
                        <td class="px-4 py-3 text-tinta-abu">{{ $loan['tanggal_kembali'] }}</td>
                        <td class="px-4 py-3 text-tinta-abu">{{ $loan['tanggal_dikembalikan'] ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $loan['status'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-xs text-tinta-abu">Tidak ada transaksi sirkulasi pada periode ini.</td>
                    </tr>
                @endforelse
            </x-data-table>
        </div>

        <div x-show="activeTab === 'donasi'" x-cloak class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-serif text-lg font-semibold text-tinta">Rekap Donasi Buku ({{ $startDate }} s.d. {{ $endDate }})</h2>
                <x-status-badge variant="neutral">{{ count($donations) }} donasi</x-status-badge>
            </div>
            <x-data-table :headers="['Nama Donatur', 'Judul Buku', 'Jumlah', 'Tanggal Donasi', 'Keterangan']">
                @forelse($donations as $d)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $d['nama_donatur'] }}</td>
                        <td class="px-4 py-3">{{ $d['judul_buku'] }}</td>
                        <td class="px-4 py-3 font-mono">{{ $d['jumlah_buku'] }} eks</td>
                        <td class="px-4 py-3 text-tinta-abu">{{ $d['tanggal_donasi'] }}</td>
                        <td class="px-4 py-3 text-tinta-abu">{{ $d['keterangan'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-xs text-tinta-abu">Tidak ada donasi tercatat pada periode ini.</td>
                    </tr>
                @endforelse
            </x-data-table>
        </div>
    </div>
</x-admin-layout>
