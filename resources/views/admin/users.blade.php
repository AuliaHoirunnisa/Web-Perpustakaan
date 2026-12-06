<x-admin-layout title="Akun & Hak Akses — Administrasi Perpustakaan" heading="Akun Pengguna & Hak Akses">
    <div
        x-data="{
            users: @js($users),
            addModal: false,
            editModal: false,
            deleteModal: false,
            activeUser: null,
            editAction: '',
            deleteAction: '',
            editForm: { name: '', role: 'petugas', is_active: '1', password: '' },
            openAdd() {
                this.addModal = true;
            },
            openEdit(u) {
                this.activeUser = u;
                this.editAction = `{{ url('/admin/pengguna') }}/${u.id}`;
                this.editForm = {
                    name: u.nama,
                    role: u.role,
                    is_active: u.is_active ? '1' : '0',
                    password: ''
                };
                this.editModal = true;
            },
            openDelete(u) {
                this.activeUser = u;
                this.deleteAction = `{{ url('/admin/pengguna') }}/${u.id}`;
                this.deleteModal = true;
            }
        }"
        class="space-y-6"
    >
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p class="text-sm text-tinta-abu">
                Halaman khusus Admin untuk mengatur akun pengelola perpustakaan dan pembagian hak akses.
            </p>
            <button type="button" @click="openAdd()" class="btn-primary shrink-0">Tambah Akun Petugas</button>
        </div>

        <x-data-table :headers="['Nama Pengelola', 'Username', 'Peran', 'Hak Akses', 'Status', 'Aksi']">
            <template x-for="u in users" :key="u.id">
                <tr class="hover:bg-kertas-gading/35">
                    <td class="px-4 py-3 font-medium text-tinta" x-text="u.nama"></td>
                    <td class="px-4 py-3 font-mono text-xs text-tinta-abu" x-text="u.username"></td>
                    <td class="px-4 py-3">
                        <span class="rounded border border-pinus/30 bg-pinus-soft px-2 py-0.5 text-xs font-medium text-pinus-dark" x-text="u.peran"></span>
                    </td>
                    <td class="px-4 py-3 text-xs text-tinta-abu" x-text="u.hak_akses"></td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span
                            class="inline-flex items-center rounded border px-2 py-0.5 text-xs font-medium"
                            :class="u.is_active
                                ? 'bg-status-tersediaBg text-status-tersedia border-status-tersedia/30'
                                : 'bg-status-kosongBg text-status-kosong border-status-kosong/30'"
                            x-text="u.status"
                        ></span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-2 text-xs font-medium">
                            <button type="button" @click="openEdit(u)" class="text-pinus-dark hover:underline">Ubah Akses</button>
                            <button type="button" @click="openDelete(u)" class="text-status-terbatas hover:underline">Hapus</button>
                        </div>
                    </td>
                </tr>
            </template>
        </x-data-table>

        {{-- Modal Tambah Akun --}}
        <x-modal name="addModal" title="Tambah Akun Pengelola">
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
                @csrf
                <x-form-field label="Nama Lengkap" for="usr-nama" :required="true">
                    <input id="usr-nama" name="name" type="text" required class="input-editorial">
                </x-form-field>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-field label="Username" for="usr-username" :required="true">
                        <input id="usr-username" name="username" type="text" required class="input-editorial">
                    </x-form-field>
                    <x-form-field label="Peran" for="usr-peran">
                        <select id="usr-peran" name="role" class="input-editorial">
                            <option value="petugas">Petugas</option>
                            <option value="admin">Admin</option>
                        </select>
                    </x-form-field>
                </div>
                <x-form-field label="Email (Opsional)" for="usr-email">
                    <input id="usr-email" name="email" type="email" placeholder="otomatis jika kosong" class="input-editorial">
                </x-form-field>
                <x-form-field label="Password Awal" for="usr-pass" :required="true" hint="Minimal 6 karakter.">
                    <input id="usr-pass" name="password" type="password" minlength="6" required class="input-editorial">
                </x-form-field>
                <div class="flex justify-end gap-3 border-t border-kertas-garis pt-4">
                    <button type="button" @click="addModal = false" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Akun</button>
                </div>
            </form>
        </x-modal>

        {{-- Modal Ubah Akses / Status / Reset Password --}}
        <x-modal name="editModal" title="Ubah Akun & Hak Akses">
            <form method="POST" :action="editAction" class="space-y-4">
                @csrf
                @method('PUT')
                <x-form-field label="Nama Lengkap" for="edit-usr-nama" :required="true">
                    <input id="edit-usr-nama" name="name" type="text" x-model="editForm.name" required class="input-editorial">
                </x-form-field>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-field label="Peran" for="edit-usr-peran">
                        <select id="edit-usr-peran" name="role" x-model="editForm.role" class="input-editorial">
                            <option value="petugas">Petugas</option>
                            <option value="admin">Admin</option>
                        </select>
                    </x-form-field>
                    <x-form-field label="Status Akun" for="edit-usr-status">
                        <select id="edit-usr-status" name="is_active" x-model="editForm.is_active" class="input-editorial">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </x-form-field>
                </div>
                <x-form-field label="Password Baru (Opsional)" for="edit-usr-pass" hint="Kosongkan jika tidak ingin mengganti password.">
                    <input id="edit-usr-pass" name="password" type="password" minlength="6" x-model="editForm.password" class="input-editorial">
                </x-form-field>
                <div class="flex justify-end gap-3 border-t border-kertas-garis pt-4">
                    <button type="button" @click="editModal = false" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </x-modal>

        {{-- Modal Hapus Akun --}}
        <x-modal name="deleteModal" title="Konfirmasi Hapus Akun" max-width="max-w-md">
            <template x-if="activeUser">
                <form method="POST" :action="deleteAction" class="space-y-4">
                    @csrf
                    @method('DELETE')
                    <p class="text-sm text-tinta">Hapus akun <strong x-text="activeUser.nama"></strong>?</p>
                    <div class="flex justify-end gap-3">
                        <button type="button" @click="deleteModal = false" class="btn-secondary">Batal</button>
                        <button type="submit" class="rounded-md bg-status-terbatas px-4 py-2 text-sm font-medium text-kertas-putih">Konfirmasi Hapus</button>
                    </div>
                </form>
            </template>
        </x-modal>
    </div>
</x-admin-layout>
