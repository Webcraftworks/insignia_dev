<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Design;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_orders_and_change_order_status(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
            'status' => true,
        ]);

        $user = User::factory()->create();

        $category = Category::create([
            'name' => 'Apparel',
            'slug' => 'apparel',
        ]);

        $product = Product::create([
            'name' => 'Premium Tee',
            'slug' => 'premium-tee',
            'category_id' => $category->id,
            'base_price' => 999.00,
            'description' => 'Sample product',
            'status' => 'active',
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'size' => 'M',
            'color' => 'Black',
            'stock_quantity' => 10,
            'price_override' => null,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'INS-TEST-001',
            'status' => 'pending',
            'total_amount' => 999.0,
            'payment_status' => 'paid',
            'order_type' => 'individual',
            'gst_invoice_number' => null,
            'shipping_address' => 'Flat 4, Test Street, Delhi, 110001',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'quantity' => 1,
            'unit_price' => 999,
            'design_id' => null,
            'final_design_image_path' => null,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('INS-TEST-001');

        $this->actingAs($admin, 'admin')
            ->put(route('admin.orders.update', $order), [
                'status' => 'shipped',
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'shipped',
        ]);
    }

    public function test_admin_order_detail_shows_shipping_address_and_design_preview(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
            'status' => true,
        ]);

        $user = User::factory()->create();

        $category = Category::create([
            'name' => 'Apparel',
            'slug' => 'apparel',
        ]);

        $product = Product::create([
            'name' => 'Premium Tee',
            'slug' => 'premium-tee',
            'category_id' => $category->id,
            'base_price' => 999.00,
            'description' => 'Sample product',
            'status' => 'active',
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'size' => 'M',
            'color' => 'Black',
            'stock_quantity' => 10,
            'price_override' => null,
        ]);

        $design = Design::create([
            'user_id' => $user->id,
            'design_image_path' => 'designs/test-design.png',
            'logo_image_path' => 'designs/logos/test-logo.png',
            'canvas_json' => [
                'version' => '5.0.0',
                'objects' => [
                    [
                        'type' => 'image',
                        'name' => 'logo',
                    ],
                ],
            ],
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'INS-TEST-002',
            'status' => 'pending',
            'total_amount' => 999.0,
            'payment_status' => 'paid',
            'order_type' => 'individual',
            'gst_invoice_number' => null,
            'shipping_address' => 'House 12, Sector 18, Noida, 201301',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'quantity' => 1,
            'unit_price' => 999,
            'design_id' => $design->id,
            'final_design_image_path' => $design->design_image_path,
        ]);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'design_id' => $design->id,
            'final_design_image_path' => $design->design_image_path,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee('House 12, Sector 18, Noida, 201301')
            ->assertSee('storage/designs/test-design.png')
            ->assertSee('storage/designs/logos/test-logo.png')
            ->assertSee('logo');
    }

    public function test_checkout_places_order_with_shipping_address(): void
    {
        $user = User::factory()->create();

        $category = Category::create([
            'name' => 'Apparel',
            'slug' => 'apparel',
        ]);

        $product = Product::create([
            'name' => 'Premium Tee',
            'slug' => 'premium-tee',
            'category_id' => $category->id,
            'base_price' => 999.00,
            'description' => 'Sample product',
            'status' => 'active',
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'size' => 'M',
            'color' => 'Black',
            'stock_quantity' => 10,
            'price_override' => null,
        ]);

        $this->actingAs($user, 'web');

        $design = Design::create([
            'user_id' => $user->id,
            'design_image_path' => 'designs/custom-checkout-design.png',
            'canvas_json' => ['objects' => [['type' => 'image', 'name' => 'logo']],],
        ]);

        $session = $this->app['session'];
        $session->put('cart', [[
            'key' => 'item-1',
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'design_id' => $design->id,
            'quantity' => 1,
        ]]);

        $response = $this->post(route('checkout.place-order'), [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => '9876543210',
            'address_line_1' => 'House 22',
            'address_line_2' => 'Sector 18',
            'landmark' => 'Near Metro',
            'city' => 'Noida',
            'state' => 'UP',
            'pincode' => '201301',
        ]);

        $response->assertStatus(302);

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'shipping_address' => 'House 22, Sector 18, Near Metro, Noida, UP, 201301',
        ]);

        $order = \App\Models\Order::where('user_id', $user->id)->latest()->first();

        $this->assertNotNull($order);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'design_id' => $design->id,
            'final_design_image_path' => $design->design_image_path,
        ]);
    }
}
