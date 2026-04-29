<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $now           = Carbon::now();
        $today         = $now->copy()->startOfDay();
        $yesterday     = $now->copy()->subDay()->startOfDay();
        $endYesterday  = $today->copy()->subSecond();
        $weekStart     = $now->copy()->startOfWeek();
        $lastWeekStart = $weekStart->copy()->subWeek();
        $lastWeekEnd   = $weekStart->copy()->subSecond();

        // ---- Totals ----
        $totalUsers    = User::count();
        $totalOrders   = Order::count();
        $totalSales    = (float) Order::where('status', 'delivered')->sum('total');
        $totalPending  = Order::where('status', 'pending')->count();
        $totalProducts = Product::count();

        // ---- Trend deltas ----
        $usersToday       = User::where('created_at', '>=', $today)->count();
        $usersYesterday   = User::whereBetween('created_at', [$yesterday, $endYesterday])->count();

        $ordersThisWeek   = Order::where('created_at', '>=', $weekStart)->count();
        $ordersLastWeek   = Order::whereBetween('created_at', [$lastWeekStart, $lastWeekEnd])->count();

        $salesToday       = (float) Order::where('created_at', '>=', $today)->where('status','delivered')->sum('total');
        $salesYesterday   = (float) Order::whereBetween('created_at', [$yesterday, $endYesterday])->where('status','delivered')->sum('total');

        $pendingToday     = Order::where('created_at', '>=', $today)->where('status','pending')->count();
        $pendingYesterday = Order::whereBetween('created_at', [$yesterday, $endYesterday])->where('status','pending')->count();

        $pct = function ($curr, $prev): array {
            if ($prev <= 0) {
                return ['value' => $curr > 0 ? 100.0 : 0.0, 'direction' => $curr > 0 ? 'up' : 'flat'];
            }
            $delta = (($curr - $prev) / $prev) * 100;
            return [
                'value'     => round(abs($delta), 1),
                'direction' => $delta > 0 ? 'up' : ($delta < 0 ? 'down' : 'flat'),
            ];
        };

        $usersTrend   = $pct($usersToday, $usersYesterday);
        $ordersTrend  = $pct($ordersThisWeek, $ordersLastWeek);
        $salesTrend   = $pct($salesToday, $salesYesterday);
        $pendingTrend = $pct($pendingToday, $pendingYesterday);

        $stats = [
            [
                'label'       => 'Total Users',
                'value'       => number_format($totalUsers),
                'icon'        => 'user',
                'icon_bg'     => '#8280FF26',
                'icon_color'  => '#8280FF',
                'trend'       => $usersTrend['direction'],
                'trend_value' => $usersTrend['value'].'%',
                'trend_label' => 'from yesterday',
            ],
            [
                'label'       => 'Total Orders',
                'value'       => number_format($totalOrders),
                'icon'        => 'box',
                'icon_bg'     => '#FEC53D33',
                'icon_color'  => '#FEC53D',
                'trend'       => $ordersTrend['direction'],
                'trend_value' => $ordersTrend['value'].'%',
                'trend_label' => 'from last week',
            ],
            [
                'label'       => 'Total Sales',
                'value'       => 'Rs '.number_format($totalSales, 0),
                'icon'        => 'chart',
                'icon_bg'     => '#4AD99126',
                'icon_color'  => '#4AD991',
                'trend'       => $salesTrend['direction'],
                'trend_value' => $salesTrend['value'].'%',
                'trend_label' => 'from yesterday',
            ],
            [
                'label'       => 'Pending Orders',
                'value'       => number_format($totalPending),
                'icon'        => 'clock',
                'icon_bg'     => '#FF91661A',
                'icon_color'  => '#FF9166',
                'trend'       => $pendingTrend['direction'],
                'trend_value' => $pendingTrend['value'].'%',
                'trend_label' => 'from yesterday',
            ],
        ];

        // ---- Sales chart: last 12 months ----
        $months = [];
        $sales  = [];
        for ($i = 11; $i >= 0; $i--) {
            $start = Carbon::now()->subMonths($i)->startOfMonth();
            $end   = Carbon::now()->subMonths($i)->endOfMonth();
            $sum   = (float) Order::whereBetween('created_at', [$start, $end])
                                  ->whereIn('status', ['pending','verified','delivered'])
                                  ->sum('total');
            $months[] = $start->format('M');
            $sales[]  = round($sum, 2);
        }
        $chartCurrentMonth = Carbon::now()->format('F Y');

        // ---- Recent orders ----
        $recentOrders = Order::with('items.product')->latest()->take(5)->get();

        return view('admin.pages.dashboard', compact(
            'stats', 'months', 'sales', 'chartCurrentMonth', 'recentOrders', 'totalProducts'
        ));
    }
}
