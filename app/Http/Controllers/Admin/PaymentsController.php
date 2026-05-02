<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentsController extends Controller
{
    public const PAYMENT_STATUSES = [
        'pending'   => 'Pending',
        'partial'   => 'Partial',
        'paid'      => 'Paid',
        'cancelled' => 'Cancelled',
    ];

    public function index(Request $request)
    {
        // This page only tracks Cash on Delivery orders. Online payment-method orders
        // live in the dedicated "Payment with Card" admin section.
        $query = Order::with(['items.product', 'user'])
            ->where('payment_method', 'cod')
            ->whereNull('payment_method_id')
            ->latest();

        if ($request->filled('payment_status') && array_key_exists($request->query('payment_status'), self::PAYMENT_STATUSES)) {
            $query->where('payment_status', $request->query('payment_status'));
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->query('payment_method'));
        }
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->query('date'));
        }
        if ($request->filled('search')) {
            $term = '%'.$request->query('search').'%';
            $query->where(function ($q) use ($term) {
                $q->where('order_number', 'like', $term)
                  ->orWhere('first_name', 'like', $term)
                  ->orWhere('last_name', 'like', $term)
                  ->orWhere('email', 'like', $term)
                  ->orWhere('phone', 'like', $term)
                  ->orWhere('payment_reference', 'like', $term);
            });
        }

        $payments = $query->paginate(15)->withQueryString();

        $summaryBase = Order::query();
        $summary = [
            'total_revenue'  => (clone $summaryBase)->where('payment_status', 'paid')->sum('amount_paid'),
            'total_received' => (clone $summaryBase)->sum('amount_paid'),
            'paid_count'     => (clone $summaryBase)->where('payment_status', 'paid')->count(),
            'partial_count'  => (clone $summaryBase)->where('payment_status', 'partial')->count(),
            'pending_count'  => (clone $summaryBase)->where('payment_status', 'pending')->count(),
            'cancelled_count'=> (clone $summaryBase)->where('payment_status', 'cancelled')->count(),
            'outstanding'    => (clone $summaryBase)
                                    ->whereIn('payment_status', ['pending', 'partial'])
                                    ->whereNotIn('status', ['cancelled'])
                                    ->get()
                                    ->sum(fn ($o) => max(0, (float) $o->total - (float) $o->amount_paid)),
        ];

        $methods = Order::query()
            ->whereNotNull('payment_method')
            ->distinct()
            ->orderBy('payment_method')
            ->pluck('payment_method');

        return view('admin.pages.payments', [
            'payments' => $payments,
            'statuses' => self::PAYMENT_STATUSES,
            'methods'  => $methods,
            'summary'  => $summary,
            'filters'  => [
                'payment_status' => $request->query('payment_status'),
                'payment_method' => $request->query('payment_method'),
                'date'           => $request->query('date'),
                'search'         => $request->query('search'),
            ],
        ]);
    }
}