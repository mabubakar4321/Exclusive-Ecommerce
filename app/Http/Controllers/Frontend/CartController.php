<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(protected CartService $cart) {}

    public function index()
    {
        $items = $this->cart->detailedItems();
        return view('frontend.pages.cart', [
            'items'    => $items,
            'subtotal' => $this->cart->subtotal(),
        ]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity'   => ['nullable', 'integer', 'min:1'],
            'options'    => ['nullable', 'array'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        if ($product->status !== 'active' || $product->available_quantity <= 0) {
            return $this->jsonResponse(false, 'This product is currently unavailable.');
        }

        $this->cart->add(
            (int) $data['product_id'],
            (int) ($data['quantity'] ?? 1),
            (array) ($data['options'] ?? [])
        );

        return $this->jsonResponse(true, "{$product->name} added to cart.");
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'line_key' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $this->cart->update($data['line_key'], (int) $data['quantity']);
        return $this->jsonResponse(true, 'Cart updated.');
    }

    public function remove(Request $request)
    {
        $data = $request->validate(['line_key' => ['required', 'string']]);
        $this->cart->remove($data['line_key']);
        return $this->jsonResponse(true, 'Item removed.');
    }

    public function drawer()
    {
        $html = view('frontend.partials.cart-drawer-content', [
            'items'    => $this->cart->detailedItems(),
            'subtotal' => $this->cart->subtotal(),
        ])->render();

        return response()->json([
            'ok'       => true,
            'count'    => $this->cart->count(),
            'subtotal' => $this->cart->subtotal(),
            'html'     => $html,
        ]);
    }

    protected function jsonResponse(bool $ok, string $message)
    {
        return response()->json([
            'ok'       => $ok,
            'message'  => $message,
            'count'    => $this->cart->count(),
            'subtotal' => $this->cart->subtotal(),
        ]);
    }
}