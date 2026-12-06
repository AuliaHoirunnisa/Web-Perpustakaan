@props([
    'title' => 'Belum ada data yang sesuai',
    'description' => 'Coba ubah kata kunci pencarian atau pilih kategori lain.',
])

<div {{ $attributes->merge(['class' => 'surface-card px-6 py-10 text-center']) }}>
    <div class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-md border border-kertas-garis bg-kertas-gading text-tinta-abu" aria-hidden="true">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.5v11m-6-8.5h12M5 4h14a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1Z" />
        </svg>
    </div>
    <h3 class="font-serif text-lg font-semibold text-tinta">{{ $title }}</h3>
    <p class="mx-auto mt-1.5 max-w-md text-sm leading-relaxed text-tinta-abu">{{ $description }}</p>
    @if($slot->isNotEmpty())
        <div class="mt-5">
            {{ $slot }}
        </div>
    @endif
</div>
