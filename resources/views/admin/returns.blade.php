<x-admin-layout title="Pengembalian Buku — Administrasi Perpustakaan" heading="Pengembalian Buku">
    <div
        x-data="{
            activeLoans: @js($activeLoans),
            loanSearch: @js($activeLoans->first()['id_peminjaman'] ?? ''),
            returnDate: '{{ date('Y-m-d') }}',
            finePerDay: {{ (int) $finePerDay }},
            get matchedLoan() {
                const q = this.loanSearch.trim().toLowerCase();
                if (!q) return null;
                return this.activeLoans.find(l =>
                    l.id_peminjaman.toLowerCase().includes(q)
                    || l.pengunjung.toLowerCase().includes(q)
                    || l.judul_buku.toLowerCase().includes(q)
                ) || null;
            },
            get computedOverdueDays() {
                if (!this.matchedLoan || !this.returnDate || !this.matchedLoan.tanggal_kembali) return 0;
                const due = new Date(this.matchedLoan.tanggal_kembali + 'T00:00:00');
                const ret = new Date(this.returnDate + 'T00:00:00');
                const diff = Math.floor((ret - due) / 86400000);
                return diff > 0 ? diff : 0;
            }
        }"
        class="space-y-6"
    >
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Pencarian ID Peminjaman & Konfirmasi Pengembalian --}}
            <section class="lg:col-span-5 surface-card p-5 space-y-4">
                <div class="border-b border-kertas-garis pb-3">
                    <h2 class="font-serif text-lg font-semibold text-tinta">Proses Pengembalian</h2>
                    <p class="text-xs text-tinta-abu">Cari ID peminjaman aktif, nama pengunjung, atau judul buku</p>
                </div>

                <x-form-field label="Cari Peminjaman Aktif" for="ret-search">
                    <input id="ret-search" type="search" x-model="loanSearch" placeholder="Contoh: PJM-2026-001" class="input-editorial font-mono">
                </x-form-field>

                <template x-if="matchedLoan">
                    <form method="POST" action="{{ route('admin.returns.store') }}" class="space-y-4 border-t border-kertas-garis pt-4">
                        @csrf
                        <input type="hidden" name="loan_id" :value="matchedLoan.id">

                        <div class="rounded-md bg-kertas p-4 space-y-2 text-sm border border-kertas-garis">
                            <p class="font-mono text-xs text-pinus-dark" x-text="matchedLoan.id_peminjaman"></p>
                            <p class="font-semibold text-tinta" x-text="matchedLoan.judul_buku"></p>
                            <p class="text-xs text-tinta-abu">Peminjam: <span class="text-tinta" x-text="matchedLoan.pengunjung"></span></p>
                            <p class="text-xs text-tinta-abu">Jatuh tempo: <span class="text-tinta" x-text="matchedLoan.tanggal_kembali"></span></p>
                            <div class="pt-1">
                                <span
                                    class="inline-flex items-center rounded border px-2 py-0.5 text-xs font-medium"
                                    :class="computedOverdueDays > 0
                                        ? 'bg-status-terbatasBg text-status-terbatas border-status-terbatas/30'
                                        : 'bg-status-tersediaBg text-status-tersedia border-status-tersedia/30'"
                                >
                                    <span x-text="computedOverdueDays > 0 ? `Terlambat ${computedOverdueDays} hari` : 'Tidak terlambat'"></span>
                                </span>
                            </div>
                        </div>

                        <template x-if="computedOverdueDays > 0">
                            <div class="rounded-md border border-tanah/60 bg-tanah-soft/60 p-3.5 text-xs leading-relaxed text-tinta">
                                <strong>Denda Keterlambatan:</strong> Terlambat <strong x-text="computedOverdueDays"></strong> hari &times; Rp {{ number_format($finePerDay, 0, ',', '.') }}/hari =
                                <strong x-text="'Rp ' + (computedOverdueDays * finePerDay).toLocaleString('id-ID')"></strong> (otomatis dicatat ke halaman Denda).
                            </div>
                        </template>

                        <x-form-field label="Tanggal Pengembalian" for="ret-date" :required="true">
                            <input id="ret-date" name="tanggal_dikembalikan" type="date" x-model="returnDate" required class="input-editorial">
                        </x-form-field>

                        <x-form-field label="Catatan Kondisi Buku" for="ret-notes">
                            <input id="ret-notes" name="keterangan" type="text" placeholder="Baik / lengkap" class="input-editorial">
                        </x-form-field>

                        <button type="submit" class="btn-primary w-full">
                            Konfirmasi Pengembalian
                        </button>
                    </form>
                </template>

                <template x-if="!matchedLoan">
                    <div class="rounded-md border border-kertas-garis bg-kertas p-4 text-xs text-tinta-abu">
                        Tidak ada peminjaman aktif yang cocok dengan pencarian Anda.
                    </div>
                </template>
            </section>

            {{-- Riwayat Pengembalian --}}
            <section class="lg:col-span-7 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-serif text-lg font-semibold text-tinta">Daftar Riwayat Pengembalian</h2>
                    <a href="{{ route('admin.fines') }}" class="text-xs font-medium text-pinus-dark hover:underline">Lihat Halaman Denda</a>
                </div>

                <x-data-table :headers="['ID Pinjam', 'Pengunjung', 'Judul Buku', 'Tgl Kembali', 'Keterlambatan', 'Denda']">
                    @forelse($returns as $ret)
                        <tr class="hover:bg-kertas-gading/35">
                            <td class="px-4 py-3 font-mono text-xs text-tinta">{{ $ret['id_peminjaman'] }}</td>
                            <td class="px-4 py-3 text-tinta">{{ $ret['pengunjung'] }}</td>
                            <td class="px-4 py-3 font-medium text-tinta">{{ $ret['judul_buku'] }}</td>
                            <td class="px-4 py-3 text-tinta-abu whitespace-nowrap">{{ $ret['tanggal_dikembalikan'] }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($ret['hari_terlambat'] > 0)
                                    <x-status-badge variant="terbatas">{{ $ret['status_keterlambatan'] }}</x-status-badge>
                                @else
                                    <x-status-badge variant="tersedia">{{ $ret['status_keterlambatan'] }}</x-status-badge>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-tinta-abu whitespace-nowrap">
                                {{ $ret['nominal_denda'] > 0 ? 'Rp ' . number_format($ret['nominal_denda'], 0, ',', '.') : 'Rp 0' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-xs text-tinta-abu">Belum ada riwayat pengembalian tercatat.</td>
                        </tr>
                    @endforelse
                </x-data-table>
            </section>
        </div>
    </div>
</x-admin-layout>
