<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminLoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    /**
     * Handle admin login.
     */
    public function login(AdminLoginRequest $request)
    {
        $validated = $request->validated();
        $email = $validated['email'];
        $password = $validated['password'];

        // Find user by email
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email is not correct.'])->withInput();
        }

        if (!Hash::check($password, $user->password)) {
            return back()->withErrors(['password' => 'Password is not correct.'])->withInput();
        }

        if (!$user->isAdmin()) {
            return back()->withErrors(['email' => 'You do not have admin access.'])->withInput();
        }

        // Log the admin in
        Auth::login($user);

        return redirect()->route('admin.dashboard')->with('success', 'Welcome back, Admin!');
    }

    /**
     * Handle admin logout.
     */
    public function logout()
    {
        Auth::logout();
        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }
}
