@extends('admin.layouts.app', ['title' => 'Payments - DashStack'])

@section('content')

@php
    $statusColors = [
        'pending'   => ['bg'=>'#FFA7561A','text'=>'#C97B1C'],
        'partial'   => ['bg'=>'#FCD34D33','text'=>'#B45309'],
        'paid'      => ['bg'=>'#00B69B1A','text'=>'#00B69B'],
        'cancelled' => ['bg'=>'#EF38261A','text'=>'#EF3826'],
    ];
@endphp

<div class="flex items-center justify-between mb-4 sm:mb-6 flex-wrap gap-3 sm:gap-4">
    <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-admin-text">Payments</h1>
    <p class="text-xs sm:text-sm text-admin-text-muted">Total records: <span class="font-semibold text-admin-text">{{ $payments->total() }}</span></p>
</div>

{{-- Summary cards --}}
<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3 sm:gap-4 mb-4 sm:mb-6">
    <div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 p-3 sm:p-4">
        <p class="text-[10px] sm:text-xs text-admin-text-muted uppercase tracking-wide mb-1">Revenue (Paid)</p>
        <p class="text-base sm:text-lg font-bold text-[#00B69B]">Rs {{ number_format($summary['total_revenue'], 0) }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 p-3 sm:p-4">
        <p class="text-[10px] sm:text-xs text-admin-text-muted uppercase tracking-wide mb-1">Total Received</p>
        <p class="text-base sm:text-lg font-bold text-admin-text">Rs {{ number_format($summary['total_received'], 0) }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 p-3 sm:p-4">
        <p class="text-[10px] sm:text-xs text-admin-text-muted uppercase tracking-wide mb-1">Outstanding</p>
        <p class="text-base sm:text-lg font-bold text-admin-red">Rs {{ number_format($summary['outstanding'], 0) }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 p-3 sm:p-4">
        <p class="text-[10px] sm:text-xs text-admin-text-muted uppercase tracking-wide mb-1">Paid</p>
        <p class="text-base sm:text-lg font-bold text-[#00B69B]">{{ $summary['paid_count'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 p-3 sm:p-4">
        <p class="text-[10px] sm:text-xs text-admin-text-muted uppercase tracking-wide mb-1">Partial</p>
        <p class="text-base sm:text-lg font-bold text-[#B45309]">{{ $summary['partial_count'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 p-3 sm:p-4">
        <p class="text-[10px] sm:text-xs text-admin-text-muted uppercase tracking-wide mb-1">Pending</p>
        <p class="text-base sm:text-lg font-bold text-[#C97B1C]">{{ $summary['pending_count'] }}</p>
    </div>
</div>

@if(session('success'))
    <div class="mb-4 p-3 bg-green-50 border border-green-300 text-green-700 rounded text-sm">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="mb-4 p-3 bg-red-50 border border-red-300 text-admin-red rounded text-sm">{{ session('error') }}</div>
@endif

{{-- Filter bar --}}
<form method="GET" action="{{ route('admin.payments') }}"
      class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 p-4 mb-6 flex items-center gap-4 flex-wrap">
    <div class="flex items-center gap-2 text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M3 6h18M7 12h10M11 18h2"/></svg>
        <span class="font-semibold">Filter By</span>
    </div>
    <input type="date" name="date" value="{{ $filters['date'] }}"
           class="border border-admin-border rounded-md px-3 py-2 text-sm bg-white focus:outline-none">
    <select name="payment_status" class="border border-admin-border rounded-md px-3 py-2 text-sm bg-white focus:outline-none">
        <option value="">All Statuses</option>
        @foreach($statuses as $k => $label)
            <option value="{{ $k }}" {{ $filters['payment_status'] === $k ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    <select name="payment_method" class="border border-admin-border rounded-md px-3 py-2 text-sm bg-white focus:outline-none capitalize">
        <option value="">All Methods</option>
        @foreach($methods as $m)
            <option value="{{ $m }}" {{ $filters['payment_method'] === $m ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $m)) }}</option>
        @endforeach
    </select>
    <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Search order #, name, email, reference"
           class="border border-admin-border rounded-md px-3 py-2 text-sm bg-white focus:outline-none flex-1 min-w-[240px]">
    <button type="submit" class="bg-admin-red text-white rounded-md px-5 py-2 text-sm font-medium hover:opacity-90">Apply</button>
    <a href="{{ route('admin.payments') }}" class="text-admin-red text-sm font-semibold flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M3 12a9 9 0 0 1 16-5.7L21 3M21 3v5h-5M21 12a9 9 0 0 1-16 5.7L3 21M3 21v-5h5"/></svg>
        Reset
    </a>
</form>

{{-- Payments table --}}
<div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 overflow-hidden">
    <div class="overflow-x-auto admin-scroll">
        <table class="w-full min-w-[1100px]">
            <thead>
                <tr class="border-b border-admin-border bg-admin-bg text-admin-text-muted text-sm">
                    <th class="text-left font-semibold py-4 px-6">ORDER #</th>
                    <th class="text-left font-semibold py-4 px-6">CUSTOMER</th>
                    <th class="text-left font-semibold py-4 px-6">METHOD</th>
                    <th class="text-left font-semibold py-4 px-6">REFERENCE</th>
                    <th class="text-right font-semibold py-4 px-6">TOTAL</th>
                    <th class="text-right font-semibold py-4 px-6">PAID</th>
                    <th class="text-right font-semibold py-4 px-6">BALANCE</th>
                    <th class="text-left font-semibold py-4 px-6">PAID AT</th>
                    <th class="text-left font-semibold py-4 px-6">STATUS</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($payments as $order)
                    @php
                        $c = $statusColors[$order->payment_status] ?? ['bg'=>'#E0E4EC','text'=>'#202224'];
                        $balance = max(0, (float) $order->total - (float) $order->amount_paid);
                    @endphp
                    <tr class="border-b border-admin-border align-top hover:bg-admin-bg transition">
                        <td class="py-4 px-6 font-mono font-semibold">
                            <button type="button" class="text-admin-red hover:underline payment-row-toggle" data-target="#pay-details-{{ $order->id }}">
                                {{ $order->order_number }}
                            </button>
                            <p class="text-xs text-admin-text-muted font-sans font-normal mt-1">{{ $order->created_at->format('d M Y') }}</p>
                        </td>
                        <td class="py-4 px-6">
                            <p class="font-medium">{{ $order->first_name }} {{ $order->last_name }}</p>
                            <p class="text-xs text-admin-text-muted">{{ $order->email }}</p>
                            <p class="text-xs text-admin-text-muted">{{ $order->phone }}</p>
                        </td>
                        <td class="py-4 px-6">
                            <p class="capitalize">{{ $order->payment_method ? str_replace('_', ' ', $order->payment_method) : '—' }}</p>
                        </td>
                        <td class="py-4 px-6 text-xs font-mono">{{ $order->payment_reference ?: '—' }}</td>
                        <td class="py-4 px-6 text-right font-semibold">Rs {{ number_format($order->total, 0) }}</td>
                        <td class="py-4 px-6 text-right text-[#00B69B] font-semibold">Rs {{ number_format($order->amount_paid, 0) }}</td>
                        <td class="py-4 px-6 text-right {{ $balance > 0 ? 'text-admin-red font-semibold' : 'text-admin-text-muted' }}">Rs {{ number_format($balance, 0) }}</td>
                        <td class="py-4 px-6 text-xs">
                            @if($order->paid_at)
                                {{ $order->paid_at->format('d M Y') }}<br>
                                <span class="text-admin-text-muted">{{ $order->paid_at->format('h:i A') }}</span>
                            @else
                                <span class="text-admin-text-muted">—</span>
                            @endif
                        </td>
                        <td class="py-4 px-6">
                            <span class="badge capitalize" style="background:{{ $c['bg'] }};color:{{ $c['text'] }}">
                                {{ $statuses[$order->payment_status] ?? ucfirst($order->payment_status) }}
                            </span>
                        </td>
                    </tr>
                    {{-- Expandable details row --}}
                    <tr id="pay-details-{{ $order->id }}" class="hidden bg-admin-bg border-b border-admin-border">
                        <td colspan="9" class="px-6 py-5">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <div>
                                    <h4 class="font-semibold mb-3 text-sm">Items</h4>
                                    <table class="w-full text-xs">
                                        <thead class="text-admin-text-muted">
                                            <tr>
                                                <th class="text-left py-2">Product</th>
                                                <th class="text-left py-2">SKU</th>
                                                <th class="text-right py-2">Qty</th>
                                                <th class="text-right py-2">Price</th>
                                                <th class="text-right py-2">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($order->items as $item)
                                                <tr class="border-t border-admin-border">
                                                    <td class="py-2">{{ $item->name }}</td>
                                                    <td class="py-2 font-mono">{{ $item->sku }}</td>
                                                    <td class="py-2 text-right">{{ $item->quantity }}</td>
                                                    <td class="py-2 text-right">Rs {{ number_format($item->price, 0) }}</td>
                                                    <td class="py-2 text-right">Rs {{ number_format($item->subtotal, 0) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div>
                                    <h4 class="font-semibold mb-3 text-sm">Payment Detail</h4>
                                    <dl class="text-xs space-y-1.5">
                                        <div class="flex justify-between">
                                            <dt class="text-admin-text-muted">Order total</dt>
                                            <dd class="font-semibold">Rs {{ number_format($order->total, 2) }}</dd>
                                        </div>
                                        <div class="flex justify-between">
                                            <dt class="text-admin-text-muted">Subtotal</dt>
                                            <dd>Rs {{ number_format($order->subtotal, 2) }}</dd>
                                        </div>
                                        <div class="flex justify-between">
                                            <dt class="text-admin-text-muted">Shipping</dt>
                                            <dd>Rs {{ number_format($order->shipping, 2) }}</dd>
                                        </div>
                                        @if((float) $order->discount > 0)
                                            <div class="flex justify-between">
                                                <dt class="text-admin-text-muted">Discount</dt>
                                                <dd>- Rs {{ number_format($order->discount, 2) }}</dd>
                                            </div>
                                        @endif
                                        <div class="flex justify-between border-t border-admin-border pt-1.5 mt-1.5">
                                            <dt class="text-admin-text-muted">Amount paid</dt>
                                            <dd class="font-semibold text-[#00B69B]">Rs {{ number_format($order->amount_paid, 2) }}</dd>
                                        </div>
                                        <div class="flex justify-between">
                                            <dt class="text-admin-text-muted">Balance due</dt>
                                            <dd class="font-semibold {{ $balance > 0 ? 'text-admin-red' : '' }}">Rs {{ number_format($balance, 2) }}</dd>
                                        </div>
                                        <div class="flex justify-between border-t border-admin-border pt-2 mt-2">
                                            <dt class="text-admin-text-muted">Payment method</dt>
                                            <dd class="capitalize">{{ $order->payment_method ? str_replace('_', ' ', $order->payment_method) : '—' }}</dd>
                                        </div>
                                        <div class="flex justify-between">
                                            <dt class="text-admin-text-muted">Reference</dt>
                                            <dd class="font-mono">{{ $order->payment_reference ?: '—' }}</dd>
                                        </div>
                                        <div class="flex justify-between">
                                            <dt class="text-admin-text-muted">Payment status</dt>
                                            <dd class="capitalize font-semibold" style="color:{{ $c['text'] }}">{{ $statuses[$order->payment_status] ?? ucfirst($order->payment_status) }}</dd>
                                        </div>
                                        <div class="flex justify-between">
                                            <dt class="text-admin-text-muted">Order status</dt>
                                            <dd class="capitalize">{{ $order->status }}</dd>
                                        </div>
                                        @if($order->paid_at)
                                            <div class="flex justify-between">
                                                <dt class="text-admin-text-muted">Paid on</dt>
                                                <dd>{{ $order->paid_at->format('d M Y, h:i A') }}</dd>
                                            </div>
                                        @endif
                                        @if($order->delivered_at)
                                            <div class="flex justify-between">
                                                <dt class="text-admin-text-muted">Delivered on</dt>
                                                <dd>{{ $order->delivered_at->format('d M Y, h:i A') }}</dd>
                                            </div>
                                        @endif
                                        @if($order->cancelled_at)
                                            <div class="flex justify-between">
                                                <dt class="text-admin-text-muted">Cancelled on</dt>
                                                <dd>{{ $order->cancelled_at->format('d M Y, h:i A') }}</dd>
                                            </div>
                                        @endif
                                        @if($order->payment_note)
                                            <div class="pt-2 mt-2 border-t border-admin-border">
                                                <dt class="text-admin-text-muted mb-1">Note</dt>
                                                <dd class="italic">{{ $order->payment_note }}</dd>
                                            </div>
                                        @endif
                                    </dl>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="py-12 text-center text-admin-text-muted">No payments match the current filters.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($payments->hasPages())
        <div class="px-6 py-4 border-t border-admin-border">
            {{ $payments->links() }}
        </div>
    @endif
</div>

<script>
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.payment-row-toggle');
    if (!btn) return;
    const target = document.querySelector(btn.dataset.target);
    if (target) target.classList.toggle('hidden');
});
</script>

@endsection