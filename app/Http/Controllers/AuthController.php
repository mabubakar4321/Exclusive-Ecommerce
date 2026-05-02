<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\LoginRequest;
use App\Models\Coupon;
use App\Models\User;
use App\Services\CartService;
use App\Services\WishlistService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show the signup form.
     */
    public function showSignup()
    {
        return view('frontend.auth.signup');
    }

    /**
     * Handle user signup (registration).
     */
    public function signup(StoreUserRequest $request)
    {
        // Validate the request
        $validated = $request->validated();

        // Create the user with default role 'user'
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        $this->assignActiveCouponsTo($user);

        // Redirect to login page with success message
        return redirect()->route('login')->with('success', 'Account created successfully! Please log in.');
    }

    /**
     * Show the login form.
     */
    public function showLogin()
    {
        return view('frontend.auth.login');
    }

    /**
     * Handle user login.
     */
    public function login(LoginRequest $request)
    {
        $validated = $request->validated();
        $emailOrPhone = $validated['email_or_phone'];
        $password = $validated['password'];

        // Attempt to find user by email or phone
        $user = User::where('email', $emailOrPhone)
            ->orWhere('phone', $emailOrPhone)
            ->first();

        if (!$user) {
            return back()->withErrors(['email_or_phone' => 'Email is not correct.'])->withInput();
        }

        if (!Hash::check($password, $user->password)) {
            return back()->withErrors(['password' => 'Password is not correct.'])->withInput();
        }

        if ($user->is_blocked) {
            return back()
                ->withErrors(['email_or_phone' => 'This email is blocked by company. Please register with another email.'])
                ->withInput();
        }

        // Check user role and redirect accordingly
        Auth::login($user);

        if (
            $user->isAdmin()
        ) {
            return redirect()->route('admin.dashboard')->with('success', 'Welcome back, Admin!');
        }

        return redirect()->route('account.dashboard')->with('success', 'Welcome back!');
    }

    /**
     * Handle user logout.
     */
    public function logout(CartService $cart, WishlistService $wishlist)
    {
        $cart->clear();
        $wishlist->clear();

        Auth::logout();

        return redirect()->route('home')->with('success', 'Logged out successfully.');
    }

    protected function assignActiveCouponsTo(User $user): void
    {
        $couponIds = Coupon::where('status', 'active')->pluck('id');
        if ($couponIds->isEmpty()) return;

        $user->coupons()->syncWithoutDetaching(
            $couponIds->mapWithKeys(fn ($id) => [$id => ['price_limit' => null]])->all()
        );
    }
}
