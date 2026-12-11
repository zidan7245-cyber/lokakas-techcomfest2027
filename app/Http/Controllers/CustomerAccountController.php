<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerAccountController extends Controller
{
    /**
     * Tampilkan informasi akun dan riwayat pesanan milik pengguna yang login.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $transactions = $user->transactions()
            ->with('product.category')
            ->latest()
            ->get();

        $summary = [
            'orders' => $transactions->count(),
            'items' => (int) $transactions->sum('quantity'),
            'spent' => (int) $transactions->sum('total_price'),
        ];

        return view('catalog.account', compact('user', 'transactions', 'summary'));
    }

    /**
     * Simpan atau perbarui alamat pengiriman utama dan verifikasi otomatis.
     */
    public function updateAddress(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'min:8', 'max:30'],
            'address' => ['required', 'string', 'min:8', 'max:1000'],
            'city' => ['required', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'max:20'],
        ], [
            'phone.required' => 'Nomor WhatsApp / HP wajib diisi.',
            'address.required' => 'Alamat lengkap pengiriman wajib diisi.',
            'city.required' => 'Kota / Kecamatan wajib diisi.',
            'postal_code.required' => 'Kode pos wajib diisi.',
        ]);

        $request->user()->update([
            'phone' => trim($validated['phone']),
            'address' => trim($validated['address']),
            'city' => trim($validated['city']),
            'postal_code' => trim($validated['postal_code']),
            'address_verified_at' => now(),
        ]);

        return redirect()
            ->route('account.index')
            ->with('success', 'Alamat pengiriman utama berhasil disimpan dan terverifikasi.');
    }
}
