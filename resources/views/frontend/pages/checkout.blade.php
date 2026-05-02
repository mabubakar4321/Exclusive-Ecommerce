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

    <form action="{{ route('checkout.post') }}" method="POST" id="checkout-form" enctype="multipart/form-data">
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

                {{-- Payment method --}}
                <div class="space-y-3 my-6">
                    <p class="text-base font-medium">Payment Method</p>

                    {{-- Top-level choice: COD or Online --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="payment-type-card relative cursor-pointer border border-stroke rounded-lg p-4 flex items-start gap-3 hover:border-exclusive-red transition">
                            <input type="radio" name="payment_type" value="cod"
                                   class="payment-type-radio mt-1 w-4 h-4 accent-exclusive-red" {{ old('payment_type') === 'cod' ? 'checked' : '' }}>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-exclusive-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" d="M2 7h20v10H2V7Zm10 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                    <span class="font-semibold text-sm">Cash on Delivery</span>
                                </div>
                                <p class="text-xs text-text-2 mt-1">Pay with cash when your order arrives at your door.</p>
                            </div>
                        </label>
                        <label class="payment-type-card relative cursor-pointer border border-stroke rounded-lg p-4 flex items-start gap-3 hover:border-exclusive-red transition">
                            <input type="radio" name="payment_type" value="online"
                                   class="payment-type-radio mt-1 w-4 h-4 accent-exclusive-red" {{ old('payment_type', 'online') === 'online' && old('payment_type') !== 'cod' ? 'checked' : '' }}>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-exclusive-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 0 1 2-2h13a2 2 0 0 1 2 2v3M3 7v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3M3 7h13M21 10h-4a2 2 0 1 0 0 4h4"/></svg>
                                    <span class="font-semibold text-sm">Payment Method</span>
                                </div>
                                <p class="text-xs text-text-2 mt-1">Bank, wallet, or any of our supported online options.</p>
                            </div>
                        </label>
                    </div>

                    {{-- COD confirmation strip --}}
                    <div id="codConfirmStrip" class="hidden rounded-lg border border-green-200 bg-green-50 p-4">
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-full bg-green-100 text-green-600 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div class="min-w-0">
                                <p class="font-semibold text-sm text-green-800">Cash on Delivery selected</p>
                                <p class="text-xs text-green-700 mt-0.5">You'll pay in cash when your order is delivered.</p>
                            </div>
                        </div>
                    </div>

                    {{-- Online: prompt to choose specific method --}}
                    <div id="pmEmptyState" class="hidden border border-dashed border-stroke rounded-lg p-5 text-center">
                        <div class="w-12 h-12 mx-auto rounded-full bg-secondary-2 flex items-center justify-center mb-3">
                            <svg class="w-6 h-6 text-text-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 0 1 2-2h13a2 2 0 0 1 2 2v3M3 7v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3M3 7h13M21 10h-4a2 2 0 1 0 0 4h4"/></svg>
                        </div>
                        <p class="text-sm text-text-2 mb-3">Pick a method to send your payment.</p>
                        <button type="button" id="openPmPicker"
                                class="inline-flex items-center gap-2 bg-black text-white px-5 py-2.5 rounded-md text-sm font-semibold hover:bg-gray-800 transition">
                            Choose Payment Method
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </button>
                    </div>

                    {{-- Online: confirmed summary card --}}
                    <div id="pmSelectedSummary" class="hidden rounded-lg border border-green-200 bg-green-50 p-4">
                        <div class="flex items-start gap-4">
                            <img id="pmSummaryImage" src="" alt="" class="w-12 h-12 rounded-md object-cover bg-white border border-green-200">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <p id="pmSummaryName" class="font-semibold text-green-800 truncate"></p>
                                    <span class="text-[10px] uppercase tracking-wider px-1.5 py-0.5 rounded bg-green-100 text-green-700">Confirmed</span>
                                </div>
                                <p id="pmSummaryRef" class="text-xs text-green-700 mt-1"></p>
                                <p id="pmSummarySender" class="text-xs text-green-700"></p>
                            </div>
                            <button type="button" id="pmChangeBtn" class="text-xs font-semibold text-exclusive-red hover:underline">Change</button>
                        </div>
                    </div>
                </div>

                {{-- Hidden fields populated by the modal --}}
                <input type="hidden" name="payment_method_id" id="pmFieldMethodId" value="">
                <input type="hidden" name="payment_reference" id="pmFieldReference" value="">
                <input type="hidden" name="sender_name"       id="pmFieldSenderName" value="">
                <input type="hidden" name="sender_phone"      id="pmFieldSenderPhone" value="">
                {{-- File input lives here so it submits with the form --}}
                <input type="file" name="payment_proof" id="pmFieldProof" accept="image/*" class="hidden">

                @error('payment_method_id') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                @error('payment_reference') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                @error('sender_name')       <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                @error('sender_phone')      <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                @error('payment_proof')     <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror

                <button type="submit" id="placeOrderBtn"
                        class="btn-primary w-full md:w-auto !py-3 sm:!py-4 text-sm sm:text-base disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>
                    Place Order
                </button>
            </div>
        </div>

        {{-- ===================== Payment Method Modal (inside the form) ===================== --}}
        <div id="pmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm px-4 py-6 overflow-y-auto">
            <div class="bg-white w-full max-w-2xl rounded-xl shadow-2xl ring-1 ring-black/5 my-auto">
                <div class="flex items-center justify-between px-6 py-4 border-b border-stroke">
                    <div>
                        <h2 id="pmModalTitle" class="text-lg sm:text-xl font-semibold">Choose Payment Method</h2>
                        <p id="pmModalSubtitle" class="text-xs text-text-2 mt-1">Tap a method to continue.</p>
                    </div>
                    <button type="button" class="pm-close-modal text-text-2 hover:text-black" aria-label="Close">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>

                {{-- Step 1: picker grid --}}
                <div id="pmStep1" class="p-6 max-h-[70vh] overflow-y-auto">
                    @if($paymentMethods->isEmpty())
                        <div class="text-center py-10 text-text-2 text-sm">
                            No payment methods are available right now. Please contact support.
                        </div>
                    @else
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
                            @foreach($paymentMethods as $pm)
                                <button type="button"
                                        class="pm-card group relative border border-stroke rounded-lg p-4 hover:border-exclusive-red hover:shadow-md transition flex flex-col items-center text-center"
                                        data-pm-id="{{ $pm->id }}">
                                    @if($pm->image)
                                        <img src="{{ asset('storage/'.$pm->image) }}" alt="{{ $pm->account_type }}" class="w-16 h-16 object-contain mb-3">
                                    @else
                                        <div class="w-16 h-16 rounded-md bg-secondary-2 flex items-center justify-center text-text-2 mb-3">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 0 1 2-2h13a2 2 0 0 1 2 2v3M3 7v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3M3 7h13M21 10h-4a2 2 0 1 0 0 4h4"/></svg>
                                        </div>
                                    @endif
                                    <p class="text-sm font-semibold text-black">{{ $pm->account_type ?: $pm->name }}</p>
                                    @if($pm->type === 'bank' && $pm->bank_name)
                                        <p class="text-[11px] text-text-2 mt-0.5">{{ $pm->bank_name }}</p>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Step 2: details form --}}
                <div id="pmStep2" class="hidden p-6 max-h-[70vh] overflow-y-auto">
                    {{-- Destination details (read-only, from admin) --}}
                    <div class="rounded-lg bg-secondary-2 border border-stroke p-4 mb-5">
                        <div class="flex items-start gap-4">
                            <img id="pmStep2Image" src="" alt="" class="w-12 h-12 rounded-md object-cover bg-white border border-stroke">
                            <div class="min-w-0 flex-1">
                                <p class="text-xs uppercase tracking-wider text-text-2 font-semibold">Send your payment to</p>
                                <p id="pmStep2Service" class="font-semibold text-base"></p>
                                <div id="pmStep2Details" class="mt-1 space-y-0.5 text-sm text-black"></div>
                                <p id="pmStep2Limits" class="text-xs text-text-2 mt-2"></p>
                            </div>
                        </div>
                        {{-- Optional QR code --}}
                        <div id="pmStep2QrWrap" class="hidden mt-4 pt-4 border-t border-stroke flex items-center gap-4">
                            <img id="pmStep2Qr" src="" alt="QR" class="w-24 h-24 object-contain bg-white border border-stroke rounded">
                            <p class="text-xs text-text-2">Scan this QR with your wallet app to pay.</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        {{-- Conditional reference (Till ID OR Account Number from sender) --}}
                        <div>
                            <label id="pmReferenceLabel" class="block text-sm font-medium mb-1">Till ID <span class="text-exclusive-red">*</span></label>
                            <input type="text" id="pmReferenceInput" placeholder=""
                                   class="w-full border border-stroke rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-exclusive-red/30">
                            <p id="pmReferenceHelp" class="text-xs text-text-2 mt-1"></p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Your Name <span class="text-exclusive-red">*</span></label>
                                <input type="text" id="pmSenderNameInput" placeholder="The name on your account"
                                       class="w-full border border-stroke rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-exclusive-red/30">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Your Phone <span class="text-exclusive-red">*</span></label>
                                <input type="tel" id="pmSenderPhoneInput" placeholder="+92 3XX XXXXXXX"
                                       class="w-full border border-stroke rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-exclusive-red/30">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Payment Screenshot <span class="text-exclusive-red">*</span></label>
                            <input type="file" id="pmProofPicker" accept="image/*"
                                   class="w-full border border-stroke rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-exclusive-red/30">
                            <p class="text-xs text-text-2 mt-1">A clear screenshot of the payment confirmation (max 4 MB).</p>
                            <div id="pmProofPreview" class="hidden mt-3">
                                <img id="pmProofPreviewImg" src="" alt="" class="max-h-40 rounded border border-stroke">
                            </div>
                        </div>

                        <p id="pmStep2Error" class="hidden text-sm text-exclusive-red"></p>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="flex items-center justify-between gap-3 px-6 py-4 border-t border-stroke">
                    <button type="button" id="pmBackBtn" class="hidden inline-flex items-center gap-1.5 text-sm font-semibold text-text-2 hover:text-black">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>
                        Back
                    </button>
                    <div class="ml-auto flex items-center gap-3">
                        <button type="button" class="pm-close-modal px-5 py-2 border border-stroke rounded text-sm hover:bg-secondary-2 transition">Cancel</button>
                        <button type="button" id="pmConfirmBtn" class="hidden bg-exclusive-red text-white px-5 py-2 rounded text-sm font-semibold hover:bg-exclusive-red-hover transition">
                            Confirm &amp; Continue
                        </button>
                    </div>
                </div>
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

    /* ===================== Payment Method Modal ===================== */
    @php
        $pmDataForJs = [];
        foreach ($paymentMethods as $pm) {
            $t = $paymentTypes->get($pm->type);
            $pmDataForJs[$pm->id] = [
                'id'                      => $pm->id,
                'name'                    => $pm->account_type ?: $pm->name,
                'type'                    => $pm->type,
                'type_label'              => $t->name ?? ucfirst((string) $pm->type),
                'image'                   => $pm->image      ? asset('storage/'.$pm->image)      : null,
                'qr_scanner'              => $pm->qr_scanner ? asset('storage/'.$pm->qr_scanner) : null,
                'account_type'            => $pm->account_type,
                'bank_name'               => $pm->bank_name,
                'account_name'            => $pm->account_name,
                'account_number'          => $pm->account_number,
                'till_id'                 => $pm->till_id,
                'minimum_deposit'         => $pm->minimum_deposit,
                'maximum_deposit'         => $pm->maximum_deposit,
                'requires_till_id'        => (bool) ($t->requires_till_id        ?? false),
                'requires_account_number' => (bool) ($t->requires_account_number ?? true),
                'requires_bank_name'      => (bool) ($t->requires_bank_name      ?? false),
                'show_qr_scanner'         => (bool) ($t->show_qr_scanner         ?? true),
            ];
        }
    @endphp
    const PM_DATA = @json($pmDataForJs);

    const pmModal           = document.getElementById('pmModal');
    const pmStep1           = document.getElementById('pmStep1');
    const pmStep2           = document.getElementById('pmStep2');
    const pmModalTitle      = document.getElementById('pmModalTitle');
    const pmModalSubtitle   = document.getElementById('pmModalSubtitle');
    const pmBackBtn         = document.getElementById('pmBackBtn');
    const pmConfirmBtn      = document.getElementById('pmConfirmBtn');
    const openPmPicker      = document.getElementById('openPmPicker');
    const pmChangeBtn       = document.getElementById('pmChangeBtn');
    const pmEmptyState      = document.getElementById('pmEmptyState');
    const pmSelectedSummary = document.getElementById('pmSelectedSummary');
    const codConfirmStrip   = document.getElementById('codConfirmStrip');
    const paymentTypeRadios = document.querySelectorAll('.payment-type-radio');
    const placeOrderBtn     = document.getElementById('placeOrderBtn');

    const pmFieldMethodId   = document.getElementById('pmFieldMethodId');
    const pmFieldReference  = document.getElementById('pmFieldReference');
    const pmFieldSenderName = document.getElementById('pmFieldSenderName');
    const pmFieldSenderPhone= document.getElementById('pmFieldSenderPhone');
    const pmFieldProof      = document.getElementById('pmFieldProof');

    const pmReferenceLabel  = document.getElementById('pmReferenceLabel');
    const pmReferenceInput  = document.getElementById('pmReferenceInput');
    const pmReferenceHelp   = document.getElementById('pmReferenceHelp');
    const pmSenderNameInput = document.getElementById('pmSenderNameInput');
    const pmSenderPhoneInput= document.getElementById('pmSenderPhoneInput');
    const pmProofPicker     = document.getElementById('pmProofPicker');
    const pmProofPreview    = document.getElementById('pmProofPreview');
    const pmProofPreviewImg = document.getElementById('pmProofPreviewImg');
    const pmStep2Error      = document.getElementById('pmStep2Error');

    let activePm = null;

    function openPmModal()  { pmModal.classList.remove('hidden'); pmModal.classList.add('flex'); document.body.style.overflow = 'hidden'; }
    function closePmModal() { pmModal.classList.add('hidden'); pmModal.classList.remove('flex'); document.body.style.overflow = ''; }

    function showStep1() {
        pmStep1.classList.remove('hidden');
        pmStep2.classList.add('hidden');
        pmBackBtn.classList.add('hidden');
        pmConfirmBtn.classList.add('hidden');
        pmModalTitle.textContent = 'Choose Payment Method';
        pmModalSubtitle.textContent = 'Tap a method to continue.';
    }

    function showStep2() {
        pmStep1.classList.add('hidden');
        pmStep2.classList.remove('hidden');
        pmBackBtn.classList.remove('hidden');
        pmConfirmBtn.classList.remove('hidden');
        pmModalTitle.textContent = 'Enter Payment Details';
        pmModalSubtitle.textContent = 'Send the payment, then submit the proof below.';
    }

    function fmtRs(n) {
        if (n == null || n === '') return null;
        return 'Rs ' + Number(n).toLocaleString('en-PK');
    }

    function fillStep2(pm) {
        document.getElementById('pmStep2Image').src = pm.image || '';
        document.getElementById('pmStep2Service').textContent = pm.name + (pm.bank_name && pm.type === 'bank' ? ' — ' + pm.bank_name : '');

        const details = document.getElementById('pmStep2Details');
        details.innerHTML = '';
        const row = (label, value) => {
            if (!value) return;
            const p = document.createElement('p');
            p.innerHTML = '<span class="text-text-2 text-xs uppercase tracking-wider mr-2">' + label + '</span><span class="font-mono">' + value + '</span>';
            details.appendChild(p);
        };
        row('Holder', pm.account_name);
        if (pm.type === 'bank')   row('Bank',         pm.bank_name);
        if (pm.till_id)           row('Till ID',      pm.till_id);
        if (pm.account_number)    row('Account No.',  pm.account_number);

        const limits = document.getElementById('pmStep2Limits');
        const min = fmtRs(pm.minimum_deposit), max = fmtRs(pm.maximum_deposit);
        limits.textContent = (min || max) ? `Limits: ${min || 'No minimum'} – ${max || 'No maximum'}` : '';

        const qrWrap = document.getElementById('pmStep2QrWrap');
        if (pm.qr_scanner && pm.show_qr_scanner) {
            qrWrap.classList.remove('hidden');
            document.getElementById('pmStep2Qr').src = pm.qr_scanner;
        } else {
            qrWrap.classList.add('hidden');
        }

        // Reference field label adapts to the selected type
        if (pm.requires_till_id) {
            pmReferenceLabel.innerHTML = 'Transaction ID / Till Receipt <span class="text-exclusive-red">*</span>';
            pmReferenceInput.placeholder = 'Enter the transaction ID from your payment receipt';
            pmReferenceHelp.textContent = 'The reference shown on your Raast / wallet confirmation.';
        } else if (pm.type === 'crypto') {
            pmReferenceLabel.innerHTML = 'Transaction Hash <span class="text-exclusive-red">*</span>';
            pmReferenceInput.placeholder = 'Paste your transaction hash';
            pmReferenceHelp.textContent = 'On-chain transaction ID from your wallet.';
        } else {
            pmReferenceLabel.innerHTML = 'Transaction / Reference Number <span class="text-exclusive-red">*</span>';
            pmReferenceInput.placeholder = 'Bank/wallet reference number';
            pmReferenceHelp.textContent = 'The reference number from your payment.';
        }

        // Restore previously entered values if user re-opens
        pmReferenceInput.value   = pmFieldReference.value   || '';
        pmSenderNameInput.value  = pmFieldSenderName.value  || '';
        pmSenderPhoneInput.value = pmFieldSenderPhone.value || '';
        pmStep2Error.classList.add('hidden');
        pmStep2Error.textContent = '';
    }

    function showSummary(pm) {
        pmEmptyState.classList.add('hidden');
        pmSelectedSummary.classList.remove('hidden');
        document.getElementById('pmSummaryImage').src = pm.image || '';
        document.getElementById('pmSummaryName').textContent = pm.name + (pm.bank_name && pm.type === 'bank' ? ' — ' + pm.bank_name : '');
        document.getElementById('pmSummaryRef').textContent  = 'Ref: ' + pmFieldReference.value;
        document.getElementById('pmSummarySender').textContent = (pmFieldSenderName.value || '') + ' · ' + (pmFieldSenderPhone.value || '');
        placeOrderBtn.disabled = false;
    }

    function resetSummary() {
        pmEmptyState.classList.remove('hidden');
        pmSelectedSummary.classList.add('hidden');
        pmFieldMethodId.value = '';
        pmFieldReference.value = '';
        pmFieldSenderName.value = '';
        pmFieldSenderPhone.value = '';
        // Clearing a file input requires resetting it
        try { pmFieldProof.value = ''; } catch (_) {}
        placeOrderBtn.disabled = true;
        activePm = null;
    }

    /* ---- Event wiring ---- */
    openPmPicker?.addEventListener('click', () => { showStep1(); openPmModal(); });
    pmChangeBtn?.addEventListener('click',  () => { showStep1(); openPmModal(); });

    document.querySelectorAll('.pm-close-modal').forEach(b => b.addEventListener('click', closePmModal));
    pmModal.addEventListener('click', e => { if (e.target === pmModal) closePmModal(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && !pmModal.classList.contains('hidden')) closePmModal(); });

    document.querySelectorAll('.pm-card').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = parseInt(btn.dataset.pmId, 10);
            const pm = PM_DATA[id];
            if (!pm) return;
            activePm = pm;
            pmFieldMethodId.value = pm.id;
            fillStep2(pm);
            showStep2();
        });
    });

    pmBackBtn?.addEventListener('click', () => showStep1());

    pmProofPicker?.addEventListener('change', () => {
        const f = pmProofPicker.files && pmProofPicker.files[0];
        if (!f) { pmProofPreview.classList.add('hidden'); return; }
        const reader = new FileReader();
        reader.onload = e => { pmProofPreviewImg.src = e.target.result; pmProofPreview.classList.remove('hidden'); };
        reader.readAsDataURL(f);
    });

    pmConfirmBtn?.addEventListener('click', () => {
        const ref    = (pmReferenceInput.value || '').trim();
        const sName  = (pmSenderNameInput.value || '').trim();
        const sPhone = (pmSenderPhoneInput.value || '').trim();
        const file   = pmProofPicker.files && pmProofPicker.files[0];

        const errors = [];
        if (!ref)    errors.push('Reference / transaction ID is required.');
        if (!sName)  errors.push('Your name is required.');
        if (!sPhone) errors.push('Your phone number is required.');
        if (!file)   errors.push('Please attach the payment screenshot.');
        if (file && file.size > 4 * 1024 * 1024) errors.push('Screenshot must be 4 MB or less.');

        if (errors.length) {
            pmStep2Error.textContent = errors.join(' ');
            pmStep2Error.classList.remove('hidden');
            return;
        }

        // Move the file into the form's hidden file input via DataTransfer
        try {
            const dt = new DataTransfer();
            dt.items.add(file);
            pmFieldProof.files = dt.files;
        } catch (_) {
            // Older browsers: replace the hidden input with the modal input by moving the node
            pmFieldProof.parentNode.replaceChild(pmProofPicker.cloneNode(true), pmFieldProof);
        }

        pmFieldReference.value   = ref;
        pmFieldSenderName.value  = sName;
        pmFieldSenderPhone.value = sPhone;

        showSummary(activePm);
        closePmModal();
    });

    /* ---- Top-level COD vs Online switcher ---- */
    function applyPaymentTypeChange() {
        const checked = document.querySelector('.payment-type-radio:checked');
        const value   = checked ? checked.value : '';

        // Visual selection ring on the parent card
        document.querySelectorAll('.payment-type-card').forEach(card => {
            const isChecked = card.querySelector('.payment-type-radio')?.checked;
            card.classList.toggle('ring-2', !!isChecked);
            card.classList.toggle('ring-exclusive-red', !!isChecked);
            card.classList.toggle('border-exclusive-red', !!isChecked);
        });

        if (value === 'cod') {
            // Show COD strip; hide online UI; clear any online selection
            codConfirmStrip.classList.remove('hidden');
            pmEmptyState.classList.add('hidden');
            pmSelectedSummary.classList.add('hidden');
            resetSummary();           // clears hidden online inputs
            placeOrderBtn.disabled = false;
        } else if (value === 'online') {
            codConfirmStrip.classList.add('hidden');
            // If a method was already confirmed earlier, keep the summary; otherwise show empty state
            if (pmFieldMethodId.value) {
                pmEmptyState.classList.add('hidden');
                pmSelectedSummary.classList.remove('hidden');
                placeOrderBtn.disabled = false;
            } else {
                pmEmptyState.classList.remove('hidden');
                pmSelectedSummary.classList.add('hidden');
                placeOrderBtn.disabled = true;
            }
        } else {
            // Nothing chosen yet
            codConfirmStrip.classList.add('hidden');
            pmEmptyState.classList.add('hidden');
            pmSelectedSummary.classList.add('hidden');
            placeOrderBtn.disabled = true;
        }
    }

    paymentTypeRadios.forEach(r => r.addEventListener('change', applyPaymentTypeChange));
    applyPaymentTypeChange(); // initial state on page load
})();
</script>
@endpush

@endsection