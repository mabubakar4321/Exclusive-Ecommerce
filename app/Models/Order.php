<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id',
        'first_name', 'last_name', 'company_name', 'email', 'phone',
        'street_address', 'apartment', 'town_city', 'postal_code',
        'subtotal', 'shipping', 'discount', 'total',
        'amount_paid', 'payment_reference', 'payment_note',
        'paid_at', 'delivered_at', 'verified_at', 'cancelled_at',
        'payment_method', 'payment_method_id', 'payment_proof',
        'sender_name', 'sender_phone',
        'payment_status', 'status', 'approval_status', 'approved_at', 'rejection_reason',
        'coupon_code', 'notes',
    ];

    protected $casts = [
        'subtotal'     => 'decimal:2',
        'shipping'     => 'decimal:2',
        'discount'     => 'decimal:2',
        'total'        => 'decimal:2',
        'amount_paid'  => 'decimal:2',
        'paid_at'      => 'datetime',
        'delivered_at' => 'datetime',
        'verified_at'  => 'datetime',
        'cancelled_at' => 'datetime',
        'approved_at'  => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}