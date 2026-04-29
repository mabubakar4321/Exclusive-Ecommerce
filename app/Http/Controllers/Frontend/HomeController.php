<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch all categories for Browse by Category section
        $allCategories = Category::orderBy('id')->get();
        
        // For sidebar, show only Groceries
        $categories = $allCategories->where('slug', 'groceries')->values();

        $flashProducts = Product::with('category')
            ->where('status', 'active')
            ->whereJsonContains('featured_tags', 'favourite')
            ->latest()
            ->take(12)
            ->get();

        $bestSellingProducts = Product::with('category')
            ->where('status', 'active')
            ->whereJsonContains('featured_tags', 'best_selling')
            ->latest()
            ->take(8)
            ->get();

        $exploreProducts = Product::with('category')
            ->where('status', 'active')
            ->latest()
            ->take(8)
            ->get();

        return view('frontend.pages.home', compact(
            'categories', 'allCategories', 'flashProducts', 'bestSellingProducts', 'exploreProducts'
        ));
    }
}