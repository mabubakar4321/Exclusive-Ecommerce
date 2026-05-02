<div>
    <label class="block text-sm font-semibold mb-2">Type Name <span class="text-admin-red">*</span></label>
    <input type="text" name="name" required maxlength="120" placeholder="e.g. Bank Transfer"
           value="{{ $type->name ?? '' }}"
           class="w-full border border-admin-border rounded-md px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
</div>
