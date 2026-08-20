<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('order_number')->unique();

            $table->enum('status', [
                'pending',
                'confirmed',
                'in_production',
                'shipped',
                'delivered',
            ])->default('pending');

            $table->decimal('total_amount', 12, 2)->default(0);

            $table->string('payment_status')->default('pending');

            $table->enum('order_type', [
                'individual',
                'bulk',
            ])->default('individual');

            $table->string('gst_invoice_number')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
