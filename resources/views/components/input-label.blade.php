@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700']) }}>
    {{ $value ?? $slot }}
</label>
