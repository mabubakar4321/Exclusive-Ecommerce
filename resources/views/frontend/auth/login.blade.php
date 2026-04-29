@extends('frontend.layouts.app')

@section('content')

@if(session('success'))
    <div id="flashSuccess" class="max-w-[1400px] mx-auto mt-6 px-4">
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
    </div>
@endif

<section class="max-w-[1400px] mx-auto py-8 sm:py-12 lg:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 sm:gap-12 lg:gap-16 items-center">
        {{-- Left illustration --}}
        <div class="hidden lg:block relative rounded-r-2xl overflow-hidden h-[700px] shadow-[0_30px_80px_-20px_rgba(0,0,0,0.4)]">
            <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=1400&auto=format&fit=crop"
                 alt="Welcome back"
                 class="absolute inset-0 w-full h-full object-cover">

            {{-- premium gradient layers --}}
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-black/30 via-transparent to-exclusive-red/15 mix-blend-overlay"></div>

            {{-- top brand row --}}
            <div class="absolute top-8 left-8 right-8 flex items-center justify-between text-white">
                <span class="text-lg font-bold tracking-tight">Exclusive</span>
                <span class="text-[11px] tracking-[0.2em] uppercase text-white/70">Members Only</span>
            </div>

            {{-- bottom hero text --}}
            <div class="absolute left-10 bottom-10 right-10 text-white">
                <span class="inline-flex items-center gap-2 text-[11px] tracking-[0.2em] uppercase text-white/80 mb-4">
                    <span class="w-6 h-px bg-exclusive-red"></span>
                    Welcome Back
                </span>
                <h2 class="text-3xl xl:text-[40px] font-semibold tracking-tight leading-[1.1] mb-4">
                    Style worth<br>
                    <span class="bg-gradient-to-r from-white via-white to-white/60 bg-clip-text text-transparent">coming back to.</span>
                </h2>
                <p class="text-sm text-white/80 max-w-sm leading-6">Your wishlist, cart and orders — all waiting for you.</p>

                {{-- trust pills --}}
                <div class="flex flex-wrap items-center gap-2 mt-6">
                    <span class="inline-flex items-center gap-1.5 text-[11px] px-3 py-1.5 rounded-full bg-white/10 backdrop-blur-sm ring-1 ring-white/20">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Free returns
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-[11px] px-3 py-1.5 rounded-full bg-white/10 backdrop-blur-sm ring-1 ring-white/20">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/></svg>
                        24/7 support
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-[11px] px-3 py-1.5 rounded-full bg-white/10 backdrop-blur-sm ring-1 ring-white/20">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 22s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z"/></svg>
                        Across Pakistan
                    </span>
                </div>
            </div>
        </div>
        {{-- Right form --}}
        <div class="max-w-md w-full px-4 mx-auto lg:mx-0">
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-medium mb-4 sm:mb-6 tracking-wider">Log in to Exclusive</h1>
            <p class="text-sm sm:text-base mb-6 sm:mb-10">Enter your details below</p>

            <form action="{{ route('login.post') ?? '#' }}" method="POST" class="space-y-6 sm:space-y-10">
                @if(function_exists('csrf_field')) @csrf @endif
                <div>
                    <input type="text" name="email_or_phone" value="{{ old('email_or_phone') }}" required placeholder="Email or +92 Phone Number"
                           class="w-full border-b pb-3 text-sm sm:text-base focus:outline-none focus:border-black @error('email_or_phone') border-red-500 @else border-gray-400 @enderror">
                    @error('email_or_phone')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <input type="password" name="password" required placeholder="Password"
                           class="w-full border-b pb-3 text-sm sm:text-base focus:outline-none focus:border-black @error('password') border-red-500 @else border-gray-400 @enderror">
                    @error('password')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex items-center justify-between pt-2 sm:pt-4 flex-wrap gap-3">
                    <button type="submit" class="btn-primary !py-3 sm:!py-4 !px-8 sm:!px-12 text-sm sm:text-base">Log In</button>
                    <button type="button" id="openForgotModal" class="text-exclusive-red text-sm sm:text-base">Forget Password?</button>
                </div>
            </form>

            <div class="relative my-8">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-white text-gray-500">Or continue with</span>
                </div>
            </div>

            <p class="text-center text-base mt-8">
                Don't have an account?
                <a href="{{ route('signup') }}" class="font-medium underline underline-offset-4 ml-2">Sign up</a>
            </p>
        </div>
    </div>
</section>

{{-- Forgot password modals --}}
<div id="forgotEmailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4">
    <div class="bg-white w-full max-w-md rounded-lg shadow-lg p-8 relative">
        <button type="button" class="close-forgot-modal absolute top-3 right-4 text-2xl text-gray-500 hover:text-black">&times;</button>
        <h2 class="text-2xl font-semibold mb-2">Forgot Password</h2>
        <p class="text-sm text-gray-600 mb-6">Enter your account email to continue.</p>
        <form id="forgotEmailForm" class="space-y-5">
            <div>
                <input type="email" name="email" required placeholder="Email address"
                       class="w-full border border-gray-300 px-4 py-3 rounded focus:outline-none focus:border-exclusive-red">
                <p class="forgot-email-error text-red-500 text-sm mt-2 hidden"></p>
            </div>
            <button type="submit" class="w-full bg-exclusive-red text-white py-3 rounded font-medium hover:bg-exclusive-red-hover transition">Continue</button>
        </form>
    </div>
</div>

<div id="forgotResetModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4">
    <div class="bg-white w-full max-w-md rounded-lg shadow-lg p-8 relative">
        <button type="button" class="close-forgot-modal absolute top-3 right-4 text-2xl text-gray-500 hover:text-black">&times;</button>
        <h2 class="text-2xl font-semibold mb-2">Set New Password</h2>
        <p class="text-sm text-gray-600 mb-6">Choose a new password for your account.</p>
        <form id="forgotResetForm" class="space-y-5">
            <div>
                <input type="password" name="password" required placeholder="New password"
                       class="w-full border border-gray-300 px-4 py-3 rounded focus:outline-none focus:border-exclusive-red">
                <p class="forgot-password-error text-red-500 text-sm mt-2 hidden"></p>
                <p class="text-xs text-gray-500 mt-2">Min 8 chars, with uppercase, lowercase, and a number.</p>
            </div>
            <div>
                <input type="password" name="password_confirmation" required placeholder="Confirm new password"
                       class="w-full border border-gray-300 px-4 py-3 rounded focus:outline-none focus:border-exclusive-red">
            </div>
            <button type="submit" class="w-full bg-exclusive-red text-white py-3 rounded font-medium hover:bg-exclusive-red-hover transition">Reset Password</button>
        </form>
    </div>
</div>

<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        || document.querySelector('input[name="_token"]')?.value;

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

    emailForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        emailError.classList.add('hidden');
        const res = await fetch('{{ route('forgot.email.verify') }}', {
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
        const res = await fetch('{{ route('forgot.password.reset') }}', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ password: resetForm.password.value, password_confirmation: resetForm.password_confirmation.value }),
        });
        const data = await res.json().catch(() => ({}));
        if (res.ok && data.ok) {
            window.location.href = data.redirect || '{{ route('login') }}';
        } else {
            const msg = data.errors?.password?.[0] || data.errors?.email?.[0] || 'Unable to reset password.';
            passError.textContent = msg;
            passError.classList.remove('hidden');
        }
    });
})();
</script>

@endsection
