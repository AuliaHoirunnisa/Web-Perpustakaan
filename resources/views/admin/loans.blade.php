<x-admin-layout title="Peminjaman Buku — Administrasi Perpustakaan" heading="Peminjaman Buku">
    <div
        x-data="{
            loans: @js($loans),
            receiptModal: false,
            selectedReceipt: null,
            openReceipt(loan) {
                this.selectedReceipt = loan;
                this.receiptModal = true;
            }
        }"
        class="space-y-6"
    >
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Form Peminjaman --}}
            <section class="lg:col-span-5 surface-card p-5 space-y-4">
                <div class="border-b border-kertas-garis pb-3">
                    <h2 class="font-serif text-lg font-semibold text-tinta">Catat Peminjaman Baru</h2>
                    <p class="text-xs text-tinta-abu">Stok buku fisik otomatis berkurang saat transaksi disimpan</p>
                </div>

                <form method="POST" action="{{ route('admin.loans.store') }}" class="space-y-4">
                    @csrf
                    <x-form-field label="Nama Pengunjung" for="loan-visitor-name" :required="true">
                        <input
                            id="loan-visitor-name"
                            name="visitor_name"
                            type="text"
                            list="daftar-pengunjung"
                            value="{{ old('visitor_name') }}"
                            required
                            placeholder="Ketik nama pengunjung, mis. Budi Santoso"
                            class="input-editorial"
                        >
                        <datalist id="daftar-pengunjung">
                            @foreach($visitors as $v)
                                <option value="{{ $v->nama }}"></option>
                            @endforeach
                        </datalist>
                    </x-form-field>

                    <x-form-field label="Pilih Buku" for="loan-book" :required="true">
                        <select id="loan-book" name="book_id" required class="input-editorial">
                            <option value="">-- Pilih buku fisik --</option>
                            @foreach($books as $b)
                                <option value="{{ $b->id }}" {{ (string) old('book_id') === (string) $b->id ? 'selected' : '' }}>
                                    {{ $b->kode_buku }} — {{ $b->judul }} (Stok: {{ $b->stok }})
                                </option>
                            @endforeach
                        </select>
                    </x-form-field>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-form-field label="Tanggal Pinjam" for="loan-date" :required="true">
                            <input id="loan-date" name="tanggal_pinjam" type="date" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required class="input-editorial">
                        </x-form-field>
                        <x-form-field label="Tanggal Pengembalian" for="due-date" :required="true">
                            <input id="due-date" name="tanggal_kembali_rencana" type="date" value="{{ old('tanggal_kembali_rencana', date('Y-m-d', strtotime('+7 days'))) }}" required class="input-editorial">
                        </x-form-field>
                    </div>

                    <x-form-field label="Keterangan" for="loan-notes">
                        <textarea id="loan-notes" name="keterangan" rows="2" placeholder="Catatan kondisi buku atau keperluan pinjam..." class="input-editorial">{{ old('keterangan') }}</textarea>
                    </x-form-field>

                    <button type="submit" class="btn-primary w-full">
                        Simpan Peminjaman
                    </button>
                </form>
            </section>

            {{-- Daftar Peminjaman Aktif & Bukti Peminjaman --}}
            <section class="lg:col-span-7 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-serif text-lg font-semibold text-tinta">Daftar Peminjaman Aktif</h2>
                    <x-status-badge variant="neutral">{{ count($loans) }} transaksi</x-status-badge>
                </div>

                <x-data-table :headers="['ID Pinjam', 'Pengunjung', 'Buku', 'Jatuh Tempo', 'Status', 'Bukti']">
                    <template x-for="loan in loans" :key="loan.id_peminjaman">
                        <tr class="hover:bg-kertas-gading/35">
                            <td class="px-4 py-3 font-mono text-xs text-tinta" x-text="loan.id_peminjaman"></td>
                            <td class="px-4 py-3 text-tinta" x-text="loan.pengunjung"></td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-tinta" x-text="loan.judul_buku"></p>
                                <p class="font-mono text-xs text-tinta-abu" x-text="loan.kode_buku"></p>
                            </td>
                            <td class="px-4 py-3 text-tinta-abu whitespace-nowrap" x-text="loan.tanggal_kembali"></td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded border px-2 py-0.5 text-xs font-medium"
                                    :class="loan.hari_terlambat > 0
                                        ? 'bg-status-terbatasBg text-status-terbatas border-status-terbatas/30'
                                        : 'bg-status-tersediaBg text-status-tersedia border-status-tersedia/30'"
                                >
                                    <span x-text="loan.status"></span>
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <button type="button" @click="openReceipt(loan)" class="text-xs font-medium text-pinus-dark hover:underline">
                                    Lihat Bukti
                                </button>
                            </td>
                        </tr>
                    </template>
                </x-data-table>
            </section>
        </div>

        <x-modal name="receiptModal" title="Bukti Peminjaman Buku" max-width="max-w-lg">
            <template x-if="selectedReceipt">
                <div class="space-y-4">
                    <div class="rounded-md border border-kertas-garis bg-kertas p-5 space-y-3 text-sm">
                        <div class="border-b border-kertas-garis pb-2 flex items-center justify-between">
                            <div>
                                <p class="font-serif font-semibold text-tinta">Perpustakaan Desa Kampung Taman Barang</p>
                                <p class="text-xs text-tinta-abu">Bukti Peminjaman Buku</p>
                            </div>
                            <span class="font-mono text-xs font-semibold text-pinus-dark" x-text="selectedReceipt.id_peminjaman"></span>
                        </div>
                        <dl class="space-y-2 text-xs sm:text-sm">
                            <div class="flex justify-between gap-4"><dt class="text-tinta-abu">Pengunjung</dt><dd class="font-medium text-tinta text-right" x-text="selectedReceipt.pengunjung"></dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-tinta-abu">Judul Buku</dt><dd class="font-medium text-tinta text-right" x-text="selectedReceipt.judul_buku"></dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-tinta-abu">Tanggal Pinjam</dt><dd class="text-tinta" x-text="selectedReceipt.tanggal_pinjam"></dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-tinta-abu">Batas Kembali</dt><dd class="font-semibold text-tinta" x-text="selectedReceipt.tanggal_kembali"></dd></div>
                        </dl>
                    </div>
                    <div class="flex justify-end gap-3">
                        <button type="button" @click="receiptModal = false" class="btn-secondary">Tutup</button>
                        <button type="button" @click="window.print()" class="btn-primary">
                            Cetak Bukti
                        </button>
                    </div>
                </div>
            </template>
        </x-modal>
    </div>
</x-admin-layout>
