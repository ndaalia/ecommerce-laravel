@extends('layouts.app')

@section('title', $product->name . ' — LokaMart')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <!-- Breadcrumb -->
    <nav class="mb-6 flex items-center gap-2 text-sm text-slate-500">
        <a href="{{ route('home') }}" class="hover:text-indigo-600">Beranda</a>
        <span>/</span>
        <a href="{{ route('home', ['category' => $product->category->slug]) }}" class="hover:text-indigo-600">{{ $product->category->name }}</a>
        <span>/</span>
        <span class="font-medium text-slate-900 truncate">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
        <!-- Product Image -->
        <div class="lg:col-span-6">
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="aspect-square w-full object-cover">
            </div>
        </div>

        <!-- Product Info -->
        <div class="lg:col-span-6 flex flex-col">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
                <span class="inline-flex rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">
                    {{ $product->category->name }}
                </span>

                <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    {{ $product->name }}
                </h1>

                <div class="mt-4 flex items-baseline gap-3">
                    <span class="text-3xl font-extrabold text-indigo-600">{{ $product->formatted_price }}</span>
                    @if($product->stock > 0)
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                            Stok: {{ $product->stock }} unit
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-700">
                            Stok Habis
                        </span>
                    @endif
                </div>

                <div class="mt-6 border-t border-slate-100 pt-6">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">Deskripsi Produk</h2>
                    <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">
                        {{ $product->description ?: 'Belum ada deskripsi untuk produk ini.' }}
                    </p>
                </div>

                <!-- Add to Cart Action -->
                <div class="mt-8 border-t border-slate-100 pt-6">
                    @auth
                        @if(auth()->user()->isCustomer())
                            @if($product->stock > 0)
                                <form action="{{ route('cart.store') }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                                    <div class="flex items-center rounded-xl border border-slate-200 bg-slate-50">
                                        <button type="button" onclick="adjustQty(-1)" class="px-4 py-2.5 text-lg font-bold text-slate-600 hover:text-indigo-600">−</button>
                                        <input id="qty-input" type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                            class="w-16 bg-transparent text-center text-sm font-bold text-slate-900 focus:outline-none">
                                        <button type="button" onclick="adjustQty(1)" class="px-4 py-2.5 text-lg font-bold text-slate-600 hover:text-indigo-600">+</button>
                                    </div>

                                    <button type="submit" class="flex-1 inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white shadow-sm shadow-indigo-200 transition hover:bg-indigo-700">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                        </svg>
                                        Tambah ke Keranjang
                                    </button>
                                </form>
                            @else
                                <button disabled class="w-full cursor-not-allowed rounded-xl bg-slate-200 px-6 py-3 text-sm font-bold text-slate-500">
                                    Stok Habis
                                </button>
                            @endif
                        @else
                            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                                Anda masuk sebagai <strong>Admin</strong>. Gunakan akun Customer untuk menambahkan produk ke keranjang.
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700">
                            Masuk untuk Membeli Produk Ini
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
        <section class="mt-16">
            <h2 class="text-xl font-extrabold text-slate-900">Produk Serupa di {{ $product->category->name }}</h2>
            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($relatedProducts as $related)
                    <a href="{{ route('products.show', $related->slug) }}" class="group overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="aspect-square overflow-hidden bg-slate-100">
                            <img src="{{ $related->image_url }}" alt="{{ $related->name }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold text-slate-900 line-clamp-1 group-hover:text-indigo-600">{{ $related->name }}</h3>
                            <p class="mt-1 font-extrabold text-indigo-600">{{ $related->formatted_price }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>

<script>
    function adjustQty(delta) {
        const input = document.getElementById('qty-input');
        if (!input) return;
        const max = parseInt(input.max || '999', 10);
        const current = parseInt(input.value || '1', 10);
        const next = Math.min(max, Math.max(1, current + delta));
        input.value = next;
    }
</script>
@endsection
