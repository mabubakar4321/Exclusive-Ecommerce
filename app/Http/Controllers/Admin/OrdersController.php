<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrdersController extends Controller
{
    public const STATUSES = [
        'pending'   => 'Pending',
        'verified'  => 'Processing',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
    ];

    public function index(Request $request)
    {
        $query = Order::with(['items.product', 'user'])->latest();

        if ($request->filled('status') && array_key_exists($request->query('status'), self::STATUSES)) {
            $query->where('status', $request->query('status'));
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
                  ->orWhere('phone', 'like', $term);
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.pages.orders', [
            'orders'   => $orders,
            'statuses' => self::STATUSES,
            'filters'  => [
                'status' => $request->query('status'),
                'date'   => $request->query('date'),
                'search' => $request->query('search'),
            ],
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,verified,delivered,cancelled'],
        ]);

        if ($data['status'] === 'cancelled') {
            return $this->cancel($order);
        }

        $update = ['status' => $data['status']];
        if ($data['status'] === 'verified') {
            $update['verified_at'] = now();
        }
        if ($data['status'] === 'delivered') {
            $update['delivered_at'] = now();
            // For COD, mark the cash as collected on delivery
            if ($order->payment_method === 'cod') {
                $update['payment_status'] = 'paid';
                $update['amount_paid']    = (float) $order->total;
                $update['paid_at']        = now();
            }
        }

        $order->update($update);

        return back()->with('success', "Order {$order->order_number} marked as ".self::STATUSES[$data['status']].'.');
    }

    public function cancel(Order $order)
    {
        if (in_array($order->status, ['delivered', 'cancelled'], true)) {
            return back()->with('error', "Order {$order->order_number} cannot be cancelled.");
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                if ($item->product_id) {
                    Product::where('id', $item->product_id)
                        ->increment('available_quantity', (int) $item->quantity);
                }
            }
            $order->update([
                'status'         => 'cancelled',
                'payment_status' => 'cancelled',
                'cancelled_at'   => now(),
            ]);
        });

        return back()->with('success', "Order {$order->order_number} cancelled and stock restored.");
    }

    public function recordPayment(Request $request, Order $order)
    {
        if ($order->status === 'cancelled') {
            return back()->with('error', 'Cannot record payment on a cancelled order.');
        }

        $data = $request->validate([
            'amount_paid'       => ['required', 'numeric', 'min:0'],
            'payment_method'    => ['required', 'string', 'max:40'],
            'payment_reference' => ['nullable', 'string', 'max:120'],
            'payment_note'      => ['nullable', 'string', 'max:500'],
        ]);

        $paid = (float) $data['amount_paid'];
        $total = (float) $order->total;
        $paymentStatus = $paid <= 0 ? 'pending' : ($paid + 0.0001 >= $total ? 'paid' : 'partial');

        $order->update([
            'amount_paid'       => $paid,
            'payment_method'    => $data['payment_method'],
            'payment_reference' => $data['payment_reference'] ?? null,
            'payment_note'      => $data['payment_note'] ?? null,
            'payment_status'    => $paymentStatus,
            'paid_at'           => $paid > 0 ? now() : null,
            'status'            => 'delivered',
            'delivered_at'      => now(),
        ]);

        return back()->with('success', "Order {$order->order_number} marked delivered and payment recorded.");
    }

    public function approve(Request $request, Order $order)
    {
        if ($order->approval_status !== 'pending') {
            return back()->with('error', 'This order has already been ' . $order->approval_status . '.');
        }

        $order->update([
            'approval_status' => 'approved',
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Order approved successfully.');
    }

    public function reject(Request $request, Order $order)
    {
        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        if ($order->approval_status !== 'pending') {
            return back()->with('error', 'This order has already been ' . $order->approval_status . '.');
        }

        $order->update([
            'approval_status' => 'rejected',
            'rejection_reason' => $data['rejection_reason'],
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Order rejected successfully.');
    }

}