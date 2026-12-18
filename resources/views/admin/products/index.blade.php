@extends('admin.layout')

@section('title', 'Kelola Produk')
@section('header', 'Kelola Produk & Stok')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 mb-5 sm:mb-6">
        <p class="text-xs sm:text-sm text-zinc-500">
            Total <strong class="text-zinc-950 tabular-nums">{{ $products->count() }}</strong> produk terdaftar di katalog DEEPWAVE.
        </p>
        <a href="{{ route('admin.products.create') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-zinc-950 text-white text-xs font-bold whitespace-nowrap hover:bg-zinc-800 transition">
            + Tambah Produk Baru
        </a>
    </div>

    <div class="bg-white rounded-xl border border-zinc-200 overflow-hidden">
        @if($products->isEmpty())
            <div class="p-12 text-center">
                <p class="text-sm font-semibold text-zinc-700">Belum ada produk</p>
                <p class="text-xs text-zinc-500 mt-1">Klik tombol Tambah Produk Baru untuk mengisi katalog.</p>
            </div>
        @else
            <!-- Tampilan Mobile: Daftar Kartu Produk -->
            <div class="md:hidden divide-y divide-zinc-200">
                @foreach($products as $product)
                    @php
                        $margin = $product->selling_price - $product->cost_price;
                    @endphp
                    <div class="p-4 flex items-start gap-3.5">
                        <div class="w-16 h-20 rounded-lg bg-zinc-100 border border-zinc-200 overflow-hidden shrink-0 flex items-center justify-center">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-[10px] font-bold text-zinc-400 uppercase">No Img</span>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2 py-0.5 rounded bg-zinc-100 text-zinc-700 text-[10px] font-bold uppercase tracking-wider truncate">
                                    {{ $product->category->name }}
                                </span>
                                @if($product->stock <= 0)
                                    <span class="px-2 py-0.5 rounded bg-red-50 border border-red-200 text-red-700 text-[10px] font-bold whitespace-nowrap">Habis</span>
                                @elseif($product->stock <= 10)
                                    <span class="px-2 py-0.5 rounded bg-amber-50 border border-amber-200 text-amber-700 text-[10px] font-bold tabular-nums whitespace-nowrap">Stok {{ $product->stock }}</span>
                                @else
                                    <span class="text-[11px] font-bold text-zinc-700 tabular-nums whitespace-nowrap">Stok {{ $product->stock }}</span>
                                @endif
                            </div>

                            <h2 class="font-bold text-sm text-zinc-950 line-clamp-2 leading-snug">
                                {{ $product->name }}
                            </h2>

                            <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1 text-xs tabular-nums whitespace-nowrap">
                                <span class="font-extrabold text-zinc-950">
                                    Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                </span>
                                <span class="text-[11px] text-zinc-500">
                                    HPP Rp {{ number_format($product->cost_price, 0, ',', '.') }} ·
                                    <strong class="text-emerald-700">+Rp {{ number_format($margin, 0, ',', '.') }}</strong>
                                </span>
                            </div>

                            <div class="pt-1.5 flex items-center gap-2">
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="flex-1 text-center px-3 py-1.5 rounded-lg border border-zinc-300 text-xs font-bold text-zinc-800 hover:bg-zinc-950 hover:text-white hover:border-zinc-950 transition">
                                    Edit / Foto
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-lg border border-zinc-300 text-xs font-bold text-red-600 hover:bg-red-600 hover:text-white hover:border-red-600 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Tampilan Desktop: Tabel -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-50 text-[11px] font-bold uppercase tracking-wider text-zinc-500 border-b border-zinc-200">
                        <tr>
                            <th class="px-6 py-3.5">Produk</th>
                            <th class="px-6 py-3.5 whitespace-nowrap">Kategori</th>
                            <th class="px-6 py-3.5 text-right whitespace-nowrap">HPP (Modal)</th>
                            <th class="px-6 py-3.5 text-right whitespace-nowrap">Harga Jual</th>
                            <th class="px-6 py-3.5 text-right whitespace-nowrap">Margin / Pcs</th>
                            <th class="px-6 py-3.5 text-center whitespace-nowrap">Stok</th>
                            <th class="px-6 py-3.5 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @foreach($products as $product)
                            @php
                                $margin = $product->selling_price - $product->cost_price;
                            @endphp
                            <tr class="hover:bg-zinc-50/80 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-11 h-11 rounded-lg bg-zinc-100 border border-zinc-200 overflow-hidden shrink-0 flex items-center justify-center">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-[10px] font-bold text-zinc-400 uppercase">No Img</span>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-zinc-950 truncate max-w-xs">{{ $product->name }}</p>
                                            <p class="text-xs text-zinc-400 truncate max-w-xs">{{ $product->description ?: 'Tanpa deskripsi' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md bg-zinc-100 text-zinc-700 text-xs font-semibold">
                                        {{ $product->category->name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right text-zinc-500 tabular-nums whitespace-nowrap">
                                    Rp {{ number_format($product->cost_price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-zinc-950 tabular-nums whitespace-nowrap">
                                    Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right font-semibold text-emerald-700 tabular-nums whitespace-nowrap">
                                    +Rp {{ number_format($margin, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center tabular-nums whitespace-nowrap">
                                    @if($product->stock <= 0)
                                        <span class="px-2.5 py-1 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs font-bold">Habis</span>
                                    @elseif($product->stock <= 10)
                                        <span class="px-2.5 py-1 rounded-md bg-amber-50 border border-amber-200 text-amber-700 text-xs font-bold">{{ $product->stock }}</span>
                                    @else
                                        <span class="font-bold text-zinc-900">{{ $product->stock }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.products.edit', $product) }}"
                                           class="px-3 py-1.5 rounded-lg border border-zinc-200 text-xs font-bold text-zinc-700 hover:bg-zinc-950 hover:text-white hover:border-zinc-950 transition">
                                            Edit / Foto
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg border border-zinc-200 text-xs font-bold text-red-600 hover:bg-red-600 hover:text-white hover:border-red-600 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
