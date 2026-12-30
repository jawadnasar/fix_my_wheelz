@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-xs font-semibold uppercase tracking-[0.16em] text-ink-700']) }}>
    {{ $value ?? $slot }}
</label>
