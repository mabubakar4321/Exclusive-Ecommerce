@extends('frontend.layouts.app')

@section('content')

@include('frontend.components.breadcrumb', [
    'items' => [
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Cart', 'url' => route('cart')],
        ['label' => 'Checkout'],
    ]
])

@php
    $user = auth()->user();
@endphp

<section class="max-w-[1200px] mx-auto px-4 pb-16 sm:pb-24 lg:pb-32">

    @if(session('error'))
        <div class="mb-6 sm:mb-8 p-4 bg-red-50 border border-exclusive-red text-exclusive-red rounded text-sm">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('checkout.post') }}" method="POST" id="checkout-form">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 sm:gap-12 lg:gap-16">
            {{-- Billing Details --}}
            <div>
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-medium mb-6 sm:mb-10 lg:mb-12 tracking-wider">Billing Details</h1>

                <div class="space-y-5 sm:space-y-8">
                    @php
                        $prefillName = trim(($user->first_name ?? '').' '.($user->last_name ?? '')) ?: ($user->name ?? '');
                    @endphp
                    <div>
                        <label class="block text-base text-text-2 mb-2">Full Name<span class="text-exclusive-red">*</span></label>
                        <input type="text" name="full_name"
                               value="{{ old('full_name', $prefillName) }}"
                               class="input-field @error('full_name') !outline-1 !outline-exclusive-red @enderror">
                        @error('full_name') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-base text-text-2 mb-2">Street Address<span class="text-exclusive-red">*</span></label>
                        <input type="text" name="street_address"
                               value="{{ old('street_address', $user->address ?? '') }}"
                               class="input-field @error('street_address') !outline-1 !outline-exclusive-red @enderror">
                        @error('street_address') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-base text-text-2 mb-2">Apartment, floor, etc. (optional)</label>
                        <input type="text" name="apartment" value="{{ old('apartment') }}" class="input-field">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-base text-text-2 mb-2">Town/City<span class="text-exclusive-red">*</span></label>
                            <input type="text" name="town_city"
                                   value="{{ old('town_city', $user->city ?? '') }}"
                                   class="input-field @error('town_city') !outline-1 !outline-exclusive-red @enderror">
                            @error('town_city') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-base text-text-2 mb-2">Postal Code</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="input-field">
                        </div>
                    </div>

                    <div>
                        <label class="block text-base text-text-2 mb-2">Phone Number<span class="text-exclusive-red">*</span></label>
                        <input type="tel" name="phone"
                               value="{{ old('phone', $user->phone ?? '') }}"
                               class="input-field @error('phone') !outline-1 !outline-exclusive-red @enderror">
                        @error('phone') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-base text-text-2 mb-2">Email Address<span class="text-exclusive-red">*</span></label>
                        <input type="email" name="email"
                               value="{{ old('email', $user->email ?? '') }}"
                               class="input-field @error('email') !outline-1 !outline-exclusive-red @enderror">
                        @error('email') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-base text-text-2 mb-2">Order Notes (optional)</label>
                        <textarea name="notes" rows="3" class="input-field">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Order summary --}}
            <div class="lg:pt-20">
                <div class="space-y-4 sm:space-y-6 mb-6 border border-stroke rounded p-4 sm:p-6">
                    @foreach($items as $row)
                        @php
                            $p = $row['product'];
                            $img = !empty($p->images) ? asset('storage/'.$p->images[0]) : '';
                        @endphp
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-4 min-w-0">
                                <div class="w-14 h-14 flex-shrink-0 bg-secondary rounded flex items-center justify-center overflow-hidden">
                                    @if($img)
                                        <img src="{{ $img }}" alt="{{ $p->name }}" class="max-w-full max-h-full object-contain">
                                    @else
                                        <div class="w-8 h-8 bg-gray-300 rounded"></div>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium truncate">{{ $p->name }}</p>
                                    <p class="text-xs text-text-2">Qty: {{ $row['qty'] }}</p>
                                </div>
                            </div>
                            <span class="text-base whitespace-nowrap">Rs {{ number_format($row['subtotal'], 0) }}</span>
                        </div>
                    @endforeach
                </div>

                {{-- Totals --}}
                <div class="space-y-4 py-4">
                    <div class="flex justify-between border-b border-stroke pb-4">
                        <span>Subtotal:</span>
                        <span id="subtotalAmount">Rs {{ number_format($subtotal, 0) }}</span>
                    </div>
                    <div class="flex justify-between border-b border-stroke pb-4">
                        <span>Shipping:</span>
                        <span>Free</span>
                    </div>
                    <div class="flex justify-between border-b border-stroke pb-4">
                        <span>Discount:</span>
                        <span id="discountAmount">Rs 0</span>
                    </div>
                    <div class="flex justify-between pb-4 font-semibold">
                        <span>Total:</span>
                        <span id="totalAmount">Rs {{ number_format($total, 0) }}</span>
                    </div>
                </div>

                {{-- Coupon Button (visible only when cart has 3 or more items) --}}
                @php $totalQty = $items->sum('qty'); @endphp
                <div class="mb-6">
                    @if($totalQty >= 3)
                        <button type="button" id="openCouponBtn" class="w-full btn-primary !bg-gray-600 hover:!bg-gray-700">
                            Apply Coupon Code
                        </button>
                    @else
                        <div class="w-full text-center bg-secondary-2 border border-stroke rounded p-4 text-sm text-text-2">
                            Add <span class="font-semibold text-black">{{ 3 - $totalQty }}</span> more {{ (3 - $totalQty) === 1 ? 'item' : 'items' }} to unlock coupon discounts.
                        </div>
                    @endif
                    <input type="hidden" id="appliedCouponCode" name="coupon_code" value="">
                </div>

                {{-- Payment method: COD only --}}
                <div class="space-y-4 my-6">
                    <p class="text-base font-medium">Payment Method</p>
                    <label class="flex items-center gap-4 cursor-pointer border border-stroke rounded px-4 py-3 bg-secondary-2">
                        <input type="radio" name="payment_method" value="cod" checked class="w-5 h-5 accent-exclusive-red">
                        <div>
                            <span class="text-base block">Cash on Delivery</span>
                            <span class="text-xs text-text-2">Pay in cash when your order arrives.</span>
                        </div>
                    </label>
                    @if (false)
                        {{-- Other payment methods kept for future use --}}
                        <label class="flex items-center justify-between cursor-pointer">
                            <div class="flex items-center gap-4">
                                <input type="radio" name="payment_method" value="bank" class="w-5 h-5 accent-black">
                                <span class="text-base">Bank</span>
                            </div>
                        </label>
                    @endif
                </div>

                @if (false)
                    {{-- Coupon code (temporarily disabled) --}}
                    <div class="flex gap-4 flex-wrap mb-10">
                        <input type="text" name="coupon_code" placeholder="Coupon Code"
                               class="flex-1 border border-black rounded px-6 py-4 text-base min-w-[200px] focus:outline-none">
                        <button type="button" class="bg-exclusive-red text-white px-10 py-4 rounded font-medium hover:bg-exclusive-red-hover">Apply Coupon</button>
                    </div>
                @endif

                <button type="submit" class="btn-primary w-full md:w-auto !py-3 sm:!py-4 text-sm sm:text-base">Place Order</button>
            </div>
        </div>
    </form>
</section>

{{-- Coupon Modal --}}
<div id="couponModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4 py-6 overflow-y-auto">
    <div class="bg-white w-full max-w-2xl rounded-lg shadow-lg">
        <div class="flex items-center justify-between px-6 py-4 border-b border-stroke">
            <h2 class="text-xl font-semibold">Apply Coupon Code</h2>
            <button type="button" id="closeCouponModal" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>

        <div class="p-6 max-h-[60vh] overflow-y-auto">
            {{-- Already-applied state (toggled via JS when a coupon is active) --}}
            <div id="couponAppliedView" class="hidden">
                <div class="rounded-xl border border-green-200 bg-green-50 p-5 sm:p-6">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div class="min-w-0">
                            <p class="font-semibold text-green-800">Coupon already applied</p>
                            <p class="text-sm text-green-700 mt-1">
                                You've already used a coupon on this order. Remove it first if you want to try a different one.
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 flex items-center justify-between gap-3 bg-white rounded-lg border border-green-200 p-4">
                        <div class="min-w-0">
                            <p class="text-xs uppercase tracking-wide text-text-2 font-semibold">Active Code</p>
                            <p class="font-mono font-semibold text-exclusive-red text-lg break-all" id="appliedCouponCodeLabel">—</p>
                            <p class="text-sm text-text-2 mt-0.5">You saved <span class="font-semibold text-black" id="appliedCouponSavings">Rs 0</span></p>
                        </div>
                        <button type="button" id="removeCouponBtn"
                                class="inline-flex items-center gap-1.5 text-sm font-semibold text-exclusive-red border border-exclusive-red/40 hover:bg-exclusive-red hover:text-white px-3 py-2 rounded-md transition flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14Z"/></svg>
                            Remove
                        </button>
                    </div>
                </div>
            </div>

            {{-- Default selection view --}}
            <div id="couponSelectionView">
            {{-- Available Coupons --}}
            @if($assignedCoupons->isNotEmpty())
                <div class="mb-6">
                    <h3 class="text-base font-semibold mb-4">Your Available Coupons</h3>
                    <div class="space-y-3">
                        @foreach($assignedCoupons as $coupon)
                            <div class="border border-stroke rounded-lg p-4 hover:bg-secondary-2 cursor-pointer transition coupon-copy-row"
                                 data-code="{{ $coupon->code }}">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex-1 min-w-0">
                                        <p class="font-mono font-semibold text-exclusive-red text-lg">{{ $coupon->code }}</p>
                                        <p class="text-sm text-text-2 mt-1">Discount: <span class="font-semibold">Rs {{ number_format($coupon->fixed_price, 0) }}</span></p>
                                        @if($coupon->valid_to)
                                            <p class="text-xs text-gray-500 mt-1">Valid until {{ $coupon->valid_to->format('d M Y') }}</p>
                                        @endif
                                    </div>
                                    <button type="button" class="coupon-copy-btn inline-flex items-center gap-1.5 text-xs font-semibold text-exclusive-red border border-exclusive-red/30 hover:bg-exclusive-red hover:text-white px-3 py-1.5 rounded-md transition flex-shrink-0">
                                        <svg class="w-3.5 h-3.5 copy-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2" stroke-width="1.8"/><path stroke-width="1.8" d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                        <span class="copy-label">Copy</span>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="border-t border-stroke pt-6">
                    <h3 class="text-base font-semibold mb-4">Or Enter Code Manually</h3>
                </div>
            @else
                <p class="text-center text-text-2 mb-6">No coupons available for you at the moment.</p>
            @endif

            {{-- Manual Coupon Code Input --}}
            <div class="mt-6">
                <label class="block text-sm font-medium mb-2">Coupon Code</label>
                <input type="text" id="manualCouponInput" placeholder="Enter coupon code"
                       class="w-full border border-stroke rounded px-4 py-2 text-base focus:outline-none focus:ring-2 focus:ring-exclusive-red/30">
                <button type="button" id="applyManualCouponBtn" class="w-full mt-3 bg-exclusive-red hover:bg-exclusive-red/90 text-white font-semibold py-2 rounded transition">
                    Apply Code
                </button>
            </div>
            </div> {{-- /couponSelectionView --}}
        </div>

        <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-stroke">
            <button type="button" id="closeCouponModalBtn" class="px-6 py-2 border border-stroke rounded hover:bg-secondary-2 transition">
                Close
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function() {
    const subtotal = {{ $subtotal }};
    let appliedDiscount = 0;
    let appliedCouponCode = '';

    const couponModal = document.getElementById('couponModal');
    const openCouponBtn = document.getElementById('openCouponBtn');
    const closeCouponModal = document.getElementById('closeCouponModal');
    const closeCouponModalBtn = document.getElementById('closeCouponModalBtn');
    const appliedCouponInput = document.getElementById('appliedCouponCode');
    const manualCouponInput = document.getElementById('manualCouponInput');
    const applyManualCouponBtn = document.getElementById('applyManualCouponBtn');
    const appliedView         = document.getElementById('couponAppliedView');
    const selectionView       = document.getElementById('couponSelectionView');
    const appliedCodeLabel    = document.getElementById('appliedCouponCodeLabel');
    const appliedSavingsLabel = document.getElementById('appliedCouponSavings');
    const removeCouponBtn     = document.getElementById('removeCouponBtn');

    function syncModalView() {
        if (appliedCouponCode) {
            appliedCodeLabel.textContent    = appliedCouponCode;
            appliedSavingsLabel.textContent = 'Rs ' + new Intl.NumberFormat('en-US').format(appliedDiscount);
            appliedView.classList.remove('hidden');
            selectionView.classList.add('hidden');
        } else {
            appliedView.classList.add('hidden');
            selectionView.classList.remove('hidden');
        }
    }

    function showModal() {
        syncModalView();
        couponModal.classList.remove('hidden');
        couponModal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function hideModal() {
        couponModal.classList.add('hidden');
        couponModal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    function updateTotals() {
        const total = Math.max(0, subtotal - appliedDiscount);
        document.getElementById('subtotalAmount').textContent = 'Rs ' + new Intl.NumberFormat('en-US').format(subtotal);
        document.getElementById('discountAmount').textContent = 'Rs ' + new Intl.NumberFormat('en-US').format(appliedDiscount);
        document.getElementById('totalAmount').textContent = 'Rs ' + new Intl.NumberFormat('en-US').format(total);
    }

    window.applyCoupon = function(code, discount) {
        appliedCouponCode = code;
        appliedDiscount = discount;
        appliedCouponInput.value = code;
        updateTotals();
        syncModalView();
        hideModal();

        // Show success message
        showNotification(`Coupon "${code}" applied! You saved Rs ${new Intl.NumberFormat('en-US').format(discount)}`);
    };

    function removeCoupon() {
        appliedCouponCode = '';
        appliedDiscount   = 0;
        appliedCouponInput.value = '';
        if (manualCouponInput) manualCouponInput.value = '';
        updateTotals();
        syncModalView();
        showNotification('Coupon removed.');
    }

    removeCouponBtn?.addEventListener('click', removeCoupon);

    function showNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-[100]';
        notification.textContent = message;
        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), 3000);
    }

    /* Copy code to clipboard + prefill the manual input (does NOT apply) */
    document.querySelectorAll('.coupon-copy-row').forEach(row => {
        row.addEventListener('click', async () => {
            const code = row.dataset.code || '';
            if (!code) return;

            // Try modern clipboard API, fall back to a temporary textarea
            try {
                await navigator.clipboard.writeText(code);
            } catch (_) {
                const ta = document.createElement('textarea');
                ta.value = code;
                ta.style.position = 'fixed'; ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                try { document.execCommand('copy'); } catch (_) {}
                ta.remove();
            }

            // Pre-fill the manual input so user just clicks "Apply Code"
            if (manualCouponInput) {
                manualCouponInput.value = code;
                manualCouponInput.focus();
            }

            // Per-button "Copied!" feedback
            const btn   = row.querySelector('.coupon-copy-btn');
            const label = row.querySelector('.copy-label');
            if (btn && label) {
                const originalLabel = label.textContent;
                label.textContent = 'Copied!';
                btn.classList.add('bg-exclusive-red', 'text-white');
                setTimeout(() => {
                    label.textContent = originalLabel;
                    btn.classList.remove('bg-exclusive-red', 'text-white');
                }, 1500);
            }
        });
    });

    openCouponBtn?.addEventListener('click', showModal);
    closeCouponModal?.addEventListener('click', hideModal);
    closeCouponModalBtn?.addEventListener('click', hideModal);

    applyManualCouponBtn?.addEventListener('click', async () => {
        const code = manualCouponInput.value.trim().toUpperCase();
        if (!code) {
            alert('Please enter a coupon code');
            return;
        }

        // Validate coupon via AJAX
        try {
            const response = await fetch('{{ route("checkout.validate-coupon") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                },
                body: JSON.stringify({ code: code }),
            });

            const result = await response.json();

            if (result.valid) {
                applyCoupon(result.code, result.discount);
                manualCouponInput.value = '';
            } else {
                alert(result.message || 'Invalid or expired coupon code');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error validating coupon code');
        }
    });

    couponModal.addEventListener('click', (e) => {
        if (e.target === couponModal) hideModal();
    });
})();
</script>
@endpush

@endsection