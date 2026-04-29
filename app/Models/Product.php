<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'name', 'product_code', 'sku', 'brand', 'category_id', 'status', 'description',
        'base_price', 'cost_price', 'available_quantity', 'min_stock_alert', 'inventory_location',
        'tags', 'variants', 'featured_tags', 'images',
    ];

    protected $casts = [
        'tags'               => 'array',
        'variants'           => 'array',
        'featured_tags'      => 'array',
        'images'             => 'array',
        'base_price'         => 'decimal:2',
        'cost_price'         => 'decimal:2',
        'available_quantity' => 'integer',
        'min_stock_alert'    => 'integer',
    ];

    public const FEATURED_OPTIONS = [
        'favourite'    => 'Favourite',
        'best_selling' => 'Best Selling',
        'new_arrival'  => 'New Arrival',
        'flash_sale'   => 'Flash Sale',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->available_quantity <= 0) return 'out';
        if ($this->available_quantity <= $this->min_stock_alert) return 'low';
        return 'in';
    }
}