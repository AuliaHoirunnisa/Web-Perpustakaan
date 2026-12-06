@props([
    'showing' => 0,
    'total' => 0,
])

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 text-xs text-tinta-abu">
    <p>
        Menampilkan <strong class="text-tinta">{{ $showing }}</strong> dari <strong class="text-tinta">{{ $total }}</strong> data contoh (Pagination siap dihubungkan ke Laravel Paginator).
    </p>
    <nav aria-label="Navigasi Halaman Tabel" class="inline-flex items-center gap-1">
        <button type="button" disabled class="rounded border border-kertas-garis bg-kertas px-2.5 py-1.5 opacity-60 cursor-not-allowed">
            Sebelumnya
        </button>
        <span class="rounded border border-pinus bg-pinus px-2.5 py-1.5 font-medium text-kertas-putih">
            1
        </span>
        <button
            type="button"
            @click="$store.previewNotice.show('Pagination halaman berikutnya akan aktif setelah data dimuat dari database MySQL.')"
            class="rounded border border-kertas-garis bg-kertas-putih px-2.5 py-1.5 text-tinta hover:bg-kertas-gading"
        >
            2
        </button>
        <button
            type="button"
            @click="$store.previewNotice.show('Pagination halaman berikutnya akan aktif setelah data dimuat dari database MySQL.')"
            class="rounded border border-kertas-garis bg-kertas-putih px-2.5 py-1.5 text-tinta hover:bg-kertas-gading"
        >
            Berikutnya
        </button>
    </nav>
</div>
