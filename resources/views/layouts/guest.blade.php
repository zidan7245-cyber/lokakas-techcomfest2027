<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Akun' }} — LokaKas · DEEPWAVE Streetwear</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo-deepwave.png') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            html, body { font-family: 'Plus Jakarta Sans', sans-serif; }
            .tabular-nums { font-variant-numeric: tabular-nums; }
        </style>
    </head>
    <body class="bg-[#F7F7F5] text-black antialiased selection:bg-black selection:text-white">
        <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
            {{-- Panel Editorial Vintage (desktop) --}}
            <aside class="relative hidden lg:flex flex-col justify-between bg-zinc-950 text-white p-14 xl:p-20 border-r border-zinc-800 overflow-hidden">
                <img src="{{ asset('images/editorial/auth-editorial.jpg') }}"
                     alt="Editorial DEEPWAVE Streetwear"
                     class="absolute inset-0 w-full h-full object-cover object-center">
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/55 to-black/40"></div>

                <a href="{{ route('catalog.index') }}" class="relative z-10 flex items-center gap-3.5">
                    <img src="{{ asset('images/logo-deepwave.png') }}" alt="Logo DEEPWAVE" class="w-9 h-9 rounded-none object-cover border border-zinc-500">
                    <div class="leading-none">
                        <span class="block font-serif text-xl font-semibold tracking-[0.22em] text-white">DEEPWAVE</span>
                        <span class="block mt-1 text-[9px] font-semibold uppercase tracking-[0.22em] text-zinc-200">Powered by LokaKas</span>
                    </div>
                </a>

                <div class="relative z-10 max-w-md">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-zinc-200">SDG 8 &middot; Economy &amp; Digital Empowerment</p>
                    <h2 class="mt-5 font-serif text-4xl xl:text-5xl font-normal tracking-tight leading-[1.1] text-white">
                        Pemberdayaan digital untuk UMKM fesyen lokal.
                    </h2>
                    <p class="mt-5 text-sm text-zinc-200 leading-relaxed">
                        LokaKas menghadirkan katalog real-time, checkout terintegrasi, pelacakan pesanan, serta analitik profit bersih
                        dengan DEEPWAVE Streetwear sebagai studi kasus demo.
                    </p>
                </div>

                <p class="relative z-10 text-[10px] font-semibold uppercase tracking-[0.2em] text-zinc-300">LokaKas &middot; Techcomfest 2027</p>
            </aside>

            {{-- Panel Form --}}
            <main class="flex flex-col min-h-screen bg-[#F7F7F5]">
                <div class="lg:hidden h-20 px-6 border-b border-zinc-300 bg-white flex items-center">
                    <a href="{{ route('catalog.index') }}" class="flex items-center gap-3">
                        <img src="{{ asset('images/logo-deepwave.png') }}" alt="Logo DEEPWAVE" class="w-8 h-8 rounded-none object-cover border border-zinc-300">
                        <div class="leading-none">
                            <span class="block font-serif text-lg font-semibold tracking-[0.22em] text-black">DEEPWAVE</span>
                            <span class="block mt-1 text-[9px] font-semibold uppercase tracking-[0.22em] text-zinc-700">Powered by LokaKas</span>
                        </div>
                    </a>
                </div>

                <div class="flex-1 flex items-center justify-center px-5 py-12 sm:px-10">
                    <div class="w-full max-w-md bg-white border border-zinc-300 p-8 sm:p-10">
                        {{ $slot }}
                    </div>
                </div>

                <div class="px-6 py-5 sm:px-10 border-t border-zinc-300 bg-white flex items-center justify-between text-[11px] font-semibold uppercase tracking-[0.16em] text-zinc-700">
                    <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 hover:text-black transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                        </svg>
                        <span>Kembali ke Katalog</span>
                    </a>
                    <span>&copy; {{ date('Y') }} LokaKas</span>
                </div>
            </main>
        </div>
    </body>
</html>
