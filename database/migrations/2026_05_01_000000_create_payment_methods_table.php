<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();          // cod, bank, easypaisa, jazzcash...
            $table->string('name');                    // Cash on Delivery
            $table->string('description')->nullable(); // Pay when your order arrives
            $table->text('instructions')->nullable();  // Bank account / wallet details, etc.
            $table->string('icon')->nullable();        // storage path
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
