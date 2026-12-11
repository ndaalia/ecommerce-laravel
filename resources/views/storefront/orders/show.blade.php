@extends('layouts.app')

@section('title', 'Invoice ' . $order->invoice_number . ' — LokaMart')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="no-print mb-6 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-slate-600 hover:text-indigo-600">
            &larr; Kembali ke Riwayat Pesanan
        </a>

        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
            </svg>
            Cetak Invoice
        </button>
    </div>

    <!-- Printable Invoice Card -->
    <div class="print-shadow-none rounded-3xl border border-slate-200 bg-white p-6 sm:p-10 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Loka<span class="text-indigo-600">Mart</span></h1>
                <p class="text-xs text-slate-500 mt-1">INVOICE PEMBELIAN RESMI</p>
            </div>
            <div class="text-left sm:text-right">
                <p class="text-lg font-extrabold text-slate-900">{{ $order->invoice_number }}</p>
                <p class="text-xs text-slate-500 mt-0.5">Tanggal: {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                <span class="mt-2 inline-flex rounded-full border px-3 py-1 text-xs font-bold {{ $order->status_badge_class }}">
                    {{ $order->status_label }}
                </span>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 border-b border-slate-200 pb-6 text-sm">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Tujuan Pengiriman</p>
                <p class="mt-1.5 font-bold text-slate-900">{{ $order->recipient_name }}</p>
                <p class="text-slate-600">{{ $order->recipient_phone }}</p>
                <p class="mt-1 text-slate-600">{{ $order->shipping_address }}</p>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Informasi Pembayaran & Kurir</p>
                <p class="mt-1.5 text-slate-600">Metode Bayar: <strong class="text-slate-900">{{ $order->payment_method }}</strong></p>
                <p class="mt-1 text-slate-600">Kurir: <strong class="text-slate-900">{{ $order->courier }}</strong></p>
                <p class="mt-1 text-slate-600">Pemesan: <strong class="text-slate-900">{{ $order->user->email }}</strong></p>
            </div>
        </div>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-500">
                        <th class="pb-3">Produk</th>
                        <th class="pb-3 text-right">Harga Satuan</th>
                        <th class="pb-3 text-center">Qty</th>
                        <th class="pb-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="py-3.5 font-semibold text-slate-900">
                                {{ $item->product->name ?? 'Produk Dihapus' }}
                            </td>
                            <td class="py-3.5 text-right text-slate-600">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 text-center text-slate-700">{{ $item->quantity }}</td>
                            <td class="py-3.5 text-right font-bold text-slate-900">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex flex-col items-end border-t border-slate-200 pt-6">
            <div class="w-full sm:w-72 space-y-2 text-sm">
                <div class="flex justify-between text-slate-600">
                    <span>Ongkos Kirim</span>
                    <span class="font-semibold text-emerald-600">Gratis</span>
                </div>
                <div class="flex justify-between border-t border-slate-200 pt-2 text-base font-extrabold text-slate-900">
                    <span>Total Tagihan</span>
                    <span class="text-indigo-600">{{ $order->formatted_total }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
