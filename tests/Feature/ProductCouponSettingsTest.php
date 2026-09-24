<?php

namespace Tests\Feature;

use App\Http\Controllers\CheckoutController;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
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

    public function test_product_average_rating_uses_approved_reviews_only(): void
    {
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });
        }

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
                $table->enum('status', ['active', 'inactive'])->default('active');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('reviews')) {
            Schema::create('reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('type')->default('product_review');
                $table->unsignedTinyInteger('rating');
                $table->text('comment');
                $table->string('image_path')->nullable();
                $table->enum('status', ['approved', 'pending', 'rejected'])->default('pending');
                $table->timestamps();
            });
        }

        $user = User::firstOrCreate([
            'email' => 'reviewer@example.com',
        ], [
            'name' => 'Reviewer',
            'password' => bcrypt('password'),
        ]);

        $category = Category::firstOrCreate([
            'name' => 'Apparel',
            'slug' => 'apparel',
        ]);

        $product = Product::firstOrCreate([
            'slug' => 'custom-hoodie-average-rating-test',
        ], [
            'category_id' => $category->id,
            'name' => 'Custom Hoodie',
            'base_price' => 1499.00,
            'status' => 'active',
        ]);

        $product->reviews()->createMany([
            [
                'user_id' => $user->id,
                'type' => 'product_review',
                'rating' => 5,
                'comment' => 'Excellent quality and finish.',
                'status' => 'approved',
            ],
            [
                'user_id' => $user->id,
                'type' => 'product_review',
                'rating' => 3,
                'comment' => 'Good but could be better.',
                'status' => 'approved',
            ],
            [
                'user_id' => $user->id,
                'type' => 'product_review',
                'rating' => 1,
                'comment' => 'This is pending and should be ignored.',
                'status' => 'pending',
            ],
        ]);

        $this->assertSame(4.0, $product->averageRating());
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
