<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} — DEEPWAVE Streetwear</title>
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

    <!-- Split Layout 50:50 Luxury Editorial -->
    <main class="w-full flex-1">
        <div class="bg-white border-b border-zinc-300">
            <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 py-4">
                <a href="{{ route('catalog.index') }}"
                   class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700 hover:text-black transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    <span>Kembali ke Katalog</span>
                </a>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 py-10 sm:py-14">
            <section class="bg-white border border-zinc-300 grid grid-cols-1 lg:grid-cols-2">
                <!-- Kiri: Foto Produk Penuh -->
                <div class="bg-[#EFEFED] aspect-square lg:aspect-auto lg:min-h-[620px] border-b lg:border-b-0 lg:border-r border-zinc-300 overflow-hidden">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center p-10 text-center">
                            <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-zinc-700">{{ $product->category->name }}</span>
                            <span class="mt-3 font-serif text-3xl text-black">{{ $product->name }}</span>
                        </div>
                    @endif
                </div>

                <!-- Kanan: Detail Produk & Checkout -->
                <div class="bg-white px-6 py-12 sm:px-12 lg:px-16 lg:py-20 flex flex-col justify-center">
                    <div class="max-w-md w-full mx-auto lg:mx-0">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-zinc-700">
                            {{ $product->category->name }}
                        </p>

                        <h1 class="mt-3 font-serif text-3xl sm:text-4xl font-normal tracking-tight text-black leading-tight">
                            {{ $product->name }}
                        </h1>

                        <p class="mt-5 text-lg font-semibold text-black tabular-nums tracking-wide">
                            Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                        </p>

                        <div class="mt-6 pt-6 border-t border-zinc-300">
                            <div class="flex items-center justify-between text-[11px] uppercase tracking-[0.18em]">
                                <span class="font-semibold text-zinc-700">Ketersediaan</span>
                                @if($product->stock > 0)
                                    <span class="font-semibold text-black tabular-nums">Tersedia · {{ $product->stock }} pcs</span>
                                @else
                                    <span class="font-semibold text-zinc-700">Stok Habis</span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-6 pt-6 border-t border-zinc-300">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700 mb-2">Deskripsi</p>
                            <p class="text-sm text-zinc-600 leading-relaxed">
                                {{ $product->description ?: 'Produk fesyen lokal dari studi kasus UMKM DEEPWAVE Streetwear.' }}
                            </p>
                        </div>

                        <!-- Tombol Utama -->
                        <div class="mt-10 space-y-4">
                            @if($product->stock > 0)
                                @auth
                                    <button type="button" onclick="openCheckoutModal()"
                                            class="w-full py-4 px-6 bg-black text-white border border-black rounded-none text-[11px] font-semibold uppercase tracking-[0.2em] hover:bg-zinc-900 transition">
                                        BELI SEKARANG
                                    </button>
                                @else
                                    <a href="{{ route('login') }}"
                                       class="block w-full text-center py-4 px-6 bg-black text-white border border-black rounded-none text-[11px] font-semibold uppercase tracking-[0.2em] hover:bg-zinc-900 transition">
                                        BELI SEKARANG
                                    </a>
                                @endauth
                            @else
                                <button type="button" disabled
                                        class="w-full py-4 px-6 bg-zinc-200 text-zinc-700 border border-zinc-300 rounded-none text-[11px] font-semibold uppercase tracking-[0.2em] cursor-not-allowed">
                                    STOK SEDANG HABIS
                                </button>
                            @endif

                            <div class="text-center pt-1">
                                <a href="https://wa.me/6282382262838" target="_blank" rel="noopener noreferrer"
                                   class="text-[11px] font-medium text-zinc-700 hover:text-black underline underline-offset-4 transition">
                                    Butuh bantuan? Hubungi Client Services
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Produk Serupa -->
        @if($relatedProducts->isNotEmpty())
            <section class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 pb-16 md:pb-20">
                <div class="mb-8">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-zinc-700">Koleksi Terkait</p>
                    <h2 class="mt-1.5 font-serif text-2xl sm:text-3xl font-normal text-black">Lainnya di {{ $product->category->name }}</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $item)
                        <a href="{{ route('catalog.show', $item) }}" class="group block bg-white border border-zinc-300 hover:border-black transition">
                            <div class="aspect-[4/5] bg-[#EFEFED] border-b border-zinc-300 overflow-hidden">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}"
                                         class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-700 ease-out">
                                @else
                                    <div class="w-full h-full flex items-center justify-center p-6 text-center">
                                        <span class="font-serif text-lg text-black">{{ $item->name }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="p-4">
                                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-zinc-700">{{ $item->category->name }}</p>
                                <h3 class="mt-1 font-serif text-lg text-black line-clamp-1 group-hover:underline underline-offset-4">{{ $item->name }}</h3>
                                <p class="mt-1 text-xs font-semibold text-zinc-950 tabular-nums">Rp {{ number_format($item->selling_price, 0, ',', '.') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    <x-public-footer />

    @auth
        @if($product->stock > 0)
            @php
                $checkoutUser = auth()->user();
                $hasVerifiedAddress = $checkoutUser->hasVerifiedAddress();
                $prefilledPhone = old('phone', $checkoutUser->phone ?? '');
                $prefilledAddress = old('shipping_address', $hasVerifiedAddress ? $checkoutUser->formattedShippingAddress() : '');
                $showAddressInputs = ! $hasVerifiedAddress || old('use_custom_address') === '1' || $errors->has('phone') || $errors->has('shipping_address');
            @endphp

            <!-- Modal Checkout Online -->
            <div id="checkoutModal"
                 class="fixed inset-0 z-50 {{ $errors->any() ? 'flex' : 'hidden' }} items-center justify-center bg-black/65 backdrop-blur-[2px] p-4"
                 role="dialog" aria-modal="true" aria-labelledby="checkoutModalTitle">
                <div class="bg-white border border-black rounded-none w-full max-w-lg p-6 sm:p-8 relative max-h-[90vh] overflow-y-auto">
                    <div class="flex items-start justify-between gap-4 pb-5 border-b border-zinc-300">
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-zinc-700">Checkout Online</p>
                            <h2 id="checkoutModalTitle" class="mt-1 font-serif text-2xl text-black">{{ $product->name }}</h2>
                        </div>
                        <button type="button" onclick="closeCheckoutModal()" aria-label="Tutup modal"
                                class="p-1.5 text-zinc-700 hover:text-black transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <form action="{{ route('checkout.store', $product) }}" method="POST" class="mt-6 space-y-5">
                        @csrf
                        <input type="hidden" name="use_custom_address" id="useCustomAddressFlag" value="{{ $showAddressInputs ? '1' : '0' }}">

                        <div>
                            <label for="checkoutQty" class="block text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700 mb-2">
                                Jumlah (Maks. {{ $product->stock }} pcs)
                            </label>
                            <input type="number" id="checkoutQty" name="quantity"
                                   value="{{ old('quantity', 1) }}" min="1" max="{{ $product->stock }}" required
                                   class="w-full rounded-none border border-zinc-300 px-4 py-3 text-sm tabular-nums text-black focus:border-black focus:ring-0">
                            @error('quantity')
                                <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        @if($hasVerifiedAddress)
                            <!-- Ringkasan Alamat Terverifikasi -->
                            <div class="p-4 bg-[#F7F7F5] border border-zinc-300 space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-2.5 py-0.5 bg-black text-white text-[10px] font-semibold uppercase tracking-[0.16em]">
                                        ALAMAT TERVERIFIKASI
                                    </span>
                                    <button type="button" id="toggleCustomAddressBtn" onclick="toggleCustomAddress()"
                                            class="text-[11px] font-semibold text-black underline underline-offset-4 hover:text-zinc-700">
                                        {{ $showAddressInputs ? 'Pakai alamat tersimpan' : 'Gunakan alamat lain' }}
                                    </button>
                                </div>
                                <p class="text-xs font-semibold text-black tabular-nums">{{ $checkoutUser->phone }}</p>
                                <p class="text-xs text-zinc-700 leading-relaxed">{{ $checkoutUser->formattedShippingAddress() }}</p>
                            </div>
                        @else
                            <div class="p-3.5 bg-[#F7F7F5] border border-zinc-300 text-xs text-zinc-700 leading-relaxed">
                                Alamat pengiriman dan nomor HP yang Anda masukkan akan otomatis disimpan dan diverifikasi ke profil akun Anda.
                            </div>
                        @endif

                        <!-- Input Nomor HP & Alamat Pengiriman (Pre-filled bila sudah terverifikasi) -->
                        <div id="customAddressFields" class="space-y-4 {{ $showAddressInputs ? '' : 'hidden' }}">
                            <div>
                                <label for="checkoutPhone" class="block text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700 mb-2">
                                    Nomor WhatsApp / HP
                                </label>
                                <input type="text" id="checkoutPhone" name="phone"
                                       value="{{ $prefilledPhone }}" required
                                       placeholder="08xxxxxxxxxx"
                                       class="w-full rounded-none border border-zinc-300 px-4 py-3 text-sm tabular-nums text-black placeholder:text-zinc-400 focus:border-black focus:ring-0">
                                @error('phone')
                                    <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="shippingAddress" class="block text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700 mb-2">
                                    Alamat Pengiriman Lengkap
                                </label>
                                <textarea id="shippingAddress" name="shipping_address" rows="3" required
                                          placeholder="Nama jalan, nomor rumah, kecamatan, kota, kode pos..."
                                          class="w-full rounded-none border border-zinc-300 px-4 py-3 text-sm text-black placeholder:text-zinc-400 focus:border-black focus:ring-0">{{ $prefilledAddress }}</textarea>
                                @error('shipping_address')
                                    <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <span class="block text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-700 mb-2">
                                Metode Pembayaran
                            </span>
                            <div class="grid grid-cols-3 gap-2.5">
                                @foreach(\App\Models\Transaction::PAYMENT_METHODS as $method)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="payment_method" value="{{ $method }}"
                                               @checked(old('payment_method', 'QRIS') === $method)
                                               class="sr-only peer">
                                        <span class="block text-center py-3 px-2 border border-zinc-300 rounded-none text-[11px] font-semibold uppercase tracking-[0.14em] text-zinc-700 peer-checked:bg-black peer-checked:text-white peer-checked:border-black transition">
                                            {{ $method }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @error('payment_method')
                                <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Ringkasan Total -->
                        <div class="p-4 bg-[#F7F7F5] border border-zinc-300 space-y-2 text-xs">
                            <div class="flex items-center justify-between text-zinc-700">
                                <span>Harga Satuan</span>
                                <span class="tabular-nums font-medium text-black">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-zinc-300 text-sm font-semibold text-black">
                                <span class="uppercase tracking-[0.14em] text-[11px]">Total Pembayaran</span>
                                <span id="checkoutTotal" class="tabular-nums">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full py-4 px-6 bg-black text-white border border-black rounded-none text-[11px] font-semibold uppercase tracking-[0.2em] hover:bg-zinc-900 transition">
                            KONFIRMASI PESANAN
                        </button>
                    </form>
                </div>
            </div>

            <script>
                const checkoutModal = document.getElementById('checkoutModal');
                const checkoutQty = document.getElementById('checkoutQty');
                const checkoutTotal = document.getElementById('checkoutTotal');
                const customAddressFields = document.getElementById('customAddressFields');
                const toggleCustomAddressBtn = document.getElementById('toggleCustomAddressBtn');
                const useCustomAddressFlag = document.getElementById('useCustomAddressFlag');
                const checkoutPhone = document.getElementById('checkoutPhone');
                const shippingAddress = document.getElementById('shippingAddress');
                const savedPhone = @json($checkoutUser->phone ?? '');
                const savedAddress = @json($hasVerifiedAddress ? $checkoutUser->formattedShippingAddress() : '');
                const unitPrice = {{ (int) $product->selling_price }};
                const maxStock = {{ (int) $product->stock }};

                function openCheckoutModal() {
                    checkoutModal.classList.remove('hidden');
                    checkoutModal.classList.add('flex');
                    updateCheckoutTotal();
                }

                function closeCheckoutModal() {
                    checkoutModal.classList.add('hidden');
                    checkoutModal.classList.remove('flex');
                }

                function toggleCustomAddress() {
                    const isHidden = customAddressFields.classList.contains('hidden');
                    if (isHidden) {
                        customAddressFields.classList.remove('hidden');
                        useCustomAddressFlag.value = '1';
                        toggleCustomAddressBtn.textContent = 'Pakai alamat tersimpan';
                    } else {
                        customAddressFields.classList.add('hidden');
                        useCustomAddressFlag.value = '0';
                        checkoutPhone.value = savedPhone;
                        shippingAddress.value = savedAddress;
                        toggleCustomAddressBtn.textContent = 'Gunakan alamat lain';
                    }
                }

                function updateCheckoutTotal() {
                    let qty = parseInt(checkoutQty.value || 1, 10);
                    if (isNaN(qty) || qty < 1) qty = 1;
                    if (qty > maxStock) qty = maxStock;
                    checkoutTotal.textContent = 'Rp ' + (unitPrice * qty).toLocaleString('id-ID');
                }

                checkoutQty?.addEventListener('input', updateCheckoutTotal);
                checkoutModal?.addEventListener('click', function (event) {
                    if (event.target === checkoutModal) {
                        closeCheckoutModal();
                    }
                });
            </script>
        @endif
    @endauth
</body>
</html>
