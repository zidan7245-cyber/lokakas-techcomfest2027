<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Transaction::sum('total_price');
        $totalProfit = Transaction::sum('total_profit');
        $totalTransactions = Transaction::count();
        $totalProducts = Product::count();

        // Produk yang stoknya 10 atau kurang (peringatan stok menipis)
        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 10)
            ->orderBy('stock', 'asc')
            ->get();

        // 5 transaksi terbaru
        $recentTransactions = Transaction::with('product')
            ->latest()
            ->take(5)
            ->get();

        // Data grafik omzet & profit 7 hari transaksi terakhir (urutan kronologis)
        $chartData = Transaction::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_price) as revenue'),
            DB::raw('SUM(total_profit) as profit')
        )
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->take(7)
            ->get()
            ->reverse()
            ->values();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalProfit',
            'totalTransactions',
            'totalProducts',
            'lowStockProducts',
            'recentTransactions',
            'chartData'
        ));
    }
}
