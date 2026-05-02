@extends('frontend.layouts.app')

@section('content')

@php
    $firstName = $user->first_name ?: (explode(' ', $user->name ?? '')[0] ?? 'there');
    $statusStyles = [
        'pending'    => 'bg-yellow-100 text-yellow-700',
        'processing' => 'bg-blue-100 text-blue-700',
        'shipped'    => 'bg-purple-100 text-purple-700',
        'delivered'  => 'bg-green-100 text-green-700',
        'cancelled'  => 'bg-red-100 text-exclusive-red',
    ];
@endphp

@include('frontend.components.breadcrumb', [
    'items' => [['label' => 'Home', 'url' => route('home')], ['label' => 'My Account']],
    'right' => '<span class="text-base">Welcome! <span class="text-exclusive-red">'.e($firstName).'</span></span>'
])

<section class="max-w-[1200px] mx-auto px-4 pb-16 sm:pb-24 lg:pb-32">
    <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-6 sm:gap-10 lg:gap-12">
        {{-- Sidebar --}}
        <aside>
            <div class="mb-6 sm:mb-8">
                <h3 class="text-base font-medium mb-3 sm:mb-4">Manage My Account</h3>
                <ul class="space-y-2 sm:space-y-3 ml-6 text-text-2">
                    <li>
                        <a href="{{ route('account.dashboard', ['tab' => 'profile']) }}"
                           class="{{ $tab === 'profile' ? 'text-exclusive-red font-medium' : 'hover:text-exclusive-red' }}">
                            My Profile
                        </a>
                    </li>
                </ul>
            </div>
            <div class="mb-8">
                <h3 class="text-base font-medium mb-4">My Orders</h3>
                <ul class="space-y-3 ml-6 text-text-2">
                    <li>
                        <a href="{{ route('account.dashboard', ['tab' => 'orders']) }}"
                           class="{{ $tab === 'orders' ? 'text-exclusive-red font-medium' : 'hover:text-exclusive-red' }}">
                            All Orders ({{ $orders->count() }})
                        </a>
                    </li>
                </ul>
            </div>
            <div>
                <h3 class="text-base font-medium">
                    <a href="{{ route('wishlist') }}" class="hover:text-exclusive-red">My Wishlist</a>
                </h3>
            </div>
        </aside>

        {{-- Main --}}
        <div>
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-exclusive-green text-green-700 rounded text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-exclusive-red text-exclusive-red rounded text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($tab === 'orders')
                {{-- ============ Orders ============ --}}
                <div class="bg-white shadow-[0_1px_13px_0_rgba(0,0,0,0.05)] rounded p-5 sm:p-8">
                    <div class="flex items-center justify-between flex-wrap gap-2 mb-5 sm:mb-6">
                        <h2 class="text-lg sm:text-xl text-exclusive-red font-medium">My Orders</h2>
                        <a href="{{ route('shop') }}" class="text-sm link-hover">Continue Shopping →</a>
                    </div>

                    @if($orders->isEmpty())
                        <div class="text-center py-16">
                            <svg class="w-16 h-16 mx-auto text-text-2 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.5" d="M3 5h18l-2 12H5L3 5Zm5 16a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm9 0a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z"/>
                            </svg>
                            <p class="text-base mb-2">No orders yet</p>
                            <p class="text-sm text-text-2 mb-6">Place your first order to see it here.</p>
                            <a href="{{ route('shop') }}" class="btn-primary">Start Shopping</a>
                        </div>
                    @else
                        <div class="space-y-6">
                            @foreach($orders as $order)
                                <div class="border border-stroke rounded overflow-hidden">
                                    <div class="flex items-center justify-between flex-wrap gap-2 px-5 py-3 bg-secondary-2 border-b border-stroke">
                                        <div class="flex items-center gap-4 flex-wrap">
                                            <span class="text-sm font-mono font-semibold">{{ $order->order_number }}</span>
                                            <span class="text-xs text-text-2">{{ $order->created_at->format('M d, Y · h:i A') }}</span>
                                        </div>
                                        <span class="text-xs px-3 py-1 rounded-full font-medium capitalize {{ $statusStyles[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                                            {{ $order->status }}
                                        </span>
                                    </div>
                                    <div class="p-5">
                                        <ul class="divide-y divide-stroke -mx-5">
                                            @foreach($order->items as $item)
                                                <li class="flex items-center gap-4 px-5 py-3">
                                                    @php
                                                        $product = $item->product;
                                                        $img = $product && !empty($product->images) ? asset('storage/'.$product->images[0]) : '';
                                                    @endphp
                                                    <div class="w-12 h-12 bg-secondary rounded flex-shrink-0 flex items-center justify-center overflow-hidden">
                                                        @if($img)
                                                            <img src="{{ $img }}" alt="{{ $item->name }}" class="max-w-full max-h-full object-contain">
                                                        @else
                                                            <div class="w-6 h-6 bg-gray-300 rounded"></div>
                                                        @endif
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-sm font-medium truncate">{{ $item->name }}</p>
                                                        <p class="text-xs text-text-2">Qty: {{ $item->quantity }} · Rs {{ number_format($item->price, 0) }} each</p>
                                                    </div>
                                                    <span class="text-sm font-medium whitespace-nowrap">Rs {{ number_format($item->subtotal, 0) }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                        <div class="flex items-center justify-between flex-wrap gap-3 sm:gap-4 mt-4 pt-4 border-t border-stroke">
                                            <div class="text-xs text-text-2">
                                                <p>Payment: <span class="capitalize">{{ $order->paymentMethod?->account_type ?? str_replace('_', ' ', $order->payment_method) }}</span></p>
                                                <p>Shipping to: {{ $order->town_city }}</p>
                                                @if($order->approval_status)
                                                    <p>Approval: 
                                                        @if($order->approval_status === 'approved')
                                                            <span class="text-green-600 font-semibold">✓ Approved</span>
                                                        @elseif($order->approval_status === 'rejected')
                                                            <span class="text-red-600 font-semibold">✗ Rejected</span>
                                                            @if($order->rejection_reason)
                                                                <br><span class="text-red-500">Reason: {{ $order->rejection_reason }}</span>
                                                            @endif
                                                        @else
                                                            <span class="text-orange-600 font-semibold">⏳ Pending</span>
                                                        @endif
                                                    </p>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-3 sm:gap-6 flex-wrap">
                                                @if($order->status === 'pending' && $order->approval_status === 'pending')
                                                    <form action="{{ route('account.orders.cancel', $order) }}" method="POST"
                                                          onsubmit="return confirm('Cancel order {{ $order->order_number }}? This cannot be undone.');">
                                                        @csrf
                                                        <button type="submit"
                                                                class="text-xs sm:text-sm px-3 sm:px-4 py-2 border border-exclusive-red text-exclusive-red rounded hover:bg-exclusive-red hover:text-white transition">
                                                            Cancel Order
                                                        </button>
                                                    </form>
                                                @elseif($order->approval_status === 'rejected')
                                                    <span class="text-xs sm:text-sm px-3 sm:px-4 py-2 border border-gray-300 text-gray-400 rounded cursor-not-allowed">
                                                        Cancelled
                                                    </span>
                                                @endif
                                                <div class="text-right">
                                                    <p class="text-xs text-text-2">Total</p>
                                                    <p class="text-base sm:text-lg font-semibold">Rs {{ number_format($order->total, 0) }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                {{-- ============ Profile ============ --}}
                <div class="bg-white shadow-[0_1px_13px_0_rgba(0,0,0,0.05)] rounded p-5 sm:p-8 lg:p-10">
                    <h2 class="text-lg sm:text-xl text-exclusive-red font-medium mb-5 sm:mb-6">Edit Your Profile</h2>

                    <form action="{{ route('account.update') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-8 mb-6">
                            <div>
                                <label class="block text-base font-medium mb-2">First Name</label>
                                <input type="text" name="first_name" value="{{ old('first_name', $user->first_name ?? explode(' ', $user->name ?? '')[0] ?? '') }}" class="input-field">
                                @error('first_name') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-base font-medium mb-2">Last Name</label>
                                <input type="text" name="last_name" value="{{ old('last_name', $user->last_name ?? '') }}" class="input-field">
                                @error('last_name') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-base font-medium mb-2">Email</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input-field">
                                @error('email') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-base font-medium mb-2">Phone</label>
                                <input type="tel" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="input-field">
                                @error('phone') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-base font-medium mb-2">Address</label>
                                <input type="text" name="address" value="{{ old('address', $user->address ?? '') }}" class="input-field">
                                @error('address') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-base font-medium mb-2">City</label>
                                <input type="text" name="city" value="{{ old('city', $user->city ?? '') }}" class="input-field">
                                @error('city') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-base font-medium mb-4">Password Changes</label>
                            <div class="space-y-4">
                                <input type="password" name="current_password" placeholder="Current Password" class="input-field">
                                @error('current_password') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                                <input type="password" name="new_password" placeholder="New Password" class="input-field">
                                @error('new_password') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                                <input type="password" name="new_password_confirmation" placeholder="Confirm New Password" class="input-field">
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-5 sm:gap-8 pt-4 flex-wrap">
                            <a href="{{ route('account.dashboard') }}" class="text-sm sm:text-base">Cancel</a>
                            <button type="submit" class="btn-primary !py-3 sm:!py-4 !px-8 sm:!px-12 text-sm sm:text-base">Save Changes</button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
</section>

@endsection