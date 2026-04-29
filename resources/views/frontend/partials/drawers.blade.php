{{-- Global drawers (cart + wishlist) + toast --}}
<div id="drawerBackdrop" class="fixed inset-0 bg-black/40 z-40 opacity-0 invisible transition-opacity duration-300"></div>

{{-- Cart drawer --}}
<aside id="cartDrawer"
       class="fixed top-0 right-0 h-full w-full max-w-[420px] bg-white z-50 shadow-2xl translate-x-full transition-transform duration-300 flex flex-col"
       aria-label="Shopping cart">
    <header class="flex items-center justify-between p-5 border-b border-stroke">
        <h3 class="text-lg font-semibold">
            Cart (<span id="cartDrawerCount">0</span>)
        </h3>
        <button type="button" data-drawer-close class="p-1 hover:text-exclusive-red" aria-label="Close">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" d="M6 6l12 12M6 18 18 6"/></svg>
        </button>
    </header>
    <div id="cartDrawerBody" class="flex-1 overflow-y-auto">
        <div class="p-10 text-center text-text-2 text-sm">Loading…</div>
    </div>
    <footer class="border-t border-stroke p-5 space-y-3">
        <div class="flex items-center justify-between text-base">
            <span>Subtotal</span>
            <span class="font-semibold">Rs <span id="cartDrawerSubtotal">0</span></span>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('cart') }}" class="flex-1 border border-black text-center px-4 py-3 rounded font-medium hover:bg-black hover:text-white transition">View Cart</a>
            <a href="{{ route('checkout') }}" class="flex-1 bg-exclusive-red text-white text-center px-4 py-3 rounded font-medium hover:bg-exclusive-red-hover transition">Checkout</a>
        </div>
    </footer>
</aside>

{{-- Wishlist drawer --}}
<aside id="wishlistDrawer"
       class="fixed top-0 right-0 h-full w-full max-w-[420px] bg-white z-50 shadow-2xl translate-x-full transition-transform duration-300 flex flex-col"
       aria-label="Wishlist">
    <header class="flex items-center justify-between p-5 border-b border-stroke">
        <h3 class="text-lg font-semibold">
            Wishlist (<span id="wishlistDrawerCount">0</span>)
        </h3>
        <button type="button" data-drawer-close class="p-1 hover:text-exclusive-red" aria-label="Close">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" d="M6 6l12 12M6 18 18 6"/></svg>
        </button>
    </header>
    <div id="wishlistDrawerBody" class="flex-1 overflow-y-auto">
        <div class="p-10 text-center text-text-2 text-sm">Loading…</div>
    </div>
    <footer class="border-t border-stroke p-5">
        <div class="flex gap-3">
            <a href="{{ route('wishlist') }}" class="flex-1 border border-black text-center px-4 py-3 rounded font-medium hover:bg-black hover:text-white transition">View All</a>
            <button type="button" id="wishlistMoveAllBtn" class="flex-1 bg-exclusive-red text-white text-center px-4 py-3 rounded font-medium hover:bg-exclusive-red-hover transition">Move All to Cart</button>
        </div>
    </footer>
</aside>

{{-- Toast --}}
<div id="appToast" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[60] bg-black text-white text-sm px-5 py-3 rounded shadow-lg opacity-0 invisible transition-all duration-300 translate-y-4"></div>