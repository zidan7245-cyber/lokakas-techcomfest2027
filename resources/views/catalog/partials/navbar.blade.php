@php
    $showSearch = $showSearch ?? false;
@endphp

<header class="sticky top-0 z-50 w-full bg-white/95 backdrop-blur-sm border-b border-zinc-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-2 sm:gap-4">
        <a href="{{ route('catalog.index') }}" class="flex items-center gap-2 sm:gap-3 min-w-0 shrink-0 group">
            <img src="{{ asset('images/logo-deepwave.png') }}" alt="Logo DEEPWAVE" class="w-7 h-7 sm:w-9 sm:h-9 rounded-none object-cover border border-zinc-300 shrink-0">
            <div class="leading-none min-w-0">
                <span class="block font-serif text-base sm:text-xl font-semibold tracking-[0.14em] sm:tracking-[0.22em] text-black">DEEPWAVE</span>
                <span class="block mt-0.5 sm:mt-1 text-[8px] sm:text-[9px] font-semibold uppercase tracking-[0.14em] sm:tracking-[0.22em] text-zinc-700">LokaKas Studio</span>
            </div>
        </a>

        @if($showSearch)
            <form action="{{ route('catalog.index') }}#koleksi" method="GET" class="hidden md:flex flex-1 max-w-xs mx-4">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <div class="relative w-full border-b border-zinc-400 focus-within:border-black transition">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="CARI KOLEKSI..."
                        class="w-full pl-0 pr-7 py-1.5 text-[11px] font-semibold uppercase tracking-[0.16em] bg-transparent border-0 text-black placeholder:text-zinc-500 focus:ring-0">
                    <button type="submit" aria-label="Cari produk" class="absolute right-0 top-1/2 -translate-y-1/2 text-zinc-700 hover:text-black transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                        </svg>
                    </button>
                </div>
            </form>
        @endif

        <nav class="flex items-center gap-2 sm:gap-3 shrink-0">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-3 py-1.5 sm:px-5 sm:py-2.5 bg-black text-white border border-black rounded-none text-[10px] sm:text-[11px] font-semibold uppercase tracking-[0.12em] sm:tracking-[0.18em] whitespace-nowrap hover:bg-zinc-900 transition">
                        Dashboard Admin
                    </a>
                @else
                    <span class="hidden md:inline-block max-w-[140px] truncate text-[11px] font-semibold uppercase tracking-[0.14em] text-zinc-700">
                        {{ auth()->user()->name }}
                    </span>
                    <a href="{{ route('account.index') }}"
                       class="px-2.5 py-1.5 sm:px-4 sm:py-2 border rounded-none text-[10px] sm:text-[11px] font-semibold uppercase tracking-[0.12em] sm:tracking-[0.18em] whitespace-nowrap transition {{ request()->routeIs('account.index') ? 'bg-black text-white border-black' : 'border-zinc-400 text-black hover:border-black' }}">
                        Akun Saya
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="px-2 py-1.5 sm:px-3 sm:py-2 text-[10px] sm:text-[11px] font-semibold uppercase tracking-[0.12em] sm:tracking-[0.18em] whitespace-nowrap text-zinc-700 hover:text-black transition">
                            Logout
                        </button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}"
                   class="px-3 py-1.5 sm:px-4 sm:py-2 border border-zinc-400 text-black rounded-none text-[11px] font-semibold uppercase tracking-[0.12em] sm:tracking-[0.18em] whitespace-nowrap hover:border-black transition">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="px-3 py-1.5 sm:px-4 sm:py-2 bg-black text-white border border-black rounded-none text-[11px] font-semibold uppercase tracking-[0.12em] sm:tracking-[0.18em] whitespace-nowrap hover:bg-zinc-900 transition">
                    Daftar
                </a>
            @endauth
        </nav>
    </div>
</header>
