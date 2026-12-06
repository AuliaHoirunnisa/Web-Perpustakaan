@props([
    'variant' => 'neutral', // tersedia, kosong, terbatas, pratinjau, neutral
])

@php
    $styles = [
        'tersedia' => 'bg-status-tersediaBg text-status-tersedia border-status-tersedia/30',
        'kosong' => 'bg-status-kosongBg text-status-kosong border-status-kosong/30',
        'terbatas' => 'bg-status-terbatasBg text-status-terbatas border-status-terbatas/30',
        'pratinjau' => 'bg-tanah-soft text-tanah-tua border-tanah/50',
        'neutral' => 'bg-kertas-gading text-tinta-abu border-kertas-garis',
    ];
    $dotStyles = [
        'tersedia' => 'bg-status-tersedia',
        'kosong' => 'bg-status-kosong',
        'terbatas' => 'bg-status-terbatas',
        'pratinjau' => 'bg-tanah-tua',
        'neutral' => 'bg-tinta-abu',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded border px-2.5 py-0.5 text-xs font-medium ' . ($styles[$variant] ?? $styles['neutral'])]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dotStyles[$variant] ?? $dotStyles['neutral'] }}" aria-hidden="true"></span>
    {{ $slot }}
</span>
