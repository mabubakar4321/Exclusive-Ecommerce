<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'fixed_price',
        'valid_from',
        'valid_to',
        'status',
    ];

    protected $casts = [
        'fixed_price'         => 'decimal:2',
        'valid_from'          => 'datetime',
        'valid_to'            => 'datetime',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'coupon_user')
            ->withPivot('price_limit')
            ->withTimestamps();
    }

    public function isCurrentlyValid(): bool
    {
        if ($this->status !== 'active') return false;
        $now = now();
        if ($this->valid_from && $now->lt($this->valid_from)) return false;
        if ($this->valid_to && $now->gt($this->valid_to)) return false;
        return true;
    }
}