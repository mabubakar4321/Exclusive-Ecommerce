<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            // Drop old fields not used by the new form
            if (Schema::hasColumn('payment_methods', 'description'))  $table->dropColumn('description');
            if (Schema::hasColumn('payment_methods', 'instructions')) $table->dropColumn('instructions');
            if (Schema::hasColumn('payment_methods', 'sort_order'))   $table->dropColumn('sort_order');
            if (Schema::hasColumn('payment_methods', 'icon'))         $table->dropColumn('icon');
        });

        Schema::table('payment_methods', function (Blueprint $table) {
            $table->string('image')->nullable()->after('name');
            $table->string('type')->default('bank')->after('image');           // rast | bank | crypto | onepay

            $table->string('account_type')->nullable()->after('type');         // service name (e.g. Easypaisa)
            $table->string('bank_name')->nullable()->after('account_type');
            $table->string('account_name')->nullable()->after('bank_name');    // account holder
            $table->string('account_number')->nullable()->after('account_name');
            $table->string('till_id')->nullable()->after('account_number');
            $table->string('qr_scanner')->nullable()->after('till_id');

            $table->decimal('minimum_deposit', 14, 2)->nullable()->after('qr_scanner');
            $table->decimal('maximum_deposit', 14, 2)->nullable()->after('minimum_deposit');
            $table->decimal('minimum_withdrawal_amount', 14, 2)->nullable()->after('maximum_deposit');
            $table->decimal('maximum_withdrawal_amount', 14, 2)->nullable()->after('minimum_withdrawal_amount');

            $table->boolean('allowed_for_deposit')->default(true)->after('is_active');
            $table->boolean('allowed_for_withdrawal')->default(false)->after('allowed_for_deposit');
        });
    }

    public function down(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            $table->dropColumn([
                'image', 'type',
                'account_type', 'bank_name', 'account_name', 'account_number',
                'till_id', 'qr_scanner',
                'minimum_deposit', 'maximum_deposit',
                'minimum_withdrawal_amount', 'maximum_withdrawal_amount',
                'allowed_for_deposit', 'allowed_for_withdrawal',
            ]);

            $table->string('description')->nullable();
            $table->text('instructions')->nullable();
            $table->string('icon')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
        });
    }
};
