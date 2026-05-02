@extends('admin.layouts.app', ['title' => 'Payment Methods - Exclusive Admin'])

@section('content')

<div class="flex items-center justify-between flex-wrap gap-3 mb-4 sm:mb-6">
    <div>
        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-admin-text">Payment Methods</h1>
        <p class="text-sm text-admin-text-muted mt-1">Manage the payment options available for deposits and withdrawals.</p>
    </div>
    <button type="button" id="openAddPaymentMethod"
            class="inline-flex items-center gap-2 bg-admin-primary hover:bg-admin-primary-hover text-white text-xs sm:text-sm font-semibold px-3 sm:px-4 py-2 sm:py-2.5 rounded-md transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
        Add Payment Method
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
                    <th class="px-5 py-4 text-left font-semibold">#</th>
                    <th class="px-5 py-4 text-left font-semibold">Service</th>
                    <th class="px-5 py-4 text-left font-semibold">Type</th>
                    <th class="px-5 py-4 text-left font-semibold">Account / Till</th>
                    <th class="px-5 py-4 text-left font-semibold">Limits</th>
                    <th class="px-5 py-4 text-left font-semibold">Usage</th>
                    <th class="px-5 py-4 text-left font-semibold">Status</th>
                    <th class="px-5 py-4 text-right font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($methods as $method)
                    <tr class="border-t border-admin-border/60 hover:bg-admin-bg/40 transition">
                        <td class="px-5 py-4 font-semibold">{{ $loop->iteration }}</td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                @if($method->image)
                                    <img src="{{ asset('storage/'.$method->image) }}" alt="" class="w-10 h-10 rounded-md object-cover border border-admin-border/60 bg-white">
                                @else
                                    <div class="w-10 h-10 rounded-md bg-admin-bg border border-admin-border/60 flex items-center justify-center text-admin-text-muted">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 0 1 2-2h13a2 2 0 0 1 2 2v3M3 7v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3M3 7h13M21 10h-4a2 2 0 1 0 0 4h4"/></svg>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="font-semibold text-admin-text">{{ $method->account_type ?: $method->name }}</div>
                                    @if($method->type === 'bank' && $method->bank_name)
                                        <div class="text-xs text-admin-text-muted">{{ $method->bank_name }}</div>
                                    @elseif($method->account_name)
                                        <div class="text-xs text-admin-text-muted">{{ $method->account_name }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-block uppercase tracking-wider text-[11px] font-semibold px-2 py-1 rounded bg-admin-purple/10 text-admin-purple">
                                {{ $types[$method->type] ?? ucfirst($method->type) }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-admin-text">
                            @if($method->type === 'rast' && $method->till_id)
                                <code class="text-xs">Till: {{ $method->till_id }}</code>
                            @elseif($method->account_number)
                                <code class="text-xs">{{ $method->account_number }}</code>
                            @else
                                <span class="text-admin-text-muted">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-xs text-admin-text-muted">
                            <div>D: Rs {{ number_format((float)$method->minimum_deposit, 0) }} – Rs {{ number_format((float)$method->maximum_deposit, 0) }}</div>
                            <div>W: Rs {{ number_format((float)$method->minimum_withdrawal_amount, 0) }} – Rs {{ number_format((float)$method->maximum_withdrawal_amount, 0) }}</div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex flex-wrap gap-1">
                                @if($method->allowed_for_deposit)
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-admin-green/10 text-admin-green">Deposit</span>
                                @endif
                                @if($method->allowed_for_withdrawal)
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-admin-orange/15 text-admin-orange">Withdrawal</span>
                                @endif
                                @if(!$method->allowed_for_deposit && !$method->allowed_for_withdrawal)
                                    <span class="text-xs text-admin-text-muted">—</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            @if($method->is_active)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-admin-green/10 text-admin-green">
                                    <span class="w-1.5 h-1.5 rounded-full bg-admin-green"></span> Active
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-admin-text-muted/15 text-admin-text-muted">
                                    <span class="w-1.5 h-1.5 rounded-full bg-admin-text-muted"></span> Disabled
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button"
                                        class="edit-pm-btn px-3 py-1.5 rounded-md bg-admin-primary/10 text-admin-primary text-xs font-semibold hover:bg-admin-primary hover:text-white transition"
                                        data-pm='@json($method)'>
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.payment-methods.destroy', $method) }}" class="inline pm-delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            onclick="openPmDeleteModal(event, '{{ $method->account_type ?: $method->name }}', this.closest('form'))"
                                            class="px-3 py-1.5 rounded-md bg-admin-red/10 text-admin-red text-xs font-semibold hover:bg-admin-red hover:text-white transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-14 text-center text-admin-text-muted">
                            No payment methods yet. Click <span class="font-semibold text-admin-text">Add Payment Method</span> to create the first one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ====== Reusable Form Markup (used by both Add and Edit modals via include) ====== --}}
@php
    $renderPmForm = function ($mode = 'add') use ($types) {
        // mode: add | edit
    };
@endphp

{{-- ====== Add Modal ====== --}}
<div id="addPmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm px-4 py-6 overflow-y-auto">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl ring-1 ring-black/5 my-auto">
        <div class="flex items-center justify-between px-6 py-4 border-b border-admin-border">
            <div>
                <h2 class="text-xl font-bold text-admin-text">Add Payment Method</h2>
                <p class="text-xs text-admin-text-muted mt-1">Fill in the details to create a new payment method.</p>
            </div>
            <button type="button" class="close-pm-modal text-2xl text-admin-text-muted hover:text-admin-text leading-none">&times;</button>
        </div>

        <form id="addPmForm" method="POST" action="{{ route('admin.payment-methods.store') }}" enctype="multipart/form-data" class="p-6 space-y-5 max-h-[75vh] overflow-y-auto admin-scroll">
            @csrf
            @include('admin.pages._payment-method-fields', ['mode' => 'add', 'types' => $types])
            <div class="flex items-center gap-3 pt-2 border-t border-admin-border mt-2">
                <button type="submit" class="bg-admin-primary text-white px-5 py-2.5 rounded-md font-semibold hover:bg-admin-primary-hover transition">
                    Save Payment Method
                </button>
                <button type="button" class="close-pm-modal px-5 py-2.5 rounded-md border border-admin-border text-sm font-semibold text-admin-text hover:bg-admin-bg transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ====== Edit Modal ====== --}}
<div id="editPmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm px-4 py-6 overflow-y-auto">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl ring-1 ring-black/5 my-auto">
        <div class="flex items-center justify-between px-6 py-4 border-b border-admin-border">
            <div>
                <h2 class="text-xl font-bold text-admin-text">Edit Payment Method</h2>
                <p class="text-xs text-admin-text-muted mt-1">Update the details of this payment method.</p>
            </div>
            <button type="button" class="close-pm-modal text-2xl text-admin-text-muted hover:text-admin-text leading-none">&times;</button>
        </div>

        <form id="editPmForm" method="POST" action="" enctype="multipart/form-data" class="p-6 space-y-5 max-h-[75vh] overflow-y-auto admin-scroll">
            @csrf
            @method('PUT')
            @include('admin.pages._payment-method-fields', ['mode' => 'edit', 'types' => $types])
            <div class="flex items-center gap-3 pt-2 border-t border-admin-border mt-2">
                <button type="submit" class="bg-admin-primary text-white px-5 py-2.5 rounded-md font-semibold hover:bg-admin-primary-hover transition">
                    Update Payment Method
                </button>
                <button type="button" class="close-pm-modal px-5 py-2.5 rounded-md border border-admin-border text-sm font-semibold text-admin-text hover:bg-admin-bg transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ====== Delete Confirmation Modal ====== --}}
<div id="deletePmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm px-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl ring-1 ring-black/5 p-6 sm:p-7 relative">
        <button type="button" id="deletePmCancel" class="absolute top-3 right-4 text-2xl text-admin-text-muted hover:text-admin-text leading-none" aria-label="Close">&times;</button>
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-full bg-admin-red/10 text-admin-red flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/></svg>
            </div>
            <div class="min-w-0">
                <h2 class="text-lg sm:text-xl font-bold text-admin-text">Delete payment method?</h2>
                <p class="text-sm text-admin-text-muted mt-1">
                    You're about to permanently delete <span id="deletePmName" class="font-semibold text-admin-text"></span>. This cannot be undone.
                </p>
            </div>
        </div>
        <div class="flex items-center justify-end gap-3 mt-6">
            <button type="button" id="deletePmCancelBtn" class="px-4 py-2.5 rounded-md border border-admin-border text-sm font-semibold text-admin-text hover:bg-admin-bg transition">
                Cancel
            </button>
            <button type="button" id="deletePmConfirm" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-admin-red text-white text-sm font-semibold hover:opacity-90 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.8" d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14Z"/></svg>
                Yes, delete
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const addModal     = document.getElementById('addPmModal');
    const editModal    = document.getElementById('editPmModal');
    const deleteModal  = document.getElementById('deletePmModal');
    const openAddBtn   = document.getElementById('openAddPaymentMethod');
    const editForm     = document.getElementById('editPmForm');
    const deleteName   = document.getElementById('deletePmName');
    let activeDeleteForm = null;

    const show = el => { el.classList.remove('hidden'); el.classList.add('flex'); document.body.style.overflow = 'hidden'; };
    const hide = el => { el.classList.add('hidden'); el.classList.remove('flex'); document.body.style.overflow = ''; };
    const hideAll = () => { hide(addModal); hide(editModal); hide(deleteModal); activeDeleteForm = null; };

    openAddBtn?.addEventListener('click', () => { applyConditionalFields(addModal); show(addModal); });
    document.querySelectorAll('.close-pm-modal').forEach(b => b.addEventListener('click', hideAll));
    [addModal, editModal, deleteModal].forEach(m => m.addEventListener('click', e => { if (e.target === m) hideAll(); }));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') hideAll(); });

    /* -------- Conditional show/hide of fields based on Type -------- */
    function applyConditionalFields(scope) {
        const root = scope || document;
        root.querySelectorAll('[data-pm-type-select]').forEach(sel => {
            const wrap = sel.closest('form');
            if (!wrap) return;
            const t = sel.value;
            const groups = {
                bank_name:      wrap.querySelector('[data-group="bank_name"]'),
                account_name:   wrap.querySelector('[data-group="account_name"]'),
                account_number: wrap.querySelector('[data-group="account_number"]'),
                till_id:        wrap.querySelector('[data-group="till_id"]'),
                qr_scanner:     wrap.querySelector('[data-group="qr_scanner"]'),
            };
            const setVisible = (el, vis) => { if (el) el.classList.toggle('hidden', !vis); };
            const setRequired = (key, req) => {
                const g = groups[key]; if (!g) return;
                const inp = g.querySelector('input,select,textarea'); if (!inp) return;
                if (req) inp.setAttribute('required', 'required'); else inp.removeAttribute('required');
            };

            if (t === 'rast') {
                setVisible(groups.bank_name, false);      setRequired('bank_name', false);
                setVisible(groups.account_name, true);
                setVisible(groups.account_number, false); setRequired('account_number', false);
                setVisible(groups.till_id, true);         setRequired('till_id', true);
            } else if (t === 'bank') {
                setVisible(groups.bank_name, true);       setRequired('bank_name', true);
                setVisible(groups.account_name, true);
                setVisible(groups.account_number, true);  setRequired('account_number', true);
                setVisible(groups.till_id, false);        setRequired('till_id', false);
            } else if (t === 'onepay') {
                setVisible(groups.bank_name, false);      setRequired('bank_name', false);
                setVisible(groups.account_name, true);
                setVisible(groups.account_number, true);  setRequired('account_number', true);
                setVisible(groups.till_id, false);        setRequired('till_id', false);
            } else { // crypto
                setVisible(groups.bank_name, false);      setRequired('bank_name', false);
                setVisible(groups.account_name, false);
                setVisible(groups.account_number, true);  setRequired('account_number', true);
                setVisible(groups.till_id, false);        setRequired('till_id', false);
            }
            setVisible(groups.qr_scanner, true);
        });
    }
    document.querySelectorAll('[data-pm-type-select]').forEach(sel => sel.addEventListener('change', () => applyConditionalFields(sel.closest('form'))));
    applyConditionalFields(addModal);

    /* -------- Edit: hydrate form from row data -------- */
    document.querySelectorAll('.edit-pm-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const pm = JSON.parse(btn.getAttribute('data-pm') || '{}');
            editForm.action = `{{ url('admin/payment-methods') }}/${pm.id}`;
            const set = (name, value) => {
                const el = editForm.querySelector(`[name="${name}"]`);
                if (!el) return;
                if (el.type === 'checkbox') el.checked = !!value;
                else el.value = value ?? '';
            };
            set('type', pm.type || 'bank');
            set('account_type', pm.account_type);
            set('bank_name', pm.bank_name);
            set('account_name', pm.account_name);
            set('account_number', pm.account_number);
            set('till_id', pm.till_id);
            set('minimum_deposit', pm.minimum_deposit);
            set('maximum_deposit', pm.maximum_deposit);
            set('minimum_withdrawal_amount', pm.minimum_withdrawal_amount);
            set('maximum_withdrawal_amount', pm.maximum_withdrawal_amount);
            set('is_active', pm.is_active);
            set('allowed_for_deposit', pm.allowed_for_deposit);
            set('allowed_for_withdrawal', pm.allowed_for_withdrawal);

            // image is optional on edit; clear file input
            const imageInput = editForm.querySelector('[name="image"]');
            if (imageInput) imageInput.required = false;
            const qrInput = editForm.querySelector('[name="qr_scanner"]');
            if (qrInput) qrInput.required = false;

            applyConditionalFields(editForm);
            show(editModal);
        });
    });

    /* -------- Delete confirm -------- */
    window.openPmDeleteModal = function (event, name, formEl) {
        if (event) event.preventDefault();
        activeDeleteForm = formEl;
        deleteName.textContent = name ? '"' + name + '"' : 'this payment method';
        show(deleteModal);
    };
    document.getElementById('deletePmCancel').addEventListener('click', hideAll);
    document.getElementById('deletePmCancelBtn').addEventListener('click', hideAll);
    document.getElementById('deletePmConfirm').addEventListener('click', () => {
        if (activeDeleteForm) {
            const btn = document.getElementById('deletePmConfirm');
            btn.disabled = true;
            btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path fill="currentColor" d="M12 2a10 10 0 0 1 10 10h-3a7 7 0 0 0-7-7V2Z"/></svg> Deleting...';
            activeDeleteForm.submit();
        }
    });
})();
</script>
@endpush

@endsection
