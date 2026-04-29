@extends('admin.layouts.app', ['title' => 'Complaints - DashStack'])

@section('content')

<div class="flex items-center justify-between flex-wrap gap-3 mb-4 sm:mb-6">
    <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-admin-text">Complaints</h1>
    <span class="text-sm text-admin-text-muted">Total: <span class="font-semibold text-admin-text">{{ $complaints->total() }}</span></span>
</div>

@if(session('success'))
    <div class="mb-4 bg-admin-green/10 border border-admin-green text-admin-green px-4 py-3 rounded-md text-sm">
        {{ session('success') }}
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
                    <th class="px-6 py-4 text-left font-semibold">Message</th>
                    <th class="px-6 py-4 text-left font-semibold">Status</th>
                    <th class="px-6 py-4 text-left font-semibold">Received</th>
                    <th class="px-6 py-4 text-right font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($complaints as $complaint)
                    <tr class="complaint-row border-t border-admin-border/60 align-top cursor-pointer hover:bg-admin-bg/70 transition {{ !$complaint->is_read ? 'bg-admin-orange/5' : '' }}"
                        data-id="{{ $complaint->id }}"
                        data-name="{{ $complaint->name }}"
                        data-email="{{ $complaint->email }}"
                        data-phone="{{ $complaint->phone }}"
                        data-message="{{ $complaint->message }}"
                        data-is-read="{{ $complaint->is_read ? '1' : '0' }}"
                        data-registered="{{ $complaint->user_id ? '1' : '0' }}"
                        data-received-date="{{ $complaint->created_at?->format('d M Y') }}"
                        data-received-time="{{ $complaint->created_at?->format('h:i A') }}">
                        <td class="px-6 py-4 font-semibold">#{{ $complaint->id }}</td>
                        <td class="px-6 py-4 font-semibold text-admin-text">
                            {{ $complaint->name }}
                            @if($complaint->user_id)
                                <p class="text-xs font-normal text-admin-text-muted mt-0.5">Registered user</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-admin-text-muted">
                            <a href="mailto:{{ $complaint->email }}" class="hover:text-admin-primary" data-stop>{{ $complaint->email }}</a>
                        </td>
                        <td class="px-6 py-4 text-admin-text-muted">
                            <a href="tel:{{ $complaint->phone }}" class="hover:text-admin-primary" data-stop>{{ $complaint->phone }}</a>
                        </td>
                        <td class="px-6 py-4 text-admin-text max-w-md">
                            <p class="whitespace-pre-line break-words line-clamp-2">{{ $complaint->message }}</p>
                        </td>
                        <td class="px-6 py-4">
                            @if($complaint->is_read)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-admin-green/10 text-admin-green text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-admin-green"></span>
                                    Read
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-admin-orange/10 text-admin-orange text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-admin-orange"></span>
                                    New
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-admin-text-muted whitespace-nowrap">
                            {{ $complaint->created_at?->format('d M Y') }}
                            <p class="text-xs">{{ $complaint->created_at?->format('h:i A') }}</p>
                        </td>
                        <td class="px-6 py-4" data-stop>
                            <div class="flex items-center justify-end gap-2 flex-wrap">
                                <form method="POST" action="{{ route('admin.complaints.read', $complaint) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-md bg-admin-primary/10 text-admin-primary text-xs font-semibold hover:bg-admin-primary hover:text-white transition">
                                        {{ $complaint->is_read ? 'Mark Unread' : 'Mark Read' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.complaints.destroy', $complaint) }}"
                                      onsubmit="return confirm('Delete this complaint?');" class="inline">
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
                            No complaints received yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($complaints->hasPages())
        <div class="px-4 py-3 border-t border-admin-border/60">
            {{ $complaints->links() }}
        </div>
    @endif
</div>

{{-- View Complaint Modal --}}
<div id="viewComplaintModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4 py-8 overflow-y-auto">
    <div class="bg-white w-full max-w-2xl rounded-xl shadow-2xl my-auto">
        {{-- Header --}}
        <div class="flex items-center justify-between gap-4 px-6 py-5 border-b border-admin-border">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-full bg-admin-primary/10 text-admin-primary flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10Z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-lg font-bold text-admin-text truncate">Complaint <span id="vc-id"></span></h3>
                    <p class="text-xs text-admin-text-muted">Received <span id="vc-received"></span></p>
                </div>
            </div>
            <button type="button" id="closeViewComplaint" class="text-2xl text-admin-text-muted hover:text-admin-text leading-none">&times;</button>
        </div>

        {{-- Body --}}
        <div class="px-6 py-5 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <p class="text-xs uppercase tracking-wide text-admin-text-muted font-semibold mb-1">Name</p>
                    <p id="vc-name" class="text-sm font-semibold text-admin-text break-words"></p>
                    <p id="vc-registered" class="hidden text-xs text-admin-text-muted mt-0.5">Registered user</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-admin-text-muted font-semibold mb-1">Status</p>
                    <span id="vc-status" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold"></span>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-admin-text-muted font-semibold mb-1">Email</p>
                    <a id="vc-email" href="#" class="text-sm text-admin-primary hover:underline break-all"></a>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-admin-text-muted font-semibold mb-1">Phone</p>
                    <a id="vc-phone" href="#" class="text-sm text-admin-primary hover:underline"></a>
                </div>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wide text-admin-text-muted font-semibold mb-2">Message</p>
                <div class="bg-admin-bg rounded-lg p-4 border border-admin-border/60 max-h-[40vh] overflow-y-auto">
                    <p id="vc-message" class="text-sm text-admin-text whitespace-pre-line break-words leading-relaxed"></p>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-admin-border bg-admin-bg/40 rounded-b-xl">
            <button type="button" id="closeViewComplaintBtn"
                    class="px-4 py-2 rounded-md border border-admin-border text-sm font-semibold text-admin-text hover:bg-white transition">
                Close
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const modal       = document.getElementById('viewComplaintModal');
    const closeBtn    = document.getElementById('closeViewComplaint');
    const closeBtnAlt = document.getElementById('closeViewComplaintBtn');

    const idEl       = document.getElementById('vc-id');
    const nameEl     = document.getElementById('vc-name');
    const regEl      = document.getElementById('vc-registered');
    const statusEl   = document.getElementById('vc-status');
    const emailEl    = document.getElementById('vc-email');
    const phoneEl    = document.getElementById('vc-phone');
    const messageEl  = document.getElementById('vc-message');
    const receivedEl = document.getElementById('vc-received');

    const show = () => { modal.classList.remove('hidden'); modal.classList.add('flex'); document.body.style.overflow = 'hidden'; };
    const hide = () => { modal.classList.add('hidden'); modal.classList.remove('flex'); document.body.style.overflow = ''; };

    closeBtn.addEventListener('click', hide);
    closeBtnAlt.addEventListener('click', hide);
    modal.addEventListener('click', e => { if (e.target === modal) hide(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) hide(); });

    document.querySelectorAll('.complaint-row').forEach(row => {
        row.addEventListener('click', e => {
            // Ignore clicks on action buttons / contact links
            if (e.target.closest('[data-stop]') || e.target.closest('a') || e.target.closest('button')) return;

            idEl.textContent       = '#' + row.dataset.id;
            nameEl.textContent     = row.dataset.name || '—';
            messageEl.textContent  = row.dataset.message || '';
            receivedEl.textContent = (row.dataset.receivedDate || '') + ' · ' + (row.dataset.receivedTime || '');

            const email = row.dataset.email || '';
            emailEl.textContent = email;
            emailEl.href = email ? 'mailto:' + email : '#';

            const phone = row.dataset.phone || '';
            phoneEl.textContent = phone;
            phoneEl.href = phone ? 'tel:' + phone : '#';

            regEl.classList.toggle('hidden', row.dataset.registered !== '1');

            const isRead = row.dataset.isRead === '1';
            statusEl.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold ' +
                (isRead ? 'bg-admin-green/10 text-admin-green' : 'bg-admin-orange/10 text-admin-orange');
            statusEl.innerHTML = '<span class="w-1.5 h-1.5 rounded-full ' +
                (isRead ? 'bg-admin-green' : 'bg-admin-orange') + '"></span>' +
                (isRead ? 'Read' : 'New');

            show();
        });
    });
})();
</script>
@endpush

@endsection
