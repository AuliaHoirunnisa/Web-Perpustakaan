<x-admin-layout title="History Pencarian Asisten LLM — Administrasi Perpustakaan" heading="History Pencarian Asisten LLM">
    <div
        x-data="{
            items: @js($history),
            keyword: '',
            dateFilter: '',
            statusFilter: 'semua',
            detailModal: false,
            activeItem: null,
            followupNote: '',
            followupStatus: 'Sudah ditindaklanjuti',
            formAction: '',
            get filteredItems() {
                const q = this.keyword.trim().toLowerCase();
                return this.items.filter(item => {
                    const matchQ = !q
                        || item.pertanyaan.toLowerCase().includes(q)
                        || item.kata_kunci.toLowerCase().includes(q);
                    const matchDate = !this.dateFilter || item.tanggal === this.dateFilter;
                    const matchStatus = this.statusFilter === 'semua' || item.status === this.statusFilter;
                    return matchQ && matchDate && matchStatus;
                });
            },
            get pendingCount() {
                return this.items.filter(i => i.status === 'Belum ditindaklanjuti').length;
            },
            get doneCount() {
                return this.items.filter(i => i.status === 'Sudah ditindaklanjuti').length;
            },
            openDetail(item) {
                this.activeItem = item;
                this.followupNote = item.catatan_petugas || '';
                this.followupStatus = item.status;
                this.formAction = `{{ url('/admin/history-asisten') }}/${item.id}`;
                this.detailModal = true;
            }
        }"
        class="space-y-6"
    >
        <div class="rounded-md border border-kertas-garis bg-kertas-putih px-4 py-3 text-xs sm:text-sm leading-relaxed text-tinta-abu">
            Halaman ini khusus mencatat <strong class="text-tinta">pencarian buku fisik yang belum menemukan hasil</strong> di Asisten Perpustakaan sebagai bahan evaluasi pengadaan koleksi.
        </div>

        {{-- Ringkasan 3 Metrik History Pencarian --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="surface-card p-4 space-y-1">
                <p class="text-xs font-medium text-tinta-abu">Total Pencarian Tidak Ditemukan</p>
                <p class="font-serif text-2xl font-semibold text-tinta" x-text="items.length"></p>
            </div>
            <div class="surface-card p-4 space-y-1">
                <p class="text-xs font-medium text-tinta-abu">Belum Ditindaklanjuti</p>
                <p class="font-serif text-2xl font-semibold text-status-kosong" x-text="pendingCount"></p>
            </div>
            <div class="surface-card p-4 space-y-1">
                <p class="text-xs font-medium text-tinta-abu">Sudah Ditindaklanjuti</p>
                <p class="font-serif text-2xl font-semibold text-status-tersedia" x-text="doneCount"></p>
            </div>
        </div>

        {{-- Filter Tanggal, Kata Kunci, Status --}}
        <div class="surface-card p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="llm-keyword" class="block text-xs font-semibold uppercase tracking-wide text-tinta-abu mb-1">
                    Cari Kata Kunci / Pertanyaan
                </label>
                <input id="llm-keyword" type="search" x-model="keyword" placeholder="Contoh: robotika, budidaya..." class="input-editorial">
            </div>
            <div>
                <label for="llm-date" class="block text-xs font-semibold uppercase tracking-wide text-tinta-abu mb-1">
                    Filter Tanggal
                </label>
                <input id="llm-date" type="date" x-model="dateFilter" class="input-editorial">
            </div>
            <div>
                <label for="llm-status" class="block text-xs font-semibold uppercase tracking-wide text-tinta-abu mb-1">
                    Filter Status Tindak Lanjut
                </label>
                <select id="llm-status" x-model="statusFilter" class="input-editorial">
                    <option value="semua">Semua Status</option>
                    <option value="Belum ditindaklanjuti">Belum ditindaklanjuti</option>
                    <option value="Sudah ditindaklanjuti">Sudah ditindaklanjuti</option>
                </select>
            </div>
        </div>

        {{-- Tabel Riwayat Pencarian --}}
        <div x-show="filteredItems.length > 0">
            <x-data-table :headers="['Tanggal', 'Pertanyaan Pengunjung', 'Kata Kunci', 'Alternatif E-book', 'Status', 'Aksi']">
                <template x-for="item in filteredItems" :key="item.id">
                    <tr class="hover:bg-kertas-gading/35">
                        <td class="px-4 py-3 text-xs text-tinta-abu whitespace-nowrap" x-text="item.tanggal"></td>
                        <td class="px-4 py-3 font-medium text-tinta" x-text="item.pertanyaan"></td>
                        <td class="px-4 py-3 font-mono text-xs text-tinta-abu" x-text="item.kata_kunci"></td>
                        <td class="px-4 py-3 text-xs text-tinta-abu" x-text="item.alternatif_ebook"></td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span
                                class="inline-flex items-center rounded border px-2.5 py-0.5 text-xs font-medium"
                                :class="item.status === 'Sudah ditindaklanjuti'
                                    ? 'bg-status-tersediaBg text-status-tersedia border-status-tersedia/30'
                                    : 'bg-status-kosongBg text-status-kosong border-status-kosong/30'"
                                x-text="item.status"
                            ></span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <button type="button" @click="openDetail(item)" class="text-xs font-medium text-pinus-dark hover:underline">
                                Detail & Tindak Lanjut
                            </button>
                        </td>
                    </tr>
                </template>
            </x-data-table>
        </div>

        <div x-show="filteredItems.length === 0" x-cloak>
            <x-empty-state title="Tidak ada catatan pencarian yang cocok" description="Coba hapus filter tanggal atau ubah kata kunci pencarian." />
        </div>

        {{-- Modal Detail & Form Tindak Lanjut --}}
        <x-modal name="detailModal" title="Detail & Tindak Lanjut Evaluasi Koleksi">
            <template x-if="activeItem">
                <form method="POST" :action="formAction" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="rounded-md border border-kertas-garis bg-kertas p-4 space-y-2 text-sm">
                        <p class="text-xs text-tinta-abu">Tanggal tercatat: <span class="text-tinta font-medium" x-text="activeItem.tanggal"></span></p>
                        <p class="font-serif text-lg font-semibold text-tinta" x-text="activeItem.pertanyaan"></p>
                        <p class="text-xs text-tinta-abu">
                            Hasil Fisik: <strong class="text-tinta" x-text="activeItem.hasil_fisik"></strong> &middot;
                            Alternatif E-book: <strong class="text-tinta" x-text="activeItem.alternatif_ebook"></strong>
                        </p>
                    </div>

                    <x-form-field label="Status Tindak Lanjut" for="tl-status">
                        <select id="tl-status" name="status_tindak_lanjut" x-model="followupStatus" class="input-editorial">
                            <option value="Belum ditindaklanjuti">Belum ditindaklanjuti</option>
                            <option value="Sudah ditindaklanjuti">Sudah ditindaklanjuti</option>
                        </select>
                    </x-form-field>

                    <x-form-field label="Catatan Tindak Lanjut Pustakawan" for="tl-note">
                        <textarea id="tl-note" name="catatan_petugas" rows="3" x-model="followupNote" placeholder="Contoh: Diusulkan untuk pembelian buku baru atau penambahan E-book..." class="input-editorial"></textarea>
                    </x-form-field>

                    <div class="flex justify-end gap-3 border-t border-kertas-garis pt-4">
                        <button type="button" @click="detailModal = false" class="btn-secondary">Tutup</button>
                        <button type="submit" class="btn-primary">Simpan Tindak Lanjut</button>
                    </div>
                </form>
            </template>
        </x-modal>
    </div>
</x-admin-layout>
