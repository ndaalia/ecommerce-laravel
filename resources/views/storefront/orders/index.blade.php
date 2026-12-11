@extends('layouts.app')

@section('title', 'Riwayat Pesanan — LokaMart')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Riwayat Pesanan Saya</h1>
            <p class="mt-1 text-sm text-slate-500">Pantau status pengiriman dan cetak invoice pembelian Anda.</p>
        </div>
        <a href="{{ route('home') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            Belanja Lagi
        </a>
    </div>

    @if($orders->isEmpty())
        <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center">
            <h2 class="text-lg font-bold text-slate-900">Belum Ada Pesanan</h2>
            <p class="mt-1 text-sm text-slate-500">Anda belum pernah melakukan pemesanan.</p>
            <a href="{{ route('home') }}" class="mt-5 inline-flex rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-indigo-200">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <p class="text-xs font-semibold text-slate-400">No. Invoice</p>
                            <p class="text-base font-extrabold text-slate-900">{{ $order->invoice_number }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }} WIB • {{ $order->payment_method }}</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="inline-flex rounded-full border px-3 py-1 text-xs font-bold {{ $order->status_badge_class }}">
                                {{ $order->status_label }}
                            </span>
                            <a href="{{ route('orders.show', $order->invoice_number) }}" class="rounded-xl bg-indigo-50 px-3.5 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-600 hover:text-white">
                                Lihat Invoice
                            </a>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
                        <div class="text-sm text-slate-600">
                            {{ $order->items->count() }} jenis produk ({{ $order->items->sum('quantity') }} item) • Kurir: <span class="font-medium text-slate-800">{{ $order->courier }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-xs text-slate-400">Total Pembayaran</span>
                            <p class="text-lg font-extrabold text-indigo-600">{{ $order->formatted_total }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
