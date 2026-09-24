<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('coupon_available')->default(false)->after('base_price');
            $table->decimal('coupon_amount', 12, 2)->nullable()->after('coupon_available');
            $table->decimal('advance_amount', 12, 2)->nullable()->after('coupon_amount');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['coupon_available', 'coupon_amount', 'advance_amount']);
        });
    }
};
