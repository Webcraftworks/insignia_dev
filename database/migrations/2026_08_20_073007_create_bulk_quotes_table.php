<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bulk_quotes', function (Blueprint $table) {
            $table->id();

            $table->string('company_name');
            $table->string('contact_person');
            $table->string('email');
            $table->string('phone');

            $table->text('requirements');

            $table->unsignedInteger('quantity_estimate');

            $table->enum('status', [
                'pending',
                'quoted',
                'converted',
            ])->default('pending');

            $table->decimal('quoted_price', 12, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bulk_quotes');
    }
};
