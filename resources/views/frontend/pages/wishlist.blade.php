@extends('frontend.layouts.app')

@section('content')

@include('frontend.components.breadcrumb', [
    'items' => [['label' => 'Home', 'url' => route('home')], ['label' => 'Wishlist']]
])

<section class="max-w-[1200px] mx-auto px-4 py-10 sm:py-14 lg:py-20">
    <div class="flex items-center justify-between flex-wrap gap-3 sm:gap-4 mb-8 sm:mb-12 lg:mb-16">
        <h2 class="text-lg sm:text-xl font-normal">Wishlist ({{ $wishlistItems->count() }})</h2>
        @if($wishlistItems->isNotEmpty())
            <button type="button" id="wishlistPageMoveAll"
                    class="border border-gray-400 rounded px-6 sm:px-12 py-3 sm:py-4 font-medium hover:bg-black hover:text-white hover:border-black transition text-sm sm:text-base">
                Move All To Bag
            </button>
        @endif
    </div>

    @if($wishlistItems->isEmpty())
        <div class="text-center py-16">
            <svg class="w-20 h-20 mx-auto text-text-2 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                      d="M12.62 20.81c-.34.12-.9.12-1.24 0C8.48 19.82 2 15.69 2 8.69 2 5.6 4.49 3.1 7.56 3.1c1.82 0 3.43.88 4.44 2.24a5.53 5.53 0 0 1 4.44-2.24C19.51 3.1 22 5.6 22 8.69c0 7-6.48 11.13-9.38 12.12Z"/>
            </svg>
            <p class="text-lg mb-2">Your wishlist is empty</p>
            <p class="text-sm text-text-2 mb-8">Save your favourite items here for later.</p>
            <a href="{{ route('shop') }}" class="btn-primary">Browse Shop</a>
        </div>
    @else
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8 mb-10 sm:mb-16 lg:mb-20">
            @foreach($wishlistItems as $product)
                @php
                    $img = !empty($product->images) ? asset('storage/'.$product->images[0]) : '';
                    $disabled = $product->status !== 'active' || $product->available_quantity <= 0;
                    $discount = null;
                    if ($product->cost_price && (float) $product->cost_price > (float) $product->base_price) {
                        $discount = (int) round((((float) $product->cost_price - (float) $product->base_price) / (float) $product->cost_price) * 100);
                    }
                @endphp
                <div class="product-card" data-product-id="{{ $product->id }}">
                    <div class="relative bg-secondary rounded overflow-hidden aspect-square flex items-center justify-center">
                        @if($discount)
                            <span class="absolute top-3 left-3 bg-exclusive-red text-white text-xs px-3 py-1 rounded z-10">-{{ $discount }}%</span>
                        @endif
                        <button type="button" class="wishlist-page-remove absolute top-3 right-3 w-8 h-8 bg-white rounded-full flex items-center justify-center hover:bg-red-50 transition z-10" aria-label="Remove">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14Z"/>
                            </svg>
                        </button>
                        <div class="p-6 w-full h-full flex items-center justify-center">
                            @if($img)
                                <img src="{{ $img }}" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain">
                            @else
                                <div class="w-32 h-32 bg-gray-300 rounded"></div>
                            @endif
                        </div>
                        <button type="button" data-add-to-cart data-product-id="{{ $product->id }}" {{ $disabled ? 'disabled' : '' }}
                                class="absolute bottom-0 left-0 right-0 bg-black text-white py-2 sm:py-3 flex items-center justify-center gap-2 sm:gap-3 text-xs sm:text-base font-medium hover:bg-exclusive-red transition disabled:opacity-60 disabled:cursor-not-allowed">
                            <svg class="w-4 h-4 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13 5.4 5M7 13l-2 2m2 4a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm10 0a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z"/></svg>
                            {{ $disabled ? 'Unavailable' : 'Add To Cart' }}
                        </button>
                    </div>
                    <div class="pt-3 sm:pt-4">
                        <a href="{{ route('product.show', $product->product_code) }}" class="block text-sm sm:text-base font-medium mb-1 sm:mb-2 link-hover line-clamp-2">{{ $product->name }}</a>
                        <div class="flex items-center gap-2 sm:gap-3 flex-wrap">
                            <span class="text-exclusive-red font-medium text-sm sm:text-base">Rs {{ number_format($product->base_price, 0) }}</span>
                            @if($product->cost_price && (float) $product->cost_price > (float) $product->base_price)
                                <span class="text-gray-400 line-through text-xs sm:text-base">Rs {{ number_format($product->cost_price, 0) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

@push('scripts')
<script>
(function(){
    document.querySelectorAll('.wishlist-page-remove').forEach(btn => {
        btn.addEventListener('click', async () => {
            const card = btn.closest('[data-product-id]');
            const pid = parseInt(card?.dataset.productId, 10);
            if (!pid) return;
            try {
                const data = await window.ExclusiveShop.api(
                    window.ExclusiveShop.routes.wishlistRemove, 'DELETE',
                    { product_id: pid }
                );
                window.ExclusiveShop.setCounts({ wishlist_count: data.count });
                window.ExclusiveShop.toast(data.message, true);
                window.location.reload();
            } catch (err) { window.ExclusiveShop.toast(err.message, false); }
        });
    });

    document.getElementById('wishlistPageMoveAll')?.addEventListener('click', async () => {
        try {
            const data = await window.ExclusiveShop.api(
                window.ExclusiveShop.routes.wishlistMoveAll, 'POST'
            );
            window.ExclusiveShop.setCounts({
                cart_count: data.cart_count,
                wishlist_count: data.wishlist_count,
            });
            window.ExclusiveShop.toast(data.message, data.ok);
            window.location.reload();
        } catch (err) { window.ExclusiveShop.toast(err.message, false); }
    });
})();
</script>
@endpush

@endsection