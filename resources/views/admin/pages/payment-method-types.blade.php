@extends('admin.layouts.app', ['title' => 'Payment Method Types - Exclusive Admin'])

@section('content')

<div class="flex items-center justify-between flex-wrap gap-3 mb-4 sm:mb-6">
    <div>
        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-admin-text">Payment Method Types</h1>
        <p class="text-sm text-admin-text-muted mt-1">Define the categories shown in the "Type" dropdown when creating a payment method.</p>
    </div>
    <button type="button" id="openAddType"
            class="inline-flex items-center gap-2 bg-admin-primary hover:bg-admin-primary-hover text-white text-xs sm:text-sm font-semibold px-3 sm:px-4 py-2 sm:py-2.5 rounded-md transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
        Add Type
    </button>
</div>

@if(session('success'))
    <div class="mb-4 bg-admin-green/10 border border-admin-green text-admin-green px-4 py-3 rounded-md text-sm">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="mb-4 bg-admin-red/10 border border-admin-red text-admin-red px-4 py-3 rounded-md text-sm">{{ session('error') }}</div>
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
                    <th class="px-5 py-4 text-left font-semibold">Type</th>
                    <th class="px-5 py-4 text-right font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($types as $type)
                    <tr class="border-t border-admin-border/60 hover:bg-admin-bg/40 transition">
                        <td class="px-5 py-4 font-semibold text-admin-text">{{ $type->name }}</td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" class="edit-type-btn px-3 py-1.5 rounded-md bg-admin-primary/10 text-admin-primary text-xs font-semibold hover:bg-admin-primary hover:text-white transition"
                                        data-type='@json($type)'>
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.payment-method-types.destroy', $type) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            onclick="openTypeDeleteModal(event, '{{ $type->name }}', this.closest('form'))"
                                            class="px-3 py-1.5 rounded-md bg-admin-red/10 text-admin-red text-xs font-semibold hover:bg-admin-red hover:text-white transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="px-6 py-14 text-center text-admin-text-muted">No types yet. Click <span class="font-semibold text-admin-text">Add Type</span> to create the first one.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ====== Add Modal ====== --}}
<div id="addTypeModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm px-4 py-6 overflow-y-auto">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl ring-1 ring-black/5 my-auto">
        <div class="flex items-center justify-between px-6 py-4 border-b border-admin-border">
            <div>
                <h2 class="text-xl font-bold text-admin-text">Add Payment Method Type</h2>
                <p class="text-xs text-admin-text-muted mt-1">Choose which fields are required when this type is selected.</p>
            </div>
            <button type="button" class="close-type-modal text-2xl text-admin-text-muted hover:text-admin-text leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.payment-method-types.store') }}" class="p-6 space-y-5 max-h-[75vh] overflow-y-auto admin-scroll">
            @csrf
            @include('admin.pages._payment-method-type-fields', ['mode' => 'add'])
            <div class="flex items-center gap-3 pt-2 border-t border-admin-border mt-2">
                <button type="submit" class="bg-admin-primary text-white px-5 py-2.5 rounded-md font-semibold hover:bg-admin-primary-hover transition">Save Type</button>
                <button type="button" class="close-type-modal px-5 py-2.5 rounded-md border border-admin-border text-sm font-semibold text-admin-text hover:bg-admin-bg transition">Cancel</button>
            </div>
        </form>
    </div>
</div>

{{-- ====== Edit Modal ====== --}}
<div id="editTypeModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm px-4 py-6 overflow-y-auto">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl ring-1 ring-black/5 my-auto">
        <div class="flex items-center justify-between px-6 py-4 border-b border-admin-border">
            <div>
                <h2 class="text-xl font-bold text-admin-text">Edit Payment Method Type</h2>
                <p class="text-xs text-admin-text-muted mt-1">Updating the code will move existing payment methods to the new code.</p>
            </div>
            <button type="button" class="close-type-modal text-2xl text-admin-text-muted hover:text-admin-text leading-none">&times;</button>
        </div>
        <form id="editTypeForm" method="POST" action="" class="p-6 space-y-5 max-h-[75vh] overflow-y-auto admin-scroll">
            @csrf
            @method('PUT')
            @include('admin.pages._payment-method-type-fields', ['mode' => 'edit'])
            <div class="flex items-center gap-3 pt-2 border-t border-admin-border mt-2">
                <button type="submit" class="bg-admin-primary text-white px-5 py-2.5 rounded-md font-semibold hover:bg-admin-primary-hover transition">Update Type</button>
                <button type="button" class="close-type-modal px-5 py-2.5 rounded-md border border-admin-border text-sm font-semibold text-admin-text hover:bg-admin-bg transition">Cancel</button>
            </div>
        </form>
    </div>
</div>

{{-- ====== Delete Modal ====== --}}
<div id="deleteTypeModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm px-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl ring-1 ring-black/5 p-6 sm:p-7 relative">
        <button type="button" id="deleteTypeCancel" class="absolute top-3 right-4 text-2xl text-admin-text-muted hover:text-admin-text leading-none">&times;</button>
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-full bg-admin-red/10 text-admin-red flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/></svg>
            </div>
            <div class="min-w-0">
                <h2 class="text-lg sm:text-xl font-bold text-admin-text">Delete type?</h2>
                <p class="text-sm text-admin-text-muted mt-1">
                    You're about to permanently delete <span id="deleteTypeName" class="font-semibold text-admin-text"></span>.
                    Any payment methods using this type must be reassigned first.
                </p>
            </div>
        </div>
        <div class="flex items-center justify-end gap-3 mt-6">
            <button type="button" id="deleteTypeCancelBtn" class="px-4 py-2.5 rounded-md border border-admin-border text-sm font-semibold text-admin-text hover:bg-admin-bg transition">Cancel</button>
            <button type="button" id="deleteTypeConfirm" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-admin-red text-white text-sm font-semibold hover:opacity-90 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.8" d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14Z"/></svg>
                Yes, delete
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const addModal     = document.getElementById('addTypeModal');
    const editModal    = document.getElementById('editTypeModal');
    const deleteModal  = document.getElementById('deleteTypeModal');
    const openAddBtn   = document.getElementById('openAddType');
    const editForm     = document.getElementById('editTypeForm');
    const deleteName   = document.getElementById('deleteTypeName');
    let activeForm = null;

    const show = el => { el.classList.remove('hidden'); el.classList.add('flex'); document.body.style.overflow = 'hidden'; };
    const hide = el => { el.classList.add('hidden'); el.classList.remove('flex'); document.body.style.overflow = ''; };
    const hideAll = () => { hide(addModal); hide(editModal); hide(deleteModal); activeForm = null; };

    openAddBtn?.addEventListener('click', () => show(addModal));
    document.querySelectorAll('.close-type-modal').forEach(b => b.addEventListener('click', hideAll));
    [addModal, editModal, deleteModal].forEach(m => m.addEventListener('click', e => { if (e.target === m) hideAll(); }));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') hideAll(); });

    document.querySelectorAll('.edit-type-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const t = JSON.parse(btn.getAttribute('data-type') || '{}');
            editForm.action = `{{ url('admin/payment-method-types') }}/${t.id}`;
            const set = (name, val) => {
                const el = editForm.querySelector(`[name="${name}"]`);
                if (!el) return;
                if (el.type === 'checkbox') el.checked = !!val;
                else el.value = val ?? '';
            };
            set('name', t.name);
            set('code', t.code);
            set('sort_order', t.sort_order);
            set('is_active', t.is_active);
            set('requires_bank_name', t.requires_bank_name);
            set('requires_account_number', t.requires_account_number);
            set('requires_till_id', t.requires_till_id);
            set('show_account_name', t.show_account_name);
            set('show_qr_scanner', t.show_qr_scanner);
            show(editModal);
        });
    });

    window.openTypeDeleteModal = function (event, name, formEl) {
        if (event) event.preventDefault();
        activeForm = formEl;
        deleteName.textContent = name ? '"' + name + '"' : 'this type';
        show(deleteModal);
    };
    document.getElementById('deleteTypeCancel').addEventListener('click', hideAll);
    document.getElementById('deleteTypeCancelBtn').addEventListener('click', hideAll);
    document.getElementById('deleteTypeConfirm').addEventListener('click', () => {
        if (activeForm) {
            const btn = document.getElementById('deleteTypeConfirm');
            btn.disabled = true;
            btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path fill="currentColor" d="M12 2a10 10 0 0 1 10 10h-3a7 7 0 0 0-7-7V2Z"/></svg> Deleting...';
            activeForm.submit();
        }
    });
})();
</script>
@endpush

@endsection
