<x-admin-layout title="Denda Keterlambatan — Administrasi Perpustakaan" heading="Denda Keterlambatan">
    <div class="space-y-6">
        <x-data-table :headers="['ID Denda', 'ID Peminjaman', 'Pengunjung', 'Judul Buku', 'Hari Terlambat', 'Nominal', 'Status Pembayaran', 'Aksi']">
            @forelse($fines as $fine)
                <tr class="hover:bg-kertas-gading/35">
                    <td class="px-4 py-3 font-mono text-xs text-tinta">{{ $fine['id_denda'] }}</td>
                    <td class="px-4 py-3 font-mono text-xs text-tinta-abu">{{ $fine['id_peminjaman'] }}</td>
                    <td class="px-4 py-3 text-tinta">{{ $fine['pengunjung'] }}</td>
                    <td class="px-4 py-3 font-medium text-tinta">{{ $fine['judul_buku'] }}</td>
                    <td class="px-4 py-3 font-mono text-tinta">{{ $fine['hari_terlambat'] }} hari</td>
                    <td class="px-4 py-3 font-medium text-tinta whitespace-nowrap">Rp {{ number_format($fine['nominal'], 0, ',', '.') }}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        @if($fine['status_pembayaran'] === 'lunas')
                            <x-status-badge variant="tersedia">Lunas</x-status-badge>
                        @else
                            <x-status-badge variant="terbatas">Belum dibayar</x-status-badge>
                        @endif
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        @if($fine['status_pembayaran'] === 'lunas')
                            <span class="text-xs text-tinta-abu">Lunas {{ $fine['tanggal_lunas'] }}</span>
                        @else
                            <form method="POST" action="{{ route('admin.fines.mark-paid', $fine['id']) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-xs font-medium text-pinus-dark hover:underline">
                                    Tandai Lunas
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-4 py-6 text-center text-xs text-tinta-abu">Belum ada catatan denda keterlambatan.</td>
                </tr>
            @endforelse
        </x-data-table>
    </div>
</x-admin-layout>
