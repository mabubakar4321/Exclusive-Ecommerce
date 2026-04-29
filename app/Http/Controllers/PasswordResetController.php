<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PasswordResetController extends Controller
{
    /**
     * Show forgot password form (email step).
     */
    public function showForgotPasswordForm()
    {
        return view('frontend.auth.forgot-password');
    }

    /**
     * Verify email exists and open the password-reset step.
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

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'errors' => ['email' => ['No user found with this email address.']]], 422);
            }
            return back()->withErrors(['email' => 'No user found with this email address.']);
        }

        session(['reset_email' => $request->email]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return view('frontend.auth.reset-password');
    }

    /**
     * Reset the password for the email captured in the verify step.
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

        $email = session('reset_email');

        if (!$email) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'errors' => ['email' => ['Session expired. Please start over.']]], 422);
            }
            return redirect()->route('forgot.password')->withErrors(['error' => 'Session expired. Please try again.']);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'errors' => ['email' => ['User not found.']]], 422);
            }
            return redirect()->route('forgot.password')->withErrors(['error' => 'User not found.']);
        }

        $user->update(['password' => Hash::make($request->password)]);
        session()->forget('reset_email');

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'redirect' => route('login')]);
        }

        return redirect()->route('login')->with('success', 'Password reset successfully! Please log in with your new password.');
    }
}
