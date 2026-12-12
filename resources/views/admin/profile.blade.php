<x-admin-layout title="Pengelolaan Profil Perpustakaan — Administrasi" heading="Pengelolaan Profil Perpustakaan">
    <form
        method="POST"
        action="{{ route('admin.profile.update') }}"
        enctype="multipart/form-data"
        class="surface-card p-6 space-y-6 max-w-4xl"
    >
        @csrf
        @method('PUT')

        <div class="border-b border-kertas-garis pb-3">
            <h2 class="font-serif text-xl font-semibold text-tinta">Informasi Halaman Profil Publik</h2>
            <p class="text-xs text-tinta-abu">Perubahan yang disimpan di sini langsung tampil di halaman publik Beranda dan Profil.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-form-field label="Nama Perpustakaan" for="prof-nama" :required="true">
                <input id="prof-nama" name="nama" type="text" value="{{ old('nama', $profile['nama']) }}" required class="input-editorial">
            </x-form-field>
            <x-form-field label="Kalimat Pengantar Singkat" for="prof-tag">
                <input id="prof-tag" name="tagline" type="text" value="{{ old('tagline', $profile['tagline']) }}" class="input-editorial">
            </x-form-field>
        </div>

        <div class="rounded-xl border border-kertas-garis bg-kertas-gading/60 p-4 space-y-4">
            <div>
                <h3 class="font-serif text-base font-bold text-tinta">Identitas Lembaga &amp; Struktur Pengelola</h3>
                <p class="text-xs text-tinta-abu">Tampil di kartu Identitas Perpustakaan pada halaman Profil publik.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-form-field label="Status Lembaga" for="prof-status-lembaga">
                    <input id="prof-status-lembaga" name="status_lembaga" type="text" value="{{ old('status_lembaga', $profile['identitas']['status_lembaga'] ?? '') }}" class="input-editorial">
                </x-form-field>
                <x-form-field label="Tahun Berdiri" for="prof-tahun-berdiri">
                    <input id="prof-tahun-berdiri" name="tahun_berdiri" type="text" value="{{ old('tahun_berdiri', $profile['identitas']['tahun_berdiri'] ?? '') }}" class="input-editorial">
                </x-form-field>
                <x-form-field label="Nomor Pokok (NPP)" for="prof-npp">
                    <input id="prof-npp" name="npsn_npp" type="text" value="{{ old('npsn_npp', $profile['identitas']['npsn_npp'] ?? '') }}" class="input-editorial">
                </x-form-field>
            </div>
            <x-form-field label="Struktur Pengelola (Satu baris per jabatan, gunakan format Jabatan: Nama)" for="prof-pengelola">
                <textarea id="prof-pengelola" name="pengelola" rows="8" class="input-editorial">{{ old('pengelola', $profile['identitas']['pengelola'] ?? '') }}</textarea>
            </x-form-field>
        </div>

        <x-form-field label="Alamat Lengkap" for="prof-alamat">
            <textarea id="prof-alamat" name="alamat" rows="2" class="input-editorial">{{ old('alamat', $profile['alamat']) }}</textarea>
        </x-form-field>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-form-field label="Telepon / WhatsApp Petugas" for="prof-telp">
                <input id="prof-telp" name="telepon" type="text" value="{{ old('telepon', $profile['kontak']['telepon']) }}" class="input-editorial">
            </x-form-field>
            <x-form-field label="Email Resmi" for="prof-email">
                <input id="prof-email" name="email" type="text" value="{{ old('email', $profile['kontak']['email']) }}" class="input-editorial">
            </x-form-field>
        </div>

        <x-form-field label="Visi Perpustakaan" for="prof-visi">
            <textarea id="prof-visi" name="visi" rows="2" class="input-editorial">{{ old('visi', $profile['visi']) }}</textarea>
        </x-form-field>

        <x-form-field label="Misi Perpustakaan (Satu baris per poin)" for="prof-misi">
            <textarea id="prof-misi" name="misi" rows="4" class="input-editorial">{{ old('misi', implode("\n", $profile['misi'] ?? [])) }}</textarea>
        </x-form-field>

        <x-form-field label="Sejarah Singkat (Pisahkan paragraf dengan baris baru)" for="prof-sejarah">
            <textarea id="prof-sejarah" name="sejarah" rows="4" class="input-editorial">{{ old('sejarah', implode("\n\n", $profile['sejarah'] ?? [])) }}</textarea>
        </x-form-field>

        <x-form-field label="Foto Gedung / Ruang Baca (Opsional)" for="prof-foto" hint="Format gambar JPG/PNG/WebP maksimal 4 MB.">
            <input id="prof-foto" name="foto_gedung" type="file" accept="image/*" class="block w-full text-xs text-tinta-abu file:mr-3 file:rounded-md file:border file:border-kertas-garis file:bg-kertas file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-tinta">
        </x-form-field>

        <div class="flex justify-end gap-3 border-t border-kertas-garis pt-4">
            <a href="{{ route('public.profile') }}" class="btn-secondary">Lihat Halaman Profil</a>
            <button type="submit" class="btn-primary">Simpan Profil</button>
        </div>
    </form>
</x-admin-layout>
