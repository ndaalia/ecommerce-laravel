@extends('layouts.admin')

@section('title', 'Edit Produk — LokaMart')
@section('page_title', 'Edit Produk')

@section('content')
<div class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Produk</label>
                <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none">
            </div>

            <div>
                <label for="category_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori</label>
                <select id="category_id" name="category_id" required
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="price" class="block text-sm font-semibold text-slate-700 mb-1.5">Harga (Rp)</label>
                <input id="price" type="number" name="price" value="{{ old('price', $product->price) }}" min="0" required
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none">
            </div>

            <div>
                <label for="stock" class="block text-sm font-semibold text-slate-700 mb-1.5">Stok</label>
                <input id="stock" type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none">
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">Deskripsi Produk</label>
            <textarea id="description" name="description" rows="4"
                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none">{{ old('description', $product->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Gambar Saat Ini</label>
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-24 w-24 rounded-xl object-cover border border-slate-200 mb-3">

            <label for="image" class="block text-sm font-semibold text-slate-700 mb-1.5">Ganti Gambar (Opsional)</label>
            <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp"
                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-indigo-700 hover:file:bg-indigo-100">
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">
                Perbarui Produk
            </button>
            <a href="{{ route('admin.products.index') }}" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
