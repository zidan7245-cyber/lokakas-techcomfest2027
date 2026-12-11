@extends('admin.layout')

@section('title', 'Tambah Produk')
@section('header', 'Tambah Produk Baru')

@section('content')
    <div class="max-w-2xl">
        <a href="{{ route('admin.products.index') }}" class="inline-block mb-5 text-xs font-bold text-zinc-500 hover:text-zinc-950 transition">
            ← Kembali ke Daftar Produk
        </a>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
              class="bg-white p-6 sm:p-8 rounded-xl border border-zinc-200 space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-2">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="Contoh: Essential Boxy Tee — Jet Black"
                       class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-950 focus:ring-0">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-2">Kategori</label>
                    <select name="category_id" required class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-950 focus:ring-0">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-2">Stok Awal (pcs)</label>
                    <input type="number" name="stock" value="{{ old('stock', 10) }}" min="0" required
                           class="w-full rounded-lg border-zinc-300 text-sm tabular-nums focus:border-zinc-950 focus:ring-0">
                    @error('stock') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-2">Harga Modal / HPP (Rp)</label>
                    <input type="number" name="cost_price" value="{{ old('cost_price') }}" min="0" required
                           placeholder="65000"
                           class="w-full rounded-lg border-zinc-300 text-sm tabular-nums focus:border-zinc-950 focus:ring-0">
                    @error('cost_price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-2">Harga Jual (Rp)</label>
                    <input type="number" name="selling_price" value="{{ old('selling_price') }}" min="0" required
                           placeholder="139000"
                           class="w-full rounded-lg border-zinc-300 text-sm tabular-nums focus:border-zinc-950 focus:ring-0">
                    @error('selling_price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-2">Deskripsi Produk</label>
                <textarea name="description" rows="3"
                          placeholder="Bahan, potongan, dan detail produk..."
                          class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-950 focus:ring-0">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-2">Foto Produk (JPG/PNG, maks 2MB)</label>
                <input type="file" name="image" accept="image/*"
                       class="block w-full text-xs text-zinc-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-zinc-100 file:text-zinc-900 hover:file:bg-zinc-200 cursor-pointer">
                @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 border-t border-zinc-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2.5 rounded-lg border border-zinc-200 text-xs font-bold text-zinc-600 hover:bg-zinc-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-lg bg-zinc-950 text-white text-xs font-bold hover:bg-zinc-800 transition">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
@endsection