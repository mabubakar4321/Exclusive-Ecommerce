<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('amount_paid', 12, 2)->default(0)->after('total');
            $table->string('payment_reference')->nullable()->after('amount_paid');
            $table->text('payment_note')->nullable()->after('payment_reference');
            $table->timestamp('paid_at')->nullable()->after('payment_note');
            $table->timestamp('delivered_at')->nullable()->after('paid_at');
            $table->timestamp('verified_at')->nullable()->after('delivered_at');
            $table->timestamp('cancelled_at')->nullable()->after('verified_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'amount_paid', 'payment_reference', 'payment_note',
                'paid_at', 'delivered_at', 'verified_at', 'cancelled_at',
            ]);
        });
    }
};