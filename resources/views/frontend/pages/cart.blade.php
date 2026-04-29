@extends('frontend.layouts.app')

@section('content')

@include('frontend.components.breadcrumb', [
    'items' => [['label' => 'Home', 'url' => route('home')], ['label' => 'Cart']]
])

<section class="max-w-[1200px] mx-auto px-4 pb-16 sm:pb-24 lg:pb-32">
    @if($items->isEmpty())
        <div class="text-center py-16 sm:py-24">
            <svg class="w-20 h-20 mx-auto text-text-2 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13 5.4 5M7 13l-2 2m2 4a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm10 0a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z"/>
            </svg>
            <h2 class="text-xl font-medium mb-2">Your cart is empty</h2>
            <p class="text-text-2 mb-8">Add some products to get started.</p>
            <a href="{{ route('shop') }}" class="btn-primary">Continue Shopping</a>
        </div>
    @else
        {{-- Table header (desktop) --}}
        <div class="hidden md:grid grid-cols-4 gap-4 px-6 lg:px-10 py-5 bg-white shadow-[0_1px_13px_0_rgba(0,0,0,0.05)] rounded mb-6 lg:mb-10">
            <p class="font-normal">Product</p>
            <p class="font-normal text-center">Price</p>
            <p class="font-normal text-center">Quantity</p>
            <p class="font-normal text-right">Subtotal</p>
        </div>

        @foreach($items as $row)
            @php
                $product = $row['product'];
                $img = !empty($product->images) ? asset('storage/'.$product->images[0]) : '';
                $max = max(1, (int) $product->available_quantity);
            @endphp
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 items-center px-4 sm:px-6 lg:px-10 py-4 sm:py-6 bg-white shadow-[0_1px_13px_0_rgba(0,0,0,0.05)] rounded mb-4 sm:mb-6 lg:mb-10"
                 data-line-key="{{ $row['line_key'] }}">
                <div class="flex items-center gap-3 sm:gap-5 col-span-2 md:col-span-1 relative min-w-0">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 flex items-center justify-center relative flex-shrink-0">
                        @if($img)
                            <img src="{{ $img }}" alt="{{ $product->name }}" class="w-full h-full object-contain">
                        @else
                            <div class="w-full h-full bg-gray-200 rounded"></div>
                        @endif
                        <button type="button" class="cart-page-remove absolute -top-2 -left-2 w-5 h-5 bg-exclusive-red rounded-full text-white flex items-center justify-center" aria-label="Remove">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" d="M6 6l12 12M6 18 18 6"/></svg>
                        </button>
                    </div>
                    <a href="{{ route('product.show', $product->product_code) }}" class="text-sm sm:text-base link-hover line-clamp-2 min-w-0">{{ $product->name }}</a>
                </div>
                <p class="text-sm sm:text-base text-left md:text-center">
                    <span class="md:hidden text-text-2 text-xs mr-1">Price:</span>
                    Rs {{ number_format($product->base_price, 0) }}
                </p>
                <div class="flex justify-start md:justify-center">
                    <input type="number" value="{{ $row['qty'] }}" min="1" max="{{ $max }}"
                           class="cart-page-qty no-spin w-16 sm:w-20 border border-stroke rounded px-2 sm:px-3 py-2 text-sm sm:text-base text-center focus:outline-none">
                </div>
                <p class="text-sm sm:text-base text-right font-medium">
                    <span class="md:hidden text-text-2 text-xs font-normal mr-1">Subtotal:</span>
                    Rs {{ number_format($row['subtotal'], 0) }}
                </p>
            </div>
        @endforeach

        <div class="flex items-center justify-between flex-wrap gap-4 mb-10 sm:mb-16 lg:mb-20">
            <a href="{{ route('shop') }}" class="border border-black rounded px-6 sm:px-12 py-3 sm:py-4 font-medium hover:bg-black hover:text-white transition text-sm sm:text-base">Return To Shop</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-10 items-start">
            <div class="flex gap-3 sm:gap-4 flex-wrap">
                <input type="text" placeholder="Coupon Code" class="flex-1 border border-black rounded px-4 sm:px-6 py-3 sm:py-4 text-sm sm:text-base min-w-[180px] focus:outline-none">
                <button class="bg-exclusive-red text-white px-6 sm:px-10 py-3 sm:py-4 rounded font-medium hover:bg-exclusive-red-hover text-sm sm:text-base">Apply Coupon</button>
            </div>

            <div class="border border-black rounded p-5 sm:p-8">
                <h2 class="text-lg sm:text-xl font-medium mb-4 sm:mb-6">Cart Total</h2>
                <div class="flex justify-between py-3 sm:py-4 border-b border-stroke text-sm sm:text-base">
                    <span>Subtotal:</span>
                    <span>Rs {{ number_format($subtotal, 0) }}</span>
                </div>
                <div class="flex justify-between py-3 sm:py-4 border-b border-stroke text-sm sm:text-base">
                    <span>Shipping:</span>
                    <span>Free</span>
                </div>
                <div class="flex justify-between py-3 sm:py-4 text-sm sm:text-base font-medium">
                    <span>Total:</span>
                    <span>Rs {{ number_format($subtotal, 0) }}</span>
                </div>
                <div class="text-center mt-4 sm:mt-6">
                    <a href="{{ route('checkout') }}" class="btn-primary !py-3 sm:!py-4 !px-8 sm:!px-12 text-sm sm:text-base">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    @endif
</section>

@push('scripts')
<script>
(function(){
    const rows = document.querySelectorAll('[data-line-key]');
    rows.forEach(row => {
        const lineKey = row.dataset.lineKey;
        const qtyInput = row.querySelector('.cart-page-qty');
        const removeBtn = row.querySelector('.cart-page-remove');
        let timer = null;

        qtyInput?.addEventListener('change', () => {
            const max = parseInt(qtyInput.max, 10);
            let v = parseInt(qtyInput.value, 10);
            if (isNaN(v) || v < 1) v = 1;
            if (v > max) v = max;
            qtyInput.value = v;
            clearTimeout(timer);
            timer = setTimeout(async () => {
                try {
                    const data = await window.ExclusiveShop.api(
                        window.ExclusiveShop.routes.cartUpdate, 'PATCH',
                        { line_key: lineKey, quantity: v }
                    );
                    window.ExclusiveShop.setCounts({ cart_count: data.count });
                    window.location.reload();
                } catch (err) { window.ExclusiveShop.toast(err.message, false); }
            }, 250);
        });

        removeBtn?.addEventListener('click', async () => {
            if (!confirm('Remove this item from cart?')) return;
            try {
                const data = await window.ExclusiveShop.api(
                    window.ExclusiveShop.routes.cartRemove, 'DELETE',
                    { line_key: lineKey }
                );
                window.ExclusiveShop.setCounts({ cart_count: data.count });
                window.location.reload();
            } catch (err) { window.ExclusiveShop.toast(err.message, false); }
        });
    });
})();
</script>
@endpush

@endsection