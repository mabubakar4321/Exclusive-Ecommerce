@extends('frontend.layouts.app')

@section('content')

@include('frontend.components.breadcrumb', [
    'items' => [
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Checkout', 'url' => route('cart')],
        ['label' => 'Order Placed'],
    ]
])

<section class="max-w-[900px] mx-auto px-4 py-10 sm:py-14 lg:py-16 pb-16 sm:pb-24 lg:pb-32">

    <div class="text-center mb-8 sm:mb-12">
        <div class="w-16 h-16 sm:w-20 sm:h-20 mx-auto rounded-full bg-exclusive-green/20 flex items-center justify-center mb-4 sm:mb-6">
            <svg class="w-8 h-8 sm:w-10 sm:h-10 text-exclusive-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="3" stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/>
            </svg>
        </div>
        <h1 class="text-xl sm:text-2xl lg:text-3xl font-semibold mb-2">Thank you for your order!</h1>
        <p class="text-text-2 text-sm sm:text-base">Your order has been placed successfully. We'll contact you soon to confirm delivery.</p>
        <p class="mt-4 text-sm">Order #: <span class="font-mono font-semibold break-all">{{ $order->order_number }}</span></p>
    </div>

    <div class="border border-stroke rounded p-5 sm:p-8 bg-white shadow-[0_1px_13px_0_rgba(0,0,0,0.05)]">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 pb-5 sm:pb-6 border-b border-stroke">
            <div>
                <h3 class="text-base font-medium mb-3">Shipping To</h3>
                <p class="text-sm leading-6 text-text-2">
                    {{ $order->first_name }} {{ $order->last_name }}<br>
                    {{ $order->street_address }}{{ $order->apartment ? ', '.$order->apartment : '' }}<br>
                    {{ $order->town_city }}{{ $order->postal_code ? ', '.$order->postal_code : '' }}<br>
                    {{ $order->phone }} · {{ $order->email }}
                </p>
            </div>
            <div>
                <h3 class="text-base font-medium mb-3">Order Details</h3>
                <div class="text-sm space-y-1 text-text-2">
                    <div class="flex justify-between"><span>Status:</span> <span class="text-yellow-600 font-medium capitalize">{{ $order->status }}</span></div>
                    <div class="flex justify-between"><span>Payment:</span> <span class="capitalize">{{ str_replace('_', ' ', $order->payment_method) }}</span></div>
                    <div class="flex justify-between"><span>Placed on:</span> <span>{{ $order->created_at->format('M d, Y') }}</span></div>
                </div>
            </div>
        </div>

        <div class="py-6 border-b border-stroke">
            <h3 class="text-base font-medium mb-4">Items</h3>
            <div class="space-y-3">
                @foreach($order->items as $item)
                    <div class="flex justify-between text-sm">
                        <span>{{ $item->name }} <span class="text-text-2">× {{ $item->quantity }}</span></span>
                        <span>Rs {{ number_format($item->subtotal, 0) }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="pt-6 space-y-2">
            <div class="flex justify-between text-sm"><span>Subtotal</span><span>Rs {{ number_format($order->subtotal, 0) }}</span></div>
            <div class="flex justify-between text-sm"><span>Shipping</span><span>{{ (float) $order->shipping > 0 ? 'Rs '.number_format($order->shipping, 0) : 'Free' }}</span></div>
            <div class="flex justify-between text-base font-semibold pt-2 border-t border-stroke"><span>Total</span><span>Rs {{ number_format($order->total, 0) }}</span></div>
        </div>
    </div>

    <div class="flex items-center justify-center flex-wrap gap-3 sm:gap-4 mt-8 sm:mt-10">
        <a href="{{ route('shop') }}" class="btn-outline !py-3 sm:!py-4 !px-6 sm:!px-12 text-sm sm:text-base">Continue Shopping</a>
        @auth
            <a href="{{ route('account.dashboard', ['tab' => 'orders']) }}" class="btn-primary !py-3 sm:!py-4 !px-6 sm:!px-12 text-sm sm:text-base">View My Orders</a>
        @endauth
    </div>
</section>

@endsection