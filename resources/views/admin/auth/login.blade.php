<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Exclusive</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap">
    <script>
        tailwind.config = {
            theme: { extend: {
                colors: {
                    'brand':         '#DB4444',
                    'brand-hover':   '#c63a3a',
                    'ink':           '#0F0F12',
                    'ink-2':         '#1A1A20',
                    'paper':         '#FAFAFB',
                    'line':          '#E6E7EB',
                    'muted':         '#6B7280',
                },
                fontFamily: {
                    sans: ['Inter', 'system-ui', 'sans-serif'],
                    mono: ['JetBrains Mono', 'monospace'],
                },
            }}
        }
    </script>
    <style>
        html, body { font-family: 'Inter', system-ui, sans-serif; }
        .grid-bg {
            background-image:
                linear-gradient(to right, rgba(255,255,255,0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 44px 44px;
        }
        @keyframes pulseDot { 0%,100%{opacity:.4} 50%{opacity:1} }
        .pulse-dot { animation: pulseDot 2s ease-in-out infinite; }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-6px)} }
        .float-1 { animation: float 6s ease-in-out infinite; }
        .float-2 { animation: float 7s ease-in-out infinite 0.6s; }
        .float-3 { animation: float 8s ease-in-out infinite 1.2s; }
    </style>
</head>
<body class="min-h-screen bg-paper text-ink antialiased">

<div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">

    {{-- ============ LEFT: Brand panel ============ --}}
    <aside class="hidden lg:flex lg:col-span-7 relative overflow-hidden text-white
                  bg-[radial-gradient(ellipse_at_top_left,_#1c1f2a_0%,_#0d0d12_55%,_#000_100%)]">

        {{-- decorative glows --}}
        <div class="pointer-events-none absolute -top-32 -left-24 w-[520px] h-[520px] rounded-full bg-brand/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-40 -right-20 w-[560px] h-[560px] rounded-full bg-indigo-500/10 blur-3xl"></div>

        {{-- subtle grid --}}
        <div class="pointer-events-none absolute inset-0 grid-bg opacity-60"></div>

        <div class="relative z-10 flex flex-col justify-between p-12 xl:p-16 w-full">

            {{-- top: brand --}}
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <span class="w-10 h-10 rounded-xl bg-white text-ink font-bold flex items-center justify-center text-lg shadow-lg group-hover:scale-105 transition">E</span>
                    <div>
                        <p class="text-base font-semibold leading-none">Exclusive</p>
                        <p class="text-[11px] text-white/50 tracking-[0.18em] uppercase mt-1">Admin Workspace</p>
                    </div>
                </a>
                <span class="inline-flex items-center gap-2 text-[11px] tracking-wider uppercase text-white/70 px-3 py-1.5 rounded-full ring-1 ring-white/15 bg-white/5 backdrop-blur-sm">
                    <span class="relative flex w-2 h-2">
                        <span class="absolute inline-flex w-full h-full rounded-full bg-emerald-400 opacity-60 pulse-dot"></span>
                        <span class="relative inline-flex w-2 h-2 rounded-full bg-emerald-400"></span>
                    </span>
                    All systems operational
                </span>
            </div>

            {{-- middle: dashboard preview --}}
            <div class="relative my-12 xl:my-16">
                {{-- main metric card --}}
                <div class="float-1 relative bg-white/5 backdrop-blur-md rounded-2xl ring-1 ring-white/10 p-6 max-w-md shadow-[0_30px_80px_-20px_rgba(0,0,0,0.5)]">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs text-white/60 tracking-wide">Revenue · Last 30 days</span>
                        <span class="text-[10px] text-emerald-300 font-mono">▲ 12.4%</span>
                    </div>
                    <p class="text-3xl xl:text-4xl font-semibold tracking-tight mb-4">Rs 4,82,610</p>

                    {{-- mini sparkline --}}
                    <svg viewBox="0 0 300 60" class="w-full h-12">
                        <defs>
                            <linearGradient id="spark" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#DB4444" stop-opacity="0.4"/>
                                <stop offset="100%" stop-color="#DB4444" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        <path d="M0 45 L30 38 L60 42 L90 30 L120 33 L150 22 L180 28 L210 18 L240 24 L270 12 L300 16 L300 60 L0 60 Z" fill="url(#spark)"/>
                        <path d="M0 45 L30 38 L60 42 L90 30 L120 33 L150 22 L180 28 L210 18 L240 24 L270 12 L300 16" fill="none" stroke="#DB4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>

                {{-- floating chip 1 - orders --}}
                <div class="float-2 absolute -right-2 top-2 bg-white text-ink rounded-xl shadow-2xl ring-1 ring-black/5 px-4 py-3 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-brand/10 text-brand flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M5 8h14l-1 13H6L5 8ZM9 8a3 3 0 0 1 6 0"/></svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-muted uppercase tracking-wide">New orders</p>
                        <p class="text-sm font-semibold">128 today</p>
                    </div>
                </div>

                {{-- floating chip 2 - customers --}}
                <div class="float-3 absolute -left-3 -bottom-6 bg-white text-ink rounded-xl shadow-2xl ring-1 ring-black/5 px-4 py-3 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4" stroke-width="1.8"/><path stroke-width="1.8" stroke-linecap="round" d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-muted uppercase tracking-wide">Customers</p>
                        <p class="text-sm font-semibold">+42 this week</p>
                    </div>
                </div>
            </div>

            {{-- bottom: editorial copy + footer --}}
            <div>
                <span class="inline-flex items-center gap-2 text-[11px] tracking-[0.2em] uppercase text-white/70 mb-4">
                    <span class="w-6 h-px bg-brand"></span>
                    Control Center
                </span>
                <h1 class="font-semibold leading-[1.1] tracking-tight text-3xl xl:text-[40px] mb-4">
                    Run your store with
                    <span class="block bg-gradient-to-r from-white via-white to-white/50 bg-clip-text text-transparent">clarity and confidence.</span>
                </h1>
                <p class="text-white/65 max-w-md text-sm leading-7">
                    Inventory, orders, customers, and insights — every lever you need, organized in one place.
                </p>

                <div class="mt-10 pt-6 border-t border-white/10 flex items-center justify-between text-[11px] text-white/40">
                    <span>© {{ date('Y') }} Exclusive · Internal use only</span>
                    <span class="font-mono">v2.4.0</span>
                </div>
            </div>
        </div>
    </aside>

    {{-- ============ RIGHT: Form panel ============ --}}
    <main class="lg:col-span-5 flex items-center justify-center p-6 sm:p-10 lg:p-14">
        <div class="w-full max-w-md">

            {{-- mobile brand --}}
            <a href="{{ route('home') }}" class="lg:hidden flex items-center gap-3 mb-10">
                <span class="w-10 h-10 rounded-xl bg-ink text-white font-bold flex items-center justify-center text-lg">E</span>
                <div>
                    <p class="text-base font-semibold leading-none">Exclusive</p>
                    <p class="text-[11px] text-muted tracking-[0.18em] uppercase mt-1">Admin Workspace</p>
                </div>
            </a>

            <div class="mb-8">
                <p class="text-[11px] tracking-[0.2em] uppercase text-brand font-semibold mb-3">Sign in</p>
                <h2 class="text-3xl sm:text-[34px] font-semibold tracking-tight leading-tight">Welcome back.</h2>
                <p class="text-muted mt-3 text-sm">Use your admin credentials to access the control center.</p>
            </div>

            <form action="{{ route('admin.login.post') ?? '#' }}" method="POST" class="space-y-5">
                @if(function_exists('csrf_field')) @csrf @endif

                {{-- Email --}}
                <div>
                    <label class="block text-xs font-semibold text-ink mb-2 tracking-wide">EMAIL ADDRESS</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/></svg>
                        </span>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="you@exclusive.pk"
                               class="w-full rounded-lg pl-10 pr-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand/15 focus:border-brand border @error('email') border-red-500 @else border-line @enderror">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-semibold text-ink tracking-wide">PASSWORD</label>
                        <button type="button" id="openForgotModal" class="text-xs text-brand font-semibold hover:text-brand-hover transition">Forgot?</button>
                    </div>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2" stroke-width="1.8"/><path stroke-width="1.8" stroke-linecap="round" d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
                        </span>
                        <input id="passwordField" type="password" name="password" required placeholder="Enter your password"
                               class="w-full rounded-lg pl-10 pr-11 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand/15 focus:border-brand border @error('password') border-red-500 @else border-line @enderror">
                        <button type="button" id="togglePassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted hover:text-ink transition" aria-label="Show password">
                            <svg id="eyeIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3" stroke-width="1.8"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-sm pt-1">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded accent-brand">
                        <span class="text-muted">Keep me signed in</span>
                    </label>
                </div>

                <button type="submit"
                        class="group w-full bg-ink text-white py-3.5 rounded-lg font-semibold text-sm hover:bg-ink-2 transition flex items-center justify-center gap-2
                               shadow-[0_10px_30px_-10px_rgba(0,0,0,0.4)] hover:shadow-[0_14px_36px_-10px_rgba(0,0,0,0.5)]">
                    Sign in to dashboard
                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                </button>
            </form>

            {{-- secure note --}}
            <div class="mt-8 flex items-center gap-2 text-xs text-muted">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 22s7-3 7-10V5l-7-3-7 3v7c0 7 7 10 7 10Z"/><path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/></svg>
                Protected by 256-bit TLS · Activity is monitored.
            </div>

            <p class="text-center text-sm text-muted mt-10">
                Don't have access? <a href="mailto:support@exclusive.pk" class="text-ink font-semibold underline underline-offset-4">Contact administrator</a>
            </p>
        </div>
    </main>
</div>

{{-- Forgot password modals --}}
<div id="forgotEmailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm px-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl ring-1 ring-black/5 p-8 relative">
        <button type="button" class="close-forgot-modal absolute top-3 right-4 text-2xl text-muted hover:text-ink">&times;</button>
        <p class="text-[11px] tracking-[0.2em] uppercase text-brand font-semibold mb-2">Recover access</p>
        <h2 class="text-2xl font-semibold tracking-tight mb-2">Forgot password?</h2>
        <p class="text-sm text-muted mb-6">Enter your admin email to continue.</p>
        <form id="forgotEmailForm" class="space-y-5">
            <div>
                <input type="email" name="email" required placeholder="admin@exclusive.pk"
                       class="w-full border border-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/15 focus:border-brand">
                <p class="forgot-email-error text-red-500 text-xs mt-2 hidden"></p>
            </div>
            <button type="submit" class="w-full bg-ink text-white py-3 rounded-lg font-semibold hover:bg-ink-2 transition">Continue</button>
        </form>
    </div>
</div>

<div id="forgotResetModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm px-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl ring-1 ring-black/5 p-8 relative">
        <button type="button" class="close-forgot-modal absolute top-3 right-4 text-2xl text-muted hover:text-ink">&times;</button>
        <p class="text-[11px] tracking-[0.2em] uppercase text-brand font-semibold mb-2">Reset</p>
        <h2 class="text-2xl font-semibold tracking-tight mb-2">Set a new password</h2>
        <p class="text-sm text-muted mb-6">Choose a strong password for this admin account.</p>
        <form id="forgotResetForm" class="space-y-5">
            <div>
                <input type="password" name="password" required placeholder="New password"
                       class="w-full border border-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/15 focus:border-brand">
                <p class="forgot-password-error text-red-500 text-xs mt-2 hidden"></p>
                <p class="text-xs text-muted mt-2">Min 8 chars · uppercase, lowercase, and a number.</p>
            </div>
            <div>
                <input type="password" name="password_confirmation" required placeholder="Confirm new password"
                       class="w-full border border-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/15 focus:border-brand">
            </div>
            <button type="submit" class="w-full bg-ink text-white py-3 rounded-lg font-semibold hover:bg-ink-2 transition">Reset password</button>
        </form>
    </div>
</div>

<script>
(function () {
    const csrf = document.querySelector('input[name="_token"]')?.value;

    /* password show/hide */
    const togglePassword = document.getElementById('togglePassword');
    const passwordField  = document.getElementById('passwordField');
    togglePassword?.addEventListener('click', () => {
        const isText = passwordField.type === 'text';
        passwordField.type = isText ? 'password' : 'text';
        togglePassword.setAttribute('aria-label', isText ? 'Show password' : 'Hide password');
    });

    /* forgot-password modals */
    const emailModal = document.getElementById('forgotEmailModal');
    const resetModal = document.getElementById('forgotResetModal');
    const openBtn    = document.getElementById('openForgotModal');
    const emailForm  = document.getElementById('forgotEmailForm');
    const resetForm  = document.getElementById('forgotResetForm');
    const emailError = emailModal.querySelector('.forgot-email-error');
    const passError  = resetModal.querySelector('.forgot-password-error');

    function showModal(el) { el.classList.remove('hidden'); el.classList.add('flex'); }
    function hideModal(el) { el.classList.add('hidden'); el.classList.remove('flex'); }
    function hideAll()     { hideModal(emailModal); hideModal(resetModal); }

    openBtn.addEventListener('click', () => { emailError.classList.add('hidden'); emailForm.reset(); showModal(emailModal); });
    document.querySelectorAll('.close-forgot-modal').forEach(b => b.addEventListener('click', hideAll));
    [emailModal, resetModal].forEach(m => m.addEventListener('click', e => { if (e.target === m) hideAll(); }));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') hideAll(); });

    emailForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        emailError.classList.add('hidden');
        const res = await fetch('{{ route('admin.forgot.email.verify') }}', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ email: emailForm.email.value }),
        });
        const data = await res.json().catch(() => ({}));
        if (res.ok && data.ok) {
            hideModal(emailModal);
            passError.classList.add('hidden');
            resetForm.reset();
            showModal(resetModal);
        } else {
            emailError.textContent = data.errors?.email?.[0] || 'Something went wrong.';
            emailError.classList.remove('hidden');
        }
    });

    resetForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        passError.classList.add('hidden');
        const res = await fetch('{{ route('admin.forgot.password.reset') }}', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ password: resetForm.password.value, password_confirmation: resetForm.password_confirmation.value }),
        });
        const data = await res.json().catch(() => ({}));
        if (res.ok && data.ok) {
            window.location.href = data.redirect || '{{ route('admin.login') }}';
        } else {
            const msg = data.errors?.password?.[0] || data.errors?.email?.[0] || 'Unable to reset password.';
            passError.textContent = msg;
            passError.classList.remove('hidden');
        }
    });
})();
</script>

</body>
</html>
