<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerAccountAndOrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_profile_lists_saved_addresses_and_orders(): void
    {
        $user = User::factory()->create();

        $primaryAddress = Address::create([
            'user_id' => $user->id,
            'address_line' => '24 Lotus Avenue, 3rd Floor',
            'city' => 'Hyderabad',
            'state' => 'Telangana',
            'pincode' => '500034',
            'is_default' => true,
        ]);

        $secondaryAddress = Address::create([
            'user_id' => $user->id,
            'address_line' => '15 Corporate Plaza, MG Road',
            'city' => 'Bengaluru',
            'state' => 'Karnataka',
            'pincode' => '560001',
            'is_default' => false,
        ]);

        $category = Category::create([
            'name' => 'Apparel',
            'slug' => 'apparel',
        ]);

        $product = Product::create([
            'name' => 'Classic Premium Tee',
            'slug' => 'classic-premium-tee',
            'category_id' => $category->id,
            'base_price' => 1499.00,
            'description' => 'Premium cotton tee',
            'status' => 'active',
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'INS-TEST-001',
            'status' => 'shipped',
            'total_amount' => 1499.00,
            'payment_status' => 'paid',
            'order_type' => 'individual',
            'gst_invoice_number' => null,
            'coupon_code' => 'INSIGNIA10',
            'coupon_discount' => 150.00,
            'shipping_address' => $primaryAddress->address_line . ', ' . $primaryAddress->city . ', ' . $primaryAddress->state . ', ' . $primaryAddress->pincode,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 1499.00,
            'design_id' => null,
            'final_design_image_path' => null,
        ]);

        $profileResponse = $this->actingAs($user, 'web')->get(route('account.profile'));
        $profileResponse->assertOk();
        $profileResponse->assertSee($user->name);
        $profileResponse->assertSee($primaryAddress->city);

        $addressesResponse = $this->actingAs($user, 'web')->get(route('account.addresses'));
        $addressesResponse->assertOk();
        $addressesResponse->assertSee('Primary');
        $addressesResponse->assertSee($secondaryAddress->city);

        $ordersResponse = $this->actingAs($user, 'web')->get(route('account.orders'));
        $ordersResponse->assertOk();
        $ordersResponse->assertSee($order->order_number);
        $ordersResponse->assertSee($product->name);
        $ordersResponse->assertSee('INSIGNIA10');
    }
}
