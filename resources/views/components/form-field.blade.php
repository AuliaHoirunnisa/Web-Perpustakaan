@props([
    'label',
    'for' => null,
    'required' => false,
    'hint' => null,
])

<div {{ $attributes->merge(['class' => 'space-y-1.5']) }}>
    <label @if($for) for="{{ $for }}" @endif class="block text-xs font-semibold uppercase tracking-wide text-tinta-abu">
        {{ $label }}
        @if($required)
            <span class="text-status-terbatas" aria-hidden="true">*</span>
        @endif
    </label>
    {{ $slot }}
    @if($hint)
        <p class="text-xs text-tinta-abu">{{ $hint }}</p>
    @endif
</div>
