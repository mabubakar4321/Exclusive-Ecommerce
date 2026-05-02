<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    public const TYPES = [
        'rast'   => 'Rast',
        'bank'   => 'Bank',
        'crypto' => 'Crypto',
        'onepay' => 'OnePay',
    ];

    protected $fillable = [
        'code', 'name', 'image', 'type',
        'account_type', 'bank_name', 'account_name', 'account_number',
        'till_id', 'qr_scanner',
        'minimum_deposit', 'maximum_deposit',
        'minimum_withdrawal_amount', 'maximum_withdrawal_amount',
        'is_active', 'allowed_for_deposit', 'allowed_for_withdrawal',
    ];

    protected $casts = [
        'is_active'                 => 'boolean',
        'allowed_for_deposit'       => 'boolean',
        'allowed_for_withdrawal'    => 'boolean',
        'minimum_deposit'           => 'decimal:2',
        'maximum_deposit'           => 'decimal:2',
        'minimum_withdrawal_amount' => 'decimal:2',
        'maximum_withdrawal_amount' => 'decimal:2',
    ];
}
