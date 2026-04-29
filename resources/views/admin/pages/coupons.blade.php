@extends('admin.layouts.app', ['title' => 'Coupon Code - DashStack'])

@section('content')

<div class="flex items-center justify-between flex-wrap gap-3 mb-4 sm:mb-6">
    <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-admin-text">Coupon Code</h1>
    <button type="button" id="openAddCouponBtn"
            class="inline-flex items-center gap-2 bg-admin-primary hover:bg-admin-primary-hover text-white text-xs sm:text-sm font-semibold px-3 sm:px-4 py-2 sm:py-2.5 rounded-md transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
        Add Coupon
    </button>
</div>

@if(session('success'))
    <div class="mb-4 p-3 bg-green-50 border border-green-300 text-green-700 rounded text-sm">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="mb-4 p-3 bg-red-50 border border-red-300 text-admin-red rounded text-sm">{{ session('error') }}</div>
@endif
@if($errors->any())
    <div class="mb-4 p-3 bg-red-50 border border-red-300 text-admin-red rounded text-sm">
        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
@endif

{{-- Coupons table --}}
<div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 overflow-hidden">
    <div class="overflow-x-auto admin-scroll">
        <table class="w-full min-w-[1000px]">
            <thead>
                <tr class="border-b border-admin-border bg-admin-bg text-admin-text-muted text-sm">
                    <th class="text-left font-semibold py-4 px-6">CODE</th>
                    <th class="text-left font-semibold py-4 px-6">FIXED PRICE</th>
                    <th class="text-left font-semibold py-4 px-6">VALIDITY</th>
                    <th class="text-left font-semibold py-4 px-6">USERS</th>
                    <th class="text-left font-semibold py-4 px-6">STATUS</th>
                    <th class="text-right font-semibold py-4 px-6">ACTIONS</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($coupons as $coupon)
                    @php
                        $assignedJson = $coupon->users->mapWithKeys(fn($u) => [
                            $u->id => ['price_limit' => $u->pivot->price_limit],
                        ])->toJson();

                        $couponJson = json_encode([
                            'id'              => $coupon->id,
                            'code'            => $coupon->code,
                            'fixed_price'     => $coupon->fixed_price,
                            'valid_from_date' => $coupon->valid_from?->format('Y-m-d'),
                            'valid_from_time' => $coupon->valid_from?->format('H:i'),
                            'valid_to_date'   => $coupon->valid_to?->format('Y-m-d'),
                            'valid_to_time'   => $coupon->valid_to?->format('H:i'),
                            'status'          => $coupon->status,
                        ]);
                    @endphp
                    <tr class="border-b border-admin-border hover:bg-admin-bg transition align-top">
                        <td class="py-4 px-6">
                            <p class="font-mono font-bold text-admin-primary">{{ $coupon->code }}</p>
                        </td>
                        <td class="py-4 px-6">
                            <p class="font-semibold">Rs {{ number_format($coupon->fixed_price, 0) }}</p>
                        </td>
                        <td class="py-4 px-6 text-xs">
                            <p><span class="text-admin-text-muted">From:</span> {{ $coupon->valid_from?->format('d M Y h:i A') ?? '—' }}</p>
                            <p><span class="text-admin-text-muted">To:</span> {{ $coupon->valid_to?->format('d M Y h:i A') ?? '—' }}</p>
                        </td>
                        <td class="py-4 px-6 text-xs">
                            <button type="button" class="manage-users-btn text-admin-primary hover:underline font-semibold"
                                    data-coupon-id="{{ $coupon->id }}"
                                    data-coupon-code="{{ $coupon->code }}"
                                    data-assigned='{{ $assignedJson }}'>
                                Manage ({{ $coupon->users->count() }})
                            </button>
                        </td>
                        <td class="py-4 px-6">
                            @if($coupon->status === 'active' && $coupon->isCurrentlyValid())
                                <span class="badge" style="background:#00B69B1A;color:#00B69B">Active</span>
                            @elseif($coupon->status === 'inactive')
                                <span class="badge" style="background:#E0E4EC;color:#6B7280">Inactive</span>
                            @else
                                <span class="badge" style="background:#FFA7561A;color:#C97B1C">Expired</span>
                            @endif
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button"
                                        class="edit-coupon-btn px-3 py-1.5 rounded-md bg-admin-primary/10 text-admin-primary text-xs font-semibold hover:bg-admin-primary hover:text-white transition"
                                        data-coupon='{{ $couponJson }}'>
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}"
                                      onsubmit="return confirm('Delete coupon {{ $coupon->code }}? This cannot be undone.');" class="inline">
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
                        <td colspan="6" class="py-12 text-center text-admin-text-muted">No coupons yet. Click "Add Coupon" to create one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($coupons->hasPages())
        <div class="px-6 py-4 border-t border-admin-border">
            {{ $coupons->links() }}
        </div>
    @endif
</div>

{{-- ============ Add / Edit Coupon Modal ============ --}}
<div id="couponModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4 py-6 overflow-y-auto">
    <div class="bg-white w-full max-w-2xl rounded-xl shadow-lg my-auto">
        <div class="flex items-center justify-between px-6 py-4 border-b border-admin-border">
            <h2 id="couponModalTitle" class="text-lg font-bold">Add Coupon</h2>
            <button type="button" class="close-coupon-modal p-1 text-admin-text-muted hover:text-admin-text" aria-label="Close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <form id="couponForm" method="POST" action="{{ route('admin.coupons.store') }}" class="p-6 space-y-5">
            @csrf
            <input type="hidden" name="_method" id="couponMethod" value="POST">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-admin-text-muted mb-1">Coupon Code <span class="text-admin-red">*</span></label>
                    <input type="text" name="code" id="f_code" required
                           class="w-full border border-admin-border rounded-md px-3 py-2 text-sm uppercase focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-admin-text-muted mb-1">Fixed Price (Rs) <span class="text-admin-red">*</span></label>
                    <input type="number" name="fixed_price" id="f_fixed_price" required step="0.01" min="0"
                           class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-admin-text-muted mb-1">Status <span class="text-admin-red">*</span></label>
                    <select name="status" id="f_status" class="w-full border border-admin-border rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="sm:col-span-2 border-t border-admin-border pt-4">
                    <p class="text-xs font-semibold text-admin-text-muted uppercase mb-3">Validity Window</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-admin-text-muted mb-1">Valid From — Date</label>
                    <input type="date" name="valid_from_date" id="f_valid_from_date"
                           class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-admin-text-muted mb-1">Valid From — Time</label>
                    <input type="time" name="valid_from_time" id="f_valid_from_time"
                           class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-admin-text-muted mb-1">Valid To — Date</label>
                    <input type="date" name="valid_to_date" id="f_valid_to_date"
                           class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-admin-text-muted mb-1">Valid To — Time</label>
                    <input type="time" name="valid_to_time" id="f_valid_to_time"
                           class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-admin-border">
                <button type="button" class="close-coupon-modal px-5 py-2 text-sm rounded-md border border-admin-border hover:bg-admin-bg">Cancel</button>
                <button type="submit" class="px-6 py-2 text-sm bg-admin-primary hover:bg-admin-primary-hover text-white rounded-md font-semibold">Save Coupon</button>
            </div>
        </form>
    </div>
</div>

{{-- ============ Manage Users / Price Limits Modal ============ --}}
<div id="usersModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4 py-6 overflow-y-auto">
    <div class="bg-white w-full max-w-3xl rounded-xl shadow-lg my-auto">
        <div class="flex items-center justify-between px-6 py-4 border-b border-admin-border">
            <div>
                <h2 class="text-lg font-bold">Per-user Price Limits</h2>
                <p class="text-xs text-admin-text-muted mt-1">Assign the coupon to specific users and cap the discount per user.</p>
            </div>
            <button type="button" class="close-users-modal p-1 text-admin-text-muted hover:text-admin-text" aria-label="Close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <form id="usersForm" method="POST" class="flex flex-col" style="max-height: calc(100vh - 160px);">
            @csrf
            <div class="px-6 py-3 border-b border-admin-border bg-admin-bg">
                <p class="text-sm">Coupon: <span id="usersModalCode" class="font-mono font-bold text-admin-primary"></span></p>
            </div>
            <div class="overflow-y-auto admin-scroll p-6 space-y-2" id="usersModalList">
                @if($users->isEmpty())
                    <p class="text-center text-admin-text-muted py-8 text-sm">No registered users yet.</p>
                @else
                    @foreach($users as $i => $u)
                        <div class="flex items-center gap-3 flex-wrap border border-admin-border rounded-lg p-3 hover:bg-admin-bg transition"
                             data-user-row data-user-id="{{ $u->id }}">
                            <input type="hidden" name="users[{{ $i }}][user_id]" value="{{ $u->id }}">
                            <label class="flex items-center gap-2 flex-1 min-w-0 cursor-pointer">
                                <input type="checkbox" name="users[{{ $i }}][enabled]" value="1"
                                       class="enabled-chk w-4 h-4 accent-admin-primary flex-shrink-0">
                                <span class="min-w-0">
                                    <span class="block font-semibold text-sm truncate">{{ $u->name }}</span>
                                    <span class="block text-xs text-admin-text-muted truncate">{{ $u->email }}</span>
                                </span>
                            </label>
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-admin-text-muted">Price limit (Rs)</span>
                                <input type="number" name="users[{{ $i }}][price_limit]" step="0.01" min="0"
                                       placeholder="No limit"
                                       class="limit-input w-32 border border-admin-border rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30 disabled:bg-gray-100"
                                       disabled>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-admin-border">
                <button type="button" class="close-users-modal px-5 py-2 text-sm rounded-md border border-admin-border hover:bg-admin-bg">Cancel</button>
                <button type="submit" class="px-6 py-2 text-sm bg-admin-primary hover:bg-admin-primary-hover text-white rounded-md font-semibold">Save Assignments</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const couponModal = document.getElementById('couponModal');
    const couponForm  = document.getElementById('couponForm');
    const couponMethod = document.getElementById('couponMethod');
    const openAddBtn  = document.getElementById('openAddCouponBtn');
    const storeUrl = @json(route('admin.coupons.store'));
    const updateUrlTpl = @json(route('admin.coupons.update', ['coupon' => '__ID__']));

    const showModal = el => { el.classList.remove('hidden'); el.classList.add('flex'); document.body.style.overflow = 'hidden'; };
    const hideModal = el => { el.classList.add('hidden'); el.classList.remove('flex'); document.body.style.overflow = ''; };

    function resetCouponForm() {
        couponForm.reset();
        couponForm.action = storeUrl;
        couponMethod.value = 'POST';
        document.getElementById('couponModalTitle').textContent = 'Add Coupon';
    }

    openAddBtn?.addEventListener('click', () => {
        resetCouponForm();
        showModal(couponModal);
    });

    document.querySelectorAll('.edit-coupon-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const d = JSON.parse(btn.dataset.coupon);
            resetCouponForm();
            couponForm.action = updateUrlTpl.replace('__ID__', d.id);
            couponMethod.value = 'PUT';
            document.getElementById('couponModalTitle').textContent = 'Edit Coupon';

            document.getElementById('f_code').value = d.code ?? '';
            document.getElementById('f_fixed_price').value = d.fixed_price ?? '';
            document.getElementById('f_status').value = d.status ?? 'active';
            document.getElementById('f_valid_from_date').value = d.valid_from_date ?? '';
            document.getElementById('f_valid_from_time').value = d.valid_from_time ?? '';
            document.getElementById('f_valid_to_date').value = d.valid_to_date ?? '';
            document.getElementById('f_valid_to_time').value = d.valid_to_time ?? '';

            showModal(couponModal);
        });
    });

    document.querySelectorAll('.close-coupon-modal').forEach(b => b.addEventListener('click', () => hideModal(couponModal)));
    couponModal.addEventListener('click', e => { if (e.target === couponModal) hideModal(couponModal); });

    // Users modal
    const usersModal  = document.getElementById('usersModal');
    const usersForm   = document.getElementById('usersForm');
    const usersList   = document.getElementById('usersModalList');
    const usersCodeEl = document.getElementById('usersModalCode');
    const userLimitsUrlTpl = @json(route('admin.coupons.userLimits', ['coupon' => '__ID__']));

    document.querySelectorAll('.manage-users-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.couponId;
            const code = btn.dataset.couponCode;
            const assigned = JSON.parse(btn.dataset.assigned || '{}');
            usersForm.action = userLimitsUrlTpl.replace('__ID__', id);
            usersCodeEl.textContent = code;

            usersList.querySelectorAll('[data-user-row]').forEach(row => {
                const uid = row.dataset.userId;
                const chk = row.querySelector('.enabled-chk');
                const limit = row.querySelector('.limit-input');
                const match = assigned[uid];
                if (match) {
                    chk.checked = true;
                    limit.disabled = false;
                    limit.value = match.price_limit ?? '';
                } else {
                    chk.checked = false;
                    limit.disabled = true;
                    limit.value = '';
                }
            });

            showModal(usersModal);
        });
    });

    usersList?.addEventListener('change', e => {
        if (!e.target.classList.contains('enabled-chk')) return;
        const row = e.target.closest('[data-user-row]');
        const limit = row.querySelector('.limit-input');
        limit.disabled = !e.target.checked;
        if (!e.target.checked) limit.value = '';
    });

    document.querySelectorAll('.close-users-modal').forEach(b => b.addEventListener('click', () => hideModal(usersModal)));
    usersModal.addEventListener('click', e => { if (e.target === usersModal) hideModal(usersModal); });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') { hideModal(couponModal); hideModal(usersModal); }
    });

    // Validate date/time on coupon form submission
    couponForm.addEventListener('submit', e => {
        const validFromDate = document.getElementById('f_valid_from_date').value;
        const validFromTime = document.getElementById('f_valid_from_time').value;
        const validToDate = document.getElementById('f_valid_to_date').value;
        const validToTime = document.getElementById('f_valid_to_time').value;

        // Only validate if both dates are provided
        if (validFromDate && validToDate) {
            const validFromStr = validFromDate + ' ' + (validFromTime || '00:00');
            const validToStr = validToDate + ' ' + (validToTime || '00:00');
            const validFrom = new Date(validFromStr);
            const validTo = new Date(validToStr);

            if (validTo <= validFrom) {
                e.preventDefault();
                alert('Valid-to date and time must be after valid-from date and time.');
                document.getElementById('f_valid_to_date').focus();
                return false;
            }
        }
    });
})();
</script>
@endpush

@endsection