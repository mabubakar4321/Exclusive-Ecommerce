<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;

class ComplaintsController extends Controller
{
    public function index()
    {
        $complaints = Complaint::with('user')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pages.complaints', compact('complaints'));
    }

    public function markAsRead(Complaint $complaint)
    {
        $complaint->update(['is_read' => ! $complaint->is_read]);

        $verb = $complaint->is_read ? 'marked as read' : 'marked as unread';
        return back()->with('success', "Complaint {$verb}.");
    }

    public function destroy(Complaint $complaint)
    {
        $complaint->delete();

        return back()->with('success', 'Complaint deleted.');
    }
}
