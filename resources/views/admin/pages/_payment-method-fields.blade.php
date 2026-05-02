@php
    /** @var string $mode  add|edit */
    /** @var array $types */
    $isAdd = ($mode ?? 'add') === 'add';
@endphp

{{-- Image --}}
<div>
    <label class="block text-sm font-semibold mb-2">
        Image @if($isAdd)<span class="text-admin-red">*</span>@endif
    </label>
    <input type="file" name="image" accept="image/*" {{ $isAdd ? 'required' : '' }}
           class="w-full border border-admin-border rounded-md px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
    <p class="text-xs text-admin-text-muted mt-1">
        Upload an image for the payment method (max 2 MB · JPEG, PNG, JPG, GIF, SVG).
        @unless($isAdd) Leave empty to keep the current image. @endunless
    </p>
</div>

{{-- Type --}}
<div>
    <label class="block text-sm font-semibold mb-2">Type <span class="text-admin-red">*</span></label>
    <select name="type" required data-pm-type-select
            class="w-full border border-admin-border rounded-md px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
        <option value="">-- Select a type --</option>
        @forelse($types ?? [] as $value => $label)
            <option value="{{ $value }}" {{ old('type', 'bank') === $value ? 'selected' : '' }}>{{ $label }}</option>
        @empty
            <option disabled>No payment types available</option>
        @endforelse
    </select>
    <p class="text-xs text-admin-text-muted mt-1">Select the category of the payment method.</p>
</div>

{{-- Service Name --}}
<div data-group="account_type">
    <label class="block text-sm font-semibold mb-2">Service Name <span class="text-admin-red">*</span></label>
    <input type="text" name="account_type" value="{{ old('account_type') }}" required
           placeholder="e.g. Easypaisa, JazzCash, Bank Transfer"
           class="w-full border border-admin-border rounded-md px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
    <p class="text-xs text-admin-text-muted mt-1">The name of the payment service.</p>
</div>

{{-- Bank Name --}}
<div data-group="bank_name">
    <label class="block text-sm font-semibold mb-2">Bank Name <span class="text-admin-red">*</span></label>
    <input type="text" name="bank_name" value="{{ old('bank_name') }}"
           placeholder="Enter bank name"
           class="w-full border border-admin-border rounded-md px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
    <p class="text-xs text-admin-text-muted mt-1">The name of the bank.</p>
</div>

{{-- Account Holder --}}
<div data-group="account_name">
    <label class="block text-sm font-semibold mb-2">Account Holder Name</label>
    <input type="text" name="account_name" value="{{ old('account_name') }}"
           placeholder="Enter account holder name"
           class="w-full border border-admin-border rounded-md px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
    <p class="text-xs text-admin-text-muted mt-1">The name of the account holder.</p>
</div>

{{-- Account Number --}}
<div data-group="account_number">
    <label class="block text-sm font-semibold mb-2">Account Number <span class="text-admin-red">*</span></label>
    <input type="text" name="account_number" value="{{ old('account_number') }}"
           placeholder="Enter account number"
           class="w-full border border-admin-border rounded-md px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
    <p class="text-xs text-admin-text-muted mt-1">The account number for this payment method.</p>
</div>

{{-- Till ID --}}
<div data-group="till_id">
    <label class="block text-sm font-semibold mb-2">Till ID <span class="text-admin-red">*</span></label>
    <input type="text" name="till_id" value="{{ old('till_id') }}"
           placeholder="Enter till ID"
           class="w-full border border-admin-border rounded-md px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
    <p class="text-xs text-admin-text-muted mt-1">The Till ID for Raast payments.</p>
</div>

{{-- QR Scanner --}}
<div data-group="qr_scanner">
    <label class="block text-sm font-semibold mb-2">QR Scanner</label>
    <input type="file" name="qr_scanner" accept="image/*"
           class="w-full border border-admin-border rounded-md px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
    <p class="text-xs text-admin-text-muted mt-1">Upload QR scanner image (optional).</p>
</div>

{{-- Toggles --}}
<div class="rounded-lg border border-admin-border bg-admin-bg/50 p-4 space-y-3">
    <label class="flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-4 h-4 accent-admin-primary">
        <span class="text-sm font-medium">Active</span>
        <span class="text-xs text-admin-text-muted">— visible to customers</span>
    </label>
    <label class="flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="allowed_for_deposit" value="1" {{ old('allowed_for_deposit', true) ? 'checked' : '' }} class="w-4 h-4 accent-admin-primary">
        <span class="text-sm font-medium">Allow for Deposit</span>
        <span class="text-xs text-admin-text-muted">— deposits / recharges</span>
    </label>
    <label class="flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="allowed_for_withdrawal" value="1" {{ old('allowed_for_withdrawal', false) ? 'checked' : '' }} class="w-4 h-4 accent-admin-primary">
        <span class="text-sm font-medium">Allow for Withdrawal</span>
        <span class="text-xs text-admin-text-muted">— customer payouts</span>
    </label>
</div>
