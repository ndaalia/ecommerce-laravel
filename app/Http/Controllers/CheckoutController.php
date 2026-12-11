<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $carts = Cart::with('product.category')
            ->where('user_id', Auth::id())
            ->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $total = $carts->sum(fn (Cart $cart) => $cart->subtotal);
        $user = Auth::user();
        $couriers = Order::COURIERS;
        $paymentMethods = Order::PAYMENT_METHODS;

        return view('storefront.checkout', compact('carts', 'total', 'user', 'couriers', 'paymentMethods'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'courier' => ['required', 'string', Rule::in(Order::COURIERS)],
            'payment_method' => ['required', 'string', Rule::in(Order::PAYMENT_METHODS)],
        ]);

        try {
            $order = DB::transaction(function () use ($validated) {
                $userId = Auth::id();
                $carts = Cart::where('user_id', $userId)->get();

                if ($carts->isEmpty()) {
                    throw new RuntimeException('Keranjang belanja Anda kosong.');
                }

                $products = Product::whereIn('id', $carts->pluck('product_id'))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $totalPrice = 0;
                $itemsPayload = [];

                foreach ($carts as $cart) {
                    $product = $products->get($cart->product_id);

                    if (! $product) {
                        throw new RuntimeException('Salah satu produk tidak ditemukan.');
                    }

                    if ($product->stock < $cart->quantity) {
                        throw new RuntimeException("Stok {$product->name} tidak mencukupi (tersisa {$product->stock} unit).");
                    }

                    $lineSubtotal = $product->price * $cart->quantity;
                    $totalPrice += $lineSubtotal;

                    $itemsPayload[] = [
                        'product' => $product,
                        'quantity' => $cart->quantity,
                        'price' => $product->price,
                    ];
                }

                $invoiceNumber = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));

                $order = Order::create([
                    'user_id' => $userId,
                    'invoice_number' => $invoiceNumber,
                    'recipient_name' => $validated['recipient_name'],
                    'recipient_phone' => $validated['recipient_phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'courier' => $validated['courier'],
                    'payment_method' => $validated['payment_method'],
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                ]);

                foreach ($itemsPayload as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product']->id,
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                    ]);

                    $item['product']->decrement('stock', $item['quantity']);
                }

                Cart::where('user_id', $userId)->delete();

                return $order;
            });
        } catch (RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $order->invoice_number)
            ->with('success', "Pesanan {$order->invoice_number} berhasil dibuat!");
    }
}
