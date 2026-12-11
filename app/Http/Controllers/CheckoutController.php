<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /**
     * Proses pesanan online customer dari halaman detail produk.
     */
    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'phone' => ['required', 'string', 'min:8', 'max:30'],
            'shipping_address' => ['required', 'string', 'min:8', 'max:1000'],
            'payment_method' => ['required', 'string', Rule::in(Transaction::PAYMENT_METHODS)],
        ], [
            'quantity.required' => 'Jumlah pembelian wajib diisi.',
            'quantity.min' => 'Jumlah pembelian minimal 1 pcs.',
            'phone.required' => 'Nomor WhatsApp / HP wajib diisi.',
            'phone.min' => 'Nomor WhatsApp / HP minimal 8 digit.',
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
            'shipping_address.min' => 'Alamat pengiriman terlalu singkat (minimal 8 karakter).',
            'payment_method.required' => 'Pilih metode pembayaran.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ]);

        $transaction = DB::transaction(function () use ($request, $product, $validated): Transaction {
            $lockedProduct = Product::lockForUpdate()->findOrFail($product->id);
            $qty = (int) $validated['quantity'];

            if ($lockedProduct->stock < $qty) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok tidak mencukupi. Sisa stok saat ini: {$lockedProduct->stock} pcs.",
                ]);
            }

            $user = $request->user();
            $cleanAddress = trim($validated['shipping_address']);
            $cleanPhone = trim($validated['phone']);

            // Simpan & verifikasi otomatis jika akun customer belum memiliki alamat tersimpan.
            if (! $user->hasVerifiedAddress()) {
                $user->update([
                    'phone' => $cleanPhone,
                    'address' => $cleanAddress,
                    'address_verified_at' => now(),
                ]);
            }

            $totalPrice = $lockedProduct->selling_price * $qty;
            $totalProfit = ($lockedProduct->selling_price - $lockedProduct->cost_price) * $qty;

            $created = Transaction::create([
                'order_code' => Transaction::generateOrderCode(),
                'product_id' => $lockedProduct->id,
                'user_id' => $user->id,
                'customer_name' => $user->name,
                'shipping_address' => "{$cleanAddress} ({$cleanPhone})",
                'payment_method' => $validated['payment_method'],
                'quantity' => $qty,
                'total_price' => $totalPrice,
                'total_profit' => $totalProfit,
                'status' => Transaction::STATUS_DIKEMAS,
                'estimated_arrival' => '2 - 3 Hari Kerja',
            ]);

            $lockedProduct->decrement('stock', $qty);

            return $created;
        });

        return redirect()
            ->route('account.index')
            ->with('success', "Pesanan {$transaction->order_code} berhasil dibuat dan sedang dikemas.");
    }
}
