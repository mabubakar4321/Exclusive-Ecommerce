{{-- Main header --}}
@php
    $currentRoute = Route::currentRouteName();
    $isAuth = auth()->check();
    $wishlistCount = $wishlistCount ?? ($globalWishlistCount ?? 0);
    $cartCount     = $cartCount     ?? ($globalCartCount ?? 0);
@endphp

<header class="sticky top-0 z-40 border-b border-stroke bg-white">
    <div class="max-w-[1200px] mx-auto px-4 py-4 md:py-6 lg:py-10 flex items-center justify-between gap-3">
        {{-- Mobile menu button --}}
        <button type="button" id="mobileNavToggle" class="lg:hidden p-2 -ml-2" aria-label="Open menu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="1.5" stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="text-xl md:text-2xl font-bold font-inter tracking-tight">Exclusive</a>

        {{-- Primary nav (desktop) --}}
        <nav class="hidden lg:flex items-center gap-12">
            <a href="{{ route('home') }}"
               class="text-base font-poppins link-hover {{ $currentRoute === 'home' ? 'underline underline-offset-8 decoration-1' : '' }}">
                Home
            </a>
            <a href="{{ route('shop') }}"
               class="text-base font-poppins link-hover {{ $currentRoute === 'shop' ? 'underline underline-offset-8 decoration-1' : '' }}">
                Shop
            </a>
            <a href="{{ route('contact') }}"
               class="text-base font-poppins link-hover {{ $currentRoute === 'contact' ? 'underline underline-offset-8 decoration-1' : '' }}">
                Contact
            </a>
            <a href="{{ route('about') }}"
               class="text-base font-poppins link-hover {{ $currentRoute === 'about' ? 'underline underline-offset-8 decoration-1' : '' }}">
                About
            </a>
            @if(!$isAuth)
                <a href="{{ route('signup') }}"
                   class="text-base font-poppins link-hover {{ $currentRoute === 'signup' ? 'underline underline-offset-8 decoration-1' : '' }}">
                    Sign Up
                </a>
            @endif
        </nav>

        {{-- Right side --}}
        <div class="flex items-center gap-3 sm:gap-4 md:gap-6">
            {{-- Search (desktop) --}}
            <form action="{{ route('shop') }}" method="GET" class="hidden md:flex items-center bg-secondary-2 rounded px-5 py-2 w-[200px] lg:w-[243px]">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="What are you looking for?"
                       class="bg-transparent text-xs flex-1 focus:outline-none placeholder:text-text-2 min-w-0">
                <button type="submit" aria-label="Search">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" stroke-width="1.5"/>
                        <path stroke-width="1.5" stroke-linecap="round" d="m20 20-3.5-3.5"/>
                    </svg>
                </button>
            </form>

            {{-- Search (mobile icon) --}}
            <button type="button" id="mobileSearchToggle" class="md:hidden p-1" aria-label="Search">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7" stroke-width="1.5"/>
                    <path stroke-width="1.5" stroke-linecap="round" d="m20 20-3.5-3.5"/>
                </svg>
            </button>

            {{-- Wishlist --}}
            <button type="button" data-open-wishlist class="relative" aria-label="Wishlist">
                <svg class="w-7 h-7 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                          d="M12.62 20.81c-.34.12-.9.12-1.24 0C8.48 19.82 2 15.69 2 8.69 2 5.6 4.49 3.1 7.56 3.1c1.82 0 3.43.88 4.44 2.24a5.53 5.53 0 0 1 4.44-2.24C19.51 3.1 22 5.6 22 8.69c0 7-6.48 11.13-9.38 12.12Z"/>
                </svg>
                <span data-wishlist-count
                      class="absolute -top-1 -right-1 bg-exclusive-red text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center {{ $wishlistCount > 0 ? '' : 'hidden' }}">
                    {{ $wishlistCount }}
                </span>
            </button>

            {{-- Cart --}}
            <button type="button" data-open-cart class="relative" aria-label="Cart">
                <svg class="w-7 h-7 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                          d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13 5.4 5M7 13l-2 2m2 4a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm10 0a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z"/>
                </svg>
                <span data-cart-count
                      class="absolute -top-1 -right-1 bg-exclusive-red text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center {{ $cartCount > 0 ? '' : 'hidden' }}">
                    {{ $cartCount }}
                </span>
            </button>

            {{-- Account (only when logged in) --}}
            @if($isAuth)
                <div class="relative group">
                    <button aria-label="Account" class="w-8 h-8 rounded-full {{ request()->is('account*') ? 'bg-exclusive-red' : '' }} flex items-center justify-center">
                        <svg class="w-7 h-7 md:w-8 md:h-8 {{ request()->is('account*') ? 'text-white' : 'text-black' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4" stroke-width="1.5"/>
                            <path stroke-width="1.5" stroke-linecap="round" d="M4 21c0-4 4-6 8-6s8 2 8 6"/>
                        </svg>
                    </button>
                    <div class="absolute right-0 top-full mt-2 w-56 bg-black/40 backdrop-blur-lg rounded-md shadow-lg p-4 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition z-50">
                        <a href="{{ route('account.dashboard') }}" class="flex items-center gap-3 text-white text-sm py-2 hover:opacity-80">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4" stroke-width="1.5"/><path stroke-width="1.5" d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                            Manage My Account
                        </a>
                        <a href="{{ route('account.dashboard', ['tab' => 'orders']) }}" class="flex items-center gap-3 text-white text-sm py-2 hover:opacity-80">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M3 5h18l-2 12H5L3 5Zm5 16a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm9 0a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z"/></svg>
                            My Orders
                        </a>
                        <a href="{{ route('logout') ?? '#' }}" class="flex items-center gap-3 text-white text-sm py-2 hover:opacity-80">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l-5-5 5-5M5 12h12"/></svg>
                            Logout
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Mobile search bar (collapsible) --}}
    <div id="mobileSearchBar" class="hidden md:hidden px-4 pb-4">
        <form action="{{ route('shop') }}" method="GET" class="flex items-center bg-secondary-2 rounded px-4 py-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="What are you looking for?"
                   class="bg-transparent text-sm flex-1 focus:outline-none placeholder:text-text-2 min-w-0">
            <button type="submit" aria-label="Search">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7" stroke-width="1.5"/>
                    <path stroke-width="1.5" stroke-linecap="round" d="m20 20-3.5-3.5"/>
                </svg>
            </button>
        </form>
    </div>
</header>

{{-- Mobile nav drawer --}}
<div id="mobileNavBackdrop" class="fixed inset-0 bg-black/50 z-[60] opacity-0 invisible transition-opacity duration-200 lg:hidden"></div>
<aside id="mobileNavPanel" class="fixed top-0 left-0 h-full w-[280px] max-w-[85%] bg-white z-[70] shadow-2xl -translate-x-full transition-transform duration-300 lg:hidden flex flex-col">
    <div class="flex items-center justify-between px-5 py-4 border-b border-stroke">
        <span class="text-xl font-bold font-inter">Exclusive</span>
        <button type="button" id="mobileNavClose" class="p-1" aria-label="Close">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="1.5" stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/>
            </svg>
        </button>
    </div>
    <nav class="flex-1 overflow-y-auto py-2">
        <a href="{{ route('home') }}" class="block px-5 py-3 text-base link-hover {{ $currentRoute === 'home' ? 'text-exclusive-red font-semibold' : '' }}">Home</a>
        <a href="{{ route('shop') }}" class="block px-5 py-3 text-base link-hover {{ $currentRoute === 'shop' ? 'text-exclusive-red font-semibold' : '' }}">Shop</a>
        <a href="{{ route('contact') }}" class="block px-5 py-3 text-base link-hover {{ $currentRoute === 'contact' ? 'text-exclusive-red font-semibold' : '' }}">Contact</a>
        <a href="{{ route('about') }}" class="block px-5 py-3 text-base link-hover {{ $currentRoute === 'about' ? 'text-exclusive-red font-semibold' : '' }}">About</a>
        @if($isAuth)
            <a href="{{ route('account.dashboard') }}" class="block px-5 py-3 text-base link-hover">My Account</a>
            <a href="{{ route('account.dashboard', ['tab' => 'orders']) }}" class="block px-5 py-3 text-base link-hover">My Orders</a>
            <a href="{{ route('logout') }}" class="block px-5 py-3 text-base link-hover">Logout</a>
        @else
            <a href="{{ route('login') }}" class="block px-5 py-3 text-base link-hover">Login</a>
            <a href="{{ route('signup') }}" class="block px-5 py-3 text-base link-hover">Sign Up</a>
        @endif
    </nav>
</aside>

<script>
(function () {
    const toggle   = document.getElementById('mobileNavToggle');
    const panel    = document.getElementById('mobileNavPanel');
    const backdrop = document.getElementById('mobileNavBackdrop');
    const closeBtn = document.getElementById('mobileNavClose');
    const searchToggle = document.getElementById('mobileSearchToggle');
    const searchBar    = document.getElementById('mobileSearchBar');

    function open() {
        panel?.classList.remove('-translate-x-full');
        backdrop?.classList.remove('opacity-0', 'invisible');
        backdrop?.classList.add('opacity-100', 'visible');
        document.body.style.overflow = 'hidden';
    }
    function close() {
        panel?.classList.add('-translate-x-full');
        backdrop?.classList.add('opacity-0', 'invisible');
        backdrop?.classList.remove('opacity-100', 'visible');
        document.body.style.overflow = '';
    }
    toggle?.addEventListener('click', open);
    closeBtn?.addEventListener('click', close);
    backdrop?.addEventListener('click', close);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });

    searchToggle?.addEventListener('click', () => {
        searchBar?.classList.toggle('hidden');
    });
})();
</script>