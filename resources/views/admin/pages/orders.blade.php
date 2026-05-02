@extends('admin.layouts.app', ['title' => 'Order Lists - DashStack'])

@section('content')

@php
    $statusColors = [
        'pending'   => ['bg'=>'#FFA7561A','text'=>'#C97B1C'],
        'verified'  => ['bg'=>'#6226EF1A','text'=>'#6226EF'],
        'delivered' => ['bg'=>'#00B69B1A','text'=>'#00B69B'],
        'cancelled' => ['bg'=>'#EF38261A','text'=>'#EF3826'],
    ];
    $approvalColors = [
        'pending'   => ['bg'=>'#FFA7561A','text'=>'#C97B1C'],
        'approved'  => ['bg'=>'#00B69B1A','text'=>'#00B69B'],
        'rejected'  => ['bg'=>'#EF38261A','text'=>'#EF3826'],
    ];
@endphp

<div class="flex items-center justify-between mb-4 sm:mb-6 flex-wrap gap-3 sm:gap-4">
    <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-admin-text">Order Lists</h1>
    <p class="text-xs sm:text-sm text-admin-text-muted">Total: <span class="font-semibold text-admin-text">{{ $orders->total() }}</span></p>
</div>

@if(session('success'))
    <div class="mb-4 p-3 bg-green-50 border border-green-300 text-green-700 rounded text-sm">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="mb-4 p-3 bg-red-50 border border-red-300 text-admin-red rounded text-sm">{{ session('error') }}</div>
@endif

{{-- Filter bar --}}
<form method="GET" action="{{ route('admin.orders') }}"
      class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 p-3 sm:p-4 mb-4 sm:mb-6 flex items-center gap-2 sm:gap-4 flex-wrap">
    <div class="flex items-center gap-2 text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M3 6h18M7 12h10M11 18h2"/></svg>
        <span class="font-semibold">Filter By</span>
    </div>
    <input type="date" name="date" value="{{ $filters['date'] }}"
           class="border border-admin-border rounded-md px-3 py-2 text-sm bg-white focus:outline-none">
    <select name="status" class="border border-admin-border rounded-md px-3 py-2 text-sm bg-white focus:outline-none">
        <option value="">All Statuses</option>
        @foreach($statuses as $k => $label)
            <option value="{{ $k }}" {{ $filters['status'] === $k ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Search order #, name, email, phone"
           class="border border-admin-border rounded-md px-3 py-2 text-sm bg-white focus:outline-none flex-1 min-w-[220px]">
    <button type="submit" class="bg-admin-red text-white rounded-md px-5 py-2 text-sm font-medium hover:opacity-90">Apply</button>
    <a href="{{ route('admin.orders') }}" class="text-admin-red text-sm font-semibold flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M3 12a9 9 0 0 1 16-5.7L21 3M21 3v5h-5M21 12a9 9 0 0 1-16 5.7L3 21M3 21v-5h5"/></svg>
        Reset
    </a>
</form>

{{-- Orders table --}}
<div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 overflow-hidden">
    <div class="overflow-x-auto admin-scroll">
        <table class="w-full min-w-[1300px]">
            <thead>
                <tr class="border-b border-admin-border bg-admin-bg text-admin-text-muted text-sm">
                    <th class="text-left font-semibold py-4 px-6">ORDER #</th>
                    <th class="text-left font-semibold py-4 px-6">CUSTOMER</th>
                    <th class="text-left font-semibold py-4 px-6">ADDRESS</th>
                    <th class="text-left font-semibold py-4 px-6">ITEMS</th>
                    <th class="text-left font-semibold py-4 px-6">TOTAL</th>
                    <th class="text-left font-semibold py-4 px-6">PAYMENT METHOD</th>
                    <th class="text-left font-semibold py-4 px-6">APPROVAL</th>
                    <th class="text-left font-semibold py-4 px-6">STATUS</th>
                    <th class="text-left font-semibold py-4 px-6">ACTIONS</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($orders as $order)
                    @php
                        $c = $statusColors[$order->status] ?? ['bg'=>'#E0E4EC','text'=>'#202224'];
                        $disableDeliver = $order->status === 'cancelled' || $order->status === 'delivered';
                        $disableCancel  = in_array($order->status, ['delivered', 'cancelled'], true);
                    @endphp
                    <tr class="border-b border-admin-border align-top hover:bg-admin-bg transition">
                        <td class="py-4 px-6 font-mono font-semibold">
                            <button type="button" class="text-admin-red hover:underline order-row-toggle" data-target="#details-{{ $order->id }}">
                                {{ $order->order_number }}
                            </button>
                        </td>
                        <td class="py-4 px-6">
                            <p class="font-medium">{{ $order->first_name }} {{ $order->last_name }}</p>
                            <p class="text-xs text-admin-text-muted">{{ $order->email }}</p>
                            <p class="text-xs text-admin-text-muted">{{ $order->phone }}</p>
                        </td>
                        <td class="py-4 px-6 text-xs">
                            <p>{{ $order->street_address }}{{ $order->apartment ? ', '.$order->apartment : '' }}</p>
                            <p>{{ $order->town_city }}{{ $order->postal_code ? ', '.$order->postal_code : '' }}</p>
                        </td>
                        <td class="py-4 px-6">{{ $order->items->sum('quantity') }}</td>
                        <td class="py-4 px-6 font-semibold">Rs {{ number_format($order->total, 0) }}</td>
                        <td class="py-4 px-6">
                            <div class="text-sm">
                                <p class="font-medium">{{ $order->paymentMethod?->account_type ?? ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                                <p class="text-xs text-admin-text-muted">{{ $order->paymentMethod?->name ?? '—' }}</p>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            @php
                                $ac = $approvalColors[$order->approval_status] ?? ['bg'=>'#E0E4EC','text'=>'#202224'];
                            @endphp
                            <span class="badge capitalize" style="background:{{ $ac['bg'] }};color:{{ $ac['text'] }}">
                                {{ $order->approval_status }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="badge capitalize" style="background:{{ $c['bg'] }};color:{{ $c['text'] }}">
                                {{ $statuses[$order->status] ?? $order->status }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-2 flex-wrap">
                                @if($order->approval_status === 'pending')
                                    <button type="button"
                                            class="approve-btn text-xs px-2 py-1 rounded border border-admin-green text-admin-green hover:bg-admin-green hover:text-white transition"
                                            data-order-id="{{ $order->id }}"
                                            data-order-number="{{ $order->order_number }}">
                                        Approve
                                    </button>
                                    <button type="button"
                                            class="reject-btn text-xs px-2 py-1 rounded border border-admin-red text-admin-red hover:bg-admin-red hover:text-white transition"
                                            data-order-id="{{ $order->id }}"
                                            data-order-number="{{ $order->order_number }}">
                                        Reject
                                    </button>
                                @elseif($order->approval_status === 'approved')
                                    <span class="text-xs text-admin-green font-semibold">✓ Approved</span>
                                @else
                                    <span class="text-xs text-admin-red font-semibold">✗ Rejected</span>
                                @endif
                                @if(!$disableDeliver && $order->status !== 'delivered')
                                    @if($order->status !== 'verified')
                                        <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="verified">
                                            <button type="submit" class="text-xs px-2 py-1 rounded border border-[#6226EF] text-[#6226EF] hover:bg-[#6226EF] hover:text-white transition">
                                                Mark Processing
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Mark {{ $order->order_number }} as delivered?');">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="delivered">
                                        <button type="submit" class="text-xs px-2 py-1 rounded border border-[#00B69B] text-[#00B69B] hover:bg-[#00B69B] hover:text-white transition">
                                            Mark Delivered
                                        </button>
                                    </form>
                                @endif
                                @if(!$disableCancel)
                                    <form action="{{ route('admin.orders.cancel', $order) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Cancel {{ $order->order_number }}? Stock will be restored.');">
                                        @csrf
                                        <button type="submit" class="text-xs px-2 py-1 rounded border border-admin-red text-admin-red hover:bg-admin-red hover:text-white transition">
                                            Cancel
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    {{-- Expandable details row --}}
                    <tr id="details-{{ $order->id }}" class="hidden bg-admin-bg border-b border-admin-border">
                        <td colspan="10" class="px-6 py-5">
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
                                    <h4 class="font-semibold mb-3 text-sm">Summary</h4>
                                    <dl class="text-xs space-y-2">
                                        <div class="flex justify-between"><dt class="text-admin-text-muted">Subtotal</dt><dd>Rs {{ number_format($order->subtotal, 0) }}</dd></div>
                                        <div class="flex justify-between"><dt class="text-admin-text-muted">Shipping</dt><dd>{{ (float) $order->shipping > 0 ? 'Rs '.number_format($order->shipping, 0) : 'Free' }}</dd></div>
                                        @if((float) $order->discount > 0)
                                            <div class="flex justify-between"><dt class="text-admin-text-muted">Discount</dt><dd>- Rs {{ number_format($order->discount, 0) }}</dd></div>
                                        @endif
                                        <div class="flex justify-between font-semibold pt-2 border-t border-admin-border"><dt>Total</dt><dd>Rs {{ number_format($order->total, 0) }}</dd></div>
                                        <div class="flex justify-between"><dt class="text-admin-text-muted">Amount Paid</dt><dd>Rs {{ number_format($order->amount_paid, 0) }}</dd></div>
                                        @if($order->payment_reference)
                                            <div class="flex justify-between"><dt class="text-admin-text-muted">Ref</dt><dd class="font-mono">{{ $order->payment_reference }}</dd></div>
                                        @endif
                                        @if($order->payment_note)
                                            <div><dt class="text-admin-text-muted">Note</dt><dd>{{ $order->payment_note }}</dd></div>
                                        @endif
                                        @if($order->notes)
                                            <div class="pt-2 border-t border-admin-border"><dt class="text-admin-text-muted">Customer Notes</dt><dd>{{ $order->notes }}</dd></div>
                                        @endif
                                        <div class="flex justify-between text-admin-text-muted pt-2 border-t border-admin-border">
                                            <dt>Verified</dt><dd>{{ $order->verified_at ? $order->verified_at->format('d M Y h:i A') : '—' }}</dd>
                                        </div>
                                        <div class="flex justify-between text-admin-text-muted">
                                            <dt>Delivered</dt><dd>{{ $order->delivered_at ? $order->delivered_at->format('d M Y h:i A') : '—' }}</dd>
                                        </div>
                                        <div class="flex justify-between text-admin-text-muted">
                                            <dt>Cancelled</dt><dd>{{ $order->cancelled_at ? $order->cancelled_at->format('d M Y h:i A') : '—' }}</dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="text-center py-10 text-admin-text-muted">No orders match the current filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="flex items-center justify-between p-4 border-t border-admin-border flex-wrap gap-4">
        <p class="text-sm text-admin-text-muted">
            Showing {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }}
        </p>
        <div>
            {{ $orders->onEachSide(1)->links() }}
        </div>
    </div>
</div>

{{-- Approve Modal --}}
<div id="approveBackdrop" class="fixed inset-0 bg-black/50 z-40 hidden"></div>
<div id="approveModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md">
        <div class="flex items-center justify-between px-6 py-4 border-b border-admin-border">
            <div>
                <h3 class="text-lg font-semibold">Approve Order</h3>
                <p class="text-xs text-admin-text-muted">Order <span id="approveOrderNumber" class="font-mono font-semibold"></span></p>
            </div>
        </div>
        <form id="approveForm" method="POST" action="">
            @csrf
            <div class="p-6">
                <p class="text-sm text-admin-text-muted mb-4">Are you sure you want to approve this order? The customer will be notified.</p>
            </div>
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-admin-border">
                <button type="button" id="approveCancel" class="px-4 py-2 rounded border border-admin-border text-sm font-semibold text-admin-text hover:bg-admin-bg transition">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 rounded bg-admin-green text-white text-sm font-semibold hover:opacity-90 transition">
                    Approve
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Reject Modal --}}
<div id="rejectBackdrop" class="fixed inset-0 bg-black/50 z-40 hidden"></div>
<div id="rejectModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md">
        <div class="flex items-center justify-between px-6 py-4 border-b border-admin-border">
            <div>
                <h3 class="text-lg font-semibold">Reject Order</h3>
                <p class="text-xs text-admin-text-muted">Order <span id="rejectOrderNumber" class="font-mono font-semibold"></span></p>
            </div>
        </div>
        <form id="rejectForm" method="POST" action="">
            @csrf
            <div class="p-6 space-y-4">
                <p class="text-sm text-admin-text-muted">Please provide a reason for rejecting this order.</p>
                <textarea name="rejection_reason" required placeholder="Reason for rejection..." maxlength="1000"
                          class="w-full border border-admin-border rounded-md px-4 py-3 text-sm focus:outline-none focus:border-admin-red resize-none"
                          rows="4"></textarea>
            </div>
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-admin-border">
                <button type="button" id="rejectCancel" class="px-4 py-2 rounded border border-admin-border text-sm font-semibold text-admin-text hover:bg-admin-bg transition">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 rounded bg-admin-red text-white text-sm font-semibold hover:opacity-90 transition">
                    Reject
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Payment modal --}}
<div id="paymentModalBackdrop" class="fixed inset-0 bg-black/50 z-40 hidden"></div>
<div id="paymentModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg">
        <form id="paymentForm" method="POST" action="">
            @csrf
            <div class="flex items-center justify-between px-6 py-4 border-b border-admin-border">
                <div>
                    <h3 class="text-lg font-semibold">Record Payment & Deliver</h3>
                    <p class="text-xs text-admin-text-muted">Order <span id="pmOrderNumber" class="font-mono font-semibold"></span></p>
                </div>
                <button type="button" id="pmClose" class="w-8 h-8 rounded hover:bg-admin-bg flex items-center justify-center" aria-label="Close">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" d="M6 6l12 12M6 18 18 6"/></svg>
                </button>
            </div>

            <div class="p-6 space-y-4">
                <div class="flex items-center justify-between p-3 bg-admin-bg rounded text-sm">
                    <span class="text-admin-text-muted">Order Total</span>
                    <span class="font-semibold">Rs <span id="pmOrderTotal">0</span></span>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Amount Received <span class="text-admin-red">*</span></label>
                    <input type="number" name="amount_paid" id="pmAmount" step="0.01" min="0" required
                           class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:border-admin-red">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Payment Method <span class="text-admin-red">*</span></label>
                    <select name="payment_method" id="pmMethod" required
                            class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:border-admin-red">
                        <option value="cod">Cash on Delivery</option>
                        <option value="cash">Cash</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="card">Credit / Debit Card</option>
                        <option value="jazz_cash">JazzCash</option>
                        <option value="easypaisa">EasyPaisa</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Reference / Txn ID</label>
                    <input type="text" name="payment_reference" id="pmReference"
                           class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:border-admin-red">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Note</label>
                    <textarea name="payment_note" id="pmNote" rows="2"
                              class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:border-admin-red"></textarea>
                </div>
            </div>

            <div class="px-6 py-4 border-t border-admin-border flex items-center justify-end gap-3">
                <button type="button" id="pmCancel" class="px-4 py-2 text-sm rounded border border-admin-border hover:bg-admin-bg">Cancel</button>
                <button type="submit" class="px-5 py-2 text-sm rounded bg-[#00B69B] text-white hover:opacity-90">
                    Confirm Delivery
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
(function(){
    // Expand / collapse detail rows
    document.querySelectorAll('.order-row-toggle').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = document.querySelector(btn.dataset.target);
            if (target) target.classList.toggle('hidden');
        });
    });

    // Payment modal
    const backdrop = document.getElementById('paymentModalBackdrop');
    const modal    = document.getElementById('paymentModal');
    const form     = document.getElementById('paymentForm');
    const numEl    = document.getElementById('pmOrderNumber');
    const totalEl  = document.getElementById('pmOrderTotal');
    const amountEl = document.getElementById('pmAmount');
    const methodEl = document.getElementById('pmMethod');

    function openModal(btn) {
        form.action = btn.dataset.action;
        numEl.textContent = btn.dataset.orderNumber;
        const total = parseFloat(btn.dataset.orderTotal || '0');
        const paid  = parseFloat(btn.dataset.orderPaid  || '0');
        totalEl.textContent = Math.round(total).toLocaleString();
        amountEl.value = (paid > 0 ? paid : total).toFixed(2);
        if (btn.dataset.paymentMethod) {
            const opt = [...methodEl.options].find(o => o.value === btn.dataset.paymentMethod);
            if (opt) methodEl.value = btn.dataset.paymentMethod;
        }
        backdrop.classList.remove('hidden');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        backdrop.classList.add('hidden');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        form.reset();
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.deliver-btn').forEach(btn => {
        btn.addEventListener('click', () => openModal(btn));
    });
    document.getElementById('pmClose').addEventListener('click', closeModal);
    document.getElementById('pmCancel').addEventListener('click', closeModal);
    backdrop.addEventListener('click', closeModal);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
})();

{{-- Approve/Reject modals --}}
(function () {
    const approveModal = document.getElementById('approveModal');
    const rejectModal = document.getElementById('rejectModal');
    const approveBackdrop = document.getElementById('approveBackdrop');
    const rejectBackdrop = document.getElementById('rejectBackdrop');
    const approveForm = document.getElementById('approveForm');
    const rejectForm = document.getElementById('rejectForm');
    let currentOrderId = null;

    function openApproveModal(orderId, orderNumber) {
        currentOrderId = orderId;
        document.getElementById('approveOrderNumber').textContent = orderNumber;
        approveForm.action = `/admin/orders/${orderId}/approve`;
        approveModal.classList.remove('hidden');
        approveModal.classList.add('flex');
        approveBackdrop.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function openRejectModal(orderId, orderNumber) {
        currentOrderId = orderId;
        document.getElementById('rejectOrderNumber').textContent = orderNumber;
        rejectForm.action = `/admin/orders/${orderId}/reject`;
        rejectModal.classList.remove('hidden');
        rejectModal.classList.add('flex');
        rejectBackdrop.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeApproveModal() {
        approveModal.classList.add('hidden');
        approveModal.classList.remove('flex');
        approveBackdrop.classList.add('hidden');
        currentOrderId = null;
        document.body.style.overflow = '';
    }

    function closeRejectModal() {
        rejectModal.classList.add('hidden');
        rejectModal.classList.remove('flex');
        rejectBackdrop.classList.add('hidden');
        rejectForm.reset();
        currentOrderId = null;
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.approve-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const orderId = btn.dataset.orderId;
            const orderNumber = btn.dataset.orderNumber;
            openApproveModal(orderId, orderNumber);
        });
    });

    document.querySelectorAll('.reject-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const orderId = btn.dataset.orderId;
            const orderNumber = btn.dataset.orderNumber;
            openRejectModal(orderId, orderNumber);
        });
    });

    document.getElementById('approveCancel').addEventListener('click', closeApproveModal);
    document.getElementById('rejectCancel').addEventListener('click', closeRejectModal);
    approveBackdrop.addEventListener('click', closeApproveModal);
    rejectBackdrop.addEventListener('click', closeRejectModal);
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            closeApproveModal();
            closeRejectModal();
        }
    });
})();
</script>
@endpush

@endsection