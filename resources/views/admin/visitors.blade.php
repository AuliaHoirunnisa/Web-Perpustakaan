<x-admin-layout title="Data Pengunjung — Administrasi Perpustakaan" heading="Data Pengunjung">
    <div
        x-data="{
            visitors: @js($visitors),
            search: '',
            formModal: false,
            deleteModal: false,
            isEdit: false,
            activeVisitor: null,
            formAction: @js(route('admin.visitors.store')),
            deleteAction: '',
            form: { kode: '', nama: '', jenis_kelamin: 'Perempuan', alamat: '', telepon: '', tanggal_daftar: '{{ date('Y-m-d') }}' },
            get filteredVisitors() {
                const q = this.search.trim().toLowerCase();
                return this.visitors.filter(v => !q
                    || (v.nama || '').toLowerCase().includes(q)
                    || (v.kode || '').toLowerCase().includes(q)
                    || (v.alamat || '').toLowerCase().includes(q)
                );
            },
            openAdd() {
                this.isEdit = false;
                this.formAction = @js(route('admin.visitors.store'));
                this.form = { kode: '', nama: '', jenis_kelamin: 'Perempuan', alamat: '', telepon: '', tanggal_daftar: '{{ date('Y-m-d') }}' };
                this.formModal = true;
            },
            openEdit(v) {
                this.isEdit = true;
                this.formAction = `{{ url('/admin/pengunjung') }}/${v.id}`;
                this.form = {
                    kode: v.kode || '',
                    nama: v.nama || '',
                    jenis_kelamin: v.jenis_kelamin || 'Perempuan',
                    alamat: v.alamat || '',
                    telepon: v.telepon || '',
                    tanggal_daftar: v.tanggal_daftar || '{{ date('Y-m-d') }}'
                };
                this.formModal = true;
            },
            openDelete(v) {
                this.activeVisitor = v;
                this.deleteAction = `{{ url('/admin/pengunjung') }}/${v.id}`;
                this.deleteModal = true;
            }
        }"
        class="space-y-6"
    >
        <div class="surface-card p-4 sm:p-5 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="flex-1 max-w-md">
                <label for="cari-pengunjung" class="block text-xs font-semibold uppercase tracking-wide text-tinta-abu mb-1">
                    Cari Pengunjung
                </label>
                <input id="cari-pengunjung" type="search" x-model="search" placeholder="Cari kode, nama, atau alamat..." class="input-editorial">
            </div>
            <button type="button" @click="openAdd()" class="btn-primary shrink-0">
                Tambah Pengunjung
            </button>
        </div>

        <div x-show="filteredVisitors.length > 0">
            <x-data-table :headers="['Kode', 'Nama Pengunjung', 'Jenis Kelamin', 'Alamat', 'No. Telepon', 'Tgl Pendaftaran', 'Aksi']">
                <template x-for="v in filteredVisitors" :key="v.id">
                    <tr class="hover:bg-kertas-gading/35">
                        <td class="px-4 py-3 font-mono text-xs text-tinta" x-text="v.kode"></td>
                        <td class="px-4 py-3 font-medium text-tinta" x-text="v.nama"></td>
                        <td class="px-4 py-3 text-tinta-abu" x-text="v.jenis_kelamin"></td>
                        <td class="px-4 py-3 text-tinta-abu" x-text="v.alamat"></td>
                        <td class="px-4 py-3 font-mono text-xs text-tinta-abu" x-text="v.telepon || '-'"></td>
                        <td class="px-4 py-3 text-tinta-abu" x-text="v.tanggal_daftar"></td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-2 text-xs font-medium">
                                <button type="button" @click="openEdit(v)" class="text-pinus-dark hover:underline">Ubah</button>
                                <button type="button" @click="openDelete(v)" class="text-status-terbatas hover:underline">Hapus</button>
                            </div>
                        </td>
                    </tr>
                </template>
            </x-data-table>

            <p class="mt-3 text-xs text-tinta-abu">
                Menampilkan <strong class="text-tinta" x-text="filteredVisitors.length"></strong> dari {{ count($visitors) }} pengunjung.
            </p>
        </div>

        <div x-show="filteredVisitors.length === 0" x-cloak>
            <x-empty-state title="Pengunjung tidak ditemukan" description="Coba gunakan kata kunci pencarian yang berbeda." />
        </div>

        <x-modal name="formModal" title="Formulir Data Pengunjung">
            <form method="POST" :action="formAction" class="space-y-4">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <template x-if="!isEdit">
                    <x-form-field label="Kode Pengunjung (Opsional)" for="pgj-kode" hint="Kosongkan untuk membuat kode otomatis (mis. PGJ-006).">
                        <input id="pgj-kode" name="kode" type="text" x-model="form.kode" placeholder="PGJ-006" class="input-editorial">
                    </x-form-field>
                </template>

                <x-form-field label="Nama Lengkap" for="pgj-nama" :required="true">
                    <input id="pgj-nama" name="nama" type="text" x-model="form.nama" required class="input-editorial">
                </x-form-field>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-field label="Jenis Kelamin" for="pgj-jk">
                        <select id="pgj-jk" name="jenis_kelamin" x-model="form.jenis_kelamin" class="input-editorial">
                            <option value="Perempuan">Perempuan</option>
                            <option value="Laki-laki">Laki-laki</option>
                        </select>
                    </x-form-field>
                    <x-form-field label="Tanggal Pendaftaran" for="pgj-tgl" :required="true">
                        <input id="pgj-tgl" name="tanggal_daftar" type="date" x-model="form.tanggal_daftar" required class="input-editorial">
                    </x-form-field>
                </div>

                <x-form-field label="Alamat" for="pgj-alamat" :required="true">
                    <input id="pgj-alamat" name="alamat" type="text" x-model="form.alamat" required class="input-editorial">
                </x-form-field>

                <x-form-field label="Nomor Telepon" for="pgj-telp">
                    <input id="pgj-telp" name="telepon" type="text" x-model="form.telepon" placeholder="08xx-xxxx-xxxx" class="input-editorial">
                </x-form-field>

                <div class="flex justify-end gap-3 border-t border-kertas-garis pt-4">
                    <button type="button" @click="formModal = false" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Data</button>
                </div>
            </form>
        </x-modal>

        <x-modal name="deleteModal" title="Konfirmasi Hapus Pengunjung" max-width="max-w-md">
            <template x-if="activeVisitor">
                <form method="POST" :action="deleteAction" class="space-y-4">
                    @csrf
                    @method('DELETE')
                    <p class="text-sm text-tinta">Hapus data pengunjung <strong x-text="activeVisitor.nama"></strong>?</p>
                    <div class="flex justify-end gap-3">
                        <button type="button" @click="deleteModal = false" class="btn-secondary">Batal</button>
                        <button type="submit" class="rounded-md bg-status-terbatas px-4 py-2 text-sm font-medium text-kertas-putih">Konfirmasi Hapus</button>
                    </div>
                </form>
            </template>
        </x-modal>
    </div>
</x-admin-layout>
