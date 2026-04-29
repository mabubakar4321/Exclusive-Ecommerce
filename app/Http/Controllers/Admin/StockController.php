<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class StockController extends Controller
{
    /**
     * Display stock management page.
     */
    public function index()
    {
        $products = \App\Models\Product::with('category')->orderByDesc('id')->get();

        $stats = [
            'total'    => $products->count(),
            'inStock'  => $products->filter(fn ($p) => $p->available_quantity > ($p->min_stock_alert ?? 5))->count(),
            'outStock' => $products->filter(fn ($p) => $p->available_quantity <= 0)->count(),
            'lowStock' => $products->filter(fn ($p) => $p->available_quantity > 0 && $p->available_quantity <= ($p->min_stock_alert ?? 5))->count(),
        ];

        return view('admin.pages.stock', compact('products', 'stats'));
    }
}
