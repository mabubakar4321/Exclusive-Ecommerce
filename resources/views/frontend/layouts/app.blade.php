{{-- Master layout --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Exclusive - Online Shopping' }}</title>
    <meta name="description" content="Exclusive - South Asia's premier online shopping marketplace">

    {{-- Tailwind via CDN for preview; Laravel project uses Vite --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700&display=swap">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'exclusive-red': '#DB4444',
                        'exclusive-red-hover': '#E07575',
                        'exclusive-green': '#00FF66',
                        'exclusive-black': '#000000',
                        'text-2': '#7D8184',
                        'text-muted': '#808080',
                        'stroke': '#E4E7E9',
                        'secondary': '#F5F5F5',
                        'secondary-2': '#FAFAFA',
                        'rating-yellow': '#FFAD33',
                    },
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif'],
                        'inter': ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        html { font-family: 'Poppins', sans-serif; scroll-behavior: smooth; }
        body { color: #000; background:#fff; }
        .btn-primary { background:#DB4444;color:#fff;padding:16px 48px;border-radius:4px;font-weight:500;transition:.2s; display:inline-block; }
        .btn-primary:hover { background:#E07575; }
        .btn-outline { border:1px solid #000;color:#000;padding:16px 48px;border-radius:4px;font-weight:500;transition:.2s; display:inline-block; }
        .btn-outline:hover { background:#000;color:#fff; }
        .link-hover { transition: color .2s; }
        .link-hover:hover { color:#DB4444; }
        .input-field { width:100%; background:#F5F5F5; padding:12px 16px; border-radius:4px; font-size:14px; }
        .input-field:focus { outline:1px solid #DB4444; }
        .star-filled { color:#FFAD33; }
        .star-empty { color:#d1d5db; }
        .scroll-hide::-webkit-scrollbar { display: none; }
        .scroll-hide { scrollbar-width: none; }
        /* product card hover */
        .product-card:hover .product-hover-cart { opacity: 1; transform: translateY(0); }
        .product-hover-cart { opacity:0; transform: translateY(100%); transition: all .3s ease; }
    </style>

    @stack('styles')
</head>
<body class="font-poppins text-black bg-white">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('frontend.partials.top-banner')
    @include('frontend.partials.header', [
        'wishlistCount' => $globalWishlistCount ?? 0,
        'cartCount'     => $globalCartCount ?? 0,
    ])

    <main>
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    @include('frontend.partials.footer')
    @include('frontend.partials.drawers')

    <script>
    (function(){
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const isAuthenticated = @json(auth()->check());
        const routes = {
            cartAdd:      @json(route('cart.add')),
            cartUpdate:   @json(route('cart.update')),
            cartRemove:   @json(route('cart.remove')),
            cartDrawer:   @json(route('cart.drawer')),
            wishlistToggle: @json(route('wishlist.toggle')),
            wishlistRemove: @json(route('wishlist.remove')),
            wishlistMoveAll: @json(route('wishlist.moveAll')),
            wishlistDrawer:  @json(route('wishlist.drawer')),
            login:        @json(route('login')),
        };

        function requireAuth(actionLabel) {
            if (isAuthenticated) return true;
            toast(`Please log in to ${actionLabel}.`, false);
            setTimeout(() => { window.location.href = routes.login; }, 800);
            return false;
        }

        const toastEl = document.getElementById('appToast');
        let toastTimer = null;
        function toast(msg, ok = true) {
            if (!toastEl) return;
            toastEl.textContent = msg;
            toastEl.classList.remove('bg-black','bg-exclusive-red');
            toastEl.classList.add(ok ? 'bg-black' : 'bg-exclusive-red');
            toastEl.classList.remove('opacity-0','invisible','translate-y-4');
            toastEl.classList.add('opacity-100','visible','translate-y-0');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toastEl.classList.add('opacity-0','invisible','translate-y-4');
                toastEl.classList.remove('opacity-100','visible','translate-y-0');
            }, 2500);
        }

        async function api(url, method = 'POST', body = null) {
            const opts = {
                method,
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken,
                },
                credentials: 'same-origin',
            };
            if (body) opts.body = JSON.stringify(body);
            const res = await fetch(url, opts);
            if (res.status === 401 || res.status === 419) {
                toast('Please log in to continue.', false);
                setTimeout(() => { window.location.href = routes.login; }, 800);
                throw new Error('Authentication required.');
            }
            if (!res.ok) {
                let data = {};
                try { data = await res.json(); } catch(e){}
                throw new Error(data.message || 'Request failed');
            }
            return res.json();
        }

        function setCounts({ cart_count, wishlist_count } = {}) {
            if (typeof cart_count === 'number') {
                document.querySelectorAll('[data-cart-count]').forEach(el => {
                    el.textContent = cart_count;
                    el.classList.toggle('hidden', cart_count <= 0);
                });
            }
            if (typeof wishlist_count === 'number') {
                document.querySelectorAll('[data-wishlist-count]').forEach(el => {
                    el.textContent = wishlist_count;
                    el.classList.toggle('hidden', wishlist_count <= 0);
                });
            }
        }

        // ---------- Drawer controls ----------
        const backdrop = document.getElementById('drawerBackdrop');
        const cartDrawer = document.getElementById('cartDrawer');
        const wishlistDrawer = document.getElementById('wishlistDrawer');

        function closeDrawers() {
            [cartDrawer, wishlistDrawer].forEach(d => d && d.classList.add('translate-x-full'));
            if (backdrop) {
                backdrop.classList.add('opacity-0','invisible');
                backdrop.classList.remove('opacity-100','visible');
            }
            document.body.style.overflow = '';
        }
        function openDrawer(drawer) {
            closeDrawers();
            drawer.classList.remove('translate-x-full');
            backdrop.classList.remove('opacity-0','invisible');
            backdrop.classList.add('opacity-100','visible');
            document.body.style.overflow = 'hidden';
        }

        backdrop?.addEventListener('click', closeDrawers);
        document.addEventListener('click', e => {
            if (e.target.closest('[data-drawer-close]')) closeDrawers();
        });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDrawers(); });

        async function loadCartDrawer() {
            try {
                const data = await api(routes.cartDrawer, 'GET');
                document.getElementById('cartDrawerBody').innerHTML = data.html;
                document.getElementById('cartDrawerCount').textContent = data.count;
                document.getElementById('cartDrawerSubtotal').textContent = Math.round(data.subtotal).toLocaleString();
                setCounts({ cart_count: data.count });
            } catch (e) { toast(e.message, false); }
        }
        async function loadWishlistDrawer() {
            try {
                const data = await api(routes.wishlistDrawer, 'GET');
                document.getElementById('wishlistDrawerBody').innerHTML = data.html;
                document.getElementById('wishlistDrawerCount').textContent = data.count;
                setCounts({ wishlist_count: data.count });
            } catch (e) { toast(e.message, false); }
        }

        // Open triggers
        document.addEventListener('click', e => {
            const cartBtn = e.target.closest('[data-open-cart]');
            if (cartBtn) {
                e.preventDefault();
                if (!requireAuth('view your cart')) return;
                openDrawer(cartDrawer); loadCartDrawer();
                return;
            }
            const wishBtn = e.target.closest('[data-open-wishlist]');
            if (wishBtn) {
                e.preventDefault();
                if (!requireAuth('view your wishlist')) return;
                openDrawer(wishlistDrawer); loadWishlistDrawer();
                return;
            }
        });

        // ---------- Add to cart (any element with [data-add-to-cart]) ----------
        document.addEventListener('click', async e => {
            const btn = e.target.closest('[data-add-to-cart]');
            if (!btn) return;
            e.preventDefault();
            if (!requireAuth('add items to your cart')) return;
            const productId = parseInt(btn.dataset.productId, 10);
            if (!productId) return;
            const qty = parseInt(btn.dataset.quantity || '1', 10);
            let options = {};
            try { options = JSON.parse(btn.dataset.options || '{}'); } catch(e){}
            btn.disabled = true;
            try {
                const data = await api(routes.cartAdd, 'POST', { product_id: productId, quantity: qty, options });
                setCounts({ cart_count: data.count });
                toast(data.message, data.ok);
                if (data.ok) { openDrawer(cartDrawer); loadCartDrawer(); }
            } catch (err) { toast(err.message, false); }
            finally { btn.disabled = false; }
        });

        // ---------- Toggle wishlist ([data-toggle-wishlist]) ----------
        document.addEventListener('click', async e => {
            const btn = e.target.closest('[data-toggle-wishlist]');
            if (!btn) return;
            e.preventDefault();
            if (!requireAuth('save items to your wishlist')) return;
            const productId = parseInt(btn.dataset.productId, 10);
            if (!productId) return;
            btn.disabled = true;
            try {
                const data = await api(routes.wishlistToggle, 'POST', { product_id: productId });
                setCounts({ wishlist_count: data.count });
                document.querySelectorAll(`[data-toggle-wishlist][data-product-id="${productId}"]`).forEach(el => {
                    el.classList.toggle('is-wishlisted', data.in_list);
                });
                toast(data.message, data.ok);
            } catch (err) { toast(err.message, false); }
            finally { btn.disabled = false; }
        });

        // ---------- Cart drawer actions (qty / remove) ----------
        document.getElementById('cartDrawerBody')?.addEventListener('click', async e => {
            const qtyBtn = e.target.closest('.cart-qty-btn');
            const removeBtn = e.target.closest('.cart-remove-btn');
            const li = e.target.closest('[data-line-key]');
            if (!li) return;
            const lineKey = li.dataset.lineKey;

            if (qtyBtn) {
                const delta = parseInt(qtyBtn.dataset.delta, 10);
                const current = parseInt(li.querySelector('.cart-qty-btn + span')?.textContent || '1', 10);
                const newQty = Math.max(0, current + delta);
                try {
                    const data = await api(routes.cartUpdate, 'PATCH', { line_key: lineKey, quantity: newQty });
                    setCounts({ cart_count: data.count });
                    await loadCartDrawer();
                } catch (err) { toast(err.message, false); }
            }
            if (removeBtn) {
                try {
                    const data = await api(routes.cartRemove, 'DELETE', { line_key: lineKey });
                    setCounts({ cart_count: data.count });
                    toast(data.message, true);
                    await loadCartDrawer();
                } catch (err) { toast(err.message, false); }
            }
        });

        // ---------- Wishlist drawer actions ----------
        document.getElementById('wishlistDrawerBody')?.addEventListener('click', async e => {
            const moveBtn = e.target.closest('.wishlist-add-to-cart-btn');
            const removeBtn = e.target.closest('.wishlist-remove-btn');

            if (moveBtn) {
                const pid = parseInt(moveBtn.dataset.productId, 10);
                moveBtn.disabled = true;
                try {
                    const add = await api(routes.cartAdd, 'POST', { product_id: pid, quantity: 1 });
                    const rem = await api(routes.wishlistRemove, 'DELETE', { product_id: pid });
                    setCounts({ cart_count: add.count, wishlist_count: rem.count });
                    toast('Moved to cart.', true);
                    await loadWishlistDrawer();
                } catch (err) { toast(err.message, false); moveBtn.disabled = false; }
            }
            if (removeBtn) {
                const pid = parseInt(removeBtn.dataset.productId, 10);
                try {
                    const data = await api(routes.wishlistRemove, 'DELETE', { product_id: pid });
                    setCounts({ wishlist_count: data.count });
                    toast(data.message, true);
                    await loadWishlistDrawer();
                    document.querySelectorAll(`[data-toggle-wishlist][data-product-id="${pid}"]`).forEach(el => {
                        el.classList.remove('is-wishlisted');
                    });
                } catch (err) { toast(err.message, false); }
            }
        });

        document.getElementById('wishlistMoveAllBtn')?.addEventListener('click', async () => {
            try {
                const data = await api(routes.wishlistMoveAll, 'POST');
                setCounts({ cart_count: data.cart_count, wishlist_count: data.wishlist_count });
                toast(data.message, data.ok);
                await loadWishlistDrawer();
            } catch (err) { toast(err.message, false); }
        });

        // expose for page-level scripts
        window.ExclusiveShop = { toast, setCounts, api, routes, loadCartDrawer, loadWishlistDrawer, openDrawer, closeDrawers, cartDrawer, wishlistDrawer, isAuthenticated, requireAuth };
    })();
    </script>

    @stack('scripts')
</body>
</html>
