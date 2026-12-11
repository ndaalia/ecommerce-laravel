@extends('layouts.admin')

@section('title', 'Manajemen Produk — LokaMart')
@section('page_title', 'Manajemen Produk')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <form action="{{ route('admin.products.index') }}" method="GET" class="flex items-center gap-2">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama produk..."
            class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm focus:border-indigo-500 focus:outline-none">
        <button type="submit" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cari</button>
    </form>

    <a href="{{ route('admin.products.create') }}" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-indigo-700">
        + Tambah Produk
    </a>
</div>

<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Produk</th>
                <th class="px-6 py-3.5">Kategori</th>
                <th class="px-6 py-3.5">Harga</th>
                <th class="px-6 py-3.5 text-center">Stok</th>
                <th class="px-6 py-3.5 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($products as $product)
                <tr class="hover:bg-slate-50/70">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-12 w-12 rounded-xl object-cover bg-slate-100 shrink-0">
                            <div>
                                <p class="font-bold text-slate-900">{{ $product->name }}</p>
                                <p class="text-xs text-slate-400 font-mono">{{ $product->slug }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $product->category->name }}</td>
                    <td class="px-6 py-4 font-bold text-slate-900">{{ $product->formatted_price }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $product->stock > 10 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                        <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">Edit</a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">
    {{ $products->links() }}
</div>
@endsection
