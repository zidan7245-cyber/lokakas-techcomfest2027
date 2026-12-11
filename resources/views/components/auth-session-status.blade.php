@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'px-4 py-3 rounded-none bg-[#F5F5F4] border border-zinc-300 text-xs font-medium tracking-wide text-black']) }}>
        {{ $status }}
    </div>
@endif
