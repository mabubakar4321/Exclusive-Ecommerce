@extends('frontend.layouts.app')

@section('content')

@include('frontend.components.breadcrumb', [
    'items' => [['label' => 'Home', 'url' => route('home')], ['label' => '404 Error']]
])

<section class="max-w-[1200px] mx-auto px-4 pb-32 text-center">
    <h1 class="text-6xl md:text-[110px] font-medium tracking-wider mb-12 leading-none">404 Not Found</h1>
    <p class="text-base mb-20">Your visited page not found. You may go home page.</p>
    <a href="{{ route('home') }}" class="btn-primary">Back to home page</a>
</section>

@endsection
