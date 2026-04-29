@extends('admin.layouts.app', ['title' => 'Users - DashStack'])

@section('content')

<div class="flex items-center justify-between flex-wrap gap-3 mb-4 sm:mb-6">
    <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-admin-text">Users</h1>
    <span class="text-sm text-admin-text-muted">Total: <span class="font-semibold text-admin-text">{{ $users->total() }}</span></span>
</div>

@if(session('success'))
    <div class="mb-4 bg-admin-green/10 border border-admin-green text-admin-green px-4 py-3 rounded-md text-sm">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-4 bg-admin-red/10 border border-admin-red text-admin-red px-4 py-3 rounded-md text-sm">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-4 bg-admin-red/10 border border-admin-red text-admin-red px-4 py-3 rounded-md text-sm">
        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
@endif

<div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[900px]">
            <thead class="bg-admin-bg text-admin-text-muted uppercase text-xs">
                <tr>
                    <th class="px-6 py-4 text-left font-semibold">ID</th>
                    <th class="px-6 py-4 text-left font-semibold">Name</th>
                    <th class="px-6 py-4 text-left font-semibold">Email</th>
                    <th class="px-6 py-4 text-left font-semibold">Phone</th>
                    <th class="px-6 py-4 text-left font-semibold">City</th>
                    <th class="px-6 py-4 text-left font-semibold">Status</th>
                    <th class="px-6 py-4 text-left font-semibold">Joined</th>
                    <th class="px-6 py-4 text-right font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr class="border-t border-admin-border/60 {{ $user->is_blocked ? 'bg-admin-red/5' : '' }}">
                        <td class="px-6 py-4 font-semibold">#{{ $user->id }}</td>
                        <td class="px-6 py-4 font-semibold text-admin-text">{{ $user->name }}</td>
                        <td class="px-6 py-4 text-admin-text-muted">{{ $user->email }}</td>
                        <td class="px-6 py-4 text-admin-text-muted">{{ $user->phone ?: '—' }}</td>
                        <td class="px-6 py-4 text-admin-text-muted">{{ $user->city ?: '—' }}</td>
                        <td class="px-6 py-4">
                            @if($user->is_blocked)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-admin-red/10 text-admin-red text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-admin-red"></span>
                                    Blocked
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-admin-green/10 text-admin-green text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-admin-green"></span>
                                    Active
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-admin-text-muted">{{ $user->created_at?->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2 flex-wrap">
                                <button type="button"
                                        class="edit-user-btn px-3 py-1.5 rounded-md bg-admin-primary/10 text-admin-primary text-xs font-semibold hover:bg-admin-primary hover:text-white transition"
                                        data-id="{{ $user->id }}"
                                        data-name="{{ $user->name }}"
                                        data-email="{{ $user->email }}"
                                        data-phone="{{ $user->phone }}"
                                        data-address="{{ $user->address }}"
                                        data-city="{{ $user->city }}">
                                    Edit
                                </button>

                                <form method="POST" action="{{ route('admin.users.block', $user) }}" class="inline">
                                    @csrf
                                    @if($user->is_blocked)
                                        <button type="submit" class="px-3 py-1.5 rounded-md bg-admin-green/10 text-admin-green text-xs font-semibold hover:bg-admin-green hover:text-white transition">
                                            Unblock
                                        </button>
                                    @else
                                        <button type="submit"
                                                onclick="return confirm('Block this user? They won\'t be able to log in.');"
                                                class="px-3 py-1.5 rounded-md bg-admin-orange/10 text-admin-orange text-xs font-semibold hover:bg-admin-orange hover:text-white transition">
                                            Block
                                        </button>
                                    @endif
                                </form>

                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                      onsubmit="return confirm('Delete this user permanently? This cannot be undone.');" class="inline">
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
                        <td colspan="8" class="px-6 py-12 text-center text-admin-text-muted">
                            No registered users yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="px-4 py-3 border-t border-admin-border/60">
            {{ $users->links() }}
        </div>
    @endif
</div>

{{-- Edit User modal --}}
<div id="editUserModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4">
    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-8 relative">
        <button type="button" id="closeEditUser" class="absolute top-3 right-4 text-2xl text-admin-text-muted hover:text-admin-text">&times;</button>
        <h2 class="text-xl font-bold mb-2">Edit User</h2>
        <p class="text-sm text-admin-text-muted mb-6">Update the user's profile information.</p>
        <form id="editUserForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold mb-2">Name</label>
                <input type="text" name="name" id="editUserName" required maxlength="255"
                       class="w-full border border-admin-border rounded-md px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-2">Email</label>
                <input type="email" name="email" id="editUserEmail" required maxlength="255"
                       class="w-full border border-admin-border rounded-md px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-2">Phone</label>
                <input type="text" name="phone" id="editUserPhone" maxlength="30"
                       class="w-full border border-admin-border rounded-md px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-2">Address</label>
                <input type="text" name="address" id="editUserAddress" maxlength="255"
                       class="w-full border border-admin-border rounded-md px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-2">City</label>
                <input type="text" name="city" id="editUserCity" maxlength="120"
                       class="w-full border border-admin-border rounded-md px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/20 focus:border-admin-primary">
            </div>
            <button type="submit" class="w-full bg-admin-primary text-white py-3 rounded-md font-semibold hover:bg-admin-primary-hover transition">
                Update User
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const modal     = document.getElementById('editUserModal');
    const form      = document.getElementById('editUserForm');
    const nameEl    = document.getElementById('editUserName');
    const emailEl   = document.getElementById('editUserEmail');
    const phoneEl   = document.getElementById('editUserPhone');
    const addressEl = document.getElementById('editUserAddress');
    const cityEl    = document.getElementById('editUserCity');
    const closeBtn  = document.getElementById('closeEditUser');

    const show = () => { modal.classList.remove('hidden'); modal.classList.add('flex'); };
    const hide = () => { modal.classList.add('hidden'); modal.classList.remove('flex'); };

    closeBtn.addEventListener('click', hide);
    modal.addEventListener('click', e => { if (e.target === modal) hide(); });

    document.querySelectorAll('.edit-user-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            form.action       = `{{ url('admin/users') }}/${btn.dataset.id}`;
            nameEl.value      = btn.dataset.name    || '';
            emailEl.value     = btn.dataset.email   || '';
            phoneEl.value     = btn.dataset.phone   || '';
            addressEl.value   = btn.dataset.address || '';
            cityEl.value      = btn.dataset.city    || '';
            show();
        });
    });
})();
</script>
@endpush

@endsection
