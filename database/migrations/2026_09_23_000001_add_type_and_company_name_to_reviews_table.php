<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            if (!Schema::hasColumn('reviews', 'type')) {
                $table->string('type')->default('product_review')->after('user_id');
            }

            if (!Schema::hasColumn('reviews', 'company_name')) {
                $table->string('company_name')->nullable()->after('type');
            }
        });

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement('ALTER TABLE reviews MODIFY product_id BIGINT UNSIGNED NULL');
        }
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            if (Schema::hasColumn('reviews', 'company_name')) {
                $table->dropColumn('company_name');
            }

            if (Schema::hasColumn('reviews', 'type')) {
                $table->dropColumn('type');
            }
        });

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement('ALTER TABLE reviews MODIFY product_id BIGINT UNSIGNED NOT NULL');
        }
    }
};
