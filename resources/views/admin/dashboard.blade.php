@extends('admin.layout')

@section('title', 'Ringkasan Profit')
@section('header', 'Ringkasan Bisnis & Profit')

@section('content')
    <!-- 4 Kartu Metrik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="bg-white p-5 rounded-xl border border-zinc-200">
            <p class="text-[11px] font-bold uppercase tracking-wider text-zinc-400">Total Omzet</p>
            <p class="mt-2 text-2xl font-extrabold tracking-tight text-zinc-950 tabular-nums">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-zinc-500">Pendapatan kotor tercatat</p>
        </div>

        <div class="bg-zinc-950 text-white p-5 rounded-xl border border-zinc-900">
            <p class="text-[11px] font-bold uppercase tracking-wider text-zinc-400">Profit Bersih</p>
            <p class="mt-2 text-2xl font-extrabold tracking-tight text-white tabular-nums">
                Rp {{ number_format($totalProfit, 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-zinc-400">Selisih harga jual & HPP</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-zinc-200">
            <p class="text-[11px] font-bold uppercase tracking-wider text-zinc-400">Total Transaksi</p>
            <p class="mt-2 text-2xl font-extrabold tracking-tight text-zinc-950 tabular-nums">
                {{ $totalTransactions }}
            </p>
            <p class="mt-1 text-xs text-zinc-500">Pesanan berhasil masuk</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-zinc-200">
            <p class="text-[11px] font-bold uppercase tracking-wider text-zinc-400">Total Koleksi</p>
            <p class="mt-2 text-2xl font-extrabold tracking-tight text-zinc-950 tabular-nums">
                {{ $totalProducts }} SKU
            </p>
            <p class="mt-1 text-xs text-zinc-500">Produk aktif di katalog</p>
        </div>
    </div>

    <!-- Grafik & Stok Menipis -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Grafik -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-zinc-200">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="font-bold text-sm text-zinc-950">Perbandingan Omzet & Profit Bersih</h2>
                    <p class="text-xs text-zinc-500 mt-0.5">Rekap 7 hari transaksi terakhir</p>
                </div>
                <a href="{{ route('admin.transactions.index') }}" class="text-xs font-bold text-zinc-900 hover:underline">
                    Buka Kasir →
                </a>
            </div>
            <div class="h-64">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- Peringatan Stok -->
        <div class="bg-white p-6 rounded-xl border border-zinc-200 flex flex-col">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="font-bold text-sm text-zinc-950">Stok Perlu Restock</h2>
                    <p class="text-xs text-zinc-500 mt-0.5">Batas peringatan 10 pcs</p>
                </div>
                <span class="px-2.5 py-0.5 rounded-md text-xs font-bold bg-zinc-100 text-zinc-800 tabular-nums">
                    {{ $lowStockProducts->count() }}
                </span>
            </div>

            @if($lowStockProducts->isEmpty())
                <div class="flex-1 flex flex-col items-center justify-center text-center py-8 border border-dashed border-zinc-200 rounded-lg">
                    <p class="text-xs font-semibold text-zinc-600">Semua stok aman</p>
                    <p class="text-[11px] text-zinc-400 mt-1">Tidak ada item di bawah batas 10 pcs.</p>
                </div>
            @else
                <div class="space-y-2.5 overflow-y-auto max-h-64">
                    @foreach($lowStockProducts as $item)
                        <div class="p-3 rounded-lg border border-zinc-200 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-zinc-900 truncate">{{ $item->name }}</p>
                                <p class="text-[11px] text-zinc-500">{{ $item->category->name }}</p>
                            </div>
                            <span class="shrink-0 px-2 py-1 rounded-md bg-red-50 border border-red-200 text-red-700 text-[11px] font-bold tabular-nums">
                                Sisa {{ $item->stock }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="bg-white rounded-xl border border-zinc-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
            <h2 class="font-bold text-sm text-zinc-950">Transaksi Terbaru</h2>
            <a href="{{ route('admin.transactions.index') }}" class="text-xs font-bold text-zinc-500 hover:text-zinc-950 transition">
                Lihat Semua →
            </a>
        </div>

        @if($recentTransactions->isEmpty())
            <div class="p-10 text-center">
                <p class="text-sm font-semibold text-zinc-700">Belum ada transaksi tercatat</p>
                <p class="text-xs text-zinc-500 mt-1">Catat penjualan pertama di menu Kasir & Transaksi untuk melihat grafik dan profit otomatis.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-50 text-[11px] font-bold uppercase tracking-wider text-zinc-500 border-b border-zinc-200">
                        <tr>
                            <th class="px-6 py-3">Waktu</th>
                            <th class="px-6 py-3">Pelanggan</th>
                            <th class="px-6 py-3">Produk</th>
                            <th class="px-6 py-3 text-center">Qty</th>
                            <th class="px-6 py-3 text-right">Omzet</th>
                            <th class="px-6 py-3 text-right">Profit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @foreach($recentTransactions as $trx)
                            <tr class="hover:bg-zinc-50/80 transition">
                                <td class="px-6 py-3.5 text-xs text-zinc-500 tabular-nums">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                                <td class="px-6 py-3.5 font-semibold text-zinc-900">{{ $trx->customer_name }}</td>
                                <td class="px-6 py-3.5 text-zinc-700">{{ $trx->product->name ?? '-' }}</td>
                                <td class="px-6 py-3.5 text-center font-bold tabular-nums">{{ $trx->quantity }}</td>
                                <td class="px-6 py-3.5 text-right font-semibold tabular-nums">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                                <td class="px-6 py-3.5 text-right font-bold text-zinc-950 tabular-nums">+Rp {{ number_format($trx->total_profit, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartData = @json($chartData);
    const labels = chartData.length ? chartData.map(item => item.date) : ['Belum ada transaksi'];
    const revenues = chartData.length ? chartData.map(item => item.revenue) : [0];
    const profits = chartData.length ? chartData.map(item => item.profit) : [0];

    new Chart(document.getElementById('salesChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Omzet (Rp)',
                    data: revenues,
                    backgroundColor: '#18181b',
                    borderRadius: 4,
                    barPercentage: 0.6
                },
                {
                    label: 'Profit Bersih (Rp)',
                    data: profits,
                    backgroundColor: '#a1a1aa',
                    borderRadius: 4,
                    barPercentage: 0.6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        font: { family: "'Plus Jakarta Sans', sans-serif", size: 12 }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f4f4f5' },
                    ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", size: 11 } }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", size: 11 } }
                }
            }
        }
    });
</script>
@endpush