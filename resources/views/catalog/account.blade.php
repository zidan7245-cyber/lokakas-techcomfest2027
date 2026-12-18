<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Saya — DEEPWAVE Streetwear</title>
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
<body class="bg-[#F7F7F5] text-black antialiased selection:bg-black selection:text-white min-h-screen flex flex-col overflow-x-hidden">

    @include('catalog.partials.navbar', ['showSearch' => false])

    <main class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 py-10 sm:py-16 w-full flex-1">
        @if(session('success'))
            <div class="mb-8 px-5 py-4 rounded-none bg-black text-white text-xs font-medium tracking-wide flex items-center gap-3">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-8 border-b border-zinc-300">
            <div>
                <a href="{{ route('catalog.index') }}"
                   class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700 hover:text-black transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    <span>Kembali ke Katalog</span>
                </a>
                <h1 class="mt-4 font-serif text-3xl sm:text-5xl font-normal tracking-tight text-black">Akun Saya</h1>
                <p class="mt-2 text-xs text-zinc-600 tracking-wide">Profil pelanggan, verifikasi alamat pengiriman, dan pelacakan status pesanan real-time.</p>
            </div>

            @if($user->isAdmin())
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center justify-center px-6 py-3.5 bg-black text-white border border-black rounded-none text-[11px] font-semibold uppercase tracking-[0.18em] hover:bg-zinc-900 transition shrink-0">
                    Buka Dashboard Admin
                </a>
            @endif
        </div>

        <!-- Ringkasan & Informasi Akun -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 py-10 border-b border-zinc-300">
            <div class="lg:col-span-4 bg-white border border-zinc-300 rounded-none p-7">
                <div class="flex items-center justify-between pb-4 border-b border-zinc-300">
                    <h2 class="text-[11px] font-semibold uppercase tracking-[0.2em] text-zinc-700">Profil Pelanggan</h2>
                    <span class="px-2.5 py-1 border border-black text-[10px] font-semibold uppercase tracking-[0.16em] text-black">
                        {{ $user->isAdmin() ? 'Admin' : 'Customer' }}
                    </span>
                </div>

                <dl class="mt-5 space-y-4 text-sm">
                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700">Nama</dt>
                        <dd class="mt-1 font-serif text-2xl text-black">{{ $user->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700">Email</dt>
                        <dd class="mt-1 text-xs font-medium text-zinc-900 break-all">{{ $user->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700">Terdaftar Sejak</dt>
                        <dd class="mt-1 text-xs font-medium text-zinc-900 tabular-nums">{{ $user->created_at->format('d M Y') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="bg-white border border-zinc-300 rounded-none p-7 flex flex-col justify-between">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-zinc-700">Total Pesanan</p>
                    <div class="mt-6">
                        <p class="font-serif text-4xl text-black tabular-nums">{{ $summary['orders'] }}</p>
                        <p class="mt-1 text-xs text-zinc-600">Transaksi tercatat</p>
                    </div>
                </div>

                <div class="bg-white border border-zinc-300 rounded-none p-7 flex flex-col justify-between">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-zinc-700">Total Item</p>
                    <div class="mt-6">
                        <p class="font-serif text-4xl text-black tabular-nums">{{ $summary['items'] }}</p>
                        <p class="mt-1 text-xs text-zinc-600">Produk dibeli</p>
                    </div>
                </div>

                <div class="bg-black text-white border border-black rounded-none p-7 flex flex-col justify-between">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-zinc-300">Total Belanja</p>
                    <div class="mt-6">
                        <p class="font-serif text-3xl text-white tabular-nums">
                            Rp {{ number_format($summary['spent'], 0, ',', '.') }}
                        </p>
                        <p class="mt-1 text-xs text-zinc-300">Akumulasi transaksi</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alamat Pengiriman Utama & Verifikasi -->
        <section class="py-10 border-b border-zinc-300">
            <div class="bg-white border border-zinc-300 rounded-none p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-300">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-zinc-700">Pengiriman Otomatis</p>
                        <h2 class="mt-1.5 font-serif text-2xl sm:text-3xl font-normal text-black">Alamat Pengiriman Utama</h2>
                    </div>

                    @if($user->hasVerifiedAddress())
                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-black text-white text-[10px] font-semibold uppercase tracking-[0.18em] shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                            <span>ALAMAT TERVERIFIKASI</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-amber-50 border border-black text-black text-[10px] font-semibold uppercase tracking-[0.18em] shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                            </svg>
                            <span>LENGKAPI &amp; VERIFIKASI ALAMAT</span>
                        </span>
                    @endif
                </div>

                @if($user->hasVerifiedAddress())
                    <div class="mt-6 p-4 bg-[#F7F7F5] border border-zinc-300 text-xs text-zinc-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <p class="font-semibold text-black tabular-nums">{{ $user->phone }} &middot; {{ $user->formattedShippingAddress() }}</p>
                            <p class="mt-1 text-zinc-600 tabular-nums">Terverifikasi pada {{ $user->address_verified_at->format('d M Y, H:i') }} WIB — terisi otomatis saat checkout.</p>
                        </div>
                    </div>
                @else
                    <p class="mt-6 text-xs text-zinc-600 leading-relaxed">
                        Lengkapi nomor WhatsApp dan alamat pengiriman utama Anda di bawah ini agar transaksi checkout berikutnya langsung terisi otomatis.
                    </p>
                @endif

                <form action="{{ route('account.address.update') }}" method="POST" class="mt-6 grid grid-cols-1 md:grid-cols-12 gap-5">
                    @csrf
                    @method('PATCH')

                    <div class="md:col-span-4">
                        <label for="accountPhone" class="block text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700 mb-2">
                            Nomor WhatsApp / HP
                        </label>
                        <input type="text" id="accountPhone" name="phone"
                               value="{{ old('phone', $user->phone) }}" required
                               placeholder="08xxxxxxxxxx"
                               class="w-full rounded-none border border-zinc-300 bg-white px-4 py-3 text-sm tabular-nums text-black placeholder:text-zinc-400 focus:border-black focus:ring-0">
                        @error('phone')
                            <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-5">
                        <label for="accountCity" class="block text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700 mb-2">
                            Kota / Kecamatan
                        </label>
                        <input type="text" id="accountCity" name="city"
                               value="{{ old('city', $user->city) }}" required
                               placeholder="Contoh: Telukbetung Selatan, Bandar Lampung"
                               class="w-full rounded-none border border-zinc-300 bg-white px-4 py-3 text-sm text-black placeholder:text-zinc-400 focus:border-black focus:ring-0">
                        @error('city')
                            <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-3">
                        <label for="accountPostalCode" class="block text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700 mb-2">
                            Kode Pos
                        </label>
                        <input type="text" id="accountPostalCode" name="postal_code"
                               value="{{ old('postal_code', $user->postal_code) }}" required
                               placeholder="35223"
                               class="w-full rounded-none border border-zinc-300 bg-white px-4 py-3 text-sm tabular-nums text-black placeholder:text-zinc-400 focus:border-black focus:ring-0">
                        @error('postal_code')
                            <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-9">
                        <label for="accountAddress" class="block text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700 mb-2">
                            Alamat Lengkap Pengiriman
                        </label>
                        <input type="text" id="accountAddress" name="address"
                               value="{{ old('address', $user->address) }}" required
                               placeholder="Nama jalan, nomor rumah, RT/RW, patokan..."
                               class="w-full rounded-none border border-zinc-300 bg-white px-4 py-3 text-sm text-black placeholder:text-zinc-400 focus:border-black focus:ring-0">
                        @error('address')
                            <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-3 flex items-end">
                        <button type="submit"
                                class="w-full py-3.5 px-5 bg-black text-white border border-black rounded-none text-[11px] font-semibold uppercase tracking-[0.18em] hover:bg-zinc-900 transition">
                            {{ $user->hasVerifiedAddress() ? 'Perbarui Alamat' : 'Simpan & Verifikasi' }}
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Riwayat Pesanan & Live Order Tracking -->
        <section class="pt-12">
            <div class="flex items-end justify-between gap-4 mb-8">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-zinc-700">Live Order Tracking</p>
                    <h2 class="mt-1.5 font-serif text-3xl font-normal text-black">Riwayat &amp; Status Pesanan</h2>
                </div>
                <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700 tabular-nums">{{ $transactions->count() }} pesanan</span>
            </div>

            @if($transactions->isEmpty())
                <div class="p-16 text-center border border-zinc-300 bg-white rounded-none">
                    <p class="font-serif text-2xl text-black">Belum ada pesanan tercatat</p>
                    <p class="mt-2 text-xs text-zinc-600 max-w-md mx-auto leading-relaxed">
                        Mulai pemesanan produk dari katalog DEEPWAVE untuk memantau status pengemasan dan pengiriman secara langsung di sini.
                    </p>
                    <a href="{{ route('catalog.index') }}"
                       class="mt-6 inline-block px-8 py-3.5 bg-black text-white border border-black rounded-none text-[11px] font-semibold uppercase tracking-[0.18em] hover:bg-zinc-900 transition">
                        Jelajahi Katalog
                    </a>
                </div>
            @else
                @php
                    $stages = [
                        1 => 'Pesanan Diterima',
                        2 => 'Sedang Dikemas',
                        3 => 'Dalam Pengiriman',
                        4 => 'Pesanan Diterima Pembeli',
                    ];
                @endphp

                <div class="space-y-6">
                    @foreach($transactions as $trx)
                        @php
                            $currentStep = $trx->statusStep();
                        @endphp

                        <article class="bg-white border border-zinc-300 rounded-none p-6 sm:p-8">
                            <!-- Header Pesanan -->
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-zinc-300">
                                <div class="space-y-1">
                                    <div class="flex flex-wrap items-center gap-3">
                                        <span class="text-xs font-bold uppercase tracking-[0.16em] text-black tabular-nums">{{ $trx->order_code }}</span>
                                        <span class="px-3 py-1 bg-black text-white text-[10px] font-semibold uppercase tracking-[0.16em]">
                                            {{ $trx->statusLabel() }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-zinc-600 tabular-nums">
                                        Dipesan pada {{ $trx->created_at->format('d M Y, H:i') }} WIB
                                    </p>
                                </div>

                                <div class="md:text-right">
                                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700">Estimasi Tiba</p>
                                    <p class="mt-0.5 text-sm font-semibold text-black tabular-nums">
                                        {{ $trx->estimated_arrival ?: 'Menunggu konfirmasi' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Detail Produk & Alamat -->
                            <div class="py-6 grid grid-cols-1 md:grid-cols-12 gap-6 border-b border-zinc-300">
                                <div class="md:col-span-6 flex items-start gap-4">
                                    <div class="w-20 h-24 bg-[#EFEFED] border border-zinc-300 shrink-0 overflow-hidden">
                                        @if($trx->product && $trx->product->image)
                                            <img src="{{ asset('storage/' . $trx->product->image) }}" alt="{{ $trx->product->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-[10px] font-semibold uppercase tracking-widest text-zinc-700">
                                                DW
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-zinc-700">
                                            {{ $trx->product?->category?->name ?? 'Koleksi' }}
                                        </p>
                                        @if($trx->product)
                                            <a href="{{ route('catalog.show', $trx->product) }}" class="mt-1 block font-serif text-xl text-black hover:underline underline-offset-4">
                                                {{ $trx->product->name }}
                                            </a>
                                        @else
                                            <span class="mt-1 block font-serif text-xl text-zinc-600">Produk dihapus</span>
                                        @endif
                                        <p class="mt-2 text-xs text-zinc-600 tabular-nums">
                                            Jumlah: <strong class="text-black">{{ $trx->quantity }} pcs</strong> &middot;
                                            Total: <strong class="text-black">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</strong>
                                        </p>
                                    </div>
                                </div>

                                <div class="md:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                    <div>
                                        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700">Metode Pembayaran</p>
                                        <p class="mt-1 font-medium text-black">{{ $trx->payment_method }}</p>
                                    </div>
                                    <div>
                                        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700">Alamat Pengiriman</p>
                                        <p class="mt-1 text-zinc-700 leading-relaxed">{{ $trx->shipping_address ?: 'Pengambilan langsung di toko' }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Tracking Stepper (4 Tahap Visual) -->
                            <div class="pt-6">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-zinc-700 mb-5">Progres Pengiriman</p>
                                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                                    @foreach($stages as $stepNumber => $stageLabel)
                                        @php
                                            $isCompletedOrActive = $stepNumber <= $currentStep;
                                            $isCurrent = $stepNumber === $currentStep;
                                        @endphp
                                        <div class="relative">
                                            <div class="h-[2px] w-full {{ $isCompletedOrActive ? 'bg-black' : 'bg-zinc-300' }}"></div>
                                            <div class="mt-3 flex items-start gap-2.5">
                                                <div class="w-5 h-5 shrink-0 border flex items-center justify-center text-[10px] font-bold tabular-nums {{ $isCompletedOrActive ? 'bg-black border-black text-white' : 'bg-white border-zinc-400 text-zinc-600' }}">
                                                    @if($stepNumber < $currentStep || $currentStep === 4)
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                                        </svg>
                                                    @else
                                                        {{ $stepNumber }}
                                                    @endif
                                                </div>
                                                <div>
                                                    <p class="text-[11px] font-semibold uppercase tracking-[0.12em] {{ $isCompletedOrActive ? 'text-black' : 'text-zinc-600' }}">
                                                        {{ $stageLabel }}
                                                    </p>
                                                    @if($isCurrent)
                                                        <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-[0.16em] text-zinc-700">Status saat ini</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>

    <x-public-footer />

</body>
</html>
