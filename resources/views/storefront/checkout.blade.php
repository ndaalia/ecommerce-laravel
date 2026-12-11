@extends('layouts.app')

@section('title', 'Checkout — LokaMart')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-slate-900">Checkout Pesanan</h1>
        <p class="mt-1 text-sm text-slate-500">Lengkapi informasi pengiriman dan pilih metode pembayaran Anda.</p>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 gap-8 lg:grid-cols-12">
        @csrf

        <!-- Shipping & Payment Form -->
        <div class="lg:col-span-7 space-y-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
                <h2 class="text-lg font-extrabold text-slate-900">Alamat Pengiriman</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="recipient_name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Penerima</label>
                        <input id="recipient_name" type="text" name="recipient_name" value="{{ old('recipient_name', $user->name) }}" required
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label for="recipient_phone" class="block text-sm font-semibold text-slate-700 mb-1.5">Nomor HP / WhatsApp</label>
                        <input id="recipient_phone" type="text" name="recipient_phone" value="{{ old('recipient_phone', $user->phone) }}" required
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="shipping_address" class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Lengkap Tujuan</label>
                    <textarea id="shipping_address" name="shipping_address" rows="3" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none">{{ old('shipping_address', $user->address) }}</textarea>
                </div>

                <div>
                    <label for="courier" class="block text-sm font-semibold text-slate-700 mb-1.5">Kurir Pengiriman</label>
                    <select id="courier" name="courier" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none">
                        @foreach($couriers as $courier)
                            <option value="{{ $courier }}" @selected(old('courier') === $courier)>{{ $courier }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-extrabold text-slate-900 mb-4">Metode Pembayaran</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach($paymentMethods as $method)
                        <label class="relative flex cursor-pointer items-center gap-3 rounded-2xl border border-slate-200 p-4 transition hover:border-indigo-300 has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50/50">
                            <input type="radio" name="payment_method" value="{{ $method }}" @checked(old('payment_method', 'Transfer Bank') === $method) class="text-indigo-600 focus:ring-indigo-500">
                            <div>
                                <span class="block text-sm font-bold text-slate-900">{{ $method }}</span>
                                <span class="block text-xs text-slate-500">
                                    @if($method === 'Transfer Bank') BCA / Mandiri / BRI
                                    @elseif($method === 'QRIS') Scan E-Wallet / m-Banking
                                    @else Bayar di tempat
                                    @endif
                                </span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-5">
            <div class="sticky top-24 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-extrabold text-slate-900">Ringkasan Pesanan</h2>

                <div class="mt-4 divide-y divide-slate-100">
                    @foreach($carts as $cart)
                        <div class="flex items-center justify-between gap-3 py-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ $cart->product->image_url }}" alt="{{ $cart->product->name }}" class="h-12 w-12 rounded-xl object-cover bg-slate-100 shrink-0">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ $cart->product->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $cart->quantity }} x {{ $cart->product->formatted_price }}</p>
                                </div>
                            </div>
                            <span class="text-sm font-bold text-slate-900 shrink-0">Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 border-t border-slate-100 pt-4 space-y-2 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Ongkos Kirim</span>
                        <span class="font-semibold text-emerald-600">Gratis</span>
                    </div>
                    <div class="flex justify-between items-center pt-2">
                        <span class="text-base font-bold text-slate-900">Total Tagihan</span>
                        <span class="text-xl font-extrabold text-indigo-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button type="submit" class="mt-6 w-full rounded-xl bg-indigo-600 px-5 py-3.5 text-sm font-bold text-white shadow-sm shadow-indigo-200 transition hover:bg-indigo-700">
                    Buat Pesanan Sekarang
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
