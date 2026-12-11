<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    public function index()
    {
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        $customers = User::where('role', User::ROLE_CUSTOMER)->orderBy('name')->get(['id', 'name', 'email']);
        $transactions = Transaction::with(['product', 'user'])->latest()->get();

        return view('admin.transactions.index', compact('products', 'customers', 'transactions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'user_id' => ['nullable', Rule::exists('users', 'id')->where('role', User::ROLE_CUSTOMER)],
            'customer_name' => 'nullable|string|max:255',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->stock < $validated['quantity']) {
            return back()->with('error', 'Stok tidak mencukupi! Sisa stok saat ini: '.$product->stock);
        }

        $customer = ! empty($validated['user_id']) ? User::find($validated['user_id']) : null;

        DB::transaction(function () use ($product, $validated, $customer) {
            $totalPrice = $product->selling_price * $validated['quantity'];
            $totalProfit = ($product->selling_price - $product->cost_price) * $validated['quantity'];

            Transaction::create([
                'order_code' => Transaction::generateOrderCode(),
                'product_id' => $product->id,
                'user_id' => $customer?->id,
                'customer_name' => $validated['customer_name'] ?: ($customer?->name ?? 'Pelanggan Umum'),
                'payment_method' => 'Transfer Bank / QRIS',
                'quantity' => $validated['quantity'],
                'total_price' => $totalPrice,
                'total_profit' => $totalProfit,
                'status' => Transaction::STATUS_DIKEMAS,
                'estimated_arrival' => '2 - 3 Hari Kerja',
            ]);

            $product->decrement('stock', $validated['quantity']);
        });

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaksi dicatat! Stok produk otomatis berkurang.');
    }

    /**
     * Perbarui status pengiriman dan estimasi tiba pesanan.
     */
    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(Transaction::STATUSES))],
            'estimated_arrival' => ['nullable', 'string', 'max:120'],
        ]);

        $transaction->update([
            'status' => $validated['status'],
            'estimated_arrival' => $validated['estimated_arrival'] !== null && trim($validated['estimated_arrival']) !== ''
                ? trim($validated['estimated_arrival'])
                : null,
        ]);

        return redirect()->route('admin.transactions.index')
            ->with('success', "Status pesanan {$transaction->order_code} diperbarui menjadi ".$transaction->statusLabel().'.');
    }

    public function destroy(Transaction $transaction)
    {
        DB::transaction(function () use ($transaction) {
            // Kembalikan stok jika transaksi dibatalkan/dihapus
            if ($transaction->product) {
                $transaction->product->increment('stock', $transaction->quantity);
            }
            $transaction->delete();
        });

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaksi dihapus dan stok dikembalikan.');
    }
}
