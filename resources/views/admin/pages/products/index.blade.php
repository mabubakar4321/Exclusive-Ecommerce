@extends('admin.layouts.app', ['title' => 'Products - DashStack'])

@section('content')

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4 sm:mb-6">
    <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-admin-text">Products</h1>
    <a href="{{ route('admin.products.create') }}"
       class="inline-flex items-center gap-2 bg-admin-primary hover:bg-admin-primary-hover text-white text-xs sm:text-sm font-semibold px-3 sm:px-4 py-2 sm:py-2.5 rounded-md transition self-start md:self-auto">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-width="2" stroke-linecap="round" d="M12 5v14M5 12h14"/>
        </svg>
        Add Product
    </a>
</div>

@if(session('success'))
    <div class="mb-4 bg-admin-green/10 border border-admin-green text-admin-green px-4 py-3 rounded-md text-sm">
        {{ session('success') }}
    </div>
@endif

{{-- Filter bar --}}
<form method="GET" action="{{ route('admin.products') }}" class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 p-4 mb-5">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-admin-text-muted mb-1">Search</label>
            <input type="text" name="q" value="{{ $searchQuery ?? '' }}"
                   placeholder="Name, code, SKU, brand..."
                   class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
        </div>
        <div>
            <label class="block text-xs font-semibold text-admin-text-muted mb-1">Category</label>
            <select name="category" class="w-full border border-admin-border rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                <option value="">All categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" {{ ($filterCategory ?? '') === $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-admin-text-muted mb-1">Status</label>
            <div class="flex gap-2">
                <select name="status" class="flex-1 border border-admin-border rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                    <option value="">All</option>
                    @foreach(['active','pending','draft','archived'] as $s)
                        <option value="{{ $s }}" {{ ($filterStatus ?? '') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-admin-primary hover:bg-admin-primary-hover text-white text-sm font-semibold px-4 py-2 rounded-md">Filter</button>
            </div>
        </div>
    </div>
</form>

<div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-admin-bg text-admin-text-muted uppercase text-xs">
                <tr>
                    <th class="px-5 py-4 text-left font-semibold">Product</th>
                    <th class="px-5 py-4 text-left font-semibold">Code / SKU</th>
                    <th class="px-5 py-4 text-left font-semibold">Category</th>
                    <th class="px-5 py-4 text-left font-semibold">Price</th>
                    <th class="px-5 py-4 text-left font-semibold">Stock</th>
                    <th class="px-5 py-4 text-left font-semibold">Status</th>
                    <th class="px-5 py-4 text-right font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    @php
                        $thumb = !empty($product->images) ? asset('storage/'.$product->images[0]) : null;
                        $statusColors = [
                            'active'   => 'bg-admin-green/10 text-admin-green',
                            'pending'  => 'bg-admin-yellow/10 text-admin-yellow',
                            'draft'    => 'bg-admin-text-muted/10 text-admin-text-muted',
                            'archived' => 'bg-admin-red/10 text-admin-red',
                        ];
                        $stockStatus = $product->stock_status;
                    @endphp
                    <tr class="border-t border-admin-border/60 hover:bg-admin-bg/40 transition">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                @if($thumb)
                                    <img src="{{ $thumb }}" alt="" class="w-10 h-10 rounded-md object-cover border border-admin-border/60">
                                @else
                                    <div class="w-10 h-10 rounded-md bg-admin-bg border border-admin-border/60 flex items-center justify-center text-admin-text-muted">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M21 16V8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/></svg>
                                    </div>
                                @endif
                                <div>
                                    <div class="font-semibold text-admin-text">{{ $product->name }}</div>
                                    @if($product->brand)
                                        <div class="text-xs text-admin-text-muted">{{ $product->brand }}</div>
                                    @endif
                                    @if(!empty($product->featured_tags))
                                        <div class="flex flex-wrap gap-1 mt-1">
                                            @foreach($product->featured_tags as $ft)
                                                <span class="text-[10px] font-semibold bg-admin-primary/10 text-admin-primary px-1.5 py-0.5 rounded">
                                                    {{ \App\Models\Product::FEATURED_OPTIONS[$ft] ?? $ft }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-admin-text-muted">
                            <div class="font-medium text-admin-text">{{ $product->product_code }}</div>
                            <div class="text-xs">SKU: {{ $product->sku }}</div>
                        </td>
                        <td class="px-5 py-4 text-admin-text">{{ optional($product->category)->name ?? '—' }}</td>
                        <td class="px-5 py-4 font-semibold text-admin-text">Rs {{ number_format($product->base_price, 2) }}</td>
                        <td class="px-5 py-4">
                            <div class="text-admin-text font-medium">{{ $product->available_quantity }}</div>
                            <div class="text-xs {{ $stockStatus === 'out' ? 'text-admin-red' : ($stockStatus === 'low' ? 'text-admin-yellow' : 'text-admin-green') }}">
                                {{ $stockStatus === 'out' ? 'Out of stock' : ($stockStatus === 'low' ? 'Low stock' : 'In stock') }}
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusColors[$product->status] ?? '' }}">
                                {{ ucfirst($product->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="text-admin-primary hover:bg-admin-primary/10 p-2 rounded-md transition" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5Z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="delete-product-form">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="openDeleteModal(event, '{{ $product->name }}', this.closest('form'))" class="text-admin-red hover:bg-admin-red/10 p-2 rounded-md transition" title="Delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14Z"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-admin-text-muted">No products found. <a href="{{ route('admin.products.create') }}" class="text-admin-primary font-semibold">Add your first product</a>.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($products->hasPages())
        <div class="px-5 py-3 border-t border-admin-border/60">
            {{ $products->links() }}
        </div>
    @endif
</div>

{{-- Delete confirmation modal --}}
<div id="deleteProductModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm px-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl ring-1 ring-black/5 p-6 sm:p-7 relative animate-[fadeInUp_.18s_ease-out]">
        <button type="button" id="deleteProductCancel"
                class="absolute top-3 right-4 text-2xl text-admin-text-muted hover:text-admin-text leading-none" aria-label="Close">&times;</button>

        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-full bg-admin-red/10 text-admin-red flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/>
                </svg>
            </div>
            <div class="min-w-0">
                <h2 class="text-lg sm:text-xl font-bold text-admin-text">Delete product?</h2>
                <p class="text-sm text-admin-text-muted mt-1">
                    You're about to permanently delete
                    <span id="deleteProductName" class="font-semibold text-admin-text"></span>.
                    This action cannot be undone.
                </p>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 mt-6">
            <button type="button" id="deleteProductCancelBtn"
                    class="px-4 py-2.5 rounded-md border border-admin-border text-sm font-semibold text-admin-text hover:bg-admin-bg transition">
                Cancel
            </button>
            <button type="button" id="deleteProductConfirm"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-admin-red text-white text-sm font-semibold hover:opacity-90 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.8" d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14Z"/></svg>
                Yes, delete
            </button>
        </div>
    </div>
</div>

<style>
    @keyframes fadeInUp { from { opacity:0; transform: translateY(10px); } to { opacity:1; transform: translateY(0); } }
</style>

<script>
(function () {
    const modal       = document.getElementById('deleteProductModal');
    const nameEl      = document.getElementById('deleteProductName');
    const cancelBtn   = document.getElementById('deleteProductCancel');
    const cancelBtn2  = document.getElementById('deleteProductCancelBtn');
    const confirmBtn  = document.getElementById('deleteProductConfirm');
    let activeForm    = null;

    function openModal()  { modal.classList.remove('hidden'); modal.classList.add('flex'); document.body.style.overflow = 'hidden'; }
    function closeModal() { modal.classList.add('hidden'); modal.classList.remove('flex'); document.body.style.overflow = ''; activeForm = null; }

    window.openDeleteModal = function (event, productName, formEl) {
        if (event) event.preventDefault();
        activeForm = formEl;
        nameEl.textContent = productName ? '"' + productName + '"' : 'this product';
        openModal();
    };

    cancelBtn.addEventListener('click', closeModal);
    cancelBtn2.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal(); });

    confirmBtn.addEventListener('click', () => {
        if (activeForm) {
            confirmBtn.disabled = true;
            confirmBtn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path fill="currentColor" d="M12 2a10 10 0 0 1 10 10h-3a7 7 0 0 0-7-7V2Z"/></svg> Deleting...';
            activeForm.submit();
        }
    });
})();
</script>

@endsection