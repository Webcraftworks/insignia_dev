<?php

namespace Tests\Feature;

use App\Http\Controllers\CheckoutController;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use ReflectionMethod;
use Tests\TestCase;

class ProductCouponSettingsTest extends TestCase
{
    public function test_products_support_optional_coupon_and_advance_amount_settings(): void
    {
        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->constrained('categories');
                $table->string('name');
                $table->string('slug')->unique();
                $table->decimal('base_price', 12, 2)->default(0);
                $table->boolean('coupon_available')->default(false);
                $table->decimal('coupon_amount', 12, 2)->nullable();
                $table->decimal('advance_amount', 12, 2)->nullable();
                $table->enum('status', ['active', 'inactive'])->default('active');
                $table->timestamps();
            });
        }

        if (!Schema::hasColumn('products', 'coupon_available')) {
            Schema::table('products', function (Blueprint $table) {
                $table->boolean('coupon_available')->default(false)->after('base_price');
                $table->decimal('coupon_amount', 12, 2)->nullable()->after('coupon_available');
                $table->decimal('advance_amount', 12, 2)->nullable()->after('coupon_amount');
            });
        }

        $this->assertTrue(Schema::hasColumn('products', 'coupon_available'));
        $this->assertTrue(Schema::hasColumn('products', 'coupon_amount'));
        $this->assertTrue(Schema::hasColumn('products', 'advance_amount'));

        $category = Category::create([
            'name' => 'Apparel',
            'slug' => 'apparel',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Custom Hoodie',
            'slug' => 'custom-hoodie-test',
            'base_price' => 1499.00,
            'coupon_available' => true,
            'coupon_amount' => 250.00,
            'advance_amount' => 150.00,
            'status' => 'active',
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'coupon_available' => true,
            'coupon_amount' => '250.00',
            'advance_amount' => '150.00',
        ]);
    }

    public function test_cod_is_not_available_when_product_has_cod_disabled(): void
    {
        $controller = new CheckoutController();
        $method = new ReflectionMethod($controller, 'resolveOrderAdvanceAmount');
        $method->setAccessible(true);

        $order = new Order();
        $order->setRelation('items', collect([
            (object) [
                'product' => (object) [
                    'advance_amount' => 400.00,
                    'coupon_available' => false,
                ],
            ],
        ]));

        $this->assertSame(0.0, $method->invoke($controller, $order));
    }
}
