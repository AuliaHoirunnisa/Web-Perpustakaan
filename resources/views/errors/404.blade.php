<x-public-layout title="Halaman Tidak Ditemukan — Perpustakaan Desa Kampung Taman Barang">
    <section class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-10 py-16 sm:py-24">
        <div class="surface-card p-8 sm:p-12 space-y-6 text-center">
            <x-library-illustration variant="books-stack" class="w-36 h-auto mx-auto" />
            <p class="font-mono text-xs font-bold uppercase tracking-wider text-terakota-dark">Kode Halaman 404</p>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-tinta">
                Wah, halaman ini tidak ada di rak kami.
            </h1>
            <p class="mx-auto max-w-lg text-base sm:text-lg leading-relaxed text-tinta-abu">
                Alamat yang kamu buka mungkin sudah berpindah atau salah ketik. Ayo kembali ke beranda atau tanya Asisten Perpustakaan untuk mencari buku yang kamu mau.
            </p>
            <div class="flex flex-wrap justify-center gap-3 pt-2">
                <a href="{{ route('public.home') }}" class="btn-primary">Kembali ke Beranda</a>
                <a href="{{ route('public.assistant') }}" class="btn-accent">Tanya Asisten Perpustakaan</a>
            </div>
        </div>
    </section>
</x-public-layout>
