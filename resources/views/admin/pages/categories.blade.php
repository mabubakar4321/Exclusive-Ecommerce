@extends('admin.layouts.app', ['title' => 'Categories - DashStack'])

@section('content')

<div class="flex items-center justify-between flex-wrap gap-3 mb-4 sm:mb-6">
    <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-admin-text">Categories</h1>
    <button type="button" id="openAddCategory"
            class="inline-flex items-center gap-2 bg-admin-primary hover:bg-admin-primary-hover text-white text-xs sm:text-sm font-semibold px-3 sm:px-4 py-2 sm:py-2.5 rounded-md transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
        Add Category
    </button>
</div>

@if(session('success'))
    <div class="mb-4 bg-admin-green/10 border border-admin-green text-admin-green px-4 py-3 rounded-md text-sm">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-4 bg-admin-red/10 border border-admin-red text-admin-red px-4 py-3 rounded-md text-sm">
        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
@endif

<div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-admin-bg text-admin-text-muted uppercase text-xs">
                <tr>
                    <th class="px-6 py-4 text-left font-semibold">ID</th>
                    <th class="px-6 py-4 text-left font-semibold">Name</th>
                    <th class="px-6 py-4 text-left font-semibold">Slug</th>
                    <th class="px-6 py-4 text-left font-semibold">Description</th>
                    <th class="px-6 py-4 text-left font-semibold">Created</th>
                    <th class="px-6 py-4 text-right font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr class="border-t border-admin-border/60">
                        <td class="px-6 py-4 font-semibold">#{{ $category->id }}</td>
                        <td class="px-6 py-4 font-semibold text-admin-text">{{ $category->name }}</td>
                        <td class="px-6 py-4 text-admin-text-muted">{{ $category->slug }}</td>
                        <td class="px-6 py-4 text-admin-text-muted max-w-xs truncate">{{ $category->description ?: '—' }}</td>
                        <td class="px-6 py-4 text-admin-text-muted">{{ $category->created_at?->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button"
                                        class="edit-category-btn px-3 py-1.5 rounded-md bg-admin-primary/10 text-admin-primary text-xs font-semibold hover:bg-admin-primary hover:text-white transition"
                                        data-id="{{ $category->id }}"
                                        data-name="{{ $category->name }}"
                                        data-description="{{ $category->description }}">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                      onsubmit="return confirm('Delete this category?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-md bg-admin-red/10 text-admin-red text-xs font-semibold hover:bg-admin-red hover:text-white transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-admin-text-muted">
                            No categories yet. Click <span class="font-semibold text-admin-text">Add Category</span> to create the first one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Add Category modal --}}
<div id="addCategoryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4">
    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-8 relative max-h-[90vh] overflow-y-auto">
        <button type="button" class="close-cat-modal absolute top-3 right-4 text-2xl text-admin-text-muted hover:text-admin-text">&times;</button>
        <h2 class="text-xl font-bold mb-2">Add Category</h2>
        <p class="text-sm text-admin-text-muted mb-6">Create a new category for your catalog.</p>
        <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold mb-2">Name</label>
                <input type="text" name="name" required maxlength="255" placeholder="e.g. Electronics"
                       class="w-full border border-admin-border rounded-md px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-2">Description <span class="text-admin-text-muted font-normal">(optional)</span></label>
                <textarea name="description" rows="3" maxlength="2000" placeholder="Short description..."
                          class="w-full border border-admin-border rounded-md px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary"></textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-2">Category Image <span class="text-admin-text-muted font-normal">(optional)</span></label>
                <input type="file" name="image" accept="image/*" 
                       class="w-full border border-admin-border rounded-md px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
                <p class="text-xs text-admin-text-muted mt-1">Supported: JPEG, PNG, GIF (Max 2MB)</p>
            </div>
            <button type="submit" class="w-full bg-admin-primary text-white py-3 rounded-md font-semibold hover:bg-admin-primary-hover transition">
                Save Category
            </button>
        </form>
    </div>
</div>

{{-- Edit Category modal --}}
<div id="editCategoryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4">
    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-8 relative max-h-[90vh] overflow-y-auto">
        <button type="button" class="close-cat-modal absolute top-3 right-4 text-2xl text-admin-text-muted hover:text-admin-text">&times;</button>
        <h2 class="text-xl font-bold mb-2">Edit Category</h2>
        <p class="text-sm text-admin-text-muted mb-6">Update category details.</p>
        <form id="editCategoryForm" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold mb-2">Name</label>
                <input type="text" name="name" id="editCategoryName" required maxlength="255"
                       class="w-full border border-admin-border rounded-md px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-2">Description <span class="text-admin-text-muted font-normal">(optional)</span></label>
                <textarea name="description" id="editCategoryDescription" rows="3" maxlength="2000"
                          class="w-full border border-admin-border rounded-md px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary"></textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-2">Category Image <span class="text-admin-text-muted font-normal">(optional)</span></label>
                <input type="file" name="image" accept="image/*" id="editCategoryImage"
                       class="w-full border border-admin-border rounded-md px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
                <p class="text-xs text-admin-text-muted mt-1">Supported: JPEG, PNG, GIF (Max 2MB). Leave empty to keep current image.</p>
            </div>
            <button type="submit" class="w-full bg-admin-primary text-white py-3 rounded-md font-semibold hover:bg-admin-primary-hover transition">
                Update Category
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const addModal    = document.getElementById('addCategoryModal');
    const editModal   = document.getElementById('editCategoryModal');
    const openAddBtn  = document.getElementById('openAddCategory');
    const editForm    = document.getElementById('editCategoryForm');
    const editName    = document.getElementById('editCategoryName');
    const editDesc    = document.getElementById('editCategoryDescription');

    const show = el => { el.classList.remove('hidden'); el.classList.add('flex'); };
    const hide = el => { el.classList.add('hidden'); el.classList.remove('flex'); };
    const hideAll = () => { hide(addModal); hide(editModal); };

    openAddBtn.addEventListener('click', () => show(addModal));
    document.querySelectorAll('.close-cat-modal').forEach(b => b.addEventListener('click', hideAll));
    [addModal, editModal].forEach(m => m.addEventListener('click', e => { if (e.target === m) hideAll(); }));

    document.querySelectorAll('.edit-category-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            editForm.action = `{{ url('admin/categories') }}/${id}`;
            editName.value  = btn.dataset.name || '';
            editDesc.value  = btn.dataset.description || '';
            show(editModal);
        });
    });
})();
</script>
@endpush

@endsection