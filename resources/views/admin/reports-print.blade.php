<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Laporan — {{ $profile['nama'] }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="bg-kertas-putih text-tinta p-6 sm:p-10 max-w-5xl mx-auto space-y-6">
    <div class="no-print flex flex-wrap items-center justify-between gap-3 border-b border-kertas-garis pb-4">
        <a href="{{ route('admin.reports', ['start_date' => $startDate, 'end_date' => $endDate, 'tab' => $activeTab]) }}" class="btn-secondary">
            Kembali ke Laporan
        </a>
        <button type="button" onclick="window.print()" class="btn-primary">
            Cetak / Simpan sebagai PDF
        </button>
    </div>

    <header class="border-b-2 border-tinta pb-4 space-y-1">
        <h1 class="font-serif text-2xl font-bold">{{ $profile['nama'] }}</h1>
        <p class="text-sm text-tinta-abu">{{ $profile['alamat'] }}</p>
        <p class="text-sm font-semibold pt-2">
            Laporan {{ $activeTab === 'donasi' ? 'Rekap Donasi Buku' : 'Sirkulasi Peminjaman & Pengembalian' }}
            — Periode {{ $startDate }} s.d. {{ $endDate }}
        </p>
    </header>

    @if($activeTab === 'donasi')
        <table class="w-full border-collapse text-sm">
            <thead>
                <tr class="border-b-2 border-tinta text-left">
                    <th class="py-2 pr-3">Nama Donatur</th>
                    <th class="py-2 pr-3">Judul Buku</th>
                    <th class="py-2 pr-3">Jumlah</th>
                    <th class="py-2 pr-3">Tanggal Donasi</th>
                    <th class="py-2">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-kertas-garis">
                @forelse($donations as $d)
                    <tr>
                        <td class="py-2 pr-3 font-medium">{{ $d['nama_donatur'] }}</td>
                        <td class="py-2 pr-3">{{ $d['judul_buku'] }}</td>
                        <td class="py-2 pr-3 font-mono">{{ $d['jumlah_buku'] }} eks</td>
                        <td class="py-2 pr-3">{{ $d['tanggal_donasi'] }}</td>
                        <td class="py-2">{{ $d['keterangan'] }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-4 text-center text-tinta-abu">Tidak ada data donasi pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    @else
        <table class="w-full border-collapse text-sm">
            <thead>
                <tr class="border-b-2 border-tinta text-left">
                    <th class="py-2 pr-3">ID Pinjam</th>
                    <th class="py-2 pr-3">Pengunjung</th>
                    <th class="py-2 pr-3">Judul Buku</th>
                    <th class="py-2 pr-3">Tgl Pinjam</th>
                    <th class="py-2 pr-3">Jatuh Tempo</th>
                    <th class="py-2 pr-3">Tgl Kembali</th>
                    <th class="py-2">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-kertas-garis">
                @forelse($loans as $loan)
                    <tr>
                        <td class="py-2 pr-3 font-mono text-xs">{{ $loan['id_peminjaman'] }}</td>
                        <td class="py-2 pr-3">{{ $loan['pengunjung'] }}</td>
                        <td class="py-2 pr-3 font-medium">{{ $loan['judul_buku'] }}</td>
                        <td class="py-2 pr-3">{{ $loan['tanggal_pinjam'] }}</td>
                        <td class="py-2 pr-3">{{ $loan['tanggal_kembali'] }}</td>
                        <td class="py-2 pr-3">{{ $loan['tanggal_dikembalikan'] ?? '-' }}</td>
                        <td class="py-2">{{ $loan['status'] }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-4 text-center text-tinta-abu">Tidak ada transaksi sirkulasi pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif
</body>
</html>
