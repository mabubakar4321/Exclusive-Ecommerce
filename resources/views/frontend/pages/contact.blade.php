@extends('frontend.layouts.app')

@section('content')

@include('frontend.components.breadcrumb', [
    'items' => [['label' => 'Home', 'url' => route('home')], ['label' => 'Contact']]
])

<section class="max-w-[1200px] mx-auto px-4 pb-16 sm:pb-24 lg:pb-32">

    {{-- Heading --}}
    <div class="text-center mb-8 sm:mb-12">
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-semibold tracking-wide mb-3">If You Have Any Complaint, Please Contact Us</h1>
        <p class="text-text-2 text-sm sm:text-base max-w-2xl mx-auto">
            Our support team is ready to listen. Reach out by phone, email, or fill out the form below — we'll get back to you within 24 hours.
        </p>
    </div>

    @if(session('success'))
        <div class="max-w-2xl mx-auto mb-6 p-4 bg-green-50 border border-exclusive-green text-green-700 rounded text-sm text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_2fr] gap-6 sm:gap-8">
        {{-- left contact card --}}
        <div class="bg-white shadow-[0_1px_13px_0_rgba(0,0,0,0.05)] rounded p-5 sm:p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-exclusive-red rounded-full flex items-center justify-center text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.1-8.6A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.6a2 2 0 0 1-.5 2.1L7.9 9.8a16 16 0 0 0 6 6l1.4-1.4a2 2 0 0 1 2.1-.5c.8.3 1.7.5 2.6.6a2 2 0 0 1 1.7 2Z"/></svg>
                </div>
                <h3 class="text-base font-medium">Call To Us</h3>
            </div>
            <p class="text-sm mb-4">We are available 24/7, 7 days a week.</p>
            <p class="text-sm mb-6">
                Phone:
                <a href="tel:+923156313648" class="font-semibold link-hover">+92 315 6313648</a>
            </p>

            <hr class="border-stroke my-6">

            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-exclusive-red rounded-full flex items-center justify-center text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/><path stroke-width="1.5" d="m22 6-10 7L2 6"/></svg>
                </div>
                <h3 class="text-base font-medium">Write To Us</h3>
            </div>
            <p class="text-sm mb-4">Fill out the form and we'll contact you within 24 hours.</p>
            <p class="text-sm mb-2">
                Email:
                <a href="mailto:bakarwebsolutions@gmail.com" class="font-semibold link-hover break-all">bakarwebsolutions@gmail.com</a>
            </p>
            <p class="text-sm">
                Email:
                <a href="mailto:abubakar0228648@gmail.com" class="font-semibold link-hover break-all">abubakar0228648@gmail.com</a>
            </p>
        </div>

        {{-- right form --}}
        <div class="bg-white shadow-[0_1px_13px_0_rgba(0,0,0,0.05)] rounded p-5 sm:p-8">
            <form action="{{ route('contact.post') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-4 mb-5 sm:mb-6">
                    <div>
                        <input type="text" name="name" value="{{ old('name') }}" required maxlength="150" placeholder="Your Name *"
                               class="input-field @error('name') !outline-1 !outline-exclusive-red @enderror">
                        @error('name') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <input type="email" name="email" value="{{ old('email') }}" required maxlength="180" placeholder="Your Email *"
                               class="input-field @error('email') !outline-1 !outline-exclusive-red @enderror">
                        @error('email') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <input type="tel" name="phone" value="{{ old('phone') }}" required maxlength="30" placeholder="Your Phone *"
                               class="input-field @error('phone') !outline-1 !outline-exclusive-red @enderror">
                        @error('phone') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="mb-5 sm:mb-6">
                    <textarea name="message" rows="6" required maxlength="5000" placeholder="Describe your complaint or message *"
                              class="input-field resize-none @error('message') !outline-1 !outline-exclusive-red @enderror">{{ old('message') }}</textarea>
                    @error('message') <p class="text-xs text-exclusive-red mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="btn-primary !py-3 sm:!py-4 !px-8 sm:!px-12 text-sm sm:text-base">Send Message</button>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection
