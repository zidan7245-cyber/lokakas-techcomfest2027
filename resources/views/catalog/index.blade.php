<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DEEPWAVE Streetwear — Powered by LokaKas</title>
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
<body class="bg-[#F7F7F5] text-black antialiased selection:bg-black selection:text-white min-h-screen flex flex-col">

    @include('catalog.partials.navbar', ['showSearch' => true])

    <!-- Full-Bleed Vintage Editorial Campaign Hero -->
    <section class="relative min-h-[76vh] md:min-h-[84vh] flex items-end md:items-center justify-center overflow-hidden bg-zinc-950 text-white border-b border-zinc-800">
        <img src="{{ asset('images/editorial/hero-campaign.jpg') }}"
             alt="Kampanye Editorial DEEPWAVE Streetwear — Powered by LokaKas"
             class="absolute inset-0 w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/45 to-black/25"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 py-16 md:py-24 text-center w-full">
            <p class="text-[11px] font-semibold uppercase tracking-[0.26em] text-zinc-200">
                LokaKas &middot; Techcomfest 2027 &middot; SDG 8
            </p>
            <h1 class="mt-5 font-serif text-4xl sm:text-6xl md:text-7xl font-normal tracking-tight leading-[1.04] max-w-4xl mx-auto text-white">
                Digitalisasi &amp; Analitik Profit UMKM Lokal
            </h1>
            <p class="mt-6 text-sm sm:text-base text-zinc-200 max-w-xl mx-auto leading-relaxed">
                Platform pemberdayaan ekonomi kreatif berbasis katalog real-time dan pelacakan transaksi,
                dengan <span class="text-white font-semibold">DEEPWAVE Streetwear</span> sebagai studi kasus demo.
            </p>
            <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-3.5">
                <a href="#koleksi"
                   class="w-full sm:w-auto inline-block px-9 py-4 bg-white text-black border border-white rounded-none text-[11px] font-semibold uppercase tracking-[0.2em] hover:bg-zinc-200 transition">
                    Jelajahi Koleksi
                </a>
                <a href="#lookbook"
                   class="w-full sm:w-auto inline-block px-9 py-4 bg-black/40 backdrop-blur-sm text-white border border-white/80 rounded-none text-[11px] font-semibold uppercase tracking-[0.2em] hover:bg-white hover:text-black transition">
                    Editorial Lookbook
                </a>
            </div>
        </div>
    </section>

    <!-- Strip Nilai Solusi SDG 8 -->
    <section class="bg-white border-b border-zinc-300">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 py-8 grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
            <div class="border-l-2 border-black pl-4">
                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-zinc-700">01 &middot; D2C 0% Komisi</p>
                <p class="mt-1 text-xs text-zinc-600 leading-relaxed">Akses pasar langsung bagi UMKM fesyen lokal tanpa potongan komisi perantara.</p>
            </div>
            <div class="border-l-2 border-black pl-4">
                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-zinc-700">02 &middot; Stok &amp; Tracking Real-Time</p>
                <p class="mt-1 text-xs text-zinc-600 leading-relaxed">Checkout online terintegrasi pengurangan stok otomatis dan pelacakan 4 tahap.</p>
            </div>
            <div class="border-l-2 border-black pl-4">
                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-zinc-700">03 &middot; Analitik Profit Bersih</p>
                <p class="mt-1 text-xs text-zinc-600 leading-relaxed">Perhitungan HPP dan margin bersih otomatis untuk mendukung pertumbuhan SDG 8.</p>
            </div>
        </div>
    </section>

    <!-- Editorial Lookbook 2 Kolom -->
    <section id="lookbook" class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 pt-14 md:pt-18 w-full">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-zinc-700">Seasonal Campaign 2027</p>
                <h2 class="mt-1.5 font-serif text-3xl sm:text-4xl font-normal text-black">Editorial Lookbook</h2>
            </div>
            <p class="text-xs text-zinc-600 max-w-sm">
                Kurasi visual siluet streetwear lokal dalam bingkai editorial bergaya film klasik.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <a href="{{ route('catalog.index', ['category' => 'outerwear']) }}#koleksi"
               class="group relative aspect-[4/5] bg-zinc-900 border border-zinc-300 overflow-hidden block">
                <img src="{{ asset('images/editorial/lookbook-outerwear.jpg') }}"
                     alt="DEEPWAVE Archive 01 Outerwear Lookbook"
                     class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-700 ease-out">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-7 sm:p-9 text-white">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-zinc-300">Archive 01 &middot; Outerwear</p>
                    <h3 class="mt-2 font-serif text-3xl sm:text-4xl font-normal text-white">Midnight Silhouette</h3>
                    <span class="mt-4 inline-block text-[11px] font-semibold uppercase tracking-[0.18em] text-white underline underline-offset-4 group-hover:text-zinc-300 transition">
                        Lihat Koleksi Outerwear
                    </span>
                </div>
            </a>

            <a href="{{ route('catalog.index', ['category' => 't-shirts']) }}#koleksi"
               class="group relative aspect-[4/5] bg-zinc-900 border border-zinc-300 overflow-hidden block">
                <img src="{{ asset('images/editorial/lookbook-street.jpg') }}"
                     alt="DEEPWAVE Archive 02 Street Essential Lookbook"
                     class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-700 ease-out">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-7 sm:p-9 text-white">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-zinc-300">Archive 02 &middot; Street Essential</p>
                    <h3 class="mt-2 font-serif text-3xl sm:text-4xl font-normal text-white">Vintage Ash &amp; Utility</h3>
                    <span class="mt-4 inline-block text-[11px] font-semibold uppercase tracking-[0.18em] text-white underline underline-offset-4 group-hover:text-zinc-300 transition">
                        Lihat Koleksi T-Shirts
                    </span>
                </div>
            </a>
        </div>
    </section>

    <!-- Koleksi Produk -->
    <main id="koleksi" class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 py-16 md:py-20 w-full flex-1">
        @if(session('error'))
            <div class="mb-8 px-5 py-4 rounded-none bg-white border border-black text-black text-xs font-medium tracking-wide flex items-center gap-3">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-8 px-5 py-4 rounded-none bg-black text-white text-xs font-medium tracking-wide flex items-center gap-3">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Search Mobile -->
        <form action="{{ route('catalog.index') }}#koleksi" method="GET" class="md:hidden mb-8">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <div class="relative border-b border-zinc-400 focus-within:border-black transition">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="CARI KOLEKSI..."
                    class="w-full pl-0 pr-8 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] bg-transparent border-0 text-black placeholder:text-zinc-500 focus:ring-0">
                <button type="submit" aria-label="Cari produk" class="absolute right-0 top-1/2 -translate-y-1/2 text-zinc-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                    </svg>
                </button>
            </div>
        </form>

        <!-- Category Tabs -->
        <div class="flex items-center justify-between flex-wrap gap-6 pb-5 mb-12 border-b border-zinc-300">
            <div class="flex items-center gap-6 sm:gap-8 overflow-x-auto pb-1">
                <a href="{{ route('catalog.index', request()->only('search')) }}#koleksi"
                   class="pb-2 text-[11px] font-semibold uppercase tracking-[0.18em] whitespace-nowrap border-b-2 transition {{ !request('category') ? 'border-black text-black' : 'border-transparent text-zinc-700 hover:text-black' }}">
                    Semua Koleksi
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('catalog.index', array_merge(request()->only('search'), ['category' => $category->slug])) }}#koleksi"
                       class="pb-2 text-[11px] font-semibold uppercase tracking-[0.18em] whitespace-nowrap border-b-2 transition {{ request('category') === $category->slug ? 'border-black text-black' : 'border-transparent text-zinc-700 hover:text-black' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>

            <div class="flex items-center gap-6">
                @if(request('search') || request('category'))
                    <a href="{{ route('catalog.index') }}#koleksi" class="text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700 hover:text-black underline underline-offset-4">
                        Reset Filter
                    </a>
                @endif
                <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700 tabular-nums">
                    {{ $products->count() }} Karya
                </span>
            </div>
        </div>

        <!-- Product Grid -->
        @if($products->isEmpty())
            <div class="text-center py-24 border border-zinc-300 bg-white">
                <p class="font-serif text-2xl text-black">Koleksi tidak ditemukan</p>
                <a href="{{ route('catalog.index') }}#koleksi"
                   class="inline-block mt-6 px-7 py-3 bg-black text-white rounded-none text-[11px] font-semibold uppercase tracking-[0.18em] hover:bg-zinc-900 transition">
                    Lihat Semua Koleksi
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <a href="{{ route('catalog.show', $product) }}"
                       class="group block bg-white border border-zinc-300 hover:border-black transition duration-300">
                        <div class="relative aspect-[4/5] bg-[#EFEFED] border-b border-zinc-300 overflow-hidden">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                     class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-700 ease-out">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center">
                                    <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-zinc-700">{{ $product->category->name }}</span>
                                    <span class="mt-2 font-serif text-lg text-zinc-900 line-clamp-2">{{ $product->name }}</span>
                                </div>
                            @endif

                            @if($product->stock <= 0)
                                <div class="absolute inset-0 bg-white/75 flex items-center justify-center">
                                    <span class="px-4 py-1.5 border border-black bg-white text-black text-[10px] font-semibold uppercase tracking-[0.2em]">
                                        Stok Habis
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="p-5 space-y-1.5">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-zinc-700">
                                {{ $product->category->name }}
                            </p>
                            <h2 class="font-serif text-xl font-medium text-black leading-snug line-clamp-2 group-hover:underline underline-offset-4">
                                {{ $product->name }}
                            </h2>
                            <p class="pt-1 text-xs font-semibold text-zinc-950 tabular-nums tracking-wide">
                                Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </main>

    <x-public-footer />

</body>
</html>
