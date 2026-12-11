@extends('layouts.admin')

@section('title', 'Manajemen Pesanan — LokaMart')
@section('page_title', 'Manajemen Pesanan')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.orders.index') }}" class="rounded-full px-3.5 py-1.5 text-xs font-bold {{ !$status ? 'bg-indigo-600 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">
            Semua
        </a>
        @foreach($statuses as $st)
            <a href="{{ route('admin.orders.index', ['status' => $st, 'q' => $search]) }}" class="rounded-full px-3.5 py-1.5 text-xs font-bold {{ $status === $st ? 'bg-indigo-600 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">
                {{ ucfirst($st) }}
            </a>
        @endforeach
    </div>

    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex items-center gap-2">
        @if($status)
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari invoice atau penerima..."
            class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm focus:border-indigo-500 focus:outline-none">
        <button type="submit" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cari</button>
    </form>
</div>

<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Invoice</th>
                <th class="px-6 py-3.5">Penerima</th>
                <th class="px-6 py-3.5">Pembayaran</th>
                <th class="px-6 py-3.5">Total</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Ubah Status & Detail</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($orders as $order)
                <tr class="hover:bg-slate-50/70">
                    <td class="px-6 py-4">
                        <p class="font-bold text-slate-900">{{ $order->invoice_number }}</p>
                        <p class="text-xs text-slate-400">{{ $order->created_at->format('d M Y H:i') }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-800">{{ $order->recipient_name }}</p>
                        <p class="text-xs text-slate-500">{{ $order->recipient_phone }}</p>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $order->payment_method }}</td>
                    <td class="px-6 py-4 font-bold text-slate-900">{{ $order->formatted_total }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-bold {{ $order->status_badge_class }}">
                            {{ $order->status_label }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="inline-flex items-center gap-2">
                            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="inline-flex items-center gap-1.5">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs font-semibold text-slate-700 focus:border-indigo-500 focus:outline-none">
                                    @foreach($statuses as $st)
                                        <option value="{{ $st }}" @selected($order->status === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                            </form>
                            <a href="{{ route('admin.orders.show', $order) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-indigo-600 hover:bg-indigo-50">Detail</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada pesanan yang sesuai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">
    {{ $orders->links() }}
</div>
@endsection
