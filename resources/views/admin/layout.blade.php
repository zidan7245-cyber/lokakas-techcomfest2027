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
<body class="bg-zinc-50 text-zinc-900 antialiased selection:bg-zinc-900 selection:text-white">

    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Sidebar -->
        <aside class="w-full md:w-64 bg-white border-b md:border-b-0 md:border-r border-zinc-200 flex flex-col shrink-0">
            <!-- Brand (Sama persis dengan Beranda) -->
            <div class="h-16 px-6 border-b border-zinc-200 flex items-center">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo-deepwave.png') }}" alt="Logo DEEPWAVE" class="w-8 h-8 rounded-lg object-cover border border-zinc-200">
                    <div class="leading-tight">
                        <span class="block font-extrabold text-sm tracking-tight text-zinc-950">DEEPWAVE</span>
                        <span class="block text-[10px] font-semibold uppercase tracking-widest text-zinc-400">LokaKas Admin</span>
                    </div>
                </a>
            </div>

            <!-- Menu Navigasi -->
            <nav class="p-4 flex-1 space-y-1 text-sm font-medium">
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
                    <span>Kasir & Transaksi</span>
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
            <div class="p-4 border-t border-zinc-200">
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
            <header class="h-16 bg-white border-b border-zinc-200 px-6 lg:px-8 flex items-center justify-between shrink-0">
                <h1 class="text-base font-extrabold tracking-tight text-zinc-950">@yield('header', 'Ringkasan Profit')</h1>
                <div class="flex items-center gap-4">
                    <span class="hidden sm:inline text-xs font-medium text-zinc-500">{{ now()->format('d M Y') }}</span>
                    <a href="{{ route('admin.transactions.index') }}"
                       class="px-3.5 py-2 rounded-lg bg-zinc-950 text-white text-xs font-bold hover:bg-zinc-800 transition">
                        + Catat Transaksi
                    </a>
                </div>
            </header>

            <main class="p-6 lg:p-8 flex-1 w-full max-w-7xl mx-auto">
                @if(session('success'))
                    <div class="mb-6 px-4 py-3 rounded-xl bg-zinc-900 text-white text-sm font-medium flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>