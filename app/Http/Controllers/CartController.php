<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $carts = Cart::with('product.category')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $total = $carts->sum(fn (Cart $cart) => $cart->subtotal);

        return view('storefront.cart', compact('carts', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $quantity = (int) ($validated['quantity'] ?? 1);

        if ($product->stock < 1) {
            return back()->with('error', 'Maaf, stok produk ini sedang habis.');
        }

        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        $newQty = ($cart?->quantity ?? 0) + $quantity;

        if ($newQty > $product->stock) {
            return back()->with('error', "Jumlah melebihi stok tersedia ({$product->stock} unit).");
        }

        if ($cart) {
            $cart->update(['quantity' => $newQty]);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $newQty,
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', "{$product->name} berhasil ditambahkan ke keranjang.");
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $product = $cart->product;

        if ($request->has('action')) {
            $action = $request->input('action');
            $newQty = $action === 'increment' ? $cart->quantity + 1 : $cart->quantity - 1;
        } else {
            $validated = $request->validate([
                'quantity' => ['required', 'integer', 'min:1'],
            ]);
            $newQty = (int) $validated['quantity'];
        }

        if ($newQty < 1) {
            $cart->delete();

            return back()->with('success', 'Item dihapus dari keranjang.');
        }

        if ($newQty > $product->stock) {
            return back()->with('error', "Stok {$product->name} tersisa {$product->stock} unit.");
        }

        $cart->update(['quantity' => $newQty]);

        return back()->with('success', 'Jumlah item berhasil diperbarui.');
    }

    public function destroy(Cart $cart): RedirectResponse
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
