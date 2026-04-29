<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CouponsController extends Controller
{
    public function index(Request $request)
    {
        $coupons = Coupon::with('users')->latest()->paginate(15)->withQueryString();

        $users = User::query()
            ->where(function ($q) {
                $q->where('role', 'user')->orWhereNull('role');
            })
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.pages.coupons', [
            'coupons' => $coupons,
            'users'   => $users,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateCoupon($request);
        $coupon = Coupon::create($data);

        $this->assignCouponToAllUsers($coupon);

        return back()->with('success', "Coupon {$data['code']} created and assigned to all users.");
    }

    public function update(Request $request, Coupon $coupon)
    {
        $data = $this->validateCoupon($request, $coupon->id);
        $coupon->update($data);

        $this->assignCouponToAllUsers($coupon);

        return back()->with('success', "Coupon {$coupon->code} updated.");
    }

    protected function assignCouponToAllUsers(Coupon $coupon): void
    {
        $userIds = User::query()
            ->where(function ($q) {
                $q->where('role', 'user')->orWhereNull('role');
            })
            ->pluck('id');

        if ($userIds->isEmpty()) return;

        $coupon->users()->syncWithoutDetaching(
            $userIds->mapWithKeys(fn ($id) => [$id => ['price_limit' => null]])->all()
        );
    }

    public function destroy(Coupon $coupon)
    {
        $code = $coupon->code;
        $coupon->delete();

        return back()->with('success', "Coupon {$code} deleted.");
    }

    public function updateUserLimits(Request $request, Coupon $coupon)
    {
        $data = $request->validate([
            'users'                  => ['nullable', 'array'],
            'users.*.user_id'        => ['required', 'integer', 'exists:users,id'],
            'users.*.price_limit'    => ['nullable', 'numeric', 'min:0'],
            'users.*.enabled'        => ['nullable'],
        ]);

        $sync = [];
        foreach ($data['users'] ?? [] as $row) {
            if (empty($row['enabled'])) continue;
            $sync[(int) $row['user_id']] = [
                'price_limit' => $row['price_limit'] !== null && $row['price_limit'] !== ''
                    ? (float) $row['price_limit']
                    : null,
            ];
        }

        $coupon->users()->sync($sync);

        return back()->with('success', "User price limits for {$coupon->code} saved.");
    }

    protected function validateCoupon(Request $request, ?int $ignoreId = null): array
    {
        $codeRule = ['required', 'string', 'max:40', Rule::unique('coupons', 'code')];
        if ($ignoreId) {
            $codeRule[3] = $codeRule[3]->ignore($ignoreId);
        }

        $rules = [
            'code'            => $codeRule,
            'fixed_price'     => ['required', 'numeric', 'min:0'],
            'valid_from_date' => ['nullable', 'date'],
            'valid_from_time' => ['nullable', 'date_format:H:i'],
            'valid_to_date'   => ['nullable', 'date'],
            'valid_to_time'   => ['nullable', 'date_format:H:i'],
            'status'          => ['required', 'in:active,inactive'],
        ];

        $validated = $request->validate($rules);

        // Build datetime objects from date and time fields
        $validFromDate = !empty($validated['valid_from_date']) ? $validated['valid_from_date'] : null;
        $validFromTime = !empty($validated['valid_from_time']) ? $validated['valid_from_time'] : null;
        $validToDate   = !empty($validated['valid_to_date']) ? $validated['valid_to_date'] : null;
        $validToTime   = !empty($validated['valid_to_time']) ? $validated['valid_to_time'] : null;

        $validFrom = $this->combineDateTime($validFromDate, $validFromTime);
        $validTo   = $this->combineDateTime($validToDate, $validToTime);

        // Only validate the order if BOTH dates are provided
        if ($validFrom && $validTo && $validTo->lte($validFrom)) {
            $validator = \Illuminate\Support\Facades\Validator::make(
                ['valid_to_date' => $validToDate, 'valid_to_time' => $validToTime],
                ['valid_to_date' => 'required']
            );
            $validator->errors()->add('valid_to_date', 'Valid-to date and time must be after valid-from date and time.');
            throw new ValidationException($validator);
        }

        return [
            'code'       => strtoupper($validated['code']),
            'fixed_price' => $validated['fixed_price'],
            'valid_from' => $validFrom,
            'valid_to'   => $validTo,
            'status'     => $validated['status'],
        ];
    }

    protected function combineDateTime(?string $date, ?string $time): ?\Carbon\Carbon
    {
        if (!$date) return null;
        $time = $time ?: '00:00';
        return \Carbon\Carbon::parse("{$date} {$time}");
    }
}