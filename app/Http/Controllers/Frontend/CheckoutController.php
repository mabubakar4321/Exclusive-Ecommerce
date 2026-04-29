<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct(protected CartService $cart) {}

    public function index()
    {
        $items = $this->cart->detailedItems();

        if ($items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        // Get user's assigned coupons
        $user = auth()->user();
        $assignedCoupons = $user->coupons()
            ->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('valid_from')->orWhere('valid_from', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('valid_to')->orWhere('valid_to', '>=', now());
            })
            ->get();

        return view('frontend.pages.checkout', [
            'items'            => $items,
            'subtotal'         => $this->cart->subtotal(),
            'shipping'         => 0,
            'total'            => $this->cart->subtotal(),
            'assignedCoupons'  => $assignedCoupons,
        ]);
    }

    public function store(Request $request)
    {
        $items = $this->cart->detailedItems();
        if ($items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $data = $request->validate([
            'full_name'      => ['required', 'string', 'max:150'],
            'street_address' => ['required', 'string', 'max:255'],
            'apartment'      => ['nullable', 'string', 'max:255'],
            'town_city'      => ['required', 'string', 'max:120'],
            'postal_code'    => ['nullable', 'string', 'max:20'],
            'phone'          => ['required', 'string', 'max:30'],
            'email'          => ['required', 'email', 'max:180'],
            'payment_method' => ['required', 'in:cod'],
            'coupon_code'    => ['nullable', 'string', 'max:40'],
            'notes'          => ['nullable', 'string', 'max:1000'],
        ]);

        $nameParts = preg_split('/\s+/', trim($data['full_name']), 2);
        $firstName = $nameParts[0] ?? $data['full_name'];
        $lastName  = $nameParts[1] ?? null;

        $subtotal = (float) $this->cart->subtotal();
        $shipping = 0.0;
        $discount = 0.0;
        $appliedCoupon = null;

        // Validate and apply coupon if provided
        if (!empty($data['coupon_code'])) {
            $coupon = Coupon::where('code', strtoupper($data['coupon_code']))
                ->where('status', 'active')
                ->where(function ($q) {
                    $q->whereNull('valid_from')->orWhere('valid_from', '<=', now());
                })
                ->where(function ($q) {
                    $q->whereNull('valid_to')->orWhere('valid_to', '>=', now());
                })
                ->first();

            if ($coupon && auth()->user()->coupons()->where('coupon_id', $coupon->id)->exists()) {
                $discount = (float) $coupon->fixed_price;
                $appliedCoupon = $coupon->code;
            }
        }

        $total = max(0, $subtotal + $shipping - $discount);

        try {
            $order = DB::transaction(function () use ($data, $firstName, $lastName, $items, $subtotal, $shipping, $discount, $total, $appliedCoupon) {
                $order = Order::create([
                    'order_number'   => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                    'user_id'        => auth()->id(),
                    'first_name'     => $firstName,
                    'last_name'      => $lastName,
                    'company_name'   => null,
                    'email'          => $data['email'],
                    'phone'          => $data['phone'],
                    'street_address' => $data['street_address'],
                    'apartment'      => $data['apartment']   ?? null,
                    'town_city'      => $data['town_city'],
                    'postal_code'    => $data['postal_code'] ?? null,
                    'subtotal'       => $subtotal,
                    'shipping'       => $shipping,
                    'discount'       => $discount,
                    'total'          => $total,
                    'payment_method' => $data['payment_method'],
                    'payment_status' => 'pending',
                    'status'         => 'pending',
                    'coupon_code'    => $appliedCoupon,
                    'notes'          => $data['notes']       ?? null,
                ]);

                foreach ($items as $row) {
                    /** @var Product $product */
                    $product = $row['product'];
                    OrderItem::create([
                        'order_id'   => $order->id,
                        'product_id' => $product->id,
                        'name'       => $product->name,
                        'sku'        => $product->sku,
                        'price'      => $product->base_price,
                        'quantity'   => $row['qty'],
                        'subtotal'   => $row['subtotal'],
                        'options'    => $row['options'] ?: null,
                    ]);

                    $product->decrement('available_quantity', min($row['qty'], (int) $product->available_quantity));
                }

                return $order;
            });
        } catch (\Throwable) {
            return back()->withInput()->with('error', 'Something went wrong placing your order. Please try again.');
        }

        $this->cart->clear();

        return redirect()->route('checkout.success', $order->order_number);
    }

    public function success(string $orderNumber)
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        return view('frontend.pages.checkout-success', compact('order'));
    }

    public function validateCoupon(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40'],
        ]);

        $code = strtoupper($data['code']);
        $user = auth()->user();

        // Find the coupon
        $coupon = Coupon::where('code', $code)
            ->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('valid_from')->orWhere('valid_from', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('valid_to')->orWhere('valid_to', '>=', now());
            })
            ->first();

        // Check if coupon exists and user is assigned to it
        if (!$coupon) {
            return response()->json([
                'valid' => false,
                'message' => 'Invalid or expired coupon code',
            ], 400);
        }

        if (!$user->coupons()->where('coupon_id', $coupon->id)->exists()) {
            return response()->json([
                'valid' => false,
                'message' => 'This coupon is not available for you',
            ], 403);
        }

        return response()->json([
            'valid' => true,
            'code' => $coupon->code,
            'discount' => (float) $coupon->fixed_price,
        ]);
    }
}