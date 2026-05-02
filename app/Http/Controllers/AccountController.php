<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $user   = $request->user();
        $tab    = $request->query('tab', 'profile');
        $orders = $user->orders()->with(['items', 'paymentMethod'])->get();

        return view('frontend.account.dashboard', compact('user', 'orders', 'tab'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'first_name'       => ['nullable', 'string', 'max:100'],
            'last_name'        => ['nullable', 'string', 'max:100'],
            'email'            => ['required', 'email', 'max:180', Rule::unique('users')->ignore($user->id)],
            'phone'            => ['nullable', 'string', 'max:30'],
            'address'          => ['nullable', 'string', 'max:255'],
            'city'             => ['nullable', 'string', 'max:120'],
            'current_password' => ['nullable', 'string'],
            'new_password'     => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $displayName = trim(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? ''));

        $user->fill([
            'first_name' => $data['first_name'] ?? null,
            'last_name'  => $data['last_name']  ?? null,
            'email'      => $data['email'],
            'phone'      => $data['phone']      ?? null,
            'address'    => $data['address']    ?? null,
            'city'       => $data['city']       ?? null,
            'name'       => $displayName !== '' ? $displayName : $user->name,
        ]);

        if (! empty($data['new_password'])) {
            if (empty($data['current_password']) || ! Hash::check($data['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.'])->withInput();
            }
            $user->password = Hash::make($data['new_password']);
        }

        $user->save();

        return back()->with('success', 'Profile updated.');
    }

    public function cancelOrder(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($order->status !== 'pending' || $order->approval_status !== 'pending') {
            return back()->with('error', 'Only pending orders that are awaiting approval can be cancelled.');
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
            ]);
        });

        return back()->with('success', "Order {$order->order_number} cancelled.");
    }
}