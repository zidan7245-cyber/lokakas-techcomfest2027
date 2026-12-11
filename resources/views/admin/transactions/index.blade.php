@extends('admin.layout')

@section('title', 'Kasir & Transaksi')
@section('header', 'Kasir & Riwayat Transaksi')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Kasir -->
        <div class="lg:col-span-1">
            <form action="{{ route('admin.transactions.store') }}" method="POST"
                  class="bg-white p-6 rounded-xl border border-zinc-200 space-y-5 sticky top-6">
                @csrf
                <div>
                    <h2 class="font-bold text-sm text-zinc-950">Catat Penjualan Baru</h2>
                    <p class="text-xs text-zinc-500 mt-0.5">Stok otomatis berkurang & profit langsung dihitung.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-2">Pilih Produk</label>
                    <select name="product_id" id="productSelect" required
                            class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-950 focus:ring-0">
                        <option value="" data-price="0" data-cost="0">-- Pilih Produk --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}"
                                    data-price="{{ $product->selling_price }}"
                                    data-cost="{{ $product->cost_price }}"
                                    data-stock="{{ $product->stock }}">
                                {{ $product->name }} (Stok: {{ $product->stock }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-2">Akun Customer</label>
                    <select name="user_id"
                            class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-950 focus:ring-0">
                        <option value="">Tanpa akun (pembeli offline)</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('user_id') == $customer->id)>
                                {{ $customer->name }} ({{ $customer->email }})
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1.5 text-[11px] text-zinc-400">Transaksi akan muncul di halaman Akun Saya milik customer.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-2">Nama Pelanggan</label>
                    <input type="text" name="customer_name" placeholder="Pelanggan Umum (opsional)"
                           class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-950 focus:ring-0">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-2">Jumlah (Qty)</label>
                    <input type="number" name="quantity" id="qtyInput" value="1" min="1" required
                           class="w-full rounded-lg border-zinc-300 text-sm tabular-nums focus:border-zinc-950 focus:ring-0">
                </div>

                <!-- Ringkasan Otomatis -->
                <div class="p-4 rounded-lg bg-zinc-50 border border-zinc-200 space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-zinc-500">Estimasi Omzet</span>
                        <span id="previewTotal" class="font-extrabold text-sm text-zinc-950 tabular-nums">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-zinc-200">
                        <span class="text-zinc-500">Estimasi Profit Bersih</span>
                        <span id="previewProfit" class="font-bold text-emerald-700 tabular-nums">+Rp 0</span>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-3 px-4 rounded-lg bg-zinc-950 text-white text-xs font-bold hover:bg-zinc-800 transition">
                    Simpan Transaksi
                </button>
            </form>
        </div>

        <!-- Tabel Riwayat Transaksi -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl border border-zinc-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
                    <h2 class="font-bold text-sm text-zinc-950">Riwayat Penjualan</h2>
                    <span class="text-xs font-semibold text-zinc-500 tabular-nums">{{ $transactions->count() }} transaksi</span>
                </div>

                @if($transactions->isEmpty())
                    <div class="p-12 text-center">
                        <p class="text-sm font-semibold text-zinc-700">Belum ada transaksi</p>
                        <p class="text-xs text-zinc-500 mt-1">Gunakan form di sebelah kiri untuk mencatat penjualan pertama.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-zinc-50 text-[11px] font-bold uppercase tracking-wider text-zinc-500 border-b border-zinc-200">
                                <tr>
                                    <th class="px-5 py-3">Kode / Waktu</th>
                                    <th class="px-5 py-3">Pelanggan</th>
                                    <th class="px-5 py-3">Produk</th>
                                    <th class="px-5 py-3 text-center">Qty</th>
                                    <th class="px-5 py-3 text-right">Total &amp; Profit</th>
                                    <th class="px-5 py-3">Status &amp; Estimasi Tiba</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100">
                                @foreach($transactions as $trx)
                                    <tr class="hover:bg-zinc-50/80 transition align-top">
                                        <td class="px-5 py-3.5 text-xs tabular-nums whitespace-nowrap">
                                            <span class="block font-bold text-zinc-950">{{ $trx->order_code }}</span>
                                            <span class="block text-zinc-400 mt-0.5">{{ $trx->created_at->format('d M, H:i') }}</span>
                                        </td>
                                        <td class="px-5 py-3.5 min-w-[160px]">
                                            <span class="block font-semibold text-zinc-900">{{ $trx->customer_name }}</span>
                                            <span class="block text-[11px] text-zinc-500 mt-0.5">{{ $trx->payment_method }}</span>
                                            @if($trx->shipping_address)
                                                <span class="block text-[11px] text-zinc-400 mt-0.5 line-clamp-2" title="{{ $trx->shipping_address }}">{{ $trx->shipping_address }}</span>
                                            @elseif($trx->user)
                                                <span class="block text-[11px] text-zinc-400 mt-0.5">Akun terdaftar</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-zinc-700 max-w-[170px]">
                                            <span class="block truncate font-medium">{{ $trx->product->name ?? '-' }}</span>
                                        </td>
                                        <td class="px-5 py-3.5 text-center font-bold tabular-nums">{{ $trx->quantity }}</td>
                                        <td class="px-5 py-3.5 text-right tabular-nums whitespace-nowrap">
                                            <span class="block font-semibold text-zinc-950">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</span>
                                            <span class="block text-xs font-bold text-emerald-700 mt-0.5">+Rp {{ number_format($trx->total_profit, 0, ',', '.') }}</span>
                                        </td>
                                        <td class="px-5 py-3.5 min-w-[230px]">
                                            <form action="{{ route('admin.transactions.update', $trx) }}" method="POST" class="space-y-1.5">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" aria-label="Status pesanan {{ $trx->order_code }}"
                                                        class="w-full rounded-lg border-zinc-300 text-xs font-semibold text-zinc-900 py-1.5 focus:border-zinc-950 focus:ring-0">
                                                    @foreach(\App\Models\Transaction::STATUSES as $statusKey => $statusLabel)
                                                        <option value="{{ $statusKey }}" @selected($trx->status === $statusKey)>
                                                            {{ $statusLabel }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div class="flex items-center gap-1.5">
                                                    <input type="text" name="estimated_arrival" value="{{ $trx->estimated_arrival }}"
                                                           placeholder="Estimasi tiba"
                                                           aria-label="Estimasi tiba {{ $trx->order_code }}"
                                                           class="w-full rounded-lg border-zinc-300 text-xs py-1 px-2.5 focus:border-zinc-950 focus:ring-0">
                                                    <button type="submit"
                                                            class="shrink-0 px-2.5 py-1.5 rounded-lg bg-zinc-950 text-white text-[11px] font-bold hover:bg-zinc-800 transition">
                                                        Simpan
                                                    </button>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                            <form action="{{ route('admin.transactions.destroy', $trx) }}" method="POST"
                                                  onsubmit="return confirm('Batalkan transaksi ini? Stok produk akan dikembalikan otomatis.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-bold text-red-600 hover:underline">
                                                    Batal
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const productSelect = document.getElementById('productSelect');
    const qtyInput = document.getElementById('qtyInput');
    const previewTotal = document.getElementById('previewTotal');
    const previewProfit = document.getElementById('previewProfit');

    function updateSummary() {
        const option = productSelect.options[productSelect.selectedIndex];
        const price = parseInt(option.dataset.price || 0);
        const cost = parseInt(option.dataset.cost || 0);
        const qty = parseInt(qtyInput.value || 0);

        const total = price * qty;
        const profit = (price - cost) * qty;

        previewTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
        previewProfit.textContent = '+Rp ' + profit.toLocaleString('id-ID');
    }

    productSelect.addEventListener('change', updateSummary);
    qtyInput.addEventListener('input', updateSummary);
</script>
@endpush