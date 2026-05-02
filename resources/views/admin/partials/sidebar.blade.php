@php
    $current = Route::currentRouteName();
    $menuTop = [
        ['label' => 'Dashboard',     'route' => 'admin.dashboard', 'icon' => 'dashboard'],
        ['label' => 'Products',      'route' => 'admin.products',   'icon' => 'box'],
        ['label' => 'Categories',    'route' => 'admin.categories', 'icon' => 'folder'],
        ['label' => 'Payments (COD)',        'route' => 'admin.payments',         'icon' => 'payment'],
        ['label' => 'Payment with Card',     'route' => 'admin.online-payments',  'icon' => 'card'],
        ['label' => 'Payment Methods',       'route' => 'admin.payment-methods',       'icon' => 'wallet'],
        ['label' => 'Payment Method Types',  'route' => 'admin.payment-method-types',  'icon' => 'tag'],
        ['label' => 'Order Lists',      'route' => 'admin.orders',           'icon' => 'order'],
        ['label' => 'Coupon Code',   'route' => 'admin.coupons',   'icon' => 'coupon'],
        ['label' => 'Product Stock', 'route' => 'admin.stock',     'icon' => 'stock'],
        ['label' => 'Users',         'route' => 'admin.users',     'icon' => 'users'],
        ['label' => 'Complaints',    'route' => 'admin.complaints','icon' => 'complaint'],
    ];

    $iconPaths = [
        'dashboard' => '<path d="M3 13h8V3H3v10Zm0 8h8v-6H3v6Zm10 0h8V11h-8v10Zm0-18v6h8V3h-8Z" stroke-width="1.5"/>',
        'box'       => '<path d="M21 16V8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z M3.3 7 12 12l8.7-5 M12 22V12" stroke-width="1.5"/>',
        'folder'    => '<path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z" stroke-width="1.5"/>',
        'payment'   => '<rect x="2" y="6" width="20" height="13" rx="2" stroke-width="1.5"/><path d="M2 10h20M6 15h4" stroke-width="1.5"/>',
        'card'      => '<rect x="2" y="5" width="20" height="14" rx="2" stroke-width="1.5"/><path d="M2 9h20M6 14h6m4 0h2" stroke-width="1.5" stroke-linecap="round"/>',
        'wallet'    => '<path d="M3 7a2 2 0 0 1 2-2h13a2 2 0 0 1 2 2v3M3 7v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3M3 7h13M21 10h-4a2 2 0 1 0 0 4h4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>',
        'tag'       => '<path d="M20.59 13.41 13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="7" cy="7" r="1.5" stroke-width="1.5"/>',
        'order'     => '<path d="M9 17V7h6v10M4 17h16M4 21h16M4 13h3M17 13h3" stroke-width="1.5"/>',
        'coupon'    => '<path d="M4 8a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4V8Z" stroke-width="1.5"/><path d="M10 9v.01M14 15v.01M10 15l4-6" stroke-width="1.5" stroke-linecap="round"/>',
        'stock'     => '<path d="M20 7h-1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2ZM4 15h16 M4 7V4a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v3" stroke-width="1.5"/>',
        'users'     => '<path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm13 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        'complaint' => '<path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10ZM12 7v5M12 16v.01"/>',
    ];
@endphp

<aside id="adminSidebar" class="w-64 bg-white border-r-4 border-admin-primary shadow-admin-sidebar flex flex-col flex-shrink-0 lg:sticky lg:top-0 lg:h-screen h-full">
    {{-- Brand --}}
    <div class="px-6 py-6 border-b border-admin-border flex items-center gap-2">
        <svg class="w-8 h-8 text-admin-primary" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2L2 7l10 5 10-5-10-5ZM2 17l10 5 10-5M2 12l10 5 10-5"/>
        </svg>
        <span class="text-xl font-bold text-admin-text font-nunito">DashStack</span>
    </div>

    {{-- Menu --}}
    <nav class="flex-1 overflow-y-auto admin-scroll py-4">
        <ul class="space-y-1 px-3">
            @foreach($menuTop as $item)
                @php
                    $alertCount = 0;
                    $alertTitle = '';
                    if ($item['route'] === 'admin.orders' && ($pendingOrdersCount ?? 0) > 0) {
                        $alertCount = $pendingOrdersCount;
                        $alertTitle = "{$pendingOrdersCount} pending order" . ($pendingOrdersCount === 1 ? '' : 's');
                    } elseif ($item['route'] === 'admin.complaints' && ($unreadComplaintsCount ?? 0) > 0) {
                        $alertCount = $unreadComplaintsCount;
                        $alertTitle = "{$unreadComplaintsCount} unread complaint" . ($unreadComplaintsCount === 1 ? '' : 's');
                    }
                @endphp
                <li>
                    <a href="{{ route($item['route']) }}"
                       class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-md text-sm font-semibold transition {{ $current === $item['route'] ? 'active' : 'text-admin-text' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            {!! $iconPaths[$item['icon']] ?? '' !!}
                        </svg>
                        <span class="flex-1">{{ $item['label'] }}</span>
                        @if($alertCount > 0)
                            <span class="relative inline-flex items-center gap-1.5" title="{{ $alertTitle }}">
                                <span class="relative flex items-center justify-center w-3 h-3">
                                    <span class="absolute inline-flex h-3 w-3 rounded-full bg-admin-red opacity-60 animate-ping"></span>
                                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-admin-red"></span>
                                </span>
                                <span class="min-w-[18px] h-[18px] px-1.5 inline-flex items-center justify-center bg-admin-red text-white text-[10px] font-bold rounded-full leading-none">
                                    {{ $alertCount > 99 ? '99+' : $alertCount }}
                                </span>
                            </span>
                        @endif
                        @if(!empty($item['badge']))
                            <span class="bg-admin-red text-white text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    {{-- Bottom logout --}}
    <div class="px-3 py-4 border-t border-admin-border">
        <a href="{{ route('admin.logout') }}" class="flex items-center gap-3 px-4 py-3 rounded-md text-sm font-semibold text-admin-text hover:bg-admin-sidebar-hover transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="1.5" d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l-5-5 5-5M5 12h12"/>
            </svg>
            Logout
        </a>
    </div>
</aside>