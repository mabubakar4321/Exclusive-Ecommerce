<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use App\Models\PaymentMethodType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentMethodTypesController extends Controller
{
    public function index()
    {
        $types = PaymentMethodType::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.pages.payment-method-types', compact('types'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['code']      = $this->uniqueCode($data['code'] ?? $data['name']);
        $data = $this->normalize($request, $data);

        PaymentMethodType::create($data);

        return redirect()->route('admin.payment-method-types')
            ->with('success', 'Payment method type added successfully.');
    }

    public function update(Request $request, PaymentMethodType $paymentMethodType)
    {
        $data = $this->validated($request);
        $data = $this->normalize($request, $data);

        // Auto-cascade code rename to existing payment_methods rows
        $newCode = !empty($data['code']) ? Str::slug($data['code']) : $paymentMethodType->code;
        if ($newCode !== $paymentMethodType->code) {
            $newCode = $this->uniqueCode($newCode, $paymentMethodType->id);
            PaymentMethod::where('type', $paymentMethodType->code)->update(['type' => $newCode]);
            $data['code'] = $newCode;
        } else {
            unset($data['code']);
        }

        $paymentMethodType->update($data);

        return redirect()->route('admin.payment-method-types')
            ->with('success', 'Payment method type updated successfully.');
    }

    public function destroy(PaymentMethodType $paymentMethodType)
    {
        $inUse = PaymentMethod::where('type', $paymentMethodType->code)->count();
        if ($inUse > 0) {
            return redirect()->route('admin.payment-method-types')
                ->with('error', "Cannot delete \"{$paymentMethodType->name}\" — it is being used by {$inUse} payment method(s).");
        }

        $paymentMethodType->delete();

        return redirect()->route('admin.payment-method-types')
            ->with('success', 'Payment method type deleted successfully.');
    }

    /* -------------------- helpers -------------------- */

    private function validated(Request $request): array
    {
        return $request->validate([
            'name'                    => ['required', 'string', 'max:120'],
            'code'                    => ['nullable', 'string', 'max:50', 'alpha_dash'],
            'sort_order'              => ['nullable', 'integer', 'min:0'],
            'is_active'               => ['nullable'],
            'requires_bank_name'      => ['nullable'],
            'requires_account_number' => ['nullable'],
            'requires_till_id'        => ['nullable'],
            'show_account_name'       => ['nullable'],
            'show_qr_scanner'         => ['nullable'],
        ]);
    }

    private function normalize(Request $request, array $data): array
    {
        $data['is_active']               = $request->boolean('is_active');
        $data['requires_bank_name']      = $request->boolean('requires_bank_name');
        $data['requires_account_number'] = $request->boolean('requires_account_number');
        $data['requires_till_id']        = $request->boolean('requires_till_id');
        $data['show_account_name']       = $request->boolean('show_account_name');
        $data['show_qr_scanner']         = $request->boolean('show_qr_scanner');
        $data['sort_order']              = (int) ($data['sort_order'] ?? 0);
        return $data;
    }

    private function uniqueCode(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'type';
        $code = $base;
        $i = 1;
        while (PaymentMethodType::where('code', $code)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $code = $base.'-'.$i++;
        }
        return $code;
    }
}
