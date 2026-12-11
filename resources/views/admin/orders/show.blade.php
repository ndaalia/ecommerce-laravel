@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->invoice_number . ' — LokaMart')
@section('page_title', 'Detail Pesanan')

@section('content')
<div class="mb-5 flex items-center justify-between">
    <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-slate-600 hover:text-indigo-600">
        &larr; Kembali ke Daftar Pesanan
    </a>
</div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
    <div class="lg:col-span-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-xl font-extrabold text-slate-900">{{ $order->invoice_number }}</h2>
                <p class="text-xs text-slate-500 mt-1">Dibuat pada {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
            </div>
            <span class="inline-flex rounded-full border px-3 py-1 text-xs font-bold {{ $order->status_badge_class }}">
                {{ $order->status_label }}
            </span>
        </div>

        <div class="mt-5 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-xs uppercase text-slate-400">
                        <th class="pb-3">Produk</th>
                        <th class="pb-3 text-right">Harga</th>
                        <th class="pb-3 text-center">Qty</th>
                        <th class="pb-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="py-3.5 font-semibold text-slate-900">{{ $item->product->name ?? 'Produk Dihapus' }}</td>
                            <td class="py-3.5 text-right text-slate-600">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="py-3.5 text-center text-slate-700">{{ $item->quantity }}</td>
                            <td class="py-3.5 text-right font-bold text-slate-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex justify-end border-t border-slate-100 pt-4">
            <div class="text-right">
                <span class="text-xs text-slate-500">Total Tagihan</span>
                <p class="text-xl font-extrabold text-indigo-600">{{ $order->formatted_total }}</p>
            </div>
        </div>
    </div>

    <div class="lg:col-span-4 space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-base font-extrabold text-slate-900 mb-3">Update Status Pesanan</h3>
            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="space-y-3">
                @csrf
                @method('PATCH')
                <select name="status" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-800 focus:border-indigo-500 focus:outline-none">
                    @foreach($statuses as $st)
                        <option value="{{ $st }}" @selected($order->status === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">
                    Simpan Status
                </button>
            </form>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm text-sm space-y-2">
            <h3 class="text-base font-extrabold text-slate-900 mb-2">Informasi Pengiriman</h3>
            <p><span class="text-slate-400">Akun:</span> <strong class="text-slate-800">{{ $order->user->name }}</strong> ({{ $order->user->email }})</p>
            <p><span class="text-slate-400">Penerima:</span> <strong class="text-slate-800">{{ $order->recipient_name }}</strong></p>
            <p><span class="text-slate-400">Telepon:</span> {{ $order->recipient_phone }}</p>
            <p><span class="text-slate-400">Alamat:</span> {{ $order->shipping_address }}</p>
            <p><span class="text-slate-400">Kurir:</span> {{ $order->courier }}</p>
            <p><span class="text-slate-400">Pembayaran:</span> {{ $order->payment_method }}</p>
        </div>
    </div>
</div>
@endsection
