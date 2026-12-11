@extends('layouts.app')

@section('title', 'Keranjang Belanja — LokaMart')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Keranjang Belanja</h1>
            <p class="mt-1 text-sm text-slate-500">Periksa kembali jumlah produk sebelum melanjutkan ke checkout.</p>
        </div>
        <a href="{{ route('home') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">&larr; Lanjut Belanja</a>
    </div>

    @if($carts->isEmpty())
        <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
            </svg>
            <h2 class="mt-3 text-lg font-bold text-slate-900">Keranjang Anda Masih Kosong</h2>
            <p class="mt-1 text-sm text-slate-500">Yuk, tambahkan produk pilihan Anda ke keranjang sekarang!</p>
            <a href="{{ route('home') }}" class="mt-5 inline-flex rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <!-- Cart Items -->
            <div class="lg:col-span-8 space-y-4">
                @foreach($carts as $cart)
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <a href="{{ route('products.show', $cart->product->slug) }}" class="h-24 w-24 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                            <img src="{{ $cart->product->image_url }}" alt="{{ $cart->product->name }}" class="h-full w-full object-cover">
                        </a>

                        <div class="flex-1 min-w-0">
                            <span class="text-xs font-semibold text-indigo-600">{{ $cart->product->category->name }}</span>
                            <a href="{{ route('products.show', $cart->product->slug) }}" class="block text-base font-bold text-slate-900 hover:text-indigo-600 truncate">
                                {{ $cart->product->name }}
                            </a>
                            <p class="mt-0.5 text-sm font-semibold text-slate-700">{{ $cart->product->formatted_price }}</p>
                            <p class="mt-0.5 text-xs text-slate-400">Stok tersedia: {{ $cart->product->stock }}</p>
                        </div>

                        <div class="flex items-center gap-3 self-end sm:self-center">
                            <div class="flex items-center rounded-xl border border-slate-200 bg-slate-50">
                                <form action="{{ route('cart.update', $cart) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="action" value="decrement">
                                    <button type="submit" class="px-3 py-1.5 text-sm font-bold text-slate-600 hover:text-indigo-600">−</button>
                                </form>

                                <span class="w-10 text-center text-sm font-bold text-slate-900">{{ $cart->quantity }}</span>

                                <form action="{{ route('cart.update', $cart) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="action" value="increment">
                                    <button type="submit" class="px-3 py-1.5 text-sm font-bold text-slate-600 hover:text-indigo-600">+</button>
                                </form>
                            </div>

                            <div class="text-right min-w-[110px]">
                                <p class="text-xs text-slate-400">Subtotal</p>
                                <p class="text-sm font-extrabold text-slate-900">Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</p>
                            </div>

                            <form action="{{ route('cart.destroy', $cart) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus" class="rounded-xl p-2 text-slate-400 transition hover:bg-rose-50 hover:text-rose-600">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Summary -->
            <div class="lg:col-span-4">
                <div class="sticky top-24 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-extrabold text-slate-900">Ringkasan Belanja</h2>

                    <div class="mt-4 space-y-2.5 border-b border-slate-100 pb-4 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <span>Total Item</span>
                            <span class="font-semibold text-slate-900">{{ $carts->sum('quantity') }} pcs</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Subtotal Produk</span>
                            <span class="font-semibold text-slate-900">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-base font-bold text-slate-900">Total Pembayaran</span>
                        <span class="text-xl font-extrabold text-indigo-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="mt-6 flex w-full items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white shadow-sm shadow-indigo-200 transition hover:bg-indigo-700">
                        Lanjut ke Checkout
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
