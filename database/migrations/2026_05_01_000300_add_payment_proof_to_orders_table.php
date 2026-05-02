<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('payment_method_id')->nullable()->after('payment_method');
            $table->string('payment_proof')->nullable()->after('payment_reference'); // storage path
            $table->string('sender_name')->nullable()->after('payment_proof');
            $table->string('sender_phone')->nullable()->after('sender_name');

            $table->index('payment_method_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['payment_method_id']);
            $table->dropColumn(['payment_method_id', 'payment_proof', 'sender_name', 'sender_phone']);
        });
    }
};
