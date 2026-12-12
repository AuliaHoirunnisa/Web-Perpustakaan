@props([
    'name',
    'title' => '',
    'maxWidth' => 'max-w-2xl',
])

<div
    x-show="{{ $name }}"
    x-cloak
    x-on:keydown.escape.window="{{ $name }} = false"
    class="fixed inset-0 z-50 overflow-y-auto px-3.5 py-6 sm:px-4 sm:py-12"
    role="dialog"
    aria-modal="true"
>
    <div
        x-show="{{ $name }}"
        x-transition.opacity.duration.200ms
        @click="{{ $name }} = false"
        class="fixed inset-0 bg-tinta/45"
        aria-hidden="true"
    ></div>

    <div
        x-show="{{ $name }}"
        x-transition.duration.200ms
        class="relative mx-auto w-full {{ $maxWidth }} rounded-md border border-kertas-garis bg-kertas-putih shadow-lg"
    >
        <div class="flex items-start justify-between gap-4 border-b border-kertas-garis px-5 py-4">
            <h2 class="font-serif text-xl font-semibold text-tinta">{{ $title }}</h2>
            <button
                type="button"
                @click="{{ $name }} = false"
                class="rounded p-1.5 text-tinta-abu hover:bg-kertas-gading hover:text-tinta focus:outline-none focus-visible:ring-2 focus-visible:ring-pinus"
                aria-label="Tutup jendela"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-4 sm:p-6">
            {{ $slot }}
        </div>
    </div>
</div>
