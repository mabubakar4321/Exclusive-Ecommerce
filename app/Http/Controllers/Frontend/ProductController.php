<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function show($slug)
    {
        $product = Product::with('category')
            ->where('product_code', $slug)
            ->orWhere('sku', $slug)
            ->firstOrFail();

        $related = Product::with('category')
            ->where('status', 'active')
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn($q) => $q->where('category_id', $product->category_id))
            ->latest()
            ->take(4)
            ->get();

        return view('frontend.pages.product-detail', compact('product', 'related'));
    }
}