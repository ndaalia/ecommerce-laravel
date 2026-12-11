@extends('layouts.app')

@section('title', 'Masuk — LokaMart')

@section('content')
<div class="mx-auto flex max-w-md flex-col justify-center px-4 py-12 sm:px-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Selamat Datang Kembali</h1>
            <p class="mt-1.5 text-sm text-slate-500">Masuk ke akun LokaMart Anda untuk melanjutkan</p>
        </div>

        <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="nama@email.com"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    placeholder="••••••••"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-sm shadow-indigo-200 transition hover:bg-indigo-700">
                Masuk Sekarang
            </button>
        </form>

        <!-- Akun Demo -->
        <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2.5">Akun Demo Cepat</p>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" onclick="fillDemo('user@toko.com', 'password')" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-left text-xs transition hover:border-indigo-300 hover:bg-indigo-50/40">
                    <span class="block font-bold text-slate-800">Customer</span>
                    <span class="block text-slate-500 truncate">user@toko.com</span>
                </button>
                <button type="button" onclick="fillDemo('admin@toko.com', 'password')" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-left text-xs transition hover:border-indigo-300 hover:bg-indigo-50/40">
                    <span class="block font-bold text-indigo-700">Admin</span>
                    <span class="block text-slate-500 truncate">admin@toko.com</span>
                </button>
            </div>
        </div>

        <p class="mt-6 text-center text-sm text-slate-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Daftar gratis</a>
        </p>
    </div>
</div>

<script>
    function fillDemo(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endsection
