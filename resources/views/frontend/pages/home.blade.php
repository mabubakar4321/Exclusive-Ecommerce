@extends('frontend.layouts.app')

@section('content')

{{-- Hero section: sidebar + banner --}}
<section class="max-w-[1200px] mx-auto px-4 pt-10">
    <div class="grid grid-cols-12 gap-4">
        {{-- Sidebar categories (Groceries only with image) --}}
        <aside class="hidden lg:block col-span-3 border-r border-stroke pr-4">
            @if($categories->isNotEmpty())
                @php 
                    $cat = $categories->first();
                    $desc = $cat->description ? (strlen($cat->description) > 60 ? substr($cat->description, 0, 60) . '...' : $cat->description) : '';
                @endphp
                <div class="pt-10">
                    <a href="{{ route('shop', ['category' => $cat->slug]) }}" class="group">
                        <div class="relative bg-secondary rounded-lg overflow-hidden mb-4 aspect-square">
                            @if($cat->image)
                                <img src="{{ asset('storage/'.$cat->image) }}" alt="{{ $cat->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-exclusive-red/20 to-exclusive-red/5 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-exclusive-red/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13 5.4 5M7 13l-2 2m2 4a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm10 0a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <p class="text-base font-semibold text-admin-text group-hover:text-exclusive-red transition link-hover">{{ $cat->name }}</p>
                        @if($desc)
                            <p class="text-sm text-text-2 mt-1">{{ $desc }}</p>
                        @endif
                    </a>
                </div>
            @else
                <div class="text-text-2 text-sm pt-10">No categories available.</div>
            @endif
        </aside>

        {{-- Hero banner: Buy 3+ products, get Rs 500 off promo poster --}}
        <div class="col-span-12 lg:col-span-9 pt-6 lg:pt-10">
            <div class="relative overflow-hidden rounded-xl text-white min-h-[260px] sm:min-h-[320px] md:min-h-[360px] flex items-center"
                 style="background: linear-gradient(135deg, #0f0f1e 0%, #1a0b2e 40%, #2d1052 70%, #db4444 130%);">
                {{-- Decorative glow blobs --}}
                <div class="absolute -top-20 -left-20 w-72 h-72 rounded-full opacity-30 blur-3xl"
                     style="background: radial-gradient(circle, #db4444 0%, transparent 70%);"></div>
                <div class="absolute -bottom-24 right-10 w-80 h-80 rounded-full opacity-25 blur-3xl"
                     style="background: radial-gradient(circle, #a855f7 0%, transparent 70%);"></div>

                {{-- Content --}}
                <div class="flex-1 z-10 px-6 sm:px-10 md:px-14 py-8 max-w-[65%] sm:max-w-[60%]">
                    <div class="inline-flex items-center gap-2 mb-4 sm:mb-5 px-3 py-1 rounded-full bg-white/10 backdrop-blur-sm border border-white/20">
                        <svg class="w-4 h-4 text-exclusive-red" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M21.41 11.58 12.41 2.58A2 2 0 0 0 11 2H4a2 2 0 0 0-2 2v7a2 2 0 0 0 .59 1.42l9 9a2 2 0 0 0 2.82 0l7-7a2 2 0 0 0 0-2.84ZM6.5 8a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z"/>
                        </svg>
                        <span class="text-[10px] sm:text-xs font-semibold tracking-widest uppercase">Limited Offer</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl md:text-6xl font-bold leading-[1.05] mb-3 sm:mb-4 tracking-tight">
                        Flat <span class="text-exclusive-red drop-shadow-[0_0_18px_rgba(219,68,68,0.55)]">Rs 500</span>
                        <br class="hidden sm:block">
                        <span class="text-white/90">Off</span>
                    </h1>

                    <p class="text-sm sm:text-base md:text-lg text-white/80 mb-5 sm:mb-7 max-w-md leading-relaxed">
                        Buy any <span class="font-semibold text-white">3 or more products</span> in a single order and instantly save Rs 500 at checkout.
                    </p>

                    <a href="{{ route('shop') }}"
                       class="inline-flex items-center gap-2 px-6 sm:px-8 py-3 sm:py-4 bg-white text-black rounded-full font-semibold text-sm sm:text-base hover:bg-exclusive-red hover:text-white transition shadow-lg">
                        Shop Now
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" d="M5 12h14m0 0-6-6m6 6-6 6"/></svg>
                    </a>
                </div>

                {{-- Right-side poster art: floating shopping bags + price tag --}}
                <div class="hidden sm:flex absolute right-0 top-0 bottom-0 w-2/5 items-center justify-center pr-6 md:pr-12">
                    <div class="relative w-full max-w-[280px] aspect-square">
                        {{-- Big circular price tag --}}
                        <div class="absolute inset-0 rounded-full flex items-center justify-center"
                             style="background: conic-gradient(from 45deg, #db4444, #a855f7, #db4444); box-shadow: 0 30px 60px -10px rgba(219,68,68,0.5);">
                            <div class="w-[88%] h-[88%] rounded-full bg-black/85 backdrop-blur flex flex-col items-center justify-center text-center border border-white/10">
                                <span class="text-[10px] md:text-xs uppercase tracking-[0.2em] text-white/60">Save</span>
                                <span class="text-3xl md:text-5xl font-extrabold leading-none mt-1">Rs 500</span>
                                <span class="mt-2 text-[10px] md:text-xs text-white/70 px-4">on orders of 3+ items</span>
                            </div>
                        </div>
                        {{-- Floating shopping bags --}}
                        <div class="absolute -top-4 -left-2 w-12 h-12 md:w-16 md:h-16 rounded-lg bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center rotate-[-12deg] shadow-xl">
                            <svg class="w-6 h-6 md:w-8 md:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M6 7h12l-1 13H7L6 7Zm3 0V5a3 3 0 0 1 6 0v2"/></svg>
                        </div>
                        <div class="absolute -bottom-2 -right-3 w-14 h-14 md:w-20 md:h-20 rounded-lg bg-exclusive-red/90 backdrop-blur-sm border border-white/30 flex items-center justify-center rotate-[10deg] shadow-xl">
                            <svg class="w-7 h-7 md:w-10 md:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M6 7h12l-1 13H7L6 7Zm3 0V5a3 3 0 0 1 6 0v2"/></svg>
                        </div>
                        <div class="absolute top-6 -right-1 w-10 h-10 md:w-14 md:h-14 rounded-lg bg-purple-500/40 backdrop-blur-sm border border-white/20 flex items-center justify-center rotate-[18deg] shadow-xl">
                            <svg class="w-5 h-5 md:w-7 md:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M6 7h12l-1 13H7L6 7Zm3 0V5a3 3 0 0 1 6 0v2"/></svg>
                        </div>
                    </div>
                </div>

                {{-- slider dots --}}
                <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex items-center gap-3 z-10">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="w-2.5 h-2.5 rounded-full {{ $i === 3 ? 'bg-exclusive-red border-2 border-white' : 'bg-white/40' }}"></span>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Flash Sales --}}
<section class="max-w-[1200px] mx-auto px-4 py-10 sm:py-14 lg:py-20 border-b border-stroke">
    @include('frontend.components.section-heading', ['label' => "Today's", 'title' => 'Flash Sales'])

    {{-- countdown + nav arrows --}}
    <div class="flex items-end justify-between flex-wrap gap-4 sm:gap-6 md:-mt-20 mt-4 mb-8 sm:mb-10">
        <div class="hidden md:block"></div>
        <div class="flex items-center">
            <div id="flashTimer" class="flex items-center gap-2 sm:gap-4"
                 data-duration="{{ (20*24 + 24) * 3600 + 45*60 + 32 }}">
                <div class="text-center">
                    <p class="text-[10px] sm:text-xs font-medium mb-1">Days</p>
                    <p class="text-lg sm:text-2xl font-bold" data-t="days">00</p>
                </div>
                <span class="text-exclusive-red text-lg sm:text-2xl font-bold mt-3 sm:mt-4">:</span>
                <div class="text-center">
                    <p class="text-[10px] sm:text-xs font-medium mb-1">Hours</p>
                    <p class="text-lg sm:text-2xl font-bold" data-t="hours">00</p>
                </div>
                <span class="text-exclusive-red text-lg sm:text-2xl font-bold mt-3 sm:mt-4">:</span>
                <div class="text-center">
                    <p class="text-[10px] sm:text-xs font-medium mb-1">Minutes</p>
                    <p class="text-lg sm:text-2xl font-bold" data-t="minutes">00</p>
                </div>
                <span class="text-exclusive-red text-lg sm:text-2xl font-bold mt-3 sm:mt-4">:</span>
                <div class="text-center">
                    <p class="text-[10px] sm:text-xs font-medium mb-1">Seconds</p>
                    <p class="text-lg sm:text-2xl font-bold" data-t="seconds">00</p>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" id="flashPrev"
                    class="w-10 h-10 sm:w-11 sm:h-11 bg-secondary rounded-full flex items-center justify-center hover:bg-exclusive-red hover:text-white transition disabled:opacity-40 disabled:cursor-not-allowed"
                    aria-label="Previous">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="m15 6-6 6 6 6"/></svg>
            </button>
            <button type="button" id="flashNext"
                    class="w-10 h-10 sm:w-11 sm:h-11 bg-secondary rounded-full flex items-center justify-center hover:bg-exclusive-red hover:text-white transition disabled:opacity-40 disabled:cursor-not-allowed"
                    aria-label="Next">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="m9 6 6 6-6 6"/></svg>
            </button>
        </div>
    </div>

    {{-- horizontal product carousel --}}
    @if($flashProducts->isEmpty())
        <div class="text-center py-10 text-text-2">No favourite products yet. Tag products as "Favourite" from the admin panel.</div>
    @else
        <div id="flashTrack"
             class="flex gap-8 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-2"
             style="scrollbar-width: none; -ms-overflow-style: none;">
            @foreach($flashProducts as $p)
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
                    ];
                @endphp
                <div class="flex-none w-[240px] snap-start">
                    @include('frontend.components.product-card', ['product' => $card])
                </div>
            @endforeach
        </div>
        <style>#flashTrack::-webkit-scrollbar{display:none}</style>
    @endif

    <div class="text-center mt-14">
        <a href="{{ route('shop') }}" class="btn-primary">View All Products</a>
    </div>
</section>

@push('scripts')
<script>
(function(){
    /* ---- Generic countdown driver ---- */
    function startCountdown(elId, storageKey) {
        const timer = document.getElementById(elId);
        if (!timer) return;
        const duration = parseInt(timer.dataset.duration, 10) || 0;
        let endTs = parseInt(localStorage.getItem(storageKey) || '0', 10);
        if (!endTs || endTs < Date.now()) {
            endTs = Date.now() + duration * 1000;
            localStorage.setItem(storageKey, String(endTs));
        }
        const elDays    = timer.querySelector('[data-t="days"]');
        const elHours   = timer.querySelector('[data-t="hours"]');
        const elMinutes = timer.querySelector('[data-t="minutes"]');
        const elSeconds = timer.querySelector('[data-t="seconds"]');
        const pad = n => String(Math.max(0, n)).padStart(2, '0');

        function tick() {
            let diff = Math.max(0, endTs - Date.now());
            if (diff === 0) {
                endTs = Date.now() + duration * 1000;
                localStorage.setItem(storageKey, String(endTs));
                diff = endTs - Date.now();
            }
            const s = Math.floor(diff / 1000);
            elDays    && (elDays.textContent    = pad(Math.floor(s / 86400)));
            elHours   && (elHours.textContent   = pad(Math.floor((s % 86400) / 3600)));
            elMinutes && (elMinutes.textContent = pad(Math.floor((s % 3600) / 60)));
            elSeconds && (elSeconds.textContent = pad(s % 60));
        }
        tick();
        setInterval(tick, 1000);
    }

    startCountdown('flashTimer', 'flash_sale_end_ts');
    startCountdown('musicTimer', 'music_promo_end_ts');

    /* ---- Flash Sales carousel ---- */
    const track = document.getElementById('flashTrack');
    const prev  = document.getElementById('flashPrev');
    const next  = document.getElementById('flashNext');
    if (track && prev && next) {
        const step = () => Math.max(240, Math.floor(track.clientWidth * 0.8));
        function updateBtns() {
            const max = track.scrollWidth - track.clientWidth - 1;
            prev.disabled = track.scrollLeft <= 0;
            next.disabled = track.scrollLeft >= max;
        }
        prev.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
        next.addEventListener('click', () => track.scrollBy({ left:  step(), behavior: 'smooth' }));
        track.addEventListener('scroll', updateBtns);
        window.addEventListener('resize', updateBtns);
        updateBtns();
    }
})();
</script>
@endpush

{{-- Browse By Category --}}
<section class="max-w-[1200px] mx-auto px-4 py-10 sm:py-14 lg:py-20 border-b border-stroke">
    @include('frontend.components.section-heading', ['label' => 'Categories', 'title' => 'Browse By Category'])
    <div class="flex items-end justify-end gap-2 md:-mt-20 mt-4 mb-8 sm:mb-10">
        <button type="button" id="catPrev"
                class="w-10 h-10 sm:w-11 sm:h-11 bg-secondary rounded-full flex items-center justify-center hover:bg-exclusive-red hover:text-white transition disabled:opacity-40 disabled:cursor-not-allowed"
                aria-label="Prev">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="m15 6-6 6 6 6"/></svg>
        </button>
        <button type="button" id="catNext"
                class="w-10 h-10 sm:w-11 sm:h-11 bg-secondary rounded-full flex items-center justify-center hover:bg-exclusive-red hover:text-white transition disabled:opacity-40 disabled:cursor-not-allowed"
                aria-label="Next">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="m9 6 6 6-6 6"/></svg>
        </button>
    </div>

    @php
        $guessIcon = function ($name) {
            $n = strtolower($name);
            $map = [
                'phone'      => ['phone', 'mobile', 'cell', 'smartphone'],
                'computer'   => ['computer', 'laptop', 'pc', 'desktop', 'electronic', 'tablet', 'ipad'],
                'watch'      => ['watch', 'smartwatch', 'timepiece'],
                'camera'     => ['camera', 'photo', 'video', 'dslr'],
                'headphones' => ['headphone', 'earphone', 'earbud', 'audio', 'speaker', 'music', 'sound'],
                'gaming'     => ['gaming', 'game', 'console', 'playstation', 'xbox', 'controller'],
                'clothing'   => ['cloth', 'fashion', 'shirt', 'apparel', 'wear', 'dress', 'jean', 'woman', 'men'],
                'home'       => ['home', 'furniture', 'kitchen', 'appliance', 'lifestyle', 'decor'],
                'beauty'     => ['beauty', 'cosmetic', 'makeup'],
                'health'     => ['health', 'medicine', 'pharma', 'medical'],
                'sports'     => ['sport', 'outdoor', 'fitness', 'gym', 'exercise'],
                'food'       => ['food', 'grocer', 'snack', 'drink', 'beverage'],
                'book'       => ['book', 'novel', 'magazine', 'stationery'],
                'toy'        => ['toy', 'baby', 'kid', 'child'],
                'pet'        => ['pet', 'animal', 'dog', 'cat'],
                'bag'        => ['bag', 'luggage', 'backpack'],
                'shoe'       => ['shoe', 'sneaker', 'footwear', 'boot'],
                'car'        => ['car', 'auto', 'vehicle', 'motor'],
            ];
            foreach ($map as $key => $keywords) {
                foreach ($keywords as $kw) {
                    if (str_contains($n, $kw)) return $key;
                }
            }
            return 'tag';
        };
    @endphp

    @if($allCategories->isEmpty())
        <div class="text-center py-10 text-text-2">No categories available yet.</div>
    @else
        <div id="catTrack" class="flex gap-8 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-2"
             style="scrollbar-width: none; -ms-overflow-style: none;">
            @foreach($allCategories as $cat)
                @php 
                    $iconKey = $guessIcon($cat->name);
                    $isGroceries = $cat->slug === 'groceries';
                @endphp
                @if($isGroceries)
                    {{-- Groceries: Normal clickable link --}}
                    <a href="{{ route('shop', ['category' => $cat->slug]) }}"
                       class="cat-card group flex-none w-[170px] snap-start border border-stroke rounded py-6 px-4 flex flex-col items-center justify-center gap-4 transition hover:bg-exclusive-red hover:text-white hover:border-exclusive-red">
                        <svg class="w-14 h-14" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            @switch($iconKey)
                                @case('food')       <path d="M6 3v10a3 3 0 0 0 3 3v5h2v-5a3 3 0 0 0 3-3V3M9 3v6M12 3v6M15 3c2 0 3 2 3 5v4h-2v6h-2v-6"/> @break
                                @default            <path d="m20.6 13.4-7.2 7.2a1.9 1.9 0 0 1-2.8 0L2 12V2h10l8.6 8.6a1.9 1.9 0 0 1 0 2.8Z"/><circle cx="7" cy="7" r="1"/>
                            @endswitch
                        </svg>
                        <span class="text-base">{{ $cat->name }}</span>
                    </a>
                @else
                    {{-- Other categories: Button with "Coming Soon" popup --}}
                    <button type="button" 
                            class="cat-card group flex-none w-[170px] snap-start border border-stroke rounded py-6 px-4 flex flex-col items-center justify-center gap-4 transition hover:bg-exclusive-red hover:text-white hover:border-exclusive-red cursor-pointer"
                            onclick="openComingSoonModal('{{ $cat->name }}')">
                        <svg class="w-14 h-14" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            @switch($iconKey)
                                @case('phone')      <rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/> @break
                                @case('computer')   <rect x="2" y="4" width="20" height="14" rx="1"/><path d="M8 22h8M12 18v4"/> @break
                                @case('watch')      <rect x="6" y="6" width="12" height="12" rx="2"/><path d="M8 2h8M8 22h8M12 10v3l2 2"/> @break
                                @case('camera')     <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2Z"/><circle cx="12" cy="13" r="4"/> @break
                                @case('headphones') <path d="M3 18v-6a9 9 0 0 1 18 0v6M21 19a2 2 0 0 1-2 2h-1v-6h3v4ZM3 19a2 2 0 0 0 2 2h1v-6H3v4Z"/> @break
                                @case('gaming')     <rect x="2" y="6" width="20" height="12" rx="2"/><path d="M6 12h4M8 10v4M15 11h.01M18 13h.01"/> @break
                                @case('clothing')   <path d="M16 3 12 7 8 3 3 7l3 3v11h12V10l3-3-5-4Z"/> @break
                                @case('home')       <path d="M3 10 12 3l9 7v10a2 2 0 0 1-2 2h-4v-7h-6v7H5a2 2 0 0 1-2-2V10Z"/> @break
                                @case('beauty')     <path d="M9 3h6v4l-2 2v3h3l-2 9H10L8 12h3V9L9 7V3Z"/> @break
                                @case('health')     <path d="M11 2h2v7h7v2h-7v7h-2v-7H4V9h7V2Z"/> @break
                                @case('sports')     <circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3v18M5 5l14 14M19 5 5 19"/> @break
                                @case('book')       <path d="M4 4a2 2 0 0 1 2-2h12v18H6a2 2 0 0 0-2 2V4ZM6 18h12"/> @break
                                @case('toy')        <circle cx="12" cy="8" r="4"/><path d="M7 14a5 5 0 0 0 10 0M9 20h6M10 8h.01M14 8h.01"/> @break
                                @case('pet')        <circle cx="5" cy="10" r="2"/><circle cx="9" cy="6" r="2"/><circle cx="15" cy="6" r="2"/><circle cx="19" cy="10" r="2"/><path d="M8 16c0-2 2-3 4-3s4 1 4 3-2 5-4 5-4-3-4-5Z"/> @break
                                @case('bag')        <path d="M6 7h12l-1 14H7L6 7Z"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/> @break
                                @case('shoe')       <path d="M3 14v4h18v-2l-5-1-3-4-2 1-3-1-5 3Z"/> @break
                                @case('car')        <path d="M3 13v5h3v-2h12v2h3v-5l-2-6H5l-2 6Z"/><circle cx="7" cy="16" r="1.5"/><circle cx="17" cy="16" r="1.5"/> @break
                                @default            <path d="m20.6 13.4-7.2 7.2a1.9 1.9 0 0 1-2.8 0L2 12V2h10l8.6 8.6a1.9 1.9 0 0 1 0 2.8Z"/><circle cx="7" cy="7" r="1"/>
                            @endswitch
                        </svg>
                        <span class="text-base">{{ $cat->name }}</span>
                    </button>
                @endif
            @endforeach
        </div>

        <style>#catTrack::-webkit-scrollbar { display: none; }</style>
        <script>
        (function () {
            const track = document.getElementById('catTrack');
            const prev  = document.getElementById('catPrev');
            const next  = document.getElementById('catNext');
            if (!track || !prev || !next) return;

            function step() {
                const card = track.querySelector('.cat-card');
                if (!card) return 200;
                const gap = parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap || 0) || 0;
                return card.getBoundingClientRect().width + gap;
            }

            function updateButtons() {
                const maxScroll = track.scrollWidth - track.clientWidth - 1;
                prev.disabled = track.scrollLeft <= 0;
                next.disabled = track.scrollLeft >= maxScroll;
            }

            prev.addEventListener('click', () => track.scrollBy({ left: -step() * 2, behavior: 'smooth' }));
            next.addEventListener('click', () => track.scrollBy({ left:  step() * 2, behavior: 'smooth' }));
            track.addEventListener('scroll', updateButtons, { passive: true });
            window.addEventListener('resize', updateButtons);
            updateButtons();
        })();
        </script>
    @endif
</section>

{{-- Best Selling Products --}}
<section class="max-w-[1200px] mx-auto px-4 py-10 sm:py-14 lg:py-20 border-b border-stroke">
    @include('frontend.components.section-heading', ['label' => 'This Month', 'title' => 'Best Selling Products'])
    <div class="flex items-end justify-end md:-mt-20 mt-4 mb-8 sm:mb-10">
        <a href="{{ route('shop') }}" class="btn-primary text-sm sm:text-base !py-3 sm:!py-4 !px-6 sm:!px-12">View All</a>
    </div>

    @if($bestSellingProducts->isEmpty())
        <div class="text-center py-10 text-text-2">No best-selling products yet. Tag products as "Best Selling" from the admin panel.</div>
    @else
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach($bestSellingProducts as $p)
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
                    ];
                @endphp
                @include('frontend.components.product-card', ['product' => $card])
            @endforeach
        </div>
    @endif
</section>

{{-- Promo music banner --}}
<section class="max-w-[1200px] mx-auto px-4 py-10 sm:py-14 lg:py-20">
    <div class="relative overflow-hidden rounded-2xl text-white p-6 sm:p-10 md:p-16 min-h-[380px] sm:min-h-[440px] lg:min-h-[520px] flex items-center
                bg-[radial-gradient(ellipse_at_top_left,_#1a1f2e_0%,_#0a0a0a_55%,_#000_100%)]
                ring-1 ring-white/10 shadow-[0_30px_80px_-20px_rgba(0,0,0,0.6)]">

        {{-- decorative glows --}}
        <div class="pointer-events-none absolute -top-32 -left-24 w-[420px] h-[420px] rounded-full bg-exclusive-green/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 right-[-80px] w-[480px] h-[480px] rounded-full bg-exclusive-red/20 blur-3xl"></div>

        {{-- subtle grid overlay --}}
        <div class="pointer-events-none absolute inset-0 opacity-[0.07]"
             style="background-image:linear-gradient(to right, #fff 1px, transparent 1px), linear-gradient(to bottom, #fff 1px, transparent 1px); background-size: 44px 44px;"></div>

        <div class="relative z-10 max-w-full sm:max-w-xl">
            <span class="inline-flex items-center gap-2 text-exclusive-green text-xs sm:text-sm font-semibold tracking-[0.18em] uppercase mb-5 sm:mb-7">
                <span class="w-6 h-px bg-exclusive-green"></span>
                Categories
            </span>

            <h2 class="font-inter font-semibold leading-[1.05] tracking-tight mb-6 sm:mb-10
                       text-3xl sm:text-4xl md:text-5xl lg:text-[56px]">
                Enhance Your
                <span class="block bg-gradient-to-r from-white via-white to-white/60 bg-clip-text text-transparent">
                    Music Experience
                </span>
            </h2>

            <div id="musicTimer" class="flex items-center gap-3 sm:gap-4 mb-8 sm:mb-10"
                 data-duration="{{ (5*24 + 23) * 3600 + 59*60 + 35 }}">
                @foreach([['days','Days'],['hours','Hours'],['minutes','Minutes'],['seconds','Seconds']] as $t)
                    <div class="w-14 h-14 sm:w-16 sm:h-16 lg:w-[72px] lg:h-[72px] rounded-full
                                bg-white/95 text-black backdrop-blur-sm shadow-lg
                                flex flex-col items-center justify-center
                                ring-1 ring-white/40">
                        <span class="font-bold text-base sm:text-lg lg:text-xl leading-none" data-t="{{ $t[0] }}">00</span>
                        <span class="text-[9px] sm:text-[10px] mt-1 text-text-2 tracking-wide">{{ $t[1] }}</span>
                    </div>
                @endforeach
            </div>

            <a href="{{ route('shop') }}"
               class="group inline-flex items-center gap-2 bg-exclusive-green text-white pl-7 pr-5 sm:pl-9 sm:pr-6 py-3 sm:py-3.5 rounded-md font-medium text-sm sm:text-base
                      shadow-[0_10px_30px_-10px_rgba(0,255,102,0.6)]
                      hover:shadow-[0_14px_36px_-10px_rgba(0,255,102,0.7)] hover:-translate-y-0.5 transition">
                Buy Now!
                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                </svg>
            </a>
        </div>

        {{-- speaker visual --}}
        <div class="absolute right-0 top-1/2 -translate-y-1/2 w-1/2 lg:w-[55%] h-full hidden sm:flex items-center justify-center pointer-events-none">
            <div class="absolute w-[72%] h-[55%] rounded-full bg-exclusive-green/15 blur-3xl"></div>

            <svg viewBox="0 0 460 240" class="relative max-h-[78%] w-[92%] drop-shadow-[0_30px_40px_rgba(0,0,0,0.6)]">
                <defs>
                    <linearGradient id="spkBody" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#2a2a2e"/>
                        <stop offset="50%" stop-color="#15151a"/>
                        <stop offset="100%" stop-color="#08080a"/>
                    </linearGradient>
                    <radialGradient id="cone" cx="50%" cy="40%" r="60%">
                        <stop offset="0%" stop-color="#5a5a62"/>
                        <stop offset="55%" stop-color="#2a2a30"/>
                        <stop offset="100%" stop-color="#0a0a0d"/>
                    </radialGradient>
                    <radialGradient id="dome" cx="50%" cy="40%" r="60%">
                        <stop offset="0%" stop-color="#3d3d44"/>
                        <stop offset="100%" stop-color="#050507"/>
                    </radialGradient>
                    <linearGradient id="rim" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3a3a40"/>
                        <stop offset="100%" stop-color="#15151a"/>
                    </linearGradient>
                </defs>

                <rect x="20" y="50" width="420" height="140" rx="70" fill="url(#spkBody)" stroke="rgba(255,255,255,0.06)"/>
                <rect x="22" y="52" width="416" height="20" rx="60" fill="rgba(255,255,255,0.05)"/>

                <circle cx="115" cy="120" r="52" fill="url(#rim)"/>
                <circle cx="115" cy="120" r="46" fill="url(#cone)"/>
                <circle cx="115" cy="120" r="22" fill="url(#dome)"/>
                <circle cx="115" cy="120" r="6" fill="#0a0a0d"/>
                <circle cx="108" cy="112" r="3" fill="rgba(255,255,255,0.18)"/>

                <circle cx="345" cy="120" r="52" fill="url(#rim)"/>
                <circle cx="345" cy="120" r="46" fill="url(#cone)"/>
                <circle cx="345" cy="120" r="22" fill="url(#dome)"/>
                <circle cx="345" cy="120" r="6" fill="#0a0a0d"/>
                <circle cx="338" cy="112" r="3" fill="rgba(255,255,255,0.18)"/>

                <rect x="200" y="100" width="60" height="40" rx="6" fill="#1a1a1f" stroke="rgba(255,255,255,0.08)"/>
                <text x="230" y="125" fill="#DB4444" font-size="14" text-anchor="middle" font-weight="700" letter-spacing="1">JBL</text>

                <circle cx="230" cy="160" r="2.5" fill="#00FF66">
                    <animate attributeName="opacity" values="0.4;1;0.4" dur="2s" repeatCount="indefinite"/>
                </circle>
            </svg>
        </div>
    </div>
</section>

{{-- Explore Our Products --}}
<section class="max-w-[1200px] mx-auto px-4 py-10 border-b border-stroke">
    @include('frontend.components.section-heading', ['label' => 'Our Products', 'title' => 'Explore Our Products'])
    <div class="flex items-end justify-end gap-2 md:-mt-20 mt-4 mb-8 sm:mb-10">
        <button class="w-10 h-10 sm:w-11 sm:h-11 bg-secondary rounded-full flex items-center justify-center" aria-label="Prev"><svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="m15 6-6 6 6 6"/></svg></button>
        <button class="w-10 h-10 sm:w-11 sm:h-11 bg-secondary rounded-full flex items-center justify-center" aria-label="Next"><svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="m9 6 6 6-6 6"/></svg></button>
    </div>

    @if($exploreProducts->isEmpty())
        <div class="text-center py-10 text-text-2">No products yet. Add products from the admin panel.</div>
    @else
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach($exploreProducts as $p)
                @php
                    $isNew = in_array('new_arrival', (array) ($p->featured_tags ?? []), true);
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
                        'is_new'         => $isNew,
                    ];
                @endphp
                @include('frontend.components.product-card', ['product' => $card])
            @endforeach
        </div>
    @endif

    <div class="text-center mt-14">
        <a href="{{ route('shop') }}" class="btn-primary">View All Products</a>
    </div>
</section>

{{-- New Arrival --}}
<section class="max-w-[1200px] mx-auto px-4 py-10 sm:py-14 lg:py-20">
    @include('frontend.components.section-heading', ['label' => 'Featured', 'title' => 'New Arrival'])

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6 lg:gap-7 mt-6 sm:mt-10">

        {{-- Grocery — large left tile --}}
        <a href="{{ route('shop') }}"
           class="group relative overflow-hidden rounded-2xl aspect-square bg-[#0a0a0a] ring-1 ring-white/5
                  shadow-[0_20px_60px_-20px_rgba(0,0,0,0.5)] hover:shadow-[0_30px_80px_-20px_rgba(0,0,0,0.7)] transition">
            <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?w=900&auto=format&fit=crop"
                 alt="Grocery"
                 class="absolute inset-0 w-full h-full object-cover opacity-90 scale-100 group-hover:scale-105 transition-transform duration-700 ease-out">
            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8 lg:p-10 text-white">
                <span class="inline-block text-[10px] sm:text-xs tracking-[0.2em] uppercase text-white/70 mb-3">New Arrival</span>
                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-semibold mb-2 sm:mb-3 tracking-tight">Grocery</h3>
                <p class="text-xs sm:text-sm max-w-[280px] mb-4 sm:mb-5 text-white/70">Fresh picks and pantry staples — daily essentials delivered to your door.</p>
                <span class="inline-flex items-center gap-2 text-sm font-medium border-b border-white/80 pb-1 group-hover:border-exclusive-red group-hover:text-exclusive-red transition">
                    Shop Now
                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </span>
            </div>
        </a>

        <div class="grid gap-5 sm:gap-6 lg:gap-7">

            {{-- Women's Collections — wide --}}
            <a href="{{ route('shop') }}"
               class="group relative overflow-hidden rounded-2xl aspect-[2/1] bg-[#0a0a0a] ring-1 ring-white/5
                      shadow-[0_20px_60px_-20px_rgba(0,0,0,0.5)] hover:shadow-[0_30px_80px_-20px_rgba(0,0,0,0.7)] transition">
                <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?w=1200&auto=format&fit=crop&sat=-100"
                     alt="Women's Collections"
                     class="absolute inset-0 w-full h-full object-cover scale-100 group-hover:scale-105 transition-transform duration-700 ease-out">
                <div class="absolute inset-0 bg-gradient-to-r from-black via-black/70 to-transparent"></div>
                <div class="absolute inset-y-0 left-0 flex items-end p-5 sm:p-7 lg:p-8 text-white">
                    <div>
                        <span class="inline-block text-[10px] sm:text-xs tracking-[0.2em] uppercase text-white/70 mb-2 sm:mb-3">Featured</span>
                        <h3 class="text-xl sm:text-2xl lg:text-3xl font-semibold mb-2 tracking-tight">Women's Collections</h3>
                        <p class="text-xs sm:text-sm max-w-[260px] mb-3 sm:mb-4 text-white/70">Featured woman collections that give you another vibe.</p>
                        <span class="inline-flex items-center gap-2 text-sm font-medium border-b border-white/80 pb-1 group-hover:border-exclusive-red group-hover:text-exclusive-red transition">
                            Shop Now
                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                        </span>
                    </div>
                </div>
            </a>

            <div class="grid grid-cols-2 gap-5 sm:gap-6 lg:gap-7">
                {{-- Men's Collection --}}
                <a href="{{ route('shop') }}"
                   class="group relative overflow-hidden rounded-2xl aspect-square bg-[#0a0a0a] ring-1 ring-white/5
                          shadow-[0_20px_60px_-20px_rgba(0,0,0,0.5)] hover:shadow-[0_30px_80px_-20px_rgba(0,0,0,0.7)] transition">
                    <img src="https://images.unsplash.com/photo-1488161628813-04466f872be2?w=700&auto=format&fit=crop"
                         alt="Men's Collection"
                         class="absolute inset-0 w-full h-full object-cover scale-100 group-hover:scale-105 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5 lg:p-6 text-white">
                        <span class="inline-block text-[9px] tracking-[0.2em] uppercase text-white/70 mb-1.5">Apparel</span>
                        <h3 class="text-lg sm:text-xl lg:text-2xl font-semibold mb-1 tracking-tight">Men's Collection</h3>
                        <p class="text-[11px] sm:text-xs mb-2 sm:mb-3 text-white/70">Tailored looks for every occasion</p>
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium border-b border-white/80 pb-0.5 group-hover:border-exclusive-red group-hover:text-exclusive-red transition">
                            Shop Now
                            <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                        </span>
                    </div>
                </a>

                {{-- Mobiles --}}
                <a href="{{ route('shop') }}"
                   class="group relative overflow-hidden rounded-2xl aspect-square bg-[#0a0a0a] ring-1 ring-white/5
                          shadow-[0_20px_60px_-20px_rgba(0,0,0,0.5)] hover:shadow-[0_30px_80px_-20px_rgba(0,0,0,0.7)] transition">
                    <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=700&auto=format&fit=crop"
                         alt="Mobiles"
                         class="absolute inset-0 w-full h-full object-cover scale-100 group-hover:scale-105 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5 lg:p-6 text-white">
                        <span class="inline-block text-[9px] tracking-[0.2em] uppercase text-white/70 mb-1.5">Smartphones</span>
                        <h3 class="text-lg sm:text-xl lg:text-2xl font-semibold mb-1 tracking-tight">Mobiles</h3>
                        <p class="text-[11px] sm:text-xs mb-2 sm:mb-3 text-white/70">Latest flagships & 5G phones</p>
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium border-b border-white/80 pb-0.5 group-hover:border-exclusive-red group-hover:text-exclusive-red transition">
                            Shop Now
                            <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                        </span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Services strip --}}
@include('frontend.components.services-strip')

{{-- scroll to top --}}
<div class="max-w-[1200px] mx-auto px-4 pb-10 flex justify-end">
    <button onclick="window.scrollTo({top:0,behavior:'smooth'})" class="w-11 h-11 bg-secondary rounded-full flex items-center justify-center hover:bg-gray-200" aria-label="Scroll top">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="m6 15 6-6 6 6"/></svg>
    </button>
</div>

{{-- Coming Soon Modal --}}
<div id="comingSoonModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl p-8 sm:p-12 max-w-md w-full transform transition-all duration-300 scale-100">
        <div class="flex justify-center mb-6">
            <div class="w-16 h-16 bg-gradient-to-br from-exclusive-red to-exclusive-red/60 rounded-full flex items-center justify-center">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <h2 class="text-2xl font-bold text-center text-admin-text mb-3">Coming Soon</h2>
        <p class="text-center text-text-2 mb-6" id="comingSoonCategory">
            The <span id="categoryNameSpan" class="font-semibold text-exclusive-red">category</span> category will be available very soon!
        </p>
        <p class="text-center text-sm text-text-muted mb-8">
            We're working hard to bring you the best products in this category. Stay tuned!
        </p>
        <button onclick="closeComingSoonModal()" 
                class="w-full bg-exclusive-red text-white font-semibold py-3 rounded-lg hover:bg-exclusive-red-hover transition">
            Got It
        </button>
    </div>
</div>

<script>
function openComingSoonModal(categoryName) {
    const modal = document.getElementById('comingSoonModal');
    const nameSpan = document.getElementById('categoryNameSpan');
    nameSpan.textContent = categoryName;
    modal.style.display = 'flex';
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeComingSoonModal() {
    const modal = document.getElementById('comingSoonModal');
    modal.classList.add('hidden');
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

// Close modal when clicking outside
document.getElementById('comingSoonModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeComingSoonModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeComingSoonModal();
    }
});
</script>

@endsection
