@extends('frontend.layouts.app')

@section('content')

@include('frontend.components.breadcrumb', [
    'items' => [['label' => 'Home', 'url' => route('home')], ['label' => 'Shop']]
])

<section class="max-w-[1200px] mx-auto px-4 pb-16 sm:pb-24 lg:pb-32">
    <form method="GET" action="{{ route('shop') }}" id="shopFilters">
        {{-- preserve category in the form so price/sort don't drop it --}}
        @if($activeCategory)
            <input type="hidden" name="category" value="{{ $activeCategory }}">
        @endif
        @if(!empty($searchTerm))
            <input type="hidden" name="q" value="{{ $searchTerm }}">
        @endif

        <div class="grid grid-cols-12 gap-6 sm:gap-8">
            {{-- Sidebar filters --}}
            <aside id="shopFiltersSidebar" class="hidden lg:block col-span-12 lg:col-span-3 lg:border-r lg:border-stroke lg:pr-4">
                <div class="lg:sticky lg:top-6">
                    <div class="flex items-center justify-between lg:hidden mb-4">
                        <h3 class="text-lg font-semibold">Filters</h3>
                        <button type="button" id="shopFiltersClose" class="p-1" aria-label="Close">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
                        </button>
                    </div>

                    <h3 class="text-base font-medium mb-4">Categories</h3>
                    <ul class="space-y-3 sm:space-y-4 mb-8 lg:mb-10">
                        <li>
                            <a href="{{ route('shop') }}"
                               class="text-base link-hover {{ !$activeCategory ? 'font-semibold text-exclusive-red' : '' }}">
                                All Categories
                            </a>
                        </li>
                        @forelse($categories as $cat)
                            <li>
                                <a href="{{ route('shop', ['category' => $cat->slug]) }}"
                                   class="text-base link-hover {{ $activeCategory === $cat->slug ? 'font-semibold text-exclusive-red' : '' }}">
                                    {{ $cat->name }}
                                </a>
                            </li>
                        @empty
                            <li class="text-text-2 text-sm">No categories yet.</li>
                        @endforelse
                    </ul>

                    <h3 class="text-base font-medium mb-4">Price</h3>
                    <div class="space-y-3">
                        @foreach($priceRanges as $value => $label)
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="price[]" value="{{ $value }}"
                                       {{ in_array($value, $activePrices, true) ? 'checked' : '' }}
                                       class="shop-filter-input w-4 h-4 accent-exclusive-red">
                                <span class="text-sm">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>

                    @if(!empty($activePrices) || $sort !== 'default')
                        @php
                            $clearParams = [];
                            if ($activeCategory) $clearParams['category'] = $activeCategory;
                            if (!empty($searchTerm)) $clearParams['q'] = $searchTerm;
                        @endphp
                        <a href="{{ route('shop', $clearParams) }}"
                           class="inline-block mt-6 text-sm text-exclusive-red hover:underline">Clear filters</a>
                    @endif
                </div>
            </aside>

            {{-- Products --}}
            <div class="col-span-12 lg:col-span-9">
                <div class="flex items-center justify-between flex-wrap gap-3 sm:gap-4 mb-6 sm:mb-8">
                    @php
                        $total = $products->total();
                        $from  = $total ? $products->firstItem() : 0;
                        $to    = $total ? $products->lastItem()  : 0;
                    @endphp
                    <div class="flex items-center gap-3">
                        <button type="button" id="shopFiltersToggle" class="lg:hidden flex items-center gap-2 border border-stroke rounded px-3 py-2 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M3 6h18M7 12h10M11 18h2"/></svg>
                            Filters
                        </button>
                        <p class="text-xs sm:text-sm text-text-2">
                            {{ $from }}–{{ $to }} of {{ $total }}
                            @if(!empty($searchTerm))
                                <span class="ml-2">for "<span class="text-black font-medium">{{ $searchTerm }}</span>"</span>
                            @endif
                        </p>
                    </div>
                    <select name="sort" class="shop-filter-input border border-stroke rounded px-3 sm:px-4 py-2 text-xs sm:text-sm focus:outline-none">
                        <option value="default"    {{ $sort === 'default'    ? 'selected' : '' }}>Default sorting</option>
                        <option value="price_asc"  {{ $sort === 'price_asc'  ? 'selected' : '' }}>Price: low to high</option>
                        <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Price: high to low</option>
                        <option value="name_asc"   {{ $sort === 'name_asc'   ? 'selected' : '' }}>Sort by name</option>
                    </select>
                </div>

                @if($products->isEmpty())
                    <div class="text-center py-16 sm:py-20 text-text-2">
                        No products found. @if($activeCategory || !empty($activePrices))Try clearing filters.@endif
                    </div>
                @else
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6 lg:gap-8">
                        @foreach($products as $p)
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

                    @if($products->hasPages())
                        <div class="mt-10 sm:mt-14 flex items-center justify-center">
                            {{ $products->onEachSide(1)->links('frontend.components.shop-pagination') }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </form>
</section>

{{-- Mobile filters drawer overlay --}}
<div id="shopFiltersBackdrop" class="fixed inset-0 bg-black/50 z-[60] opacity-0 invisible transition-opacity lg:hidden"></div>

@push('scripts')
<script>
(function(){
    const form = document.getElementById('shopFilters');
    if (!form) return;
    form.querySelectorAll('.shop-filter-input').forEach(el => {
        el.addEventListener('change', () => form.submit());
    });

    const sidebar  = document.getElementById('shopFiltersSidebar');
    const toggle   = document.getElementById('shopFiltersToggle');
    const closeBtn = document.getElementById('shopFiltersClose');
    const backdrop = document.getElementById('shopFiltersBackdrop');
    if (!sidebar || !toggle) return;

    function openFilters() {
        sidebar.classList.remove('hidden');
        sidebar.classList.add('fixed','top-0','left-0','h-full','w-[300px]','max-w-[85%]','bg-white','z-[70]','shadow-2xl','overflow-y-auto','p-5');
        backdrop.classList.remove('opacity-0','invisible');
        backdrop.classList.add('opacity-100','visible');
        document.body.style.overflow = 'hidden';
    }
    function closeFilters() {
        sidebar.classList.add('hidden');
        sidebar.classList.remove('fixed','top-0','left-0','h-full','w-[300px]','max-w-[85%]','bg-white','z-[70]','shadow-2xl','overflow-y-auto','p-5');
        backdrop.classList.add('opacity-0','invisible');
        backdrop.classList.remove('opacity-100','visible');
        document.body.style.overflow = '';
    }
    toggle.addEventListener('click', openFilters);
    closeBtn?.addEventListener('click', closeFilters);
    backdrop?.addEventListener('click', closeFilters);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeFilters(); });
})();
</script>
@endpush

@endsection