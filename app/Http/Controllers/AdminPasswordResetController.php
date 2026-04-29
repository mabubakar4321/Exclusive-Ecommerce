<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminPasswordResetController extends Controller
{
    /**
     * Show admin forgot password form (email step).
     */
    public function showForgotPasswordForm()
    {
        return view('admin.auth.forgot-password');
    }

    /**
     * Verify admin email and open the password-reset step.
     */
    public function verifyEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator);
        }

        $user = User::where('email', $request->email)->where('role', 'admin')->first();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'errors' => ['email' => ['No admin found with this email address.']]], 422);
            }
            return back()->withErrors(['email' => 'No admin found with this email address.']);
        }

        session(['admin_reset_email' => $request->email]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return view('admin.auth.reset-password');
    }

    /**
     * Reset the admin password for the email captured in the verify step.
     */
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => [
                'required',
                'confirmed',
                \Illuminate\Validation\Rules\Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->letters(),
            ],
        ], [
            'password.required' => 'Password is required.',
            'password.confirmed' => 'Passwords do not match.',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator);
        }

        $email = session('admin_reset_email');

        if (!$email) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'errors' => ['email' => ['Session expired. Please start over.']]], 422);
            }
            return redirect()->route('admin.forgot.password')->withErrors(['error' => 'Session expired. Please try again.']);
        }

        $user = User::where('email', $email)->where('role', 'admin')->first();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'errors' => ['email' => ['Admin not found.']]], 422);
            }
            return redirect()->route('admin.forgot.password')->withErrors(['error' => 'Admin not found.']);
        }

        $user->update(['password' => Hash::make($request->password)]);
        session()->forget('admin_reset_email');

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'redirect' => route('admin.login')]);
        }

        return redirect()->route('admin.login')->with('success', 'Password reset successfully! Please log in with your new password.');
    }
}
