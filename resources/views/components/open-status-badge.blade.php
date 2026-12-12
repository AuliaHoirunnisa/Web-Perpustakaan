@props([
    'status',
    'prefix' => '',
    'size' => 'md', // sm, md
])

@php
    $paddingClass = $size === 'sm' ? 'px-2.5 py-0.5' : 'px-3 py-1';
@endphp

<span
    x-data="{
        isOpen: @js($status['is_open']),
        openMin: @js($status['open_minutes'] ?? null),
        closeMin: @js($status['close_minutes'] ?? null),
        isHoliday: @js($status['is_holiday'] ?? false),
        refreshStatus() {
            if (this.isHoliday || this.openMin === null || this.closeMin === null) {
                this.isOpen = false;
                return;
            }
            try {
                const parts = new Intl.DateTimeFormat('en-GB', {
                    timeZone: 'Asia/Jakarta',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                }).formatToParts(new Date());
                const h = Number(parts.find(p => p.type === 'hour')?.value ?? 0);
                const m = Number(parts.find(p => p.type === 'minute')?.value ?? 0);
                const mins = (h * 60) + m;
                this.isOpen = mins >= this.openMin && mins < this.closeMin;
            } catch (e) {}
        }
    }"
    x-init="refreshStatus(); setInterval(() => refreshStatus(), 30000)"
    title="Jam layanan hari ini: {{ $status['today_hours'] }}"
    :class="isOpen
        ? 'bg-status-tersediaBg text-status-tersedia border-status-tersedia/35'
        : 'bg-status-terbatasBg text-status-terbatas border-status-terbatas/30'"
    {{ $attributes->merge([
        'class' => 'inline-flex items-center gap-1.5 rounded-full border text-xs font-extrabold tracking-wide whitespace-nowrap ' . $paddingClass . ' ' . (
            $status['is_open']
                ? 'bg-status-tersediaBg text-status-tersedia border-status-tersedia/35'
                : 'bg-status-terbatasBg text-status-terbatas border-status-terbatas/30'
        ),
    ]) }}
>
    <span
        :class="isOpen ? 'bg-status-tersedia animate-pulse' : 'bg-status-terbatas'"
        @class([
            'h-2 w-2 rounded-full',
            'bg-status-tersedia animate-pulse' => $status['is_open'],
            'bg-status-terbatas' => ! $status['is_open'],
        ])
        aria-hidden="true"
    ></span>
    <span x-text="`${@js($prefix)}${isOpen ? 'Buka' : 'Tutup'}`">{{ $prefix }}{{ $status['label'] }}</span>
</span>
