<div
    x-data
    x-show="$store.previewNotice.open"
    x-transition.opacity.duration.200ms
    x-cloak
    role="status"
    aria-live="polite"
    class="fixed bottom-4 right-4 z-50 max-w-md rounded-md border border-tanah bg-kertas-putih px-4 py-3.5 shadow-md"
>
    <div class="flex items-start justify-between gap-3">
        <div class="space-y-1">
            <p class="text-sm font-semibold text-tinta" x-text="$store.previewNotice.title"></p>
            <p class="text-xs leading-relaxed text-tinta-abu" x-text="$store.previewNotice.detail"></p>
        </div>
        <button
            type="button"
            @click="$store.previewNotice.close()"
            class="rounded p-1 text-tinta-abu hover:bg-kertas-gading hover:text-tinta focus:outline-none focus-visible:ring-2 focus-visible:ring-pinus"
            aria-label="Tutup pemberitahuan pratinjau"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
</div>
