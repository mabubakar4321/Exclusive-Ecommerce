@if($items->isEmpty())
    <div class="flex flex-col items-center justify-center py-20 text-center px-6">
        <svg class="w-16 h-16 text-text-2 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13 5.4 5M7 13l-2 2m2 4a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm10 0a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z"/>
        </svg>
        <p class="text-base font-medium">Your cart is empty</p>
        <p class="text-sm text-text-2 mt-1">Add some products to get started.</p>
        <a href="{{ route('shop') }}" class="mt-6 btn-primary" style="padding:12px 28px;">Browse Shop</a>
    </div>
@else
    <ul class="divide-y divide-stroke">
        @foreach($items as $row)
            @php
                $product = $row['product'];
                $img     = !empty($product->images) ? asset('storage/'.$product->images[0]) : '';
            @endphp
            <li class="flex gap-4 p-4" data-line-key="{{ $row['line_key'] }}">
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
                    @if(!empty($row['options']))
                        <p class="text-xs text-text-2 mt-1 truncate">
                            @foreach($row['options'] as $k => $v)
                                <span>{{ ucfirst($k) }}: {{ $v }}</span>@if(!$loop->last), @endif
                            @endforeach
                        </p>
                    @endif
                    <div class="flex items-center justify-between mt-2 gap-2">
                        <div class="flex items-stretch border border-stroke rounded h-8 overflow-hidden">
                            <button type="button" class="cart-qty-btn w-7 hover:bg-secondary" data-delta="-1" aria-label="Decrease">−</button>
                            <span class="w-8 flex items-center justify-center text-sm">{{ $row['qty'] }}</span>
                            <button type="button" class="cart-qty-btn w-7 hover:bg-secondary" data-delta="1" aria-label="Increase">+</button>
                        </div>
                        <span class="text-sm font-medium text-exclusive-red">Rs {{ number_format($row['subtotal'], 0) }}</span>
                    </div>
                </div>
                <button type="button" class="cart-remove-btn self-start text-text-2 hover:text-exclusive-red" aria-label="Remove">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" d="M6 6l12 12M6 18 18 6"/></svg>
                </button>
            </li>
        @endforeach
    </ul>
@endif