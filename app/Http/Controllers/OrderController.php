<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with(['items.product'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('storefront.orders.index', compact('orders'));
    }

    public function show(string $invoice_number): View
    {
        $order = Order::with(['items.product.category', 'user'])
            ->where('invoice_number', $invoice_number)
            ->firstOrFail();

        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak melihat invoice ini.');
        }

        return view('storefront.orders.show', compact('order'));
    }
}
