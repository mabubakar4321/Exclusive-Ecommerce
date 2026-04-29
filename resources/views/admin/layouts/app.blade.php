<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'DashStack Admin' }}</title>

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800&family=Poppins:wght@400;500;600;700&display=swap">

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'admin-primary': '#4880FF',
                        'admin-primary-hover': '#3D6EE8',
                        'admin-bg': '#F5F6FA',
                        'admin-text': '#202224',
                        'admin-text-muted': '#A3AED0',
                        'admin-text-light': '#898989',
                        'admin-border': '#E0E4EC',
                        'admin-green': '#00B69B',
                        'admin-red': '#F93C65',
                        'admin-orange': '#FEC53D',
                        'admin-purple': '#8280FF',
                        'admin-sidebar-hover': '#F4F5FA',
                    },
                    fontFamily: {
                        'nunito': ['Nunito Sans', 'sans-serif'],
                        'poppins': ['Poppins', 'sans-serif'],
                    },
                    boxShadow: {
                        'admin-card': '6px 6px 54px 0 rgba(0, 0, 0, 0.05)',
                        'admin-sidebar': '4px 0 30px 0 rgba(231, 231, 231, 0.50)',
                    },
                }
            }
        }
    </script>

    <style>
        html { font-family: 'Nunito Sans', sans-serif; }
        body { background: #F5F6FA; color: #202224; }
        .admin-scroll::-webkit-scrollbar { width: 6px; height: 6px; }
        .admin-scroll::-webkit-scrollbar-track { background: transparent; }
        .admin-scroll::-webkit-scrollbar-thumb { background: #E0E4EC; border-radius: 3px; }
        .admin-scroll::-webkit-scrollbar-thumb:hover { background: #A3AED0; }
        /* active sidebar link - blue glow */
        .sidebar-link.active {
            background: #4880FF;
            color: white;
            border-right: 4px solid #202224;
        }
        .sidebar-link:not(.active):hover { background: #F4F5FA; }
        /* status badge */
        .badge { padding: 6px 14px; border-radius: 4px; font-size: 12px; font-weight: 500; display: inline-block; }
        .badge-delivered { background: #00B69B1A; color: #00B69B; }
        .badge-cancelled { background: #EF3826; color: white; opacity: 0.9; }
        .badge-pending { background: #FFA756; color: white; opacity: 0.9; }
        .badge-process { background: #6226EF; color: white; opacity: 0.9; }
        .badge-in-stock { background: #00B69B; color: white; opacity: 0.95; }
        .badge-out-stock { background: #EF3826; color: white; opacity: 0.9; }

        /* Admin sidebar responsive */
        @media (max-width: 1023px) {
            #adminSidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                z-index: 70;
                transform: translateX(-100%);
                transition: transform .3s ease;
            }
            #adminSidebar.is-open { transform: translateX(0); }
        }
    </style>

    @stack('styles')
</head>
<body class="font-nunito text-admin-text">

<div class="flex min-h-screen">
    {{-- Sidebar --}}
    @include('admin.partials.sidebar')

    {{-- Mobile backdrop --}}
    <div id="adminSidebarBackdrop" class="fixed inset-0 bg-black/50 z-[65] opacity-0 invisible transition-opacity lg:hidden"></div>

    {{-- Main content area --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Top bar --}}
        @include('admin.partials.topbar')

        {{-- Page content --}}
        <main class="flex-1 p-4 sm:p-6 md:p-8 overflow-auto admin-scroll">
            @yield('content')
        </main>
    </div>
</div>

<script>
(function () {
    const sidebar  = document.getElementById('adminSidebar');
    const backdrop = document.getElementById('adminSidebarBackdrop');
    const toggles  = document.querySelectorAll('[data-admin-sidebar-toggle]');

    function open() {
        sidebar?.classList.add('is-open');
        backdrop?.classList.remove('opacity-0','invisible');
        backdrop?.classList.add('opacity-100','visible');
        document.body.style.overflow = 'hidden';
    }
    function close() {
        sidebar?.classList.remove('is-open');
        backdrop?.classList.add('opacity-0','invisible');
        backdrop?.classList.remove('opacity-100','visible');
        document.body.style.overflow = '';
    }
    toggles.forEach(btn => btn.addEventListener('click', () => {
        if (sidebar?.classList.contains('is-open')) close(); else open();
    }));
    backdrop?.addEventListener('click', close);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) close();
    });
})();
</script>

@stack('scripts')
</body>
</html>