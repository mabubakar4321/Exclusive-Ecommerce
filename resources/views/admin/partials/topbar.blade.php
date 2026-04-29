<header class="bg-white border-b border-admin-border sticky top-0 z-40">
    <div class="flex items-center justify-between px-4 sm:px-6 md:px-8 py-3 sm:py-4 gap-3">
        {{-- Left: mobile menu + search --}}
        <div class="flex items-center gap-3 sm:gap-4 flex-1 min-w-0 max-w-md">
            <button type="button" data-admin-sidebar-toggle class="text-admin-text p-1 -ml-1" aria-label="Toggle menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div class="relative flex-1 hidden sm:block">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-admin-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7" stroke-width="2"/><path stroke-width="2" stroke-linecap="round" d="m20 20-3.5-3.5"/>
                </svg>
                <input type="text" placeholder="Search" class="w-full bg-admin-bg border border-admin-border rounded-2xl pl-11 pr-4 py-2 sm:py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20">
            </div>
        </div>

        {{-- Right: notifications + language + profile --}}
        <div class="flex items-center gap-3 sm:gap-4 md:gap-6">
            {{-- Search (mobile) --}}
            <button type="button" class="sm:hidden w-9 h-9 bg-admin-bg rounded-full flex items-center justify-center" aria-label="Search">
                <svg class="w-4 h-4 text-admin-text" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7" stroke-width="2"/><path stroke-width="2" stroke-linecap="round" d="m20 20-3.5-3.5"/>
                </svg>
            </button>

            {{-- Notifications --}}
            <button class="relative w-9 h-9 sm:w-10 sm:h-10 bg-admin-bg rounded-full flex items-center justify-center hover:bg-gray-100" aria-label="Notifications">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-admin-text" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.5" d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 0 1-3.4 0"/>
                </svg>
                <span class="absolute top-1 right-1 bg-admin-red text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">6</span>
            </button>

            {{-- Language --}}
            <button class="hidden md:flex items-center gap-2 text-sm text-admin-text">
                <span class="w-6 h-6 rounded-full overflow-hidden flex items-center justify-center bg-white border border-gray-200">
                    <svg viewBox="0 0 60 30" class="w-full h-full">
                        <clipPath id="uk-a"><path d="M0 0v30h60V0z"/></clipPath>
                        <path fill="#012169" d="M0 0v30h60V0z"/>
                        <path stroke="#fff" stroke-width="6" d="m0 0 60 30m0-30L0 30" clip-path="url(#uk-a)"/>
                        <path stroke="#C8102E" stroke-width="4" d="m0 0 60 30m0-30L0 30" clip-path="url(#uk-a)"/>
                        <path stroke="#fff" stroke-width="10" d="M30 0v30M0 15h60"/>
                        <path stroke="#C8102E" stroke-width="6" d="M30 0v30M0 15h60"/>
                    </svg>
                </span>
                <span>English</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="m6 9 6 6 6-6"/></svg>
            </button>

            {{-- Profile --}}
            <div class="flex items-center gap-2 sm:gap-3 cursor-pointer">
                <img src="https://i.pravatar.cc/100?img=47" alt="Moni Roy" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full object-cover">
                <div class="hidden md:block">
                    <p class="text-sm font-bold text-admin-text">Moni Roy</p>
                    <p class="text-xs text-admin-text-muted">Admin</p>
                </div>
                <svg class="w-4 h-4 text-admin-text hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="m6 9 6 6 6-6"/></svg>
            </div>
        </div>
    </div>
</header>
