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
            <h1 class="text-4xl font-medium mb-6 tracking-wider">Reset Password</h1>
            <p class="text-base mb-10">Enter your new password</p>

            <form action="{{ route('forgot.password.reset') }}" method="POST" class="space-y-6">
                @if(function_exists('csrf_field')) @csrf @endif

                {{-- Password --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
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

                <button type="submit" class="w-full bg-exclusive-red text-white py-4 rounded font-medium hover:bg-exclusive-red-hover transition mt-8">
                    Reset Password
                </button>
            </form>

            <p class="text-center text-base mt-8">
                <a href="{{ route('login') }}" class="font-medium underline underline-offset-4">Back to Login</a>
            </p>
        </div>
    </div>
</section>

@endsection
