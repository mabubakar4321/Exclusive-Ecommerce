<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\AdminPasswordResetController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\ContactController as FrontendContactController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\Admin\PaymentsController;
use App\Http\Controllers\Admin\OnlinePaymentsController;
use App\Http\Controllers\Admin\PaymentMethodsController;
use App\Http\Controllers\Admin\PaymentMethodTypesController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\CouponsController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\ComplaintsController;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Static pages
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [FrontendContactController::class, 'index'])->name('contact');
Route::post('/contact', [FrontendContactController::class, 'store'])->name('contact.post');

// Shop / products
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

// Cart, Wishlist & Checkout — require a logged-in customer
Route::middleware(['auth', 'user.only'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/cart/drawer', [CartController::class, 'drawer'])->name('cart.drawer');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.post');
    Route::post('/checkout/validate-coupon', [CheckoutController::class, 'validateCoupon'])->name('checkout.validate-coupon');
    Route::get('/checkout/success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist', [WishlistController::class, 'remove'])->name('wishlist.remove');
    Route::post('/wishlist/move-all', [WishlistController::class, 'moveAllToCart'])->name('wishlist.moveAll');
    Route::get('/wishlist/drawer', [WishlistController::class, 'drawer'])->name('wishlist.drawer');
});

// Auth - User signup and login
Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup.post');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Forgot password (user)
Route::get('/forgot-password', [PasswordResetController::class, 'showForgotPasswordForm'])->name('forgot.password');
Route::post('/forgot-password/verify-email', [PasswordResetController::class, 'verifyEmail'])->name('forgot.email.verify');
Route::post('/forgot-password/reset', [PasswordResetController::class, 'resetPassword'])->name('forgot.password.reset');

// Google OAuth
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('google.callback');

// Account
Route::middleware(['auth', 'user.only'])->group(function () {
    Route::get('/account', [AccountController::class, 'index'])->name('account.dashboard');
    Route::post('/account', [AccountController::class, 'update'])->name('account.update');
    Route::post('/account/orders/{order}/cancel', [AccountController::class, 'cancelOrder'])->name('account.orders.cancel');
});

// 404 fallback
Route::fallback(fn () => response()->view('pages.404', [], 404));



Route::prefix('admin')->name('admin.')->group(function () {

    // Auth
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::get('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Forgot password (admin)
    Route::get('/forgot-password', [AdminPasswordResetController::class, 'showForgotPasswordForm'])->name('forgot.password');
    Route::post('/forgot-password/verify-email', [AdminPasswordResetController::class, 'verifyEmail'])->name('forgot.email.verify');
    Route::post('/forgot-password/reset', [AdminPasswordResetController::class, 'resetPassword'])->name('forgot.password.reset');

    // Protected admin routes - requires admin role
    Route::middleware(['auth', 'admin.only'])->group(function () {
        // Main / Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.alt');

        // Top sidebar group
        Route::get('/products',               [ProductsController::class, 'index'])->name('products');
        Route::get('/products/create',        [ProductsController::class, 'create'])->name('products.create');
        Route::post('/products',              [ProductsController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit',[ProductsController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}',     [ProductsController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}',  [ProductsController::class, 'destroy'])->name('products.destroy');

        Route::get('/categories', [CategoriesController::class, 'index'])->name('categories');
        Route::post('/categories', [CategoriesController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoriesController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoriesController::class, 'destroy'])->name('categories.destroy');

        Route::get('/payments',   [PaymentsController::class, 'index'])->name('payments');

        // Payment with Card — orders paid via configured online payment methods
        Route::get('/online-payments',                        [OnlinePaymentsController::class, 'index'])->name('online-payments');
        Route::post('/online-payments/{order}/verify',        [OnlinePaymentsController::class, 'verify'])->name('online-payments.verify');
        Route::post('/online-payments/{order}/reject',        [OnlinePaymentsController::class, 'reject'])->name('online-payments.reject');


        // Payment methods (configurable)
        Route::get('/payment-methods',                       [PaymentMethodsController::class, 'index'])->name('payment-methods');
        Route::post('/payment-methods',                      [PaymentMethodsController::class, 'store'])->name('payment-methods.store');
        Route::put('/payment-methods/{paymentMethod}',       [PaymentMethodsController::class, 'update'])->name('payment-methods.update');
        Route::delete('/payment-methods/{paymentMethod}',    [PaymentMethodsController::class, 'destroy'])->name('payment-methods.destroy');

        // Payment method types (admin-managed)
        Route::get('/payment-method-types',                            [PaymentMethodTypesController::class, 'index'])->name('payment-method-types');
        Route::post('/payment-method-types',                           [PaymentMethodTypesController::class, 'store'])->name('payment-method-types.store');
        Route::put('/payment-method-types/{paymentMethodType}',        [PaymentMethodTypesController::class, 'update'])->name('payment-method-types.update');
        Route::delete('/payment-method-types/{paymentMethodType}',     [PaymentMethodTypesController::class, 'destroy'])->name('payment-method-types.destroy');

        Route::get('/orders',                         [OrdersController::class, 'index'])->name('orders');
        Route::patch('/orders/{order}/status',        [OrdersController::class, 'updateStatus'])->name('orders.status');
        Route::post('/orders/{order}/cancel',         [OrdersController::class, 'cancel'])->name('orders.cancel');
        Route::post('/orders/{order}/payment',        [OrdersController::class, 'recordPayment'])->name('orders.payment');
        Route::post('/orders/{order}/approve',        [OrdersController::class, 'approve'])->name('orders.approve');
        Route::post('/orders/{order}/reject',         [OrdersController::class, 'reject'])->name('orders.reject');
        Route::get('/stock',      [StockController::class, 'index'])->name('stock');

        // Coupons
        Route::get('/coupons',                      [CouponsController::class, 'index'])->name('coupons');
        Route::post('/coupons',                     [CouponsController::class, 'store'])->name('coupons.store');
        Route::put('/coupons/{coupon}',             [CouponsController::class, 'update'])->name('coupons.update');
        Route::delete('/coupons/{coupon}',          [CouponsController::class, 'destroy'])->name('coupons.destroy');
        Route::post('/coupons/{coupon}/user-limits',[CouponsController::class, 'updateUserLimits'])->name('coupons.userLimits');

        // Users
        Route::get('/users',                  [UsersController::class, 'index'])->name('users');
        Route::put('/users/{user}',           [UsersController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}',        [UsersController::class, 'destroy'])->name('users.destroy');
        Route::post('/users/{user}/block',    [UsersController::class, 'toggleBlock'])->name('users.block');

        // Complaints
        Route::get('/complaints',                       [ComplaintsController::class, 'index'])->name('complaints');
        Route::post('/complaints/{complaint}/read',     [ComplaintsController::class, 'markAsRead'])->name('complaints.read');
        Route::delete('/complaints/{complaint}',        [ComplaintsController::class, 'destroy'])->name('complaints.destroy');
    });
});
