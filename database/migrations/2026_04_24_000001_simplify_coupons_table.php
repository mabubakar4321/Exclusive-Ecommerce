<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            // Drop old columns
            $table->dropColumn([
                'description',
                'discount_type',
                'discount_value',
                'min_order_amount',
                'max_discount_amount',
                'usage_limit',
                'used_count',
            ]);

            // Add new column
            $table->decimal('fixed_price', 12, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            // Drop new column
            $table->dropColumn('fixed_price');

            // Re-add old columns
            $table->string('description')->nullable();
            $table->enum('discount_type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('discount_value', 12, 2)->default(0);
            $table->decimal('min_order_amount', 12, 2)->nullable();
            $table->decimal('max_discount_amount', 12, 2)->nullable();
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('used_count')->default(0);
        });
    }
};
