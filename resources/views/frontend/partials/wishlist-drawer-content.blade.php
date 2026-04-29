@if($items->isEmpty())
    <div class="flex flex-col items-center justify-center py-20 text-center px-6">
        <svg class="w-16 h-16 text-text-2 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M12.62 20.81c-.34.12-.9.12-1.24 0C8.48 19.82 2 15.69 2 8.69 2 5.6 4.49 3.1 7.56 3.1c1.82 0 3.43.88 4.44 2.24a5.53 5.53 0 0 1 4.44-2.24C19.51 3.1 22 5.6 22 8.69c0 7-6.48 11.13-9.38 12.12Z"/>
        </svg>
        <p class="text-base font-medium">Your wishlist is empty</p>
        <p class="text-sm text-text-2 mt-1">Save your favourite items here.</p>
        <a href="{{ route('shop') }}" class="mt-6 btn-primary" style="padding:12px 28px;">Browse Shop</a>
    </div>
@else
    <ul class="divide-y divide-stroke">
        @foreach($items as $product)
            @php
                $img = !empty($product->images) ? asset('storage/'.$product->images[0]) : '';
                $disabled = $product->status !== 'active' || $product->available_quantity <= 0;
            @endphp
            <li class="flex gap-4 p-4" data-product-id="{{ $product->id }}">
                <div class="w-20 h-20 bg-secondary rounded flex items-center justify-center flex-shrink-0 overflow-hidden">
                    @if($img)
                        <img src="{{ $img }}" alt="{{ $product->name }}" class="max-w-full max-h-full object-contain">
                    @else
                        <div class="w-10 h-10 bg-gray-300 rounded"></div>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <a href="{{ route('product.show', $product->product_code) }}"
                       class="block text-sm font-medium truncate link-hover">{{ $product->name }}</a>
                    <p class="text-sm text-exclusive-red font-medium mt-1">Rs {{ number_format($product->base_price, 0) }}</p>
                    <div class="flex items-center gap-2 mt-2">
                        <button type="button"
                                class="wishlist-add-to-cart-btn text-xs px-3 py-1.5 bg-black text-white rounded hover:bg-exclusive-red transition disabled:opacity-50 disabled:cursor-not-allowed"
                                data-product-id="{{ $product->id }}" {{ $disabled ? 'disabled' : '' }}>
                            {{ $disabled ? 'Unavailable' : 'Move to Cart' }}
                        </button>
                    </div>
                </div>
                <button type="button" class="wishlist-remove-btn self-start text-text-2 hover:text-exclusive-red"
                        data-product-id="{{ $product->id }}" aria-label="Remove">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" d="M6 6l12 12M6 18 18 6"/></svg>
                </button>
            </li>
        @endforeach
    </ul>
@endif