<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — DEEPWAVE Backoffice</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-deepwave.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html, body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="bg-zinc-50 text-zinc-900 antialiased selection:bg-zinc-900 selection:text-white overflow-x-hidden">

    <!-- Mobile Top Bar (< md) -->
    <div class="md:hidden sticky top-0 z-30 h-14 bg-white border-b border-zinc-200 px-4 flex items-center justify-between gap-2">
        <div class="flex items-center gap-2.5 min-w-0">
            <button type="button" id="openSidebarBtn" aria-label="Buka menu navigasi"
                    class="p-2 -ml-2 rounded-lg text-zinc-700 hover:bg-zinc-100 hover:text-zinc-950 transition shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                </svg>
            </button>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 min-w-0">
                <img src="{{ asset('images/logo-deepwave.png') }}" alt="Logo DEEPWAVE" class="w-7 h-7 rounded-lg object-cover border border-zinc-200 shrink-0">
                <div class="leading-tight min-w-0">
                    <span class="block font-extrabold text-xs tracking-tight text-zinc-950 truncate">DEEPWAVE</span>
                    <span class="block text-[9px] font-semibold uppercase tracking-widest text-zinc-400">Admin</span>
                </div>
            </a>
        </div>

        <a href="{{ route('admin.transactions.index') }}"
           class="px-3 py-1.5 rounded-lg bg-zinc-950 text-white text-[11px] font-bold whitespace-nowrap hover:bg-zinc-800 transition shrink-0">
            + Transaksi
        </a>
    </div>

    <!-- Backdrop Mobile Drawer -->
    <div id="sidebarBackdrop" class="fixed inset-0 z-40 bg-black/50 hidden md:hidden"></div>

    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Sidebar (Drawer di Mobile, Tetap di Desktop) -->
        <aside id="adminSidebar"
               class="fixed inset-y-0 left-0 z-50 w-72 max-w-[82vw] bg-white border-r border-zinc-200 flex flex-col transform -translate-x-full transition-transform duration-200 ease-out md:static md:translate-x-0 md:w-64 md:shrink-0">
            <!-- Brand -->
            <div class="h-16 px-5 md:px-6 border-b border-zinc-200 flex items-center justify-between gap-2 shrink-0">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                    <img src="{{ asset('images/logo-deepwave.png') }}" alt="Logo DEEPWAVE" class="w-8 h-8 rounded-lg object-cover border border-zinc-200 shrink-0">
                    <div class="leading-tight min-w-0">
                        <span class="block font-extrabold text-sm tracking-tight text-zinc-950 truncate">DEEPWAVE</span>
                        <span class="block text-[10px] font-semibold uppercase tracking-widest text-zinc-400">LokaKas Admin</span>
                    </div>
                </a>

                <button type="button" id="closeSidebarBtn" aria-label="Tutup menu navigasi"
                        class="md:hidden p-1.5 rounded-lg text-zinc-500 hover:bg-zinc-100 hover:text-zinc-950 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Menu Navigasi -->
            <nav class="p-4 flex-1 space-y-1 text-sm font-medium overflow-y-auto">
                <p class="px-3 pt-1 pb-2 text-[10px] font-bold uppercase tracking-widest text-zinc-400">Menu Utama</p>

                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-zinc-950 text-white font-semibold' : 'text-zinc-600 hover:text-zinc-950 hover:bg-zinc-100' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                    </svg>
                    <span>Ringkasan Profit</span>
                </a>

                <a href="{{ route('admin.products.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.products.*') ? 'bg-zinc-950 text-white font-semibold' : 'text-zinc-600 hover:text-zinc-950 hover:bg-zinc-100' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                    </svg>
                    <span>Kelola Produk</span>
                </a>

                <a href="{{ route('admin.transactions.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.transactions.*') ? 'bg-zinc-950 text-white font-semibold' : 'text-zinc-600 hover:text-zinc-950 hover:bg-zinc-100' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185z"/>
                    </svg>
                    <span>Kasir &amp; Transaksi</span>
                </a>

                <div class="pt-4 mt-4 border-t border-zinc-200">
                    <a href="{{ route('catalog.index') }}" target="_blank"
                       class="flex items-center justify-between px-3 py-2.5 rounded-lg text-zinc-600 hover:text-zinc-950 hover:bg-zinc-100 transition">
                        <span class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                            </svg>
                            <span>Katalog Publik</span>
                        </span>
                    </a>
                </div>
            </nav>

            <!-- Akun Owner & Logout -->
            <div class="p-4 border-t border-zinc-200 shrink-0">
                <div class="px-2 mb-3">
                    <p class="text-xs font-bold text-zinc-900 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[11px] text-zinc-500 truncate">{{ Auth::user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg border border-zinc-200 text-xs font-semibold text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="hidden md:flex h-16 bg-white border-b border-zinc-200 px-6 lg:px-8 items-center justify-between shrink-0">
                <h1 class="text-base font-extrabold tracking-tight text-zinc-950">@yield('header', 'Ringkasan Profit')</h1>
                <div class="flex items-center gap-4">
                    <span class="text-xs font-medium text-zinc-500 tabular-nums">{{ now()->format('d M Y') }}</span>
                    <a href="{{ route('admin.transactions.index') }}"
                       class="px-3.5 py-2 rounded-lg bg-zinc-950 text-white text-xs font-bold whitespace-nowrap hover:bg-zinc-800 transition">
                        + Catat Transaksi
                    </a>
                </div>
            </header>

            <main class="p-4 sm:p-6 lg:p-8 flex-1 w-full max-w-7xl mx-auto min-w-0">
                <div class="md:hidden mb-4 flex items-center justify-between gap-2">
                    <h1 class="text-base font-extrabold tracking-tight text-zinc-950 truncate">@yield('header', 'Ringkasan Profit')</h1>
                    <span class="text-[11px] font-medium text-zinc-500 tabular-nums shrink-0">{{ now()->format('d M Y') }}</span>
                </div>

                @if(session('success'))
                    <div class="mb-5 px-4 py-3 rounded-xl bg-zinc-900 text-white text-xs sm:text-sm font-medium flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-5 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const openBtn = document.getElementById('openSidebarBtn');
            const closeBtn = document.getElementById('closeSidebarBtn');

            function openDrawer() {
                sidebar?.classList.remove('-translate-x-full');
                backdrop?.classList.remove('hidden');
            }

            function closeDrawer() {
                sidebar?.classList.add('-translate-x-full');
                backdrop?.classList.add('hidden');
            }

            openBtn?.addEventListener('click', openDrawer);
            closeBtn?.addEventListener('click', closeDrawer);
            backdrop?.addEventListener('click', closeDrawer);
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeDrawer();
                }
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
