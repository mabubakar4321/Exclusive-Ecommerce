<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_method_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');                 // Display label, e.g. "Bank"
            $table->string('code')->unique();       // Slug stored on payment_methods.type
            $table->boolean('requires_bank_name')->default(false);
            $table->boolean('requires_account_number')->default(true);
            $table->boolean('requires_till_id')->default(false);
            $table->boolean('show_account_name')->default(true);
            $table->boolean('show_qr_scanner')->default(true);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Seed the four default behaviors so existing logic keeps working
        DB::table('payment_method_types')->insert([
            [
                'name' => 'Rast',   'code' => 'rast',
                'requires_bank_name' => false, 'requires_account_number' => false, 'requires_till_id' => true,
                'show_account_name' => true,   'show_qr_scanner' => true,
                'is_active' => true, 'sort_order' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Bank',   'code' => 'bank',
                'requires_bank_name' => true,  'requires_account_number' => true,  'requires_till_id' => false,
                'show_account_name' => true,   'show_qr_scanner' => true,
                'is_active' => true, 'sort_order' => 2,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Crypto', 'code' => 'crypto',
                'requires_bank_name' => false, 'requires_account_number' => true,  'requires_till_id' => false,
                'show_account_name' => false,  'show_qr_scanner' => true,
                'is_active' => true, 'sort_order' => 3,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'OnePay', 'code' => 'onepay',
                'requires_bank_name' => false, 'requires_account_number' => true,  'requires_till_id' => false,
                'show_account_name' => true,   'show_qr_scanner' => true,
                'is_active' => true, 'sort_order' => 4,
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_method_types');
    }
};
