@extends('admin.layouts.app', ['title' => 'Product Stock - DashStack'])

@section('content')

<h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-admin-text mb-4 sm:mb-6">Product Stock</h1>

{{-- Stock summary cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mb-4 sm:mb-6">
    @foreach([
        ['label'=>'Total Products','value'=>number_format($stats['total']),'color'=>'#4880FF','bg'=>'#4880FF1A'],
        ['label'=>'In Stock','value'=>number_format($stats['inStock']),'color'=>'#00B69B','bg'=>'#00B69B1A'],
        ['label'=>'Out of Stock','value'=>number_format($stats['outStock']),'color'=>'#EF3826','bg'=>'#EF38261A'],
        ['label'=>'Low Stock','value'=>number_format($stats['lowStock']),'color'=>'#FEC53D','bg'=>'#FEC53D1A'],
    ] as $s)
        <div class="bg-white rounded-xl p-3 sm:p-5 shadow-admin-card border border-admin-border/50">
            <p class="text-admin-text-light text-xs sm:text-sm font-semibold mb-1 sm:mb-2">{{ $s['label'] }}</p>
            <p class="text-lg sm:text-2xl font-bold" style="color:{{ $s['color'] }}">{{ $s['value'] }}</p>
        </div>
    @endforeach
</div>

<div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 overflow-hidden">
    <div class="overflow-x-auto admin-scroll">
        <table class="w-full min-w-[900px]">
            <thead>
                <tr class="border-b border-admin-border bg-admin-bg text-admin-text-muted text-sm">
                    <th class="text-left font-semibold py-4 px-6">PRODUCT</th>
                    <th class="text-left font-semibold py-4 px-6">SKU</th>
                    <th class="text-left font-semibold py-4 px-6">CATEGORY</th>
                    <th class="text-left font-semibold py-4 px-6">PRICE</th>
                    <th class="text-left font-semibold py-4 px-6">STOCK</th>
                    <th class="text-left font-semibold py-4 px-6">STATUS</th>
                    <th class="text-left font-semibold py-4 px-6">ACTION</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @foreach($products as $product)
                    @php
                        $img = !empty($product->images) ? asset('storage/'.$product->images[0]) : null;
                        $cat = $product->category->name ?? '-';
                        $stock = $product->available_quantity;
                        $minStock = $product->min_stock_alert ?? 5;
                        $status = 'In Stock';
                        if ($stock <= 0) $status = 'Out of Stock';
                        elseif ($stock <= $minStock) $status = 'Low Stock';
                        $colors = [
                            'In Stock' => ['bg'=>'#00B69B1A','text'=>'#00B69B'],
                            'Low Stock'=> ['bg'=>'#FEC53D26','text'=>'#C48B00'],
                            'Out of Stock' => ['bg'=>'#EF38261A','text'=>'#EF3826'],
                        ];
                        $c = $colors[$status];
                    @endphp
                    <tr class="border-b border-admin-border hover:bg-admin-bg transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                @if($img)
                                    <img src="{{ $img }}" alt="" class="w-10 h-10 rounded object-cover">
                                @else
                                    <div class="w-10 h-10 rounded bg-admin-bg"></div>
                                @endif
                                <span class="font-semibold">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 font-mono text-xs">{{ $product->sku }}</td>
                        <td class="py-4 px-6">{{ $cat }}</td>
                        <td class="py-4 px-6 font-semibold">Rs {{ number_format($product->base_price, 0) }}</td>
                        <td class="py-4 px-6">{{ $stock }}</td>
                        <td class="py-4 px-6">
                            <span class="badge" style="background:{{ $c['bg'] }};color:{{ $c['text'] }}">{{ $status }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-admin-primary" aria-label="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="m11 4 4-1 6 6-1 4-9 9H5v-6l9-9Z"/></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
