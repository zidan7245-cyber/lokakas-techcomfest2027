<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-6 py-3.5 bg-black border border-black rounded-none font-semibold text-xs text-white uppercase tracking-[0.18em] hover:bg-zinc-900 focus:outline-none focus:ring-1 focus:ring-black focus:ring-offset-2 transition']) }}>
    {{ $slot }}
</button>
