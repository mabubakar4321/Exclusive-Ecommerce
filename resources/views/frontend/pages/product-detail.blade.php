@extends('frontend.layouts.app', ['isAuth' => true])

@section('content')

@php
    $images = !empty($product->images)
        ? array_map(fn($p) => asset('storage/'.$p), $product->images)
        : ['https://images.unsplash.com/photo-1606318313846-f93d5b1eaaa4?w=600&auto=format'];

    $variants       = $product->variants ?? [];
    $colorVariant   = null;
    $sizeVariant    = null;
    $otherVariants  = [];
    foreach ($variants as $v) {
        $t = strtolower(trim($v['type'] ?? ''));
        if (in_array($t, ['color', 'colour', 'colors', 'colours'], true)) {
            $colorVariant = $v;
        } elseif ($t === 'size' || $t === 'sizes') {
            $sizeVariant = $v;
        } elseif (!empty($v['type']) && !empty($v['values'])) {
            $otherVariants[] = $v;
        }
    }

    $colorMap = [
        'red'=>'#DB4444','blue'=>'#0088CC','green'=>'#00C853','black'=>'#000000','white'=>'#FFFFFF',
        'gray'=>'#808080','grey'=>'#808080','silver'=>'#C0C0C0','gold'=>'#D4AF37','yellow'=>'#FFD600',
        'orange'=>'#FF9100','pink'=>'#FF4081','purple'=>'#9C27B0','violet'=>'#7C4DFF','brown'=>'#795548',
        'navy'=>'#001F54','beige'=>'#E8DCC4','maroon'=>'#800000','cyan'=>'#00BCD4','teal'=>'#009688',
        'lime'=>'#B8E986','olive'=>'#808000','sky'=>'#87CEEB','mint'=>'#98FF98','indigo'=>'#3F51B5',
    ];

    $inStock      = $product->available_quantity > 0;
    $lowStock     = $inStock && $product->min_stock_alert > 0 && $product->available_quantity <= $product->min_stock_alert;
    $categoryName = optional($product->category)->name ?? 'Shop';
    $inWishlist   = in_array((int) $product->id, $globalWishlistIds ?? [], true);
    $statusStyles = [
        'active'   => 'bg-green-100 text-exclusive-green',
        'pending'  => 'bg-yellow-100 text-yellow-700',
        'draft'    => 'bg-gray-100 text-gray-600',
        'archived' => 'bg-red-100 text-exclusive-red',
    ];
@endphp

@include('frontend.components.breadcrumb', [
    'items' => [
        ['label' => 'Home', 'url' => route('home')],
        ['label' => $categoryName, 'url' => route('shop', $product->category ? ['category' => $product->category->slug] : [])],
        ['label' => $product->name],
    ]
])

<section class="max-w-[1200px] mx-auto px-4 pb-10 sm:pb-16 lg:pb-20">
    <div class="flex flex-col lg:flex-row gap-6 sm:gap-10 lg:gap-16">

        {{-- ============ Gallery ============ --}}
        <div class="lg:w-1/2 flex flex-col-reverse sm:flex-row gap-3 sm:gap-4 min-w-0">
            <div class="flex sm:flex-col gap-2 sm:gap-4 sm:w-[100px] sm:flex-shrink-0 overflow-x-auto sm:overflow-visible scroll-hide">
                @foreach($images as $i => $img)
                    <button type="button" data-thumb="{{ $i }}"
                            class="pd-thumb w-[72px] h-[72px] sm:w-[100px] sm:h-[100px] flex-shrink-0 bg-secondary rounded flex items-center justify-center overflow-hidden {{ $i === 0 ? 'ring-2 ring-exclusive-red' : '' }}">
                        <img src="{{ $img }}" alt="thumb {{ $i }}" class="max-w-full max-h-full object-contain">
                    </button>
                @endforeach
            </div>
            <div class="flex-1 min-w-0 bg-secondary rounded aspect-square flex items-center justify-center p-6 sm:p-10 overflow-hidden">
                <img id="pdMainImage" src="{{ $images[0] }}" alt="{{ $product->name }}" class="max-w-full max-h-full object-contain">
            </div>
        </div>

        {{-- ============ Info ============ --}}
        <form id="pdForm" onsubmit="return false;" class="lg:w-1/2 min-w-0">
            @csrf

            <h1 class="text-xl sm:text-2xl font-semibold mb-3">{{ $product->name }}</h1>

            {{-- meta row: category, status, sku --}}
            <div class="flex flex-wrap items-center gap-2 mb-4 text-xs">
                @if($product->category)
                    <a href="{{ route('shop', ['category' => $product->category->slug]) }}"
                       class="px-2.5 py-1 bg-secondary rounded hover:bg-exclusive-red hover:text-white transition">
                        {{ $product->category->name }}
                    </a>
                @endif
                <span class="px-2.5 py-1 rounded font-semibold {{ $statusStyles[$product->status] ?? 'bg-secondary text-text-2' }}">
                    {{ ucfirst($product->status) }}
                </span>
                <span class="text-text-2">SKU: <span class="font-mono text-black">{{ $product->sku }}</span></span>
                <span class="text-text-2">| Code: <span class="font-mono text-black">{{ $product->product_code }}</span></span>
                @if($product->brand)
                    <span class="text-text-2">| Brand: <span class="text-black">{{ $product->brand }}</span></span>
                @endif
            </div>

            <div class="flex items-center gap-4 mb-4">
                <div class="flex items-center gap-1">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 star-filled" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 17.27 18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21 12 17.27Z"/>
                        </svg>
                    @endfor
                </div>
                <span class="text-sm text-text-2">(0 Reviews)</span>
                <span class="text-sm text-text-2">|</span>
                @if(!$inStock)
                    <span class="text-sm text-exclusive-red font-medium">Out of Stock</span>
                @elseif($lowStock)
                    <span class="text-sm text-yellow-600 font-medium">Low Stock ({{ $product->available_quantity }} left)</span>
                @else
                    <span class="text-sm text-exclusive-green font-medium">In Stock ({{ $product->available_quantity }} available)</span>
                @endif
            </div>

            {{-- Prices --}}
            <div class="flex items-end gap-4 mb-6 flex-wrap">
                <p class="text-xl sm:text-2xl font-semibold">Rs {{ number_format($product->base_price, 2) }}</p>
                @if($product->cost_price)
                    <p class="text-sm text-text-2 pb-1">Cost: <span class="line-through">Rs {{ number_format($product->cost_price, 2) }}</span></p>
                @endif
            </div>

            @if($product->description)
                <p class="text-sm leading-6 pb-6 border-b border-stroke whitespace-pre-line">{{ $product->description }}</p>
            @else
                <div class="border-b border-stroke pb-6"></div>
            @endif

            {{-- Tags --}}
            @if(!empty($product->tags))
                <div class="flex items-start flex-wrap gap-2 pt-6">
                    <span class="text-base mt-1">Tags:</span>
                    @foreach($product->tags as $tag)
                        <span class="inline-flex px-3 py-1 text-xs bg-secondary rounded-full">{{ $tag }}</span>
                    @endforeach
                </div>
            @endif

            {{-- Colors --}}
            @if($colorVariant && !empty($colorVariant['values']))
                <div class="flex items-center flex-wrap gap-4 pt-6">
                    <span class="text-base">Colours:</span>
                    <div class="flex items-center gap-3 flex-wrap">
                        @foreach($colorVariant['values'] as $i => $color)
                            @php
                                $key = strtolower(trim($color));
                                $css = $colorMap[$key] ?? null;
                            @endphp
                            @if($css)
                                <label class="cursor-pointer">
                                    <input type="radio" name="color" value="{{ $color }}" {{ $i === 0 ? 'checked' : '' }} class="peer sr-only">
                                    <span class="block w-5 h-5 rounded-full peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-black"
                                          style="background-color: {{ $css }}; {{ $css === '#FFFFFF' ? 'border:1px solid #999;' : '' }}"
                                          title="{{ $color }}"></span>
                                </label>
                            @else
                                <label class="cursor-pointer">
                                    <input type="radio" name="color" value="{{ $color }}" {{ $i === 0 ? 'checked' : '' }} class="peer sr-only">
                                    <span class="inline-flex px-3 py-1 text-xs border border-gray-400 rounded peer-checked:bg-exclusive-red peer-checked:text-white peer-checked:border-exclusive-red transition">
                                        {{ $color }}
                                    </span>
                                </label>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Sizes --}}
            @if($sizeVariant && !empty($sizeVariant['values']))
                <div class="flex items-center flex-wrap gap-4 pt-6">
                    <span class="text-base">Size:</span>
                    <div class="flex items-center gap-3 flex-wrap">
                        @foreach($sizeVariant['values'] as $i => $size)
                            <label class="cursor-pointer">
                                <input type="radio" name="size" value="{{ $size }}" {{ $i === 0 ? 'checked' : '' }} class="peer sr-only">
                                <span class="inline-flex min-w-[2rem] h-8 px-2 border border-gray-400 rounded text-sm font-medium items-center justify-center bg-white peer-checked:bg-exclusive-red peer-checked:text-white peer-checked:border-exclusive-red hover:bg-exclusive-red hover:text-white hover:border-exclusive-red transition">
                                    {{ $size }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Other variants --}}
            @foreach($otherVariants as $v)
                <div class="flex items-center flex-wrap gap-4 pt-6">
                    <span class="text-base">{{ $v['type'] }}:</span>
                    <div class="flex items-center gap-3 flex-wrap">
                        @foreach($v['values'] as $i => $val)
                            <label class="cursor-pointer">
                                <input type="radio" name="variant_{{ \Illuminate\Support\Str::slug($v['type'], '_') }}" value="{{ $val }}" {{ $i === 0 ? 'checked' : '' }} class="peer sr-only">
                                <span class="inline-flex px-3 py-1.5 text-sm border border-gray-400 rounded peer-checked:bg-exclusive-red peer-checked:text-white peer-checked:border-exclusive-red hover:border-exclusive-red transition">
                                    {{ $val }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            {{-- Quantity + buy + wishlist --}}
            <div class="flex items-center flex-wrap gap-3 sm:gap-4 pt-8 sm:pt-10">
                <div class="flex items-stretch border border-gray-400 rounded h-11 overflow-hidden">
                    <button type="button" id="qtyMinus" class="w-10 hover:bg-exclusive-red hover:text-white transition flex items-center justify-center" aria-label="Decrease">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M5 12h14"/></svg>
                    </button>
                    <input type="number" id="qtyInput" name="quantity" value="1" min="1"
                           max="{{ max(1, (int) $product->available_quantity) }}"
                           class="no-spin w-12 sm:w-16 text-center focus:outline-none border-x border-gray-400">
                    <button type="button" id="qtyPlus" class="w-10 bg-exclusive-red text-white hover:opacity-90 transition flex items-center justify-center" aria-label="Increase">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M12 5v14M5 12h14"/></svg>
                    </button>
                </div>
                <button type="button" id="pdBuyNow" {{ $inStock ? '' : 'disabled' }}
                        class="flex-1 sm:flex-none bg-exclusive-red text-white px-6 sm:px-12 py-2.5 rounded font-medium hover:bg-exclusive-red-hover transition h-11 disabled:opacity-50 disabled:cursor-not-allowed text-sm sm:text-base">
                    {{ $inStock ? 'Buy Now' : 'Out of Stock' }}
                </button>
                <button type="button" data-toggle-wishlist data-product-id="{{ $product->id }}"
                        class="pd-wishlist-btn w-11 h-11 border border-gray-400 rounded flex items-center justify-center hover:bg-exclusive-red hover:text-white hover:border-exclusive-red transition {{ $inWishlist ? 'is-wishlisted bg-exclusive-red text-white border-exclusive-red' : '' }}"
                        aria-label="Add to wishlist">
                    <svg class="w-5 h-5" fill="{{ $inWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M12.62 20.81c-.34.12-.9.12-1.24 0C8.48 19.82 2 15.69 2 8.69 2 5.6 4.49 3.1 7.56 3.1c1.82 0 3.43.88 4.44 2.24a5.53 5.53 0 0 1 4.44-2.24C19.51 3.1 22 5.6 22 8.69c0 7-6.48 11.13-9.38 12.12Z"/>
                    </svg>
                </button>
            </div>

            {{-- Delivery info --}}
            <div class="mt-8 sm:mt-10 border border-gray-400 rounded">
                <div class="flex items-center gap-4 p-4 sm:p-6 border-b border-gray-400">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M16 3H1v13h15V3Zm0 5h4l3 3v5h-7V8Z"/>
                        <circle cx="5.5" cy="18.5" r="2.5" stroke-width="1.5"/>
                        <circle cx="18.5" cy="18.5" r="2.5" stroke-width="1.5"/>
                    </svg>
                    <div>
                        <p class="font-medium">Free Delivery</p>
                        <a href="#" class="text-xs underline">Enter your postal code for Delivery Availability</a>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-4 sm:p-6">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 0 1 16-5.7M21 12a9 9 0 0 1-16 5.7M21 3v5h-5M3 21v-5h5"/>
                    </svg>
                    <div>
                        <p class="font-medium">Return Delivery</p>
                        <p class="text-xs">Free 30 Days Delivery Returns. <a href="#" class="underline">Details</a></p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

{{-- Related Item --}}
@if($related->isNotEmpty())
<section class="max-w-[1200px] mx-auto px-4 py-10 sm:py-14 lg:py-20">
    <div class="flex items-center gap-4 mb-8 sm:mb-12">
        <span class="inline-block w-4 sm:w-5 h-8 sm:h-10 bg-exclusive-red rounded"></span>
        <span class="text-exclusive-red font-semibold text-sm sm:text-base">Related Item</span>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
        @foreach($related as $p)
            @php
                $card = [
                    'id'             => $p->id,
                    'name'           => $p->name,
                    'price'          => number_format($p->base_price, 0),
                    'original_price' => ($p->cost_price && (float) $p->cost_price > (float) $p->base_price)
                        ? number_format($p->cost_price, 0) : null,
                    'image'          => !empty($p->images) ? asset('storage/'.$p->images[0]) : '',
                    'slug'           => $p->product_code,
                    'rating'         => 5,
                    'reviews'        => 0,
                    'is_new'         => in_array('new_arrival', (array) ($p->featured_tags ?? []), true),
                ];
            @endphp
            @include('frontend.components.product-card', ['product' => $card])
        @endforeach
    </div>
</section>
@endif

@push('scripts')
<script>
(function(){
    const mainImg = document.getElementById('pdMainImage');
    document.querySelectorAll('.pd-thumb').forEach(btn => {
        btn.addEventListener('click', () => {
            const img = btn.querySelector('img');
            if (img && mainImg) mainImg.src = img.src;
            document.querySelectorAll('.pd-thumb').forEach(b => b.classList.remove('ring-2','ring-exclusive-red'));
            btn.classList.add('ring-2','ring-exclusive-red');
        });
    });

    const input = document.getElementById('qtyInput');
    const minus = document.getElementById('qtyMinus');
    const plus  = document.getElementById('qtyPlus');
    const max   = parseInt(input?.max || '1', 10);
    if (minus) minus.addEventListener('click', () => {
        input.value = Math.max(1, (parseInt(input.value, 10) || 1) - 1);
    });
    if (plus) plus.addEventListener('click', () => {
        input.value = Math.min(max, (parseInt(input.value, 10) || 1) + 1);
    });
    if (input) input.addEventListener('input', () => {
        let v = parseInt(input.value, 10);
        if (isNaN(v) || v < 1) v = 1;
        if (v > max) v = max;
        input.value = v;
    });

    // Buy Now → build options from selected variants and add to cart
    const buyBtn = document.getElementById('pdBuyNow');
    if (buyBtn) buyBtn.addEventListener('click', async () => {
        if (!window.ExclusiveShop.requireAuth('buy this product')) return;
        const options = {};
        document.querySelectorAll('#pdForm input[type="radio"]:checked').forEach(r => {
            if (r.name && r.name !== 'quantity') options[r.name] = r.value;
        });
        const qty = parseInt(input?.value || '1', 10);
        buyBtn.disabled = true;
        try {
            const data = await window.ExclusiveShop.api(
                window.ExclusiveShop.routes.cartAdd,
                'POST',
                { product_id: {{ $product->id }}, quantity: qty, options }
            );
            window.ExclusiveShop.setCounts({ cart_count: data.count });
            window.ExclusiveShop.toast(data.message, data.ok);
            if (data.ok) {
                window.ExclusiveShop.openDrawer(window.ExclusiveShop.cartDrawer);
                window.ExclusiveShop.loadCartDrawer();
            }
        } catch (err) {
            window.ExclusiveShop.toast(err.message, false);
        } finally {
            buyBtn.disabled = false;
        }
    });
})();
</script>
@endpush

@endsection