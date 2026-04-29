@extends('admin.layouts.app', ['title' => 'Dashboard - Exclusive Admin'])

@section('content')

<div class="flex items-end justify-between flex-wrap gap-3 mb-4 sm:mb-6">
    <div>
        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-admin-text">Dashboard</h1>
        <p class="text-sm text-admin-text-muted mt-1">Snapshot of your store · {{ now()->format('l, d M Y') }}</p>
    </div>
    <a href="{{ route('admin.orders') }}" class="text-sm text-admin-primary font-semibold hover:underline">View all orders →</a>
</div>

{{-- Stat cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
    @foreach($stats as $s)
        <div class="bg-white rounded-xl p-4 sm:p-6 shadow-admin-card border border-admin-border/50">
            <div class="flex items-start justify-between mb-4 sm:mb-6 gap-3">
                <div class="min-w-0">
                    <p class="text-admin-text-light text-xs sm:text-sm font-semibold mb-1 sm:mb-2">{{ $s['label'] }}</p>
                    <p class="text-xl sm:text-2xl lg:text-3xl font-bold text-admin-text tracking-tight">{{ $s['value'] }}</p>
                </div>
                <div class="w-12 h-12 sm:w-[60px] sm:h-[60px] rounded-xl sm:rounded-2xl flex items-center justify-center flex-shrink-0"
                     style="background-color: {{ $s['icon_bg'] }};">
                    <svg class="w-5 h-5 sm:w-7 sm:h-7" fill="none" stroke="{{ $s['icon_color'] }}" viewBox="0 0 24 24">
                        @switch($s['icon'])
                            @case('user')
                                <path stroke-width="1.5" d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4" stroke-width="1.5"/>
                                @break
                            @case('box')
                                <path stroke-width="1.5" d="M21 16V8l-9-5-9 5v8l9 5 9-5ZM3.3 7 12 12l8.7-5M12 22V12"/>
                                @break
                            @case('chart')
                                <path stroke-width="1.5" d="M3 3v18h18M7 12l4-4 4 4 5-5"/>
                                @break
                            @case('clock')
                                <circle cx="12" cy="12" r="10" stroke-width="1.5"/><path stroke-width="1.5" d="M12 6v6l4 2"/>
                                @break
                        @endswitch
                    </svg>
                </div>
            </div>
            <div class="flex items-center gap-2 text-xs">
                @if($s['trend'] === 'up')
                    <svg class="w-4 h-4 text-admin-green" fill="currentColor" viewBox="0 0 24 24"><path d="m6 15 6-6 6 6H6Z"/></svg>
                    <span class="font-semibold text-admin-green">{{ $s['trend_value'] }}</span>
                    <span class="text-admin-text-light">Up {{ $s['trend_label'] }}</span>
                @elseif($s['trend'] === 'down')
                    <svg class="w-4 h-4 text-admin-red" fill="currentColor" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6H6Z"/></svg>
                    <span class="font-semibold text-admin-red">{{ $s['trend_value'] }}</span>
                    <span class="text-admin-text-light">Down {{ $s['trend_label'] }}</span>
                @else
                    <svg class="w-4 h-4 text-admin-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" d="M5 12h14"/></svg>
                    <span class="font-semibold text-admin-text-muted">No change</span>
                    <span class="text-admin-text-light">{{ $s['trend_label'] }}</span>
                @endif
            </div>
        </div>
    @endforeach
</div>

{{-- Sales Details chart --}}
<div class="bg-white rounded-xl p-4 sm:p-6 md:p-8 shadow-admin-card border border-admin-border/50 mb-6 sm:mb-8">
    <div class="flex items-center justify-between mb-4 sm:mb-6 flex-wrap gap-3 sm:gap-4">
        <div>
            <h2 class="text-lg sm:text-xl font-bold text-admin-text">Sales Details</h2>
            <p class="text-xs text-admin-text-muted mt-1">Revenue trend across the last 12 months</p>
        </div>
        <span class="inline-flex items-center gap-2 bg-admin-bg border border-admin-border rounded-md px-3 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm text-admin-text">
            <svg class="w-4 h-4 text-admin-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.5"/><path stroke-width="1.5" d="M3 10h18M8 3v4M16 3v4"/></svg>
            {{ $chartCurrentMonth }}
        </span>
    </div>
    <div class="relative h-[260px] sm:h-[320px] lg:h-[400px]">
        <canvas id="salesChart"></canvas>
    </div>
</div>

{{-- Recent Orders table --}}
<div class="bg-white rounded-xl p-4 sm:p-6 md:p-8 shadow-admin-card border border-admin-border/50">
    <div class="flex items-center justify-between mb-4 sm:mb-6 flex-wrap gap-3 sm:gap-4">
        <div>
            <h2 class="text-lg sm:text-xl font-bold text-admin-text">Recent Orders</h2>
            <p class="text-xs text-admin-text-muted mt-1">Latest 5 orders placed in your store</p>
        </div>
        <a href="{{ route('admin.orders') }}" class="text-sm text-admin-primary font-semibold hover:underline">See all →</a>
    </div>

    @if($recentOrders->isEmpty())
        <div class="py-16 text-center text-admin-text-muted text-sm">No orders yet.</div>
    @else
        <div class="overflow-x-auto admin-scroll">
            <table class="w-full min-w-[800px]">
                <thead>
                    <tr class="border-b border-admin-border text-admin-text-muted text-sm">
                        <th class="text-left font-semibold py-3 px-4">Product</th>
                        <th class="text-left font-semibold py-3 px-4">Customer</th>
                        <th class="text-left font-semibold py-3 px-4">Location</th>
                        <th class="text-left font-semibold py-3 px-4">Date · Time</th>
                        <th class="text-left font-semibold py-3 px-4">Items</th>
                        <th class="text-left font-semibold py-3 px-4">Amount</th>
                        <th class="text-left font-semibold py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach($recentOrders as $order)
                        @php
                            $firstItem  = $order->items->first();
                            $product    = $firstItem?->product;
                            $itemImage  = $product && !empty($product->images) ? asset('storage/'.$product->images[0]) : null;
                            $itemName   = $firstItem?->name ?? 'Order #'.$order->order_number;
                            $extraCount = max(0, $order->items->count() - 1);
                            $statusMap  = [
                                'pending'   => ['bg' => '#FFA75626', 'text' => '#FFA756', 'label' => 'Pending'],
                                'verified'  => ['bg' => '#6226EF1A', 'text' => '#6226EF', 'label' => 'Verified'],
                                'delivered' => ['bg' => '#00B69B26', 'text' => '#00B69B', 'label' => 'Delivered'],
                                'cancelled' => ['bg' => '#EF38261A', 'text' => '#EF3826', 'label' => 'Cancelled'],
                            ];
                            $st = $statusMap[$order->status] ?? ['bg' => '#E5E7EB', 'text' => '#6B7280', 'label' => ucfirst($order->status)];
                        @endphp
                        <tr class="border-b border-admin-border hover:bg-admin-bg transition">
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    @if($itemImage)
                                        <img src="{{ $itemImage }}" alt="" class="w-10 h-10 rounded object-cover">
                                    @else
                                        <div class="w-10 h-10 rounded bg-admin-bg flex items-center justify-center text-admin-text-muted">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M21 16V8l-9-5-9 5v8l9 5 9-5Z"/></svg>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold truncate max-w-[180px]">{{ $itemName }}</p>
                                        @if($extraCount > 0)
                                            <p class="text-xs text-admin-text-muted">+{{ $extraCount }} more</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-medium">{{ trim($order->first_name.' '.$order->last_name) }}</p>
                                <p class="text-xs text-admin-text-muted">{{ $order->order_number }}</p>
                            </td>
                            <td class="py-4 px-4 text-xs">
                                <p>{{ $order->street_address }}</p>
                                <p class="text-admin-text-muted">{{ $order->town_city }}</p>
                            </td>
                            <td class="py-4 px-4 text-xs">
                                {{ $order->created_at->format('d M Y') }}
                                <p class="text-admin-text-muted">{{ $order->created_at->format('h:i A') }}</p>
                            </td>
                            <td class="py-4 px-4">{{ $order->items->sum('quantity') }}</td>
                            <td class="py-4 px-4 font-semibold">Rs {{ number_format($order->total, 0) }}</td>
                            <td class="py-4 px-4">
                                <span class="badge" style="background:{{ $st['bg'] }};color:{{ $st['text'] }}">{{ $st['label'] }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@push('scripts')
<script>
    const salesData   = @json($sales);
    const salesLabels = @json($months);

    const ctx = document.getElementById('salesChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(72, 128, 255, 0.35)');
    gradient.addColorStop(1, 'rgba(72, 128, 255, 0.00)');

    const fmt = (n) => 'Rs ' + Number(n).toLocaleString('en-PK');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: salesLabels,
            datasets: [{
                label: 'Sales',
                data: salesData,
                borderColor: '#4880FF',
                backgroundColor: gradient,
                fill: true,
                tension: 0.35,
                pointBackgroundColor: '#4880FF',
                pointBorderColor: '#4880FF',
                pointRadius: 5,
                pointHoverRadius: 7,
                borderWidth: 3,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#4880FF',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    displayColors: false,
                    callbacks: {
                        title: (items) => items[0].label,
                        label: (c) => fmt(c.parsed.y),
                    },
                    padding: 10,
                    cornerRadius: 6,
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#A3AED0',
                        font: { size: 12 },
                        callback: (v) => v >= 1000 ? (v/1000) + 'k' : v,
                    },
                    grid: { color: '#E0E4EC', borderDash: [5, 5] }
                },
                x: {
                    ticks: { color: '#A3AED0', font: { size: 12 } },
                    grid: { display: false }
                }
            }
        }
    });
</script>
@endpush

@endsection
