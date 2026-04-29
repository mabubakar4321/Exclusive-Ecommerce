<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('product_code')->unique();
            $table->string('sku')->unique();
            $table->string('brand')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->enum('status', ['active', 'pending', 'draft', 'archived'])->default('pending');
            $table->text('description')->nullable();

            $table->decimal('base_price', 12, 2)->default(0);
            $table->decimal('cost_price', 12, 2)->nullable();
            $table->unsignedInteger('available_quantity')->default(0);
            $table->unsignedInteger('min_stock_alert')->default(0);
            $table->string('inventory_location')->nullable();

            $table->json('tags')->nullable();
            $table->json('variants')->nullable();
            $table->json('images')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};