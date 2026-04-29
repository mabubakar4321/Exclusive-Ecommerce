<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $categories     = Category::orderBy('name')->get();
        $activeCategory = $request->query('category');

        $priceRanges = [
            '0-2000'      => 'Under Rs 2,000',
            '2000-10000'  => 'Rs 2,000 - Rs 10,000',
            '10000-50000' => 'Rs 10,000 - Rs 50,000',
            '50000-'      => 'Over Rs 50,000',
        ];
        $activePrices = array_values(array_filter((array) $request->query('price', []), fn($p) => isset($priceRanges[$p])));

        $sort = $request->query('sort', 'default');
        $searchTerm = trim((string) $request->query('q', ''));

        $query = Product::with('category')->where('status', 'active');

        if ($activeCategory) {
            $query->whereHas('category', fn($q) => $q->where('slug', $activeCategory));
        }

        if ($searchTerm !== '') {
            $like = '%'.$searchTerm.'%';
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('description', 'like', $like)
                  ->orWhere('brand', 'like', $like)
                  ->orWhere('product_code', 'like', $like)
                  ->orWhere('sku', 'like', $like)
                  ->orWhereHas('category', fn($c) => $c->where('name', 'like', $like));
            });
        }

        if (!empty($activePrices)) {
            $query->where(function ($outer) use ($activePrices) {
                foreach ($activePrices as $range) {
                    [$min, $max] = array_pad(explode('-', $range, 2), 2, '');
                    $outer->orWhere(function ($q) use ($min, $max) {
                        if ($min !== '') $q->where('base_price', '>=', (float) $min);
                        if ($max !== '') $q->where('base_price', '<',  (float) $max);
                    });
                }
            });
        }

        switch ($sort) {
            case 'price_asc':  $query->orderBy('base_price', 'asc');  break;
            case 'price_desc': $query->orderBy('base_price', 'desc'); break;
            case 'name_asc':   $query->orderBy('name', 'asc');        break;
            default:           $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();

        return view('frontend.pages.shop', compact(
            'categories', 'activeCategory', 'priceRanges', 'activePrices', 'sort', 'products', 'searchTerm'
        ));
    }
}