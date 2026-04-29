@extends('admin.layouts.app', ['title' => 'Add Product - DashStack'])

@section('content')

<div class="flex items-center justify-between flex-wrap gap-3 mb-4 sm:mb-6">
    <div>
        <div class="text-xs text-admin-text-muted mb-1">
            <a href="{{ route('admin.products') }}" class="hover:text-admin-primary">Products</a> / Add
        </div>
        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-admin-text">Add Product</h1>
    </div>
    <a href="{{ route('admin.products') }}" class="text-admin-text-muted hover:text-admin-text text-sm font-semibold">Back to list</a>
</div>

@include('admin.pages.products._form')

@endsection