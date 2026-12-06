<x-public-layout title="Akses Ditolak — Perpustakaan Desa Kampung Taman Barang">
    <section class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-10 py-16 sm:py-24">
        <div class="surface-card p-8 sm:p-12 space-y-6 text-center">
            <p class="font-mono text-xs font-bold uppercase tracking-wider text-status-terbatas">Kode Halaman 403</p>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-tinta">
                Akses khusus Admin Perpustakaan.
            </h1>
            <p class="mx-auto max-w-lg text-base sm:text-lg leading-relaxed text-tinta-abu">
                Halaman Profil Perpustakaan dan Akun & Hak Akses hanya dapat dibuka oleh akun dengan peran Admin.
            </p>
            <div class="flex flex-wrap justify-center gap-3 pt-2">
                <a href="{{ route('admin.dashboard') }}" class="btn-primary">Kembali ke Dashboard</a>
            </div>
        </div>
    </section>
</x-public-layout>
