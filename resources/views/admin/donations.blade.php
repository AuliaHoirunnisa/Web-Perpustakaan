<x-admin-layout title="Donasi Buku — Administrasi Perpustakaan" heading="Donasi Buku">
    <div
        x-data="{
            donations: @js($donations),
            formModal: false,
            deleteModal: false,
            isEdit: false,
            activeDonation: null,
            formAction: @js(route('admin.donations.store')),
            deleteAction: '',
            form: { nama_donatur: '', judul_buku: '', jumlah_buku: '1', tanggal_donasi: '{{ date('Y-m-d') }}', keterangan: '' },
            openAdd() {
                this.isEdit = false;
                this.formAction = @js(route('admin.donations.store'));
                this.form = { nama_donatur: '', judul_buku: '', jumlah_buku: '1', tanggal_donasi: '{{ date('Y-m-d') }}', keterangan: '' };
                this.formModal = true;
            },
            openEdit(d) {
                this.isEdit = true;
                this.formAction = `{{ url('/admin/donasi') }}/${d.id}`;
                this.form = {
                    nama_donatur: d.nama_donatur || '',
                    judul_buku: d.judul_buku || '',
                    jumlah_buku: String(d.jumlah_buku ?? 1),
                    tanggal_donasi: d.tanggal_donasi || '{{ date('Y-m-d') }}',
                    keterangan: d.keterangan || ''
                };
                this.formModal = true;
            },
            openDelete(d) {
                this.activeDonation = d;
                this.deleteAction = `{{ url('/admin/donasi') }}/${d.id}`;
                this.deleteModal = true;
            }
        }"
        class="space-y-6"
    >
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p class="text-sm text-tinta-abu">Pencatatan buku hibah atau donasi dari warga maupun lembaga.</p>
            <button type="button" @click="openAdd()" class="btn-primary shrink-0">Catat Donasi Buku</button>
        </div>

        <x-data-table :headers="['Nama Donatur', 'Judul Buku', 'Jumlah', 'Tanggal Donasi', 'Keterangan', 'Aksi']">
            <template x-for="d in donations" :key="d.id">
                <tr class="hover:bg-kertas-gading/35">
                    <td class="px-4 py-3 font-medium text-tinta" x-text="d.nama_donatur"></td>
                    <td class="px-4 py-3 text-tinta" x-text="d.judul_buku"></td>
                    <td class="px-4 py-3 font-mono text-tinta" x-text="`${d.jumlah_buku} eks`"></td>
                    <td class="px-4 py-3 text-tinta-abu whitespace-nowrap" x-text="d.tanggal_donasi"></td>
                    <td class="px-4 py-3 text-tinta-abu" x-text="d.keterangan || '-'"></td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-2 text-xs font-medium">
                            <button type="button" @click="openEdit(d)" class="text-pinus-dark hover:underline">Ubah</button>
                            <button type="button" @click="openDelete(d)" class="text-status-terbatas hover:underline">Hapus</button>
                        </div>
                    </td>
                </tr>
            </template>
        </x-data-table>

        <x-modal name="formModal" title="Formulir Donasi Buku">
            <form method="POST" :action="formAction" class="space-y-4">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <x-form-field label="Nama Donatur" for="don-nama" :required="true">
                    <input id="don-nama" name="nama_donatur" type="text" x-model="form.nama_donatur" required class="input-editorial">
                </x-form-field>
                <x-form-field label="Judul Buku" for="don-judul" :required="true">
                    <input id="don-judul" name="judul_buku" type="text" x-model="form.judul_buku" required class="input-editorial">
                </x-form-field>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-field label="Jumlah Buku" for="don-jml" :required="true">
                        <input id="don-jml" name="jumlah_buku" type="number" min="1" x-model="form.jumlah_buku" required class="input-editorial">
                    </x-form-field>
                    <x-form-field label="Tanggal Donasi" for="don-tgl" :required="true">
                        <input id="don-tgl" name="tanggal_donasi" type="date" x-model="form.tanggal_donasi" required class="input-editorial">
                    </x-form-field>
                </div>
                <x-form-field label="Keterangan" for="don-ket">
                    <textarea id="don-ket" name="keterangan" rows="2" x-model="form.keterangan" class="input-editorial"></textarea>
                </x-form-field>
                <div class="flex justify-end gap-3 border-t border-kertas-garis pt-4">
                    <button type="button" @click="formModal = false" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Data</button>
                </div>
            </form>
        </x-modal>

        <x-modal name="deleteModal" title="Konfirmasi Hapus Donasi" max-width="max-w-md">
            <template x-if="activeDonation">
                <form method="POST" :action="deleteAction" class="space-y-4">
                    @csrf
                    @method('DELETE')
                    <p class="text-sm text-tinta">Hapus catatan donasi dari <strong x-text="activeDonation.nama_donatur"></strong>?</p>
                    <div class="flex justify-end gap-3">
                        <button type="button" @click="deleteModal = false" class="btn-secondary">Batal</button>
                        <button type="submit" class="rounded-md bg-status-terbatas px-4 py-2 text-sm font-medium text-kertas-putih">Konfirmasi Hapus</button>
                    </div>
                </form>
            </template>
        </x-modal>
    </div>
</x-admin-layout>
