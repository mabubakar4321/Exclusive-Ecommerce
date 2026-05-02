@extends('admin.layouts.app', ['title' => 'Payment with Card - Exclusive Admin'])

@section('content')

<div class="flex items-center justify-between flex-wrap gap-3 mb-4 sm:mb-6">
    <div>
        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-admin-text">Payment with Card</h1>
        <p class="text-sm text-admin-text-muted mt-1">All orders paid via online payment methods (bank, wallet, etc.) — review the customer's proof and verify.</p>
    </div>
</div>

@if(session('success'))
    <div class="mb-4 bg-admin-green/10 border border-admin-green text-admin-green px-4 py-3 rounded-md text-sm">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="mb-4 bg-admin-red/10 border border-admin-red text-admin-red px-4 py-3 rounded-md text-sm">{{ session('error') }}</div>
@endif

{{-- Summary cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl p-5 border border-admin-border/50 shadow-admin-card">
        <p class="text-xs text-admin-text-muted font-semibold uppercase tracking-wider">Total Received</p>
        <p class="text-2xl font-bold mt-1">Rs {{ number_format($summary['total_received'], 0) }}</p>
        <p class="text-[11px] text-admin-text-muted mt-1">{{ $summary['paid_count'] }} paid · {{ $summary['partial_count'] }} partial</p>
    </div>
    <div class="bg-white rounded-xl p-5 border border-admin-border/50 shadow-admin-card">
        <p class="text-xs text-admin-text-muted font-semibold uppercase tracking-wider">Verified Revenue</p>
        <p class="text-2xl font-bold mt-1 text-admin-green">Rs {{ number_format($summary['total_revenue'], 0) }}</p>
    </div>
    <div class="bg-white rounded-xl p-5 border border-admin-border/50 shadow-admin-card">
        <p class="text-xs text-admin-text-muted font-semibold uppercase tracking-wider">Awaiting Verify</p>
        <p class="text-2xl font-bold mt-1 text-admin-orange">{{ $summary['pending_count'] }}</p>
    </div>
    <div class="bg-white rounded-xl p-5 border border-admin-border/50 shadow-admin-card">
        <p class="text-xs text-admin-text-muted font-semibold uppercase tracking-wider">Outstanding</p>
        <p class="text-2xl font-bold mt-1">Rs {{ number_format($summary['outstanding'], 0) }}</p>
    </div>
</div>

{{-- Filters --}}
<form method="GET" action="{{ route('admin.online-payments') }}" class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 p-4 mb-5">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-admin-text-muted mb-1">Search</label>
            <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Order #, customer, reference, sender..."
                   class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
        </div>
        <div>
            <label class="block text-xs font-semibold text-admin-text-muted mb-1">Method</label>
            <select name="payment_method_id" class="w-full border border-admin-border rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                <option value="">All methods</option>
                @foreach($methods as $m)
                    <option value="{{ $m->id }}" {{ (int) $filters['payment_method_id'] === $m->id ? 'selected' : '' }}>
                        {{ $m->account_type }}{{ $m->bank_name ? ' — '.$m->bank_name : '' }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-admin-text-muted mb-1">Status</label>
            <div class="flex gap-2">
                <select name="payment_status" class="flex-1 border border-admin-border rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                    <option value="">All</option>
                    @foreach($statuses as $code => $label)
                        <option value="{{ $code }}" {{ $filters['payment_status'] === $code ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-admin-primary hover:bg-admin-primary-hover text-white text-sm font-semibold px-4 py-2 rounded-md">Filter</button>
            </div>
        </div>
    </div>
</form>

<div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-admin-bg text-admin-text-muted uppercase text-xs">
                <tr>
                    <th class="px-5 py-4 text-left font-semibold">Order</th>
                    <th class="px-5 py-4 text-left font-semibold">Customer</th>
                    <th class="px-5 py-4 text-left font-semibold">Method</th>
                    <th class="px-5 py-4 text-left font-semibold">Reference</th>
                    <th class="px-5 py-4 text-left font-semibold">Sender</th>
                    <th class="px-5 py-4 text-left font-semibold">Amount</th>
                    <th class="px-5 py-4 text-left font-semibold">Proof</th>
                    <th class="px-5 py-4 text-left font-semibold">Status</th>
                    <th class="px-5 py-4 text-right font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $order)
                    @php
                        $statusMap = [
                            'pending'   => ['bg' => '#FFA75626', 'text' => '#FFA756'],
                            'partial'   => ['bg' => '#6226EF1A', 'text' => '#6226EF'],
                            'paid'      => ['bg' => '#00B69B26', 'text' => '#00B69B'],
                            'cancelled' => ['bg' => '#EF38261A', 'text' => '#EF3826'],
                        ];
                        $st = $statusMap[$order->payment_status] ?? ['bg' => '#E5E7EB', 'text' => '#6B7280'];
                        $proofUrl = $order->payment_proof ? asset('storage/'.$order->payment_proof) : null;
                    @endphp
                    <tr class="border-t border-admin-border/60 hover:bg-admin-bg/40 transition">
                        <td class="px-5 py-4">
                            <p class="font-semibold text-admin-text">{{ $order->order_number }}</p>
                            <p class="text-xs text-admin-text-muted">{{ $order->created_at->format('d M Y · h:i A') }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-medium">{{ trim($order->first_name.' '.$order->last_name) }}</p>
                            <p class="text-xs text-admin-text-muted">{{ $order->phone }}</p>
                        </td>
                        <td class="px-5 py-4">
                            @if($order->paymentMethod)
                                <p class="font-medium">{{ $order->paymentMethod->account_type }}</p>
                                @if($order->paymentMethod->bank_name)
                                    <p class="text-xs text-admin-text-muted">{{ $order->paymentMethod->bank_name }}</p>
                                @endif
                            @else
                                <code class="text-xs">{{ $order->payment_method }}</code>
                            @endif
                        </td>
                        <td class="px-5 py-4 font-mono text-xs">{{ $order->payment_reference ?: '—' }}</td>
                        <td class="px-5 py-4 text-xs">
                            <p>{{ $order->sender_name ?: '—' }}</p>
                            <p class="text-admin-text-muted">{{ $order->sender_phone ?: '' }}</p>
                        </td>
                        <td class="px-5 py-4 font-semibold">Rs {{ number_format($order->total, 0) }}</td>
                        <td class="px-5 py-4">
                            @if($proofUrl)
                                <a href="{{ $proofUrl }}" target="_blank" class="block group relative">
                                    <img src="{{ $proofUrl }}" alt="proof" class="w-14 h-14 object-cover rounded-md border border-admin-border/60 group-hover:opacity-80 transition">
                                </a>
                            @else
                                <span class="text-xs text-admin-text-muted">No proof</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <span class="badge capitalize" style="background:{{ $st['bg'] }};color:{{ $st['text'] }}">{{ $statuses[$order->payment_status] ?? $order->payment_status }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-end gap-2">
                                @if($order->payment_status !== 'paid' && $order->payment_status !== 'cancelled')
                                    <form action="{{ route('admin.online-payments.verify', $order) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Verify payment for {{ $order->order_number }}?');">
                                        @csrf
                                        <button type="submit" class="text-xs px-3 py-1.5 rounded-md bg-admin-green/10 text-admin-green font-semibold hover:bg-admin-green hover:text-white transition">
                                            Verify
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.online-payments.reject', $order) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Reject this payment? The order will be marked as cancelled.');">
                                        @csrf
                                        <button type="submit" class="text-xs px-3 py-1.5 rounded-md bg-admin-red/10 text-admin-red font-semibold hover:bg-admin-red hover:text-white transition">
                                            Reject
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-admin-text-muted">No action</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-6 py-14 text-center text-admin-text-muted">
                            No online payments yet. Customers who pay via a configured payment method will show up here.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($payments->hasPages())
        <div class="px-5 py-3 border-t border-admin-border/60">
            {{ $payments->links() }}
        </div>
    @endif
</div>

@endsection
