<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalRevenue = Order::whereIn('status', ['paid', 'shipped', 'completed'])->sum('total_price');
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $pendingOrdersCount = Order::where('status', 'pending')->count();

        $recentOrders = Order::with('user')
            ->latest()
            ->take(6)
            ->get();

        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 15)
            ->orderBy('stock')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'totalProducts',
            'totalCategories',
            'pendingOrdersCount',
            'recentOrders',
            'lowStockProducts'
        ));
    }
}
