<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethodType extends Model
{
    protected $fillable = [
        'name', 'code',
        'requires_bank_name', 'requires_account_number', 'requires_till_id',
        'show_account_name', 'show_qr_scanner',
        'is_active', 'sort_order',
    ];

    protected $casts = [
        'requires_bank_name'      => 'boolean',
        'requires_account_number' => 'boolean',
        'requires_till_id'        => 'boolean',
        'show_account_name'       => 'boolean',
        'show_qr_scanner'         => 'boolean',
        'is_active'               => 'boolean',
        'sort_order'              => 'integer',
    ];

    public function methods()
    {
        return $this->hasMany(PaymentMethod::class, 'type', 'code');
    }
}
