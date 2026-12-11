@extends('layouts.app')

@section('title', 'LokaMart — Katalog Produk Pilihan')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <!-- Hero Banner -->
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-indigo-950 to-indigo-800 px-6 py-12 text-white shadow-lg sm:px-12 sm:py-16">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3.5 py-1 text-xs font-semibold tracking-wide text-indigo-200 ring-1 ring-white/20 backdrop-blur">
                Koleksi Terkurasi 2026
            </span>
            <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-5xl leading-tight">
                Belanja Produk Berkualitas dengan Pengalaman Cepat & Aman
            </h1>
            <p class="mt-4 text-base text-indigo-100/90 sm:text-lg">
                Temukan perangkat elektronik, fashion modern, perlengkapan rumah, hingga hobi favorit Anda dengan pengiriman cepat ke seluruh Indonesia.
            </p>
            <div class="mt-7 flex flex-wrap items-center gap-3">
                <a href="#katalog" class="rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-950 shadow-sm transition hover:bg-indigo-50">
                    Jelajahi Katalog
                </a>
                @guest
                    <a href="{{ route('register') }}" class="rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/20">
                        Buat Akun Gratis
                    </a>
                @endguest
            </div>
        </div>
        <div class="pointer-events-none absolute -right-16 -top-16 h-72 w-72 rounded-full bg-indigo-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 right-24 h-72 w-72 rounded-full bg-sky-400/20 blur-3xl"></div>
    </section>

    <!-- Filter & Search Bar -->
    <section id="katalog" class="mt-10">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <!-- Category Pills -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('home', array_filter(['q' => $search, 'sort' => $sort !== 'latest' ? $sort : null])) }}"
                   class="rounded-full px-4 py-2 text-sm font-semibold transition {{ !$selectedCategory ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-indigo-300 hover:text-indigo-600' }}">
                    Semua Produk
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('home', array_filter(['category' => $category->slug, 'q' => $search, 'sort' => $sort !== 'latest' ? $sort : null])) }}"
                       class="rounded-full px-4 py-2 text-sm font-semibold transition {{ $selectedCategory === $category->slug ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-indigo-300 hover:text-indigo-600' }}">
                        {{ $category->name }}
                        <span class="ml-1 text-xs opacity-75">({{ $category->products_count }})</span>
                    </a>
                @endforeach
            </div>

            <!-- Mobile Search + Sort -->
            <form action="{{ route('home') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
                @if($selectedCategory)
                    <input type="hidden" name="category" value="{{ $selectedCategory }}">
                @endif
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama produk..."
                    class="md:hidden flex-1 min-w-[180px] rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none"
                >
                <select name="sort" onchange="this.form.submit()" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 focus:border-indigo-500 focus:outline-none">
                    <option value="latest" @selected($sort === 'latest')>Urutkan: Terbaru</option>
                    <option value="price_asc" @selected($sort === 'price_asc')>Harga: Termurah</option>
                    <option value="price_desc" @selected($sort === 'price_desc')>Harga: Termahal</option>
                </select>
                @if($search !== '' || $selectedCategory)
                    <a href="{{ route('home') }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-500 hover:text-slate-800">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Result Header -->
        @if($search !== '')
            <p class="mt-4 text-sm text-slate-600">
                Menampilkan hasil pencarian untuk <span class="font-semibold text-slate-900">"{{ $search }}"</span> ({{ $products->total() }} produk).
            </p>
        @endif

        <!-- Product Grid -->
        @if($products->isEmpty())
            <div class="mt-8 rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <h2 class="mt-3 text-lg font-bold text-slate-900">Produk Tidak Ditemukan</h2>
                <p class="mt-1 text-sm text-slate-500">Coba kata kunci lain atau pilih kategori yang berbeda.</p>
                <a href="{{ route('home') }}" class="mt-5 inline-flex rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                    Lihat Semua Produk
                </a>
            </div>
        @else
            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach($products as $product)
                    <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-lg hover:shadow-slate-200/60">
                        <a href="{{ route('products.show', $product->slug) }}" class="relative aspect-square overflow-hidden bg-slate-100">
                            <img
                                src="{{ $product->image_url }}"
                                alt="{{ $product->name }}"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                            >
                            <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold text-slate-700 shadow-sm backdrop-blur">
                                {{ $product->category->name }}
                            </span>
                            @if($product->stock < 1)
                                <span class="absolute right-3 top-3 rounded-full bg-rose-600 px-2.5 py-1 text-xs font-bold text-white">
                                    Habis
                                </span>
                            @endif
                        </a>

                        <div class="flex flex-1 flex-col p-4">
                            <a href="{{ route('products.show', $product->slug) }}" class="text-base font-bold text-slate-900 line-clamp-2 group-hover:text-indigo-600">
                                {{ $product->name }}
                            </a>
                            <p class="mt-1 text-xs text-slate-500">Stok tersedia: {{ $product->stock }}</p>

                            <div class="mt-auto pt-4 flex items-center justify-between gap-2">
                                <span class="text-lg font-extrabold text-indigo-600">{{ $product->formatted_price }}</span>

                                @if(auth()->check() && auth()->user()->isCustomer() && $product->stock > 0)
                                    <form action="{{ route('cart.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" title="Tambah ke Keranjang" class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 transition hover:bg-indigo-600 hover:text-white">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                            </svg>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('products.show', $product->slug) }}" class="rounded-xl bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-indigo-600 hover:text-white">
                                        Detail
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $products->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
