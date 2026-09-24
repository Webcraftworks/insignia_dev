<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminCouponManagementTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->boolean('status')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories');
            $table->string('name');
            $table->string('slug')->unique();
            $table->decimal('base_price', 12, 2);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products');
            $table->string('size')->nullable();
            $table->string('color')->nullable();
            $table->unsignedInteger('stock_quantity')->default(10);
            $table->decimal('price_override', 12, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('type')->default('percentage');
            $table->decimal('value', 10, 2)->default(0);
            $table->decimal('minimum_order_amount', 10, 2)->nullable();
            $table->integer('usage_limit')->nullable();
            $table->integer('used_count')->default(0);
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function test_admin_can_create_coupon(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
            'status' => true,
        ]);

        $this->actingAs($admin, 'admin')
            ->post('/admin/coupons', [
                'code' => 'SAVE10',
                'type' => 'percentage',
                'value' => 10,
                'minimum_order_amount' => 500,
                'usage_limit' => 25,
                'starts_at' => '2026-09-01',
                'expires_at' => '2026-12-31',
                'is_active' => true,
                '_token' => csrf_token(),
            ]);

        $this->assertDatabaseHas('coupons', [
            'code' => 'SAVE10',
            'type' => 'percentage',
            'value' => '10.00',
            'minimum_order_amount' => '500.00',
            'is_active' => true,
        ]);
    }

    public function test_customer_can_apply_coupon_to_cart(): void
    {
        DB::table('categories')->insert([
            'id' => 1,
            'name' => 'Apparel',
            'slug' => 'apparel',
        ]);

        DB::table('products')->insert([
            'id' => 1,
            'category_id' => 1,
            'name' => 'Premium Tee',
            'slug' => 'premium-tee',
            'base_price' => 100.00,
            'status' => 'active',
        ]);

        DB::table('product_variants')->insert([
            'id' => 1,
            'product_id' => 1,
            'size' => 'M',
            'color' => 'Black',
            'stock_quantity' => 10,
            'price_override' => null,
        ]);

        \App\Models\Coupon::create([
            'code' => 'SAVE10',
            'type' => 'percentage',
            'value' => 10,
            'minimum_order_amount' => 100,
            'usage_limit' => 5,
            'starts_at' => '2026-09-01',
            'expires_at' => '2026-12-31',
            'is_active' => true,
        ]);

        $this->withSession([
            'cart' => [
                [
                    'key' => 'test-1',
                    'product_id' => 1,
                    'variant_id' => 1,
                    'quantity' => 1,
                ],
            ],
        ])
            ->postJson('/cart/coupon', [
                'code' => 'SAVE10',
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('discount', '10.00');

        $this->assertSame('SAVE10', session('applied_coupon.code'));
    }
}
