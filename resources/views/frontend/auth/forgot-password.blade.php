@extends('frontend.layouts.app')

@section('content')

<section class="max-w-[1400px] mx-auto py-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        {{-- Left illustration --}}
        <div class="bg-[#CBE4E8] rounded-r overflow-hidden h-[700px] flex items-center justify-center">
            <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=900&auto=format" alt="Shopping"
                 class="w-full h-full object-cover">
        </div>
        {{-- Right form --}}
        <div class="max-w-md w-full px-4 mx-auto lg:mx-0">
            <h1 class="text-4xl font-medium mb-6 tracking-wider">Forgot Password</h1>
            <p class="text-base mb-10">Enter your email to reset your password</p>

            <form action="{{ route('forgot.email.verify') }}" method="POST" class="space-y-8">
                @if(function_exists('csrf_field')) @csrf @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" required placeholder="Enter your email"
                           class="w-full border border-gray-300 px-4 py-3 rounded focus:outline-none focus:border-exclusive-red @error('email') border-red-500 @enderror">
                    @error('email')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-exclusive-red text-white py-4 rounded font-medium hover:bg-exclusive-red-hover transition">
                    Continue
                </button>
            </form>

            <p class="text-center text-base mt-8">
                Remember your password?
                <a href="{{ route('login') }}" class="font-medium underline underline-offset-4 ml-2">Log in</a>
            </p>
        </div>
    </div>
</section>

@endsection
