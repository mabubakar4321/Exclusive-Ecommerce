<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UsersController extends Controller
{
    public function index()
    {
        $users = User::query()
            ->where(function ($q) {
                $q->where('role', 'user')->orWhereNull('role');
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.pages.users', compact('users'));
    }

    public function update(Request $request, User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Admin accounts cannot be modified from this page.');
        }

        $data = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'   => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'city'    => ['nullable', 'string', 'max:120'],
        ]);

        $user->update($data);

        return back()->with('success', "User {$user->name} updated.");
    }

    public function destroy(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Admin accounts cannot be deleted from this page.');
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', "User {$name} deleted.");
    }

    public function toggleBlock(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Admin accounts cannot be blocked.');
        }

        $user->is_blocked = ! $user->is_blocked;
        $user->save();

        $verb = $user->is_blocked ? 'blocked' : 'unblocked';
        return back()->with('success', "User {$user->name} has been {$verb}.");
    }
}
