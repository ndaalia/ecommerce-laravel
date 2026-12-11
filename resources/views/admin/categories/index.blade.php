@extends('layouts.admin')

@section('title', 'Manajemen Kategori — LokaMart')
@section('page_title', 'Manajemen Kategori')

@section('content')
<div class="mb-5 flex items-center justify-between">
    <p class="text-sm text-slate-500">Kelola kategori untuk mengelompokkan produk di toko.</p>
    <a href="{{ route('admin.categories.create') }}" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-indigo-700">
        + Tambah Kategori
    </a>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Nama Kategori</th>
                <th class="px-6 py-3.5">Slug</th>
                <th class="px-6 py-3.5 text-center">Jumlah Produk</th>
                <th class="px-6 py-3.5 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($categories as $category)
                <tr class="hover:bg-slate-50/70">
                    <td class="px-6 py-4 font-bold text-slate-900">{{ $category->name }}</td>
                    <td class="px-6 py-4 font-mono text-xs text-slate-500">{{ $category->slug }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700">{{ $category->products_count }}</span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="inline-flex rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-slate-500">Belum ada kategori.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">
    {{ $categories->links() }}
</div>
@endsection
