@extends('frontend.layouts.app')

@section('content')

{{-- Breadcrumb --}}
@include('frontend.components.breadcrumb', [
    'items' => [['label' => 'Home', 'url' => route('home')], ['label' => 'About']]
])

<section class="max-w-[1200px] mx-auto px-4">

    {{-- Hero: Story + image --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 sm:gap-14 lg:gap-20 items-center mb-16 sm:mb-24 lg:mb-28">
        <div>
            <span class="inline-flex items-center gap-2 text-exclusive-red text-xs sm:text-sm font-semibold tracking-[0.18em] uppercase mb-5">
                <span class="w-6 h-px bg-exclusive-red"></span>
                About Exclusive
            </span>
            <h1 class="font-inter font-semibold leading-[1.05] tracking-tight mb-6 sm:mb-8
                       text-3xl sm:text-4xl md:text-5xl lg:text-[56px]">
                Our Story
                <span class="block bg-gradient-to-r from-black via-black to-black/40 bg-clip-text text-transparent">
                    Built for Pakistan.
                </span>
            </h1>
            <p class="text-sm sm:text-base leading-7 sm:leading-8 text-text-2 mb-5">
                Launched in 2015, Exclusive is South Asia's premier online shopping marketplace with an active presence in Pakistan. Backed by a wide range of tailored marketing, data and service solutions, Exclusive partners with 10,500+ sellers and 300 brands and serves 3 million customers across the region.
            </p>
            <p class="text-sm sm:text-base leading-7 sm:leading-8 text-text-2">
                With more than 1 million products and a catalog growing every day, Exclusive offers a diverse assortment across consumer electronics, fashion, beauty, home, and groceries — delivered with care.
            </p>

            <div class="flex flex-wrap items-center gap-4 mt-8">
                <a href="{{ route('shop') }}"
                   class="inline-flex items-center gap-2 bg-exclusive-red text-white px-7 py-3 rounded-md font-medium text-sm sm:text-base
                          shadow-[0_10px_30px_-10px_rgba(219,68,68,0.55)] hover:-translate-y-0.5 transition">
                    Explore the Store
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                </a>
                <a href="{{ route('contact') }}" class="text-sm sm:text-base font-medium link-hover">Get in touch →</a>
            </div>
        </div>

        <div class="relative">
            {{-- decorative offset accent --}}
            <div class="absolute -top-4 -right-4 sm:-top-6 sm:-right-6 w-2/3 aspect-square rounded-2xl bg-exclusive-red/10 -z-10"></div>
            <div class="rounded-2xl aspect-square overflow-hidden ring-1 ring-black/5 shadow-[0_30px_70px_-25px_rgba(0,0,0,0.35)]">
                <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1000&auto=format&fit=crop" alt="Our story"
                     class="w-full h-full object-cover">
            </div>
            {{-- floating badge --}}
            <div class="hidden sm:flex absolute -bottom-5 left-5 items-center gap-3 bg-white rounded-xl shadow-lg ring-1 ring-black/5 px-4 py-3">
                <div class="w-10 h-10 rounded-full bg-exclusive-red/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-exclusive-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <p class="text-xs text-text-2 leading-tight">Trusted since</p>
                    <p class="text-sm font-semibold leading-tight">2015</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Mission / Vision --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6 mb-16 sm:mb-24 lg:mb-28">
        @php
            $pillars = [
                [
                    'eyebrow' => 'Mission',
                    'title'   => 'Make great products effortless to find.',
                    'body'    => 'We curate every category so you discover quality, fair prices, and reliable delivery — without the noise of an endless catalog.',
                    'icon'    => '<path stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" d="M12 2 4 6v6c0 5 3.5 9 8 11 4.5-2 8-6 8-11V6l-8-4Z"/><path stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>',
                ],
                [
                    'eyebrow' => 'Vision',
                    'title'   => 'A marketplace people genuinely trust.',
                    'body'    => 'A trusted platform where sellers thrive, customers feel taken care of, and every order shows up exactly the way it was promised.',
                    'icon'    => '<circle cx="12" cy="12" r="3" stroke-width="1.6"/><path stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>',
                ],
            ];
        @endphp
        @foreach($pillars as $p)
            <div class="rounded-2xl border border-stroke bg-white p-7 sm:p-9 hover:shadow-[0_25px_60px_-25px_rgba(0,0,0,0.25)] transition">
                <div class="w-12 h-12 rounded-xl bg-exclusive-red/10 text-exclusive-red flex items-center justify-center mb-5">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $p['icon'] !!}</svg>
                </div>
                <p class="text-[11px] tracking-[0.2em] uppercase text-text-2 mb-2">{{ $p['eyebrow'] }}</p>
                <h3 class="text-xl sm:text-2xl font-semibold tracking-tight mb-3">{{ $p['title'] }}</h3>
                <p class="text-sm sm:text-base leading-7 text-text-2">{{ $p['body'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- Stats --}}
    <div class="mb-16 sm:mb-24 lg:mb-28">
        <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-14">
            <span class="inline-block text-[11px] sm:text-xs tracking-[0.2em] uppercase text-exclusive-red font-semibold mb-3">By the numbers</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-semibold tracking-tight">A community that keeps growing.</h2>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-7">
            @php
                $stats = [
                    ['value' => '10.5k', 'label' => 'Active sellers',           'icon' => 'shop'],
                    ['value' => '33k',   'label' => 'Monthly product sales',    'icon' => 'dollar', 'active' => true],
                    ['value' => '45.5k', 'label' => 'Active customers',         'icon' => 'bag'],
                    ['value' => '25k',   'label' => 'Annual gross sales',       'icon' => 'money'],
                ];
            @endphp
            @foreach($stats as $stat)
                @php $isActive = !empty($stat['active']); @endphp
                <div class="group relative rounded-2xl p-6 sm:p-7 lg:p-8 text-center transition
                            {{ $isActive
                                ? 'bg-exclusive-red text-white shadow-[0_25px_60px_-20px_rgba(219,68,68,0.55)]'
                                : 'bg-white border border-stroke hover:border-exclusive-red/30 hover:shadow-[0_25px_60px_-25px_rgba(0,0,0,0.25)] hover:-translate-y-0.5' }}">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 mx-auto mb-5 rounded-full flex items-center justify-center
                                {{ $isActive ? 'bg-white/15 ring-2 ring-white/30' : 'bg-black/5 ring-2 ring-black/10 group-hover:bg-exclusive-red/10 group-hover:ring-exclusive-red/20' }} transition">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7 {{ $isActive ? 'text-white' : 'text-black group-hover:text-exclusive-red' }} transition"
                             fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            @switch($stat['icon'])
                                @case('shop')   <path stroke-linecap="round" stroke-linejoin="round" d="M3 9h18l-1 11H4L3 9ZM3 9l2-6h14l2 6"/> @break
                                @case('dollar') <circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 6v12M15 9H10.5a1.5 1.5 0 0 0 0 3h3a1.5 1.5 0 0 1 0 3H9"/> @break
                                @case('bag')    <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14l-1 13H6L5 8ZM9 8a3 3 0 0 1 6 0"/> @break
                                @case('money')  <path stroke-linecap="round" stroke-linejoin="round" d="M12 2 4 5v6c0 5 3.5 9 8 11 4.5-2 8-6 8-11V5l-8-3Z"/> @break
                            @endswitch
                        </svg>
                    </div>
                    <p class="text-2xl sm:text-3xl lg:text-[34px] font-semibold tracking-tight mb-1">{{ $stat['value'] }}</p>
                    <p class="text-xs sm:text-sm {{ $isActive ? 'text-white/80' : 'text-text-2' }}">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Team --}}
    <div class="mb-16 sm:mb-20 lg:mb-24">
        <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-14">
            <span class="inline-block text-[11px] sm:text-xs tracking-[0.2em] uppercase text-exclusive-red font-semibold mb-3">Leadership</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-semibold tracking-tight">The people behind Exclusive.</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8">
            @php
                $team = [
                    ['name' => 'Ahmed Khan',     'role' => 'Founder & CEO',         'image' => 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?w=700&auto=format&fit=crop&crop=faces'],
                    ['name' => 'Ayesha Malik',   'role' => 'Head of Operations',    'image' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=700&auto=format&fit=crop&crop=faces'],
                    ['name' => 'Bilal Hassan',   'role' => 'Lead Product Designer', 'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=700&auto=format&fit=crop&crop=faces'],
                ];
            @endphp
            @foreach($team as $m)
                <div class="group">
                    <div class="relative rounded-2xl aspect-[3/4] overflow-hidden bg-secondary mb-5 ring-1 ring-black/5 shadow-[0_20px_50px_-20px_rgba(0,0,0,0.25)]">
                        <img src="{{ $m['image'] }}" alt="{{ $m['name'] }}"
                             class="w-full h-full object-cover scale-100 group-hover:scale-105 transition-transform duration-700 ease-out">
                        {{-- gradient + socials on hover --}}
                        <div class="absolute inset-x-0 bottom-0 h-2/5 bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition"></div>
                        <div class="absolute left-5 bottom-5 flex items-center gap-3 translate-y-3 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition">
                            <a href="#" aria-label="Twitter" class="w-9 h-9 rounded-full bg-white/95 text-black flex items-center justify-center hover:bg-exclusive-red hover:text-white transition">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 5.9c-.8.3-1.6.6-2.5.7.9-.5 1.6-1.4 1.9-2.4-.8.5-1.7.8-2.7 1-.8-.8-2-1.3-3.2-1.3-2.7 0-4.7 2.5-4.1 5.1-3.4-.2-6.5-1.8-8.5-4.3-1.1 1.9-.6 4.3 1.3 5.5-.7 0-1.3-.2-1.9-.5 0 2 1.4 3.8 3.3 4.2-.6.2-1.3.2-1.9.1.6 1.7 2.1 2.9 3.9 2.9-1.7 1.4-3.9 2-6.1 1.7 1.8 1.2 4 1.9 6.3 1.9 7.6 0 11.8-6.4 11.6-12.1.8-.6 1.5-1.3 2-2.2Z"/></svg>
                            </a>
                            <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-full bg-white/95 text-black flex items-center justify-center hover:bg-exclusive-red hover:text-white transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5" stroke-width="1.8"/><circle cx="12" cy="12" r="4" stroke-width="1.8"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                            </a>
                            <a href="#" aria-label="LinkedIn" class="w-9 h-9 rounded-full bg-white/95 text-black flex items-center justify-center hover:bg-exclusive-red hover:text-white transition">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M4 4h4v16H4V4Zm2-1a2 2 0 1 1 0-4 2 2 0 0 1 0 4Zm4 5h4v2.2c.6-1.1 2-2.4 4.3-2.4 4.6 0 5.4 3 5.4 6.9V20h-4v-7.3c0-1.8-.4-3-2-3-2 0-2.4 1.5-2.4 3V20h-4V8Z"/></svg>
                            </a>
                        </div>
                    </div>
                    <h3 class="text-lg sm:text-xl font-semibold tracking-tight">{{ $m['name'] }}</h3>
                    <p class="text-sm text-text-2 mt-1">{{ $m['role'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- pagination dots --}}
        <div class="flex items-center justify-center gap-3 mt-12">
            @foreach([false, false, true, false, false] as $dotActive)
                <span class="w-2.5 h-2.5 rounded-full transition {{ $dotActive ? 'bg-exclusive-red w-6' : 'bg-gray-300' }}"></span>
            @endforeach
        </div>
    </div>
</section>

{{-- Services --}}
@include('frontend.components.services-strip')

@endsection
