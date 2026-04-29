<?php

namespace App\Providers;

use App\Models\Complaint;
use App\Models\Order;
use App\Services\CartService;
use App\Services\WishlistService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CartService::class);
        $this->app->singleton(WishlistService::class);
    }

    public function boot(): void
    {
        View::composer('frontend.*', function ($view) {
            $view->with([
                'globalCartCount'     => app(CartService::class)->count(),
                'globalWishlistCount' => app(WishlistService::class)->count(),
                'globalWishlistIds'   => app(WishlistService::class)->ids(),
            ]);
        });

        View::composer('admin.partials.sidebar', function ($view) {
            $view->with([
                'pendingOrdersCount'    => Order::where('status', 'pending')->count(),
                'unreadComplaintsCount' => Complaint::where('is_read', false)->count(),
            ]);
        });
    }
}