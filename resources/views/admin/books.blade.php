<x-admin-layout title="Data Buku — Administrasi Perpustakaan" heading="Data Buku">
    <div
        x-data="{
            books: @js($books),
            search: '',
            categoryFilter: 'semua',
            statusFilter: 'semua',
            formModal: false,
            detailModal: false,
            deleteModal: false,
            isEdit: false,
            activeBook: null,
            formAction: @js(route('admin.books.store')),
            deleteAction: '',
            form: { kode_buku: '', isbn: '', judul: '', penulis: '', penerbit: '', kategori: '', tahun_terbit: '', stok: '', rak: '', ringkasan: '' },
            get filteredBooks() {
                const q = this.search.trim().toLowerCase();
                return this.books.filter(b => {
                    const matchQ = !q
                        || (b.judul || '').toLowerCase().includes(q)
                        || (b.penulis || '').toLowerCase().includes(q)
                        || (b.isbn || '').toLowerCase().includes(q)
                        || (b.kode_buku || '').toLowerCase().includes(q);
                    const matchCat = this.categoryFilter === 'semua' || b.kategori === this.categoryFilter;
                    const matchStatus = this.statusFilter === 'semua' || b.status === this.statusFilter;
                    return matchQ && matchCat && matchStatus;
                });
            },
            openAdd() {
                this.isEdit = false;
                this.formAction = @js(route('admin.books.store'));
                this.form = { kode_buku: '', isbn: '', judul: '', penulis: '', penerbit: '', kategori: '', tahun_terbit: '{{ date('Y') }}', stok: '1', rak: '', ringkasan: '' };
                this.formModal = true;
            },
            openEdit(book) {
                this.isEdit = true;
                this.formAction = `{{ url('/admin/buku') }}/${book.id}`;
                this.form = {
                    kode_buku: book.kode_buku || '',
                    isbn: book.isbn || '',
                    judul: book.judul || '',
                    penulis: book.penulis || '',
                    penerbit: book.penerbit || '',
                    kategori: book.kategori || '',
                    tahun_terbit: book.tahun_terbit || '',
                    stok: String(book.stok ?? 0),
                    rak: book.rak || '',
                    ringkasan: book.ringkasan || ''
                };
                this.formModal = true;
            },
            openDetail(book) {
                this.activeBook = book;
                this.detailModal = true;
            },
            openDelete(book) {
                this.activeBook = book;
                this.deleteAction = `{{ url('/admin/buku') }}/${book.id}`;
                this.deleteModal = true;
            }
        }"
        class="space-y-6"
    >
        {{-- Bar Pencarian, Filter, dan Tombol Tambah --}}
        <div class="surface-card p-4 sm:p-5 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 flex-1">
                <div>
                    <label for="cari-buku" class="block text-xs font-semibold uppercase tracking-wide text-tinta-abu mb-1">
                        Cari Judul / Penulis / ISBN
                    </label>
                    <input id="cari-buku" type="search" x-model="search" placeholder="Ketik judul, penulis, atau ISBN..." class="input-editorial">
                </div>
                <div>
                    <label for="filter-kategori-buku" class="block text-xs font-semibold uppercase tracking-wide text-tinta-abu mb-1">
                        Kategori
                    </label>
                    <select id="filter-kategori-buku" x-model="categoryFilter" class="input-editorial">
                        <option value="semua">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}">{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="filter-status-buku" class="block text-xs font-semibold uppercase tracking-wide text-tinta-abu mb-1">
                        Status Ketersediaan
                    </label>
                    <select id="filter-status-buku" x-model="statusFilter" class="input-editorial">
                        <option value="semua">Semua Status</option>
                        <option value="tersedia">Tersedia</option>
                        <option value="kosong">Stok Kosong</option>
                    </select>
                </div>
            </div>

            <button type="button" @click="openAdd()" class="btn-primary shrink-0">
                Tambah Buku
            </button>
        </div>

        {{-- Tabel Data Buku --}}
        <div x-show="filteredBooks.length > 0">
            <x-data-table :headers="['Kode Buku', 'Judul & ISBN', 'Penulis', 'Kategori', 'Tahun', 'Stok', 'Status', 'Aksi']">
                <template x-for="book in filteredBooks" :key="book.id">
                    <tr class="hover:bg-kertas-gading/35">
                        <td class="px-4 py-3 font-mono text-xs text-tinta" x-text="book.kode_buku"></td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-tinta" x-text="book.judul"></p>
                            <p class="font-mono text-xs text-tinta-abu" x-text="book.isbn || '-'"></p>
                        </td>
                        <td class="px-4 py-3 text-tinta-abu" x-text="book.penulis"></td>
                        <td class="px-4 py-3 text-tinta-abu" x-text="book.kategori"></td>
                        <td class="px-4 py-3 text-tinta-abu" x-text="book.tahun_terbit || '-'"></td>
                        <td class="px-4 py-3 font-mono text-tinta" x-text="book.stok"></td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span
                                class="inline-flex items-center gap-1.5 rounded border px-2.5 py-0.5 text-xs font-medium"
                                :class="book.stok > 0
                                    ? 'bg-status-tersediaBg text-status-tersedia border-status-tersedia/30'
                                    : 'bg-status-kosongBg text-status-kosong border-status-kosong/30'"
                            >
                                <span x-text="book.stok > 0 ? 'Tersedia' : 'Stok Kosong'"></span>
                            </span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-2 text-xs font-medium">
                                <button type="button" @click="openDetail(book)" class="text-pinus-dark hover:underline">Detail</button>
                                <button type="button" @click="openEdit(book)" class="text-tinta hover:underline">Ubah</button>
                                <button type="button" @click="openDelete(book)" class="text-status-terbatas hover:underline">Hapus</button>
                            </div>
                        </td>
                    </tr>
                </template>
            </x-data-table>

            <p class="mt-3 text-xs text-tinta-abu">
                Menampilkan <strong class="text-tinta" x-text="filteredBooks.length"></strong> dari {{ count($books) }} judul buku.
            </p>
        </div>

        <div x-show="filteredBooks.length === 0" x-cloak>
            <x-empty-state title="Data buku tidak ditemukan" description="Tidak ada buku yang cocok dengan pencarian atau filter Anda." />
        </div>

        {{-- Modal Tambah / Edit Buku --}}
        <x-modal name="formModal" title="Formulir Data Buku">
            <form method="POST" :action="formAction" class="space-y-4">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-field label="Kode Buku" for="f-kode" :required="true">
                        <input id="f-kode" name="kode_buku" type="text" x-model="form.kode_buku" required placeholder="Contoh: 20250189" class="input-editorial">
                    </x-form-field>
                    <x-form-field label="ISBN" for="f-isbn">
                        <input id="f-isbn" name="isbn" type="text" x-model="form.isbn" placeholder="978xxxxxxxxxx" class="input-editorial">
                    </x-form-field>
                </div>

                <x-form-field label="Judul Buku" for="f-judul" :required="true">
                    <input id="f-judul" name="judul" type="text" x-model="form.judul" required class="input-editorial">
                </x-form-field>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-field label="Penulis" for="f-penulis" :required="true">
                        <input id="f-penulis" name="penulis" type="text" x-model="form.penulis" required class="input-editorial">
                    </x-form-field>
                    <x-form-field label="Penerbit" for="f-penerbit">
                        <input id="f-penerbit" name="penerbit" type="text" x-model="form.penerbit" class="input-editorial">
                    </x-form-field>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-field label="Kategori" for="f-kategori" :required="true">
                        <input id="f-kategori" name="kategori" type="text" x-model="form.kategori" required placeholder="Contoh: Fiksi / Non-Fiksi / Komik" class="input-editorial">
                    </x-form-field>
                    <x-form-field label="Lokasi Rak / No. Panggil" for="f-rak">
                        <input id="f-rak" name="rak" type="text" x-model="form.rak" placeholder="800 IDA s" class="input-editorial">
                    </x-form-field>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-field label="Tahun Terbit" for="f-tahun">
                        <input id="f-tahun" name="tahun_terbit" type="number" min="1900" max="2100" x-model="form.tahun_terbit" class="input-editorial">
                    </x-form-field>
                    <x-form-field label="Stok Eksemplar" for="f-stok" :required="true">
                        <input id="f-stok" name="stok" type="number" min="0" x-model="form.stok" required class="input-editorial">
                    </x-form-field>
                </div>

                <x-form-field label="Ringkasan" for="f-ringkasan">
                    <textarea id="f-ringkasan" name="ringkasan" rows="2" x-model="form.ringkasan" class="input-editorial" placeholder="Ringkasan singkat isi buku..."></textarea>
                </x-form-field>

                <div class="flex justify-end gap-3 border-t border-kertas-garis pt-4">
                    <button type="button" @click="formModal = false" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Data</button>
                </div>
            </form>
        </x-modal>

        {{-- Modal Detail Buku --}}
        <x-modal name="detailModal" title="Detail Buku">
            <template x-if="activeBook">
                <div class="space-y-4 text-sm">
                    <div class="border-b border-kertas-garis pb-3">
                        <p class="font-mono text-xs text-tinta-abu" x-text="`${activeBook.kode_buku} • ISBN ${activeBook.isbn || '-'}`"></p>
                        <h3 class="mt-1 font-serif text-xl font-semibold text-tinta" x-text="activeBook.judul"></h3>
                    </div>
                    <dl class="grid grid-cols-2 gap-3">
                        <div><dt class="text-xs text-tinta-abu">Penulis</dt><dd class="font-medium text-tinta" x-text="activeBook.penulis"></dd></div>
                        <div><dt class="text-xs text-tinta-abu">Penerbit</dt><dd class="font-medium text-tinta" x-text="activeBook.penerbit || '-'"></dd></div>
                        <div><dt class="text-xs text-tinta-abu">Kategori</dt><dd class="font-medium text-tinta" x-text="activeBook.kategori"></dd></div>
                        <div><dt class="text-xs text-tinta-abu">Tahun Terbit</dt><dd class="font-medium text-tinta" x-text="activeBook.tahun_terbit || '-'"></dd></div>
                        <div><dt class="text-xs text-tinta-abu">Lokasi Rak / No. Panggil</dt><dd class="font-medium text-tinta" x-text="activeBook.rak || '-'"></dd></div>
                        <div><dt class="text-xs text-tinta-abu">Stok</dt><dd class="font-medium text-tinta" x-text="`${activeBook.stok} eksemplar`"></dd></div>
                    </dl>
                    <div class="border-t border-kertas-garis pt-3">
                        <p class="text-xs text-tinta-abu mb-1">Ringkasan</p>
                        <p class="leading-relaxed text-tinta" x-text="activeBook.ringkasan || 'Belum ada ringkasan.'"></p>
                    </div>
                </div>
            </template>
        </x-modal>

        {{-- Modal Konfirmasi Hapus --}}
        <x-modal name="deleteModal" title="Konfirmasi Hapus Buku" max-width="max-w-md">
            <template x-if="activeBook">
                <form method="POST" :action="deleteAction" class="space-y-4">
                    @csrf
                    @method('DELETE')
                    <p class="text-sm leading-relaxed text-tinta">
                        Apakah Anda yakin ingin menghapus data buku <strong x-text="activeBook.judul"></strong> secara permanen?
                    </p>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="deleteModal = false" class="btn-secondary">Batal</button>
                        <button type="submit" class="rounded-md bg-status-terbatas px-4 py-2 text-sm font-medium text-kertas-putih hover:opacity-90">
                            Konfirmasi Hapus
                        </button>
                    </div>
                </form>
            </template>
        </x-modal>
    </div>
</x-admin-layout>
