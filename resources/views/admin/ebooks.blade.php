<x-admin-layout title="Pengelolaan E-book — Administrasi Perpustakaan" heading="Pengelolaan E-book">
    <div
        x-data="{
            ebooks: @js($ebooks),
            formModal: false,
            bulkModal: false,
            deleteModal: false,
            isEdit: false,
            activeEbook: null,
            formAction: @js(route('admin.ebooks.store')),
            deleteAction: '',
            form: { kode_ebook: '', judul: '', penulis: '', kategori: '', tahun_terbit: '{{ date('Y') }}', halaman: '', status_file: 'belum_tersedia', ringkasan: '' },
            openAdd() {
                this.isEdit = false;
                this.formAction = @js(route('admin.ebooks.store'));
                this.form = { kode_ebook: '', judul: '', penulis: '', kategori: '', tahun_terbit: '{{ date('Y') }}', halaman: '', status_file: 'belum_tersedia', ringkasan: '' };
                this.formModal = true;
            },
            openEdit(eb) {
                this.isEdit = true;
                this.formAction = `{{ url('/admin/e-book') }}/${eb.id}`;
                this.form = {
                    kode_ebook: eb.kode_ebook || '',
                    judul: eb.judul || '',
                    penulis: eb.penulis || '',
                    kategori: eb.kategori || '',
                    tahun_terbit: eb.tahun_terbit || '',
                    halaman: eb.halaman || '',
                    status_file: eb.status_file || 'belum_tersedia',
                    ringkasan: eb.ringkasan || ''
                };
                this.formModal = true;
            },
            openDelete(eb) {
                this.activeEbook = eb;
                this.deleteAction = `{{ url('/admin/e-book') }}/${eb.id}`;
                this.deleteModal = true;
            }
        }"
        class="space-y-6"
    >
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p class="text-sm text-tinta-abu">Kelola daftar E-book, unggahan berkas PDF ke penyimpanan server, atau impor banyak PDF sekaligus.</p>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <form method="POST" action="{{ route('admin.ebooks.sync-folder') }}">
                    @csrf
                    <button type="submit" class="btn-secondary">Sinkronkan Folder PDF</button>
                </form>
                <button type="button" @click="bulkModal = true" class="btn-secondary">Impor Banyak PDF</button>
                <button type="button" @click="openAdd()" class="btn-primary">Tambah E-book</button>
            </div>
        </div>

        <x-data-table :headers="['Sampul', 'Kode', 'Judul E-book', 'Penulis', 'Kategori', 'Info Berkas', 'Status Publikasi', 'Aksi']">
            <template x-for="eb in ebooks" :key="eb.id">
                <tr class="hover:bg-kertas-gading/35">
                    <td class="px-4 py-2.5">
                        <template x-if="eb.cover_path">
                            <img :src="`{{ url('/e-book') }}/${eb.id}/cover`" :alt="eb.judul" loading="lazy" class="w-10 h-14 object-cover object-top rounded border border-kertas-garis shadow-sm">
                        </template>
                        <template x-if="!eb.cover_path">
                            <span class="inline-flex w-10 h-14 rounded border border-kertas-garis items-center justify-center text-[10px] font-mono text-white" :style="`background-color: ${eb.sampul_aksen || '#48829E'}`" x-text="eb.kode_ebook"></span>
                        </template>
                    </td>
                    <td class="px-4 py-3 font-mono text-xs text-tinta" x-text="eb.kode_ebook"></td>
                    <td class="px-4 py-3 font-medium text-tinta" x-text="eb.judul"></td>
                    <td class="px-4 py-3 text-tinta-abu" x-text="eb.penulis"></td>
                    <td class="px-4 py-3 text-tinta-abu" x-text="eb.kategori"></td>
                    <td class="px-4 py-3 text-xs text-tinta-abu">
                        <span x-text="eb.format"></span>
                        <template x-if="eb.file_path">
                            <a :href="`{{ url('/e-book') }}/${eb.id}/pdf`" target="_blank" class="ml-1.5 text-pinus-dark font-semibold hover:underline">Buka PDF</a>
                        </template>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span
                            class="inline-flex items-center rounded border px-2.5 py-0.5 text-xs font-medium"
                            :class="eb.status_file === 'belum_tersedia'
                                ? 'bg-status-kosongBg text-status-kosong border-status-kosong/30'
                                : 'bg-status-tersediaBg text-status-tersedia border-status-tersedia/30'"
                            x-text="eb.status_publikasi"
                        ></span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-2 text-xs font-medium">
                            <button type="button" @click="openEdit(eb)" class="text-pinus-dark hover:underline">Ubah</button>
                            <button type="button" @click="openDelete(eb)" class="text-status-terbatas hover:underline">Hapus</button>
                        </div>
                    </td>
                </tr>
            </template>
        </x-data-table>

        <x-modal name="formModal" title="Formulir Pengelolaan E-book">
            <form method="POST" :action="formAction" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <x-form-field label="Kode E-book" for="eb-kode" :required="true">
                        <input id="eb-kode" name="kode_ebook" type="text" x-model="form.kode_ebook" required placeholder="EB-006" class="input-editorial">
                    </x-form-field>
                    <x-form-field label="Tahun Terbit" for="eb-tahun">
                        <input id="eb-tahun" name="tahun_terbit" type="number" x-model="form.tahun_terbit" class="input-editorial">
                    </x-form-field>
                    <x-form-field label="Jumlah Halaman" for="eb-hal">
                        <input id="eb-hal" name="halaman" type="number" min="1" x-model="form.halaman" class="input-editorial">
                    </x-form-field>
                </div>

                <x-form-field label="Judul E-book" for="eb-judul" :required="true">
                    <input id="eb-judul" name="judul" type="text" x-model="form.judul" required class="input-editorial">
                </x-form-field>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-field label="Penulis" for="eb-penulis" :required="true">
                        <input id="eb-penulis" name="penulis" type="text" x-model="form.penulis" required class="input-editorial">
                    </x-form-field>
                    <x-form-field label="Kategori" for="eb-kategori" :required="true">
                        <input id="eb-kategori" name="kategori" type="text" x-model="form.kategori" required class="input-editorial">
                    </x-form-field>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-field label="Berkas PDF (Unggah)" for="eb-file" hint="Disimpan di storage/app/public/ebooks (maks 20 MB).">
                        <input id="eb-file" name="file_pdf" type="file" accept=".pdf,application/pdf" class="block w-full text-xs text-tinta-abu file:mr-3 file:rounded-md file:border file:border-kertas-garis file:bg-kertas file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-tinta">
                    </x-form-field>
                    <x-form-field label="Gambar Sampul (Opsional)" for="eb-cover" hint="JPG, PNG, atau WebP (maks 4 MB).">
                        <input id="eb-cover" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-tinta-abu file:mr-3 file:rounded-md file:border file:border-kertas-garis file:bg-kertas file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-tinta">
                    </x-form-field>
                </div>

                <x-form-field label="Status E-book" for="eb-status">
                    <select id="eb-status" name="status_file" x-model="form.status_file" class="input-editorial">
                        <option value="tersedia_pdf">Tersedia PDF</option>
                        <option value="pratinjau_teks">Tersedia Pratinjau Teks</option>
                        <option value="belum_tersedia">Menunggu unggah file</option>
                    </select>
                </x-form-field>

                <x-form-field label="Ringkasan" for="eb-ringkasan">
                    <textarea id="eb-ringkasan" name="ringkasan" rows="2" x-model="form.ringkasan" class="input-editorial"></textarea>
                </x-form-field>

                <div class="flex justify-end gap-3 border-t border-kertas-garis pt-4">
                    <button type="button" @click="formModal = false" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Data</button>
                </div>
            </form>
        </x-modal>

        <x-modal name="bulkModal" title="Impor Banyak PDF Sekaligus">
            <form method="POST" action="{{ route('admin.ebooks.bulk-upload') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <p class="text-xs leading-relaxed text-tinta-abu">
                    Pilih beberapa file PDF dari komputer Anda sekaligus. Judul E-book dan kode otomatis dibuat dari nama masing-masing file PDF.
                </p>
                <x-form-field label="Pilih Berkas PDF (Bisa Banyak)" for="bulk-files" :required="true">
                    <input id="bulk-files" name="files[]" type="file" accept=".pdf,application/pdf" multiple required class="block w-full text-xs text-tinta-abu file:mr-3 file:rounded-md file:border file:border-kertas-garis file:bg-kertas file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-tinta">
                </x-form-field>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-field label="Kategori" for="bulk-kategori" :required="true">
                        <input id="bulk-kategori" name="kategori" type="text" value="Cerita Anak" required class="input-editorial">
                    </x-form-field>
                    <x-form-field label="Penulis Default (Opsional)" for="bulk-penulis">
                        <input id="bulk-penulis" name="penulis" type="text" placeholder="Koleksi Perpustakaan" class="input-editorial">
                    </x-form-field>
                </div>
                <div class="flex justify-end gap-3 border-t border-kertas-garis pt-4">
                    <button type="button" @click="bulkModal = false" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary">Unggah & Simpan Semua</button>
                </div>
            </form>
        </x-modal>

        <x-modal name="deleteModal" title="Konfirmasi Hapus E-book" max-width="max-w-md">
            <template x-if="activeEbook">
                <form method="POST" :action="deleteAction" class="space-y-4">
                    @csrf
                    @method('DELETE')
                    <p class="text-sm text-tinta">Hapus data E-book <strong x-text="activeEbook.judul"></strong> secara permanen?</p>
                    <div class="flex justify-end gap-3">
                        <button type="button" @click="deleteModal = false" class="btn-secondary">Batal</button>
                        <button type="submit" class="rounded-md bg-status-terbatas px-4 py-2 text-sm font-medium text-kertas-putih">Konfirmasi Hapus</button>
                    </div>
                </form>
            </template>
        </x-modal>
    </div>
</x-admin-layout>
