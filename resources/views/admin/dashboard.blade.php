@extends('layouts.admin')

@section('title', 'Dashboard Admin — LokaMart')
@section('page_title', 'Ringkasan Statistik')

@section('content')
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Pendapatan</p>
        <p class="mt-2 text-2xl font-extrabold text-indigo-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        <p class="mt-1 text-xs text-slate-500">Dari pesanan dibayar hingga selesai</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Pesanan</p>
        <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $totalOrders }}</p>
        <p class="mt-1 text-xs text-amber-600 font-medium">{{ $pendingOrdersCount }} pesanan menunggu bayar</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Produk</p>
        <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $totalProducts }}</p>
        <p class="mt-1 text-xs text-slate-500">Tersebar di {{ $totalCategories }} kategori</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex flex-col justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Aksi Cepat</p>
            <p class="mt-1 text-sm text-slate-600">Tambah produk atau kelola pesanan baru.</p>
        </div>
        <div class="mt-3 flex gap-2">
            <a href="{{ route('admin.products.create') }}" class="rounded-xl bg-indigo-600 px-3 py-2 text-xs font-bold text-white hover:bg-indigo-700">+ Produk</a>
            <a href="{{ route('admin.orders.index') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">Pesanan</a>
        </div>
    </div>
</div>

<div class="mt-8 grid grid-cols-1 gap-6 xl:grid-cols-12">
    <!-- Recent Orders -->
    <div class="xl:col-span-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-extrabold text-slate-900">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-indigo-600 hover:underline">Lihat Semua &rarr;</a>
        </div>

        @if($recentOrders->isEmpty())
            <p class="text-sm text-slate-500 py-6 text-center">Belum ada pesanan masuk.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-xs uppercase text-slate-400">
                            <th class="pb-3">Invoice</th>
                            <th class="pb-3">Pelanggan</th>
                            <th class="pb-3">Total</th>
                            <th class="pb-3">Status</th>
                            <th class="pb-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($recentOrders as $order)
                            <tr>
                                <td class="py-3 font-bold text-slate-900">{{ $order->invoice_number }}</td>
                                <td class="py-3 text-slate-600">{{ $order->recipient_name }}</td>
                                <td class="py-3 font-semibold text-slate-900">{{ $order->formatted_total }}</td>
                                <td class="py-3">
                                    <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-bold {{ $order->status_badge_class }}">
                                        {{ $order->status_label }}
                                    </span>
                                </td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-bold text-indigo-600 hover:underline">Kelola</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Low Stock Alert -->
    <div class="xl:col-span-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-base font-extrabold text-slate-900 mb-4">Stok Produk Terbatas</h2>
        @if($lowStockProducts->isEmpty())
            <p class="text-sm text-slate-500">Semua stok produk dalam kondisi aman.</p>
        @else
            <div class="space-y-3">
                @foreach($lowStockProducts as $product)
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50 p-3">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900 truncate">{{ $product->name }}</p>
                            <p class="text-xs text-slate-500">{{ $product->category->name }}</p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-bold {{ $product->stock <= 5 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800' }}">
                            Sisa {{ $product->stock }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
