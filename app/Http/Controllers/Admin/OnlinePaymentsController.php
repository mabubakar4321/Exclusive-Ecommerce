<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class OnlinePaymentsController extends Controller
{
    public const PAYMENT_STATUSES = [
        'pending'   => 'Pending',
        'partial'   => 'Partial',
        'paid'      => 'Paid',
        'cancelled' => 'Cancelled',
    ];

    public function index(Request $request)
    {
        // Only orders paid via a configured online payment method
        $query = Order::with(['items.product', 'user', 'paymentMethod'])
            ->whereNotNull('payment_method_id')
            ->latest();

        if ($request->filled('payment_status') && array_key_exists($request->query('payment_status'), self::PAYMENT_STATUSES)) {
            $query->where('payment_status', $request->query('payment_status'));
        }
        if ($request->filled('payment_method_id')) {
            $query->where('payment_method_id', $request->query('payment_method_id'));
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
                  ->orWhere('payment_reference', 'like', $term)
                  ->orWhere('sender_name', 'like', $term)
                  ->orWhere('sender_phone', 'like', $term);
            });
        }

        $payments = $query->paginate(15)->withQueryString();

        $base = Order::query()->whereNotNull('payment_method_id');
        $summary = [
            'total_revenue'   => (clone $base)->where('payment_status', 'paid')->sum('amount_paid'),
            'total_received'  => (clone $base)->sum('amount_paid'),
            'paid_count'      => (clone $base)->where('payment_status', 'paid')->count(),
            'partial_count'   => (clone $base)->where('payment_status', 'partial')->count(),
            'pending_count'   => (clone $base)->where('payment_status', 'pending')->count(),
            'cancelled_count' => (clone $base)->where('payment_status', 'cancelled')->count(),
            'outstanding'     => (clone $base)
                                    ->whereIn('payment_status', ['pending', 'partial'])
                                    ->whereNotIn('status', ['cancelled'])
                                    ->get()
                                    ->sum(fn ($o) => max(0, (float) $o->total - (float) $o->amount_paid)),
        ];

        $methods = PaymentMethod::orderBy('account_type')->get(['id', 'account_type', 'bank_name', 'type']);

        return view('admin.pages.online-payments', [
            'payments' => $payments,
            'statuses' => self::PAYMENT_STATUSES,
            'methods'  => $methods,
            'summary'  => $summary,
            'filters'  => [
                'payment_status'    => $request->query('payment_status'),
                'payment_method_id' => $request->query('payment_method_id'),
                'date'              => $request->query('date'),
                'search'            => $request->query('search'),
            ],
        ]);
    }

    public function verify(Order $order)
    {
        if ($order->payment_method_id === null) {
            return back()->with('error', 'This order is not an online payment.');
        }

        $order->update([
            'payment_status' => 'paid',
            'amount_paid'    => (float) $order->total,
            'paid_at'        => now(),
            'verified_at'    => now(),
            'status'         => $order->status === 'pending' ? 'verified' : $order->status,
        ]);

        return back()->with('success', "Payment for {$order->order_number} verified.");
    }

    public function reject(Request $request, Order $order)
    {
        $data = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $order->update([
            'payment_status'   => 'cancelled',
            'rejection_reason' => $data['rejection_reason'] ?? 'Payment rejected by admin.',
        ]);

        return back()->with('success', "Payment for {$order->order_number} rejected.");
    }
}
