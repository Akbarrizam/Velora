<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected Category $category;

    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::factory()->create(['name' => 'Elektronik']);
        $this->product = Product::factory()->create([
            'category_id' => $this->category->id,
            'name' => 'Keyboard Mechanical Wireless',
            'price' => 500000,
            'stock' => 10,
        ]);
    }

    public function test_cannot_access_checkout_with_empty_cart(): void
    {
        $response = $this->get(route('checkout.index'));

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('error');
    }

    public function test_can_access_checkout_page_with_items_in_cart(): void
    {
        // Add product to cart
        $this->post(route('cart.store'), [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $response = $this->get(route('checkout.index'));

        $response->assertStatus(200);
        $response->assertSee('Checkout Pembayaran');
        $response->assertSee('Keyboard Mechanical Wireless');
        $response->assertSee('Rp 1.000.000');
    }

    public function test_user_can_submit_checkout_successfully(): void
    {
        $user = User::factory()->create([
            'name' => 'Ahmad Pelanggan',
            'email' => 'ahmad@example.com',
        ]);

        $this->actingAs($user);

        // Add to cart
        $this->post(route('cart.store'), [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $checkoutData = [
            'customer_name' => 'Ahmad Pelanggan',
            'customer_email' => 'ahmad@example.com',
            'customer_phone' => '08123456789',
            'shipping_address' => 'Jl. Mawar No. 12',
            'shipping_city' => 'Jakarta Selatan',
            'shipping_postal_code' => '12345',
            'shipping_method' => 'sicepat_kilat',
            'payment_method' => 'manual_bank_transfer',
            'notes' => 'Tolong kirim siang hari',
        ];

        $response = $this->post(route('checkout.store'), $checkoutData);

        $order = Order::first();

        $this->assertNotNull($order);
        $this->assertEquals('Ahmad Pelanggan', $order->customer_name);
        $this->assertEquals(1000000, $order->subtotal);
        $this->assertEquals(15000, $order->shipping_cost);
        $this->assertEquals(1015000, $order->total_amount);
        $this->assertEquals('pending', $order->status);
        $this->assertEquals('unpaid', $order->payment_status);

        // Check order item created
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
            'price' => 500000,
            'subtotal' => 1000000,
        ]);

        // Check stock decremented from 10 to 8
        $this->assertEquals(8, $this->product->fresh()->stock);

        // Check cart is emptied
        $cartService = app(CartService::class);
        $this->assertEquals(0, $cartService->count());

        // Redirects to success page
        $response->assertRedirect(route('checkout.success', $order->order_number));
    }

    public function test_checkout_fails_if_quantity_exceeds_product_stock(): void
    {
        // Add 5 to cart
        $this->post(route('cart.store'), [
            'product_id' => $this->product->id,
            'quantity' => 5,
        ]);

        // Another buyer buys 7 in the background, leaving only 3
        $this->product->update(['stock' => 3]);

        $checkoutData = [
            'customer_name' => 'Budi',
            'customer_email' => 'budi@example.com',
            'customer_phone' => '08123456789',
            'shipping_address' => 'Jl. Melati No. 5',
            'shipping_city' => 'Bandung',
            'shipping_method' => 'bebas_ongkir',
            'payment_method' => 'cod',
        ];

        $response = $this->post(route('checkout.store'), $checkoutData);

        $response->assertSessionHasErrors('stock');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_can_view_order_success_page(): void
    {
        $order = Order::create([
            'order_number' => 'VEL-20261118-TEST1',
            'customer_name' => 'Budi Santoso',
            'customer_email' => 'budi@example.com',
            'customer_phone' => '08123456789',
            'shipping_address' => 'Jl. Dahlia No. 10',
            'shipping_city' => 'Surabaya',
            'shipping_method' => 'Bebas Ongkir (Standar)',
            'shipping_cost' => 0,
            'payment_method' => 'manual_bank_transfer',
            'payment_status' => 'unpaid',
            'status' => 'pending',
            'subtotal' => 500000,
            'total_amount' => 500000,
        ]);

        $response = $this->get(route('checkout.success', $order->order_number));

        $response->assertStatus(200);
        $response->assertSee('VEL-20261118-TEST1');
        $response->assertSee('Budi Santoso');
        $response->assertSee('BANK BCA');
    }
}
