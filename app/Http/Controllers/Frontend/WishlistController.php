<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CartService;
use App\Services\WishlistService;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function __construct(
        protected WishlistService $wishlist,
        protected CartService $cart,
    ) {}

    public function index()
    {
        return view('frontend.pages.wishlist', [
            'wishlistItems' => $this->wishlist->items(),
        ]);
    }

    public function toggle(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $product  = Product::findOrFail($data['product_id']);
        $inList   = $this->wishlist->toggle((int) $data['product_id']);

        return response()->json([
            'ok'      => true,
            'in_list' => $inList,
            'count'   => $this->wishlist->count(),
            'message' => $inList
                ? "{$product->name} added to wishlist."
                : "{$product->name} removed from wishlist.",
        ]);
    }

    public function remove(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
        ]);

        $this->wishlist->remove((int) $data['product_id']);

        return response()->json([
            'ok'      => true,
            'count'   => $this->wishlist->count(),
            'message' => 'Removed from wishlist.',
        ]);
    }

    public function moveAllToCart()
    {
        $moved = 0;
        foreach ($this->wishlist->items() as $product) {
            if ($product->status !== 'active' || $product->available_quantity <= 0) continue;
            $this->cart->add((int) $product->id, 1);
            $this->wishlist->remove((int) $product->id);
            $moved++;
        }

        return response()->json([
            'ok'            => true,
            'moved'         => $moved,
            'cart_count'    => $this->cart->count(),
            'wishlist_count'=> $this->wishlist->count(),
            'message'       => $moved > 0 ? "Moved {$moved} item(s) to cart." : 'Nothing to move.',
        ]);
    }

    public function drawer()
    {
        $items = $this->wishlist->items();
        $html = view('frontend.partials.wishlist-drawer-content', compact('items'))->render();

        return response()->json([
            'ok'    => true,
            'count' => $this->wishlist->count(),
            'html'  => $html,
        ]);
    }
}