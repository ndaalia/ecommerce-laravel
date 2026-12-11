<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EcommerceFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_populates_demo_accounts_categories_and_products(): void
    {
        $this->seed();

        $this->assertDatabaseHas('users', ['email' => 'admin@toko.com', 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['email' => 'user@toko.com', 'role' => 'customer']);
        $this->assertSame(4, Category::count());
        $this->assertSame(12, Product::count());

        $sample = Product::firstOrFail();
        $this->assertStringStartsWith('images/products/', $sample->image);
        $this->assertTrue(File::exists(public_path($sample->image)));
        $this->assertStringContainsString('/images/products/', $sample->image_url);
    }

    public function test_storefront_displays_products_with_filter_and_search(): void
    {
        Storage::fake('public');
        $this->seed();

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Headphone Wireless ANC Pro');
        $response->assertSee('Rp 899.000');

        $filtered = $this->get('/?category=elektronik&q=Keyboard');
        $filtered->assertStatus(200);
        $filtered->assertSee('Keyboard Mekanikal RGB 75%');
        $filtered->assertDontSee('Matras Yoga TPE Anti Slip 8mm');
    }

    public function test_middleware_separates_admin_and_customer_access(): void
    {
        Storage::fake('public');
        $this->seed();

        $admin = User::where('email', 'admin@toko.com')->firstOrFail();
        $customer = User::where('email', 'user@toko.com')->firstOrFail();

        $this->actingAs($customer)->get('/admin')->assertStatus(403);
        $this->actingAs($admin)->get('/cart')->assertStatus(403);

        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($customer)->get('/cart')->assertStatus(200);
    }

    public function test_customer_can_add_to_cart_and_checkout_with_stock_deduction(): void
    {
        Storage::fake('public');
        $this->seed();

        $customer = User::where('email', 'user@toko.com')->firstOrFail();
        $product = Product::where('slug', 'tumbler-vakum-termos-750ml')->firstOrFail();
        $initialStock = $product->stock;

        $this->actingAs($customer)
            ->post('/cart', [
                'product_id' => $product->id,
                'quantity' => 2,
            ])
            ->assertRedirect('/cart');

        $this->assertDatabaseHas('carts', [
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response = $this->actingAs($customer)->post('/checkout', [
            'recipient_name' => 'Budi Santoso',
            'recipient_phone' => '085678901234',
            'shipping_address' => 'Jl. Merdeka No. 45, Bandung',
            'courier' => Order::COURIERS[0],
            'payment_method' => 'QRIS',
        ]);

        $order = Order::where('user_id', $customer->id)->firstOrFail();
        $response->assertRedirect(route('orders.show', $order->invoice_number));

        $this->assertSame($product->price * 2, $order->total_price);
        $this->assertSame($initialStock - 2, $product->fresh()->stock);
        $this->assertDatabaseCount('carts', 0);

        $this->actingAs($customer)
            ->get(route('orders.show', $order->invoice_number))
            ->assertStatus(200)
            ->assertSee($order->invoice_number);
    }

    public function test_admin_can_create_product_with_image_and_update_order_status(): void
    {
        Storage::fake('public');
        $this->seed();

        $admin = User::where('email', 'admin@toko.com')->firstOrFail();
        $category = Category::firstOrFail();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Mouse Gaming Wireless',
            'description' => 'Sensor presisi tinggi.',
            'price' => 350000,
            'stock' => 15,
            'image' => UploadedFile::fake()->create('mouse.jpg', 100, 'image/jpeg'),
        ])->assertRedirect(route('admin.products.index'));

        $created = Product::where('name', 'Mouse Gaming Wireless')->firstOrFail();
        Storage::disk('public')->assertExists($created->image);

        $customer = User::where('email', 'user@toko.com')->firstOrFail();
        $order = Order::create([
            'user_id' => $customer->id,
            'invoice_number' => 'INV-TEST-001',
            'recipient_name' => 'Budi',
            'recipient_phone' => '08123',
            'shipping_address' => 'Bandung',
            'courier' => Order::COURIERS[0],
            'payment_method' => 'Transfer Bank',
            'total_price' => 350000,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), ['status' => 'paid'])
            ->assertRedirect();

        $this->assertSame('paid', $order->fresh()->status);
    }
}
