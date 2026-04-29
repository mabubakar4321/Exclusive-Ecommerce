<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class GoogleAuthController extends Controller
{
    /**
     * Redirect to Google OAuth login.
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google OAuth callback.
     */
    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'phone' => null,
                    'password' => bcrypt('google_oauth_' . time()),
                    'role' => 'user',
                ]);

                $couponIds = Coupon::where('status', 'active')->pluck('id');
                if ($couponIds->isNotEmpty()) {
                    $user->coupons()->syncWithoutDetaching(
                        $couponIds->mapWithKeys(fn ($id) => [$id => ['price_limit' => null]])->all()
                    );
                }
            } elseif (!$user->isUser()) {
                return redirect()->route('login')
                    ->with('error', 'This Google account is not registered as a customer.');
            }

            if ($user->is_blocked) {
                return redirect()->route('login')
                    ->withErrors(['email_or_phone' => 'This email is blocked by company. Please register with another email.']);
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('success', 'Welcome back, Admin!');
            }

            return redirect()->route('account')->with('success', 'Successfully logged in with Google!');

        } catch (Exception $e) {
            return redirect()->route('login')
                ->withErrors(['google' => 'Failed to login with Google. Please try again.'])
                ->with('error', 'Google login failed: ' . $e->getMessage());
        }
    }
}
