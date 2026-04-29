{{-- Product Card Component
    Usage: @include('components.product-card', ['product' => [...]])
    Props: product array with keys: name, price, original_price, image, discount, rating, reviews, colors, is_new, on_sale
--}}
@php
    $product = $product ?? [];
    $productId = $product['id'] ?? null;
    $name = $product['name'] ?? 'Product Name';
    $price = $product['price'] ?? 0;
    $originalPrice = $product['original_price'] ?? null;
    $image = $product['image'] ?? '';
    $discount = $product['discount'] ?? null;
    $rating = $product['rating'] ?? 5;
    $reviews = $product['reviews'] ?? 0;
    $colors = $product['colors'] ?? [];
    $isNew = $product['is_new'] ?? false;
    $slug = $product['slug'] ?? 'product';
    $inWishlist = $productId && in_array((int) $productId, $globalWishlistIds ?? [], true);
@endphp

<div class="product-card group">
    <div class="relative bg-secondary rounded overflow-hidden aspect-square flex items-center justify-center">
        {{-- discount / new badge --}}
        @if($discount)
            <span class="absolute top-3 left-3 bg-exclusive-red text-white text-xs font-normal px-3 py-1 rounded z-10">
                -{{ $discount }}%
            </span>
        @endif
        @if($isNew)
            <span class="absolute top-3 left-3 bg-exclusive-green text-white text-xs font-normal px-3 py-1 rounded z-10">
                NEW
            </span>
        @endif

        {{-- right side icons --}}
        <div class="absolute top-3 right-3 flex flex-col gap-2 z-10">
            @if($productId)
            <button type="button" data-toggle-wishlist data-product-id="{{ $productId }}"
                    class="pc-wishlist-btn w-8 h-8 bg-white rounded-full flex items-center justify-center hover:bg-exclusive-red hover:text-white transition {{ $inWishlist ? 'is-wishlisted bg-exclusive-red text-white' : '' }}"
                    aria-label="Add to wishlist">
                <svg class="w-4 h-4" fill="{{ $inWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                          d="M12.62 20.81c-.34.12-.9.12-1.24 0C8.48 19.82 2 15.69 2 8.69 2 5.6 4.49 3.1 7.56 3.1c1.82 0 3.43.88 4.44 2.24a5.53 5.53 0 0 1 4.44-2.24C19.51 3.1 22 5.6 22 8.69c0 7-6.48 11.13-9.38 12.12Z"/>
                </svg>
            </button>
            @endif
            <a href="{{ route('product.show', $slug) }}" class="w-8 h-8 bg-white rounded-full flex items-center justify-center hover:bg-exclusive-red hover:text-white transition" aria-label="Quick view">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.5" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                    <circle cx="12" cy="12" r="3" stroke-width="1.5"/>
                </svg>
            </a>
        </div>

        {{-- product image --}}
        <div class="p-6 w-full h-full flex items-center justify-center">
            @if($image)
                <img src="{{ $image }}" alt="{{ $name }}" class="max-h-full max-w-full object-contain">
            @else
                <div class="w-32 h-32 bg-gray-300 rounded"></div>
            @endif
        </div>

        {{-- hover add to cart --}}
        @if($productId)
        <button type="button" data-add-to-cart data-product-id="{{ $productId }}"
                class="product-hover-cart absolute bottom-0 left-0 right-0 bg-black text-white py-3 flex items-center justify-center gap-3 text-base font-medium hover:bg-exclusive-red transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13 5.4 5M7 13l-2 2m2 4a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm10 0a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z"/>
            </svg>
            Add To Cart
        </button>
        @endif
    </div>

    {{-- info --}}
    <div class="pt-4">
        <h3 class="text-base font-medium mb-2">{{ $name }}</h3>
        <div class="flex items-center gap-3 mb-2">
            <span class="text-exclusive-red font-medium">Rs {{ $price }}</span>
            @if($originalPrice)
                <span class="text-gray-400 line-through">Rs {{ $originalPrice }}</span>
            @endif
        </div>
        {{-- rating --}}
        <div class="flex items-center gap-2">
            <div class="flex">
                @for($i = 1; $i <= 5; $i++)
                    <svg class="w-5 h-5 {{ $i <= $rating ? 'star-filled' : 'star-empty' }}" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 17.27 18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21 12 17.27Z"/>
                    </svg>
                @endfor
            </div>
            <span class="text-sm text-text-2 font-semibold">({{ $reviews }})</span>
        </div>
        {{-- color swatches --}}
        @if(!empty($colors))
            <div class="flex items-center gap-2 mt-2">
                @foreach($colors as $color)
                    <span class="w-5 h-5 rounded-full border border-gray-300" style="background-color: {{ $color }};"></span>
                @endforeach
            </div>
        @endif
    </div>
</div>
