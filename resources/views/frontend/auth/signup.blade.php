@extends('frontend.layouts.app')

@section('content')

<section class="max-w-[1400px] mx-auto py-8 sm:py-12 lg:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 sm:gap-12 lg:gap-16 items-center">
        {{-- Left illustration --}}
        <div class="hidden lg:block relative rounded-r-2xl overflow-hidden h-[700px]">
            <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1200&auto=format&fit=crop" alt="Join Exclusive"
                 class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-tr from-black/60 via-black/20 to-transparent"></div>
            <div class="absolute left-10 bottom-10 right-10 text-white">
                <span class="inline-block text-[11px] tracking-[0.2em] uppercase text-white/80 mb-3">Join Exclusive</span>
                <h2 class="text-3xl xl:text-4xl font-semibold tracking-tight leading-tight">Start shopping<br>the smarter way.</h2>
                <p class="text-sm text-white/80 mt-4 max-w-sm">Get 10% off your first order, exclusive deals, and faster checkout.</p>
            </div>
        </div>
        {{-- Right form --}}
        <div class="max-w-md w-full px-4 mx-auto lg:mx-0">
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-medium mb-4 sm:mb-6 tracking-wider">Create an account</h1>
            <p class="text-sm sm:text-base mb-6 sm:mb-10">Enter your details below</p>

            <form action="{{ route('signup.post') ?? '#' }}" method="POST" class="space-y-5 sm:space-y-6">
                @if(function_exists('csrf_field')) @csrf @endif

                {{-- Name --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                    <input type="text" name="name" required placeholder="Enter your full name"
                           class="w-full border border-gray-300 px-4 py-3 rounded focus:outline-none focus:border-exclusive-red @error('name') border-red-500 @enderror">
                    @error('name')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" required placeholder="Enter your email"
                           class="w-full border border-gray-300 px-4 py-3 rounded focus:outline-none focus:border-exclusive-red @error('email') border-red-500 @enderror">
                    @error('email')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Phone --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number (Pakistan)</label>
                    <input type="tel" name="phone" required placeholder="+92301XXXXXXX"
                           class="w-full border border-gray-300 px-4 py-3 rounded focus:outline-none focus:border-exclusive-red @error('phone') border-red-500 @enderror">
                    @error('phone')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Format: +92 followed by 10 digits (e.g., +923001234567)</p>
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" required placeholder="Minimum 8 characters (uppercase, lowercase, number)"
                           class="w-full border border-gray-300 px-4 py-3 rounded focus:outline-none focus:border-exclusive-red @error('password') border-red-500 @enderror">
                    @error('password')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                    <p class="text-xs text-gray-500 mt-2">Password must contain:</p>
                    <ul class="text-xs text-gray-500 list-disc list-inside">
                        <li>At least 8 characters</li>
                        <li>Uppercase letter (A-Z)</li>
                        <li>Lowercase letter (a-z)</li>
                        <li>Number (0-9)</li>
                    </ul>
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" required placeholder="Re-enter your password"
                           class="w-full border border-gray-300 px-4 py-3 rounded focus:outline-none focus:border-exclusive-red @error('password_confirmation') border-red-500 @enderror">
                    @error('password_confirmation')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-exclusive-red text-white py-3 sm:py-4 rounded font-medium hover:bg-exclusive-red-hover transition mt-6 sm:mt-8 text-sm sm:text-base">
                    Create Account
                </button>

                <a href="{{ route('google.redirect') }}" class="w-full border border-gray-400 bg-white py-3 sm:py-4 rounded font-medium flex items-center justify-center gap-3 sm:gap-4 hover:bg-gray-50 transition text-sm sm:text-base">
                    <svg class="w-6 h-6" viewBox="0 0 24 24">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09Z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23Z" fill="#34A853"/>
                        <path d="M5.84 14.1c-.22-.66-.35-1.36-.35-2.1s.13-1.44.35-2.1V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.61Z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84C6.71 7.31 9.14 5.38 12 5.38Z" fill="#EA4335"/>
                    </svg>
                    Sign up with Google
                </a>
            </form>

            <p class="text-center text-base mt-8">
                Already have account?
                <a href="{{ route('login') }}" class="font-medium underline underline-offset-4 ml-2">Log in</a>
            </p>
        </div>
    </div>
</section>

@endsection
