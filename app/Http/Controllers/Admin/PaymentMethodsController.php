<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use App\Models\PaymentMethodType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PaymentMethodsController extends Controller
{
    public function index()
    {
        $methods = PaymentMethod::orderByDesc('id')->get();
        $types = PaymentMethodType::where('is_active', true)->pluck('name', 'code')->toArray();
        
        return view('admin.pages.payment-methods', [
            'methods' => $methods,
            'types'   => $types,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        // image is required on create
        $request->validate(['image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048']]);

        $data = $this->normalize($request, $data);
        $data['image'] = $request->file('image')->store('payment-methods', 'public');
        if ($request->hasFile('qr_scanner')) {
            $data['qr_scanner'] = $request->file('qr_scanner')->store('payment-methods/qr', 'public');
        }
        $data['code'] = $this->uniqueCode($this->deriveCode($data));

        PaymentMethod::create($data);

        return redirect()->route('admin.payment-methods')
            ->with('success', 'Payment method added successfully.');
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $data = $this->validated($request);
        $data = $this->normalize($request, $data);

        if ($request->hasFile('image')) {
            if ($paymentMethod->image) Storage::disk('public')->delete($paymentMethod->image);
            $data['image'] = $request->file('image')->store('payment-methods', 'public');
        }
        if ($request->hasFile('qr_scanner')) {
            if ($paymentMethod->qr_scanner) Storage::disk('public')->delete($paymentMethod->qr_scanner);
            $data['qr_scanner'] = $request->file('qr_scanner')->store('payment-methods/qr', 'public');
        }

        // refresh code if the derived label changed
        $derived = $this->deriveCode($data);
        if ($derived !== '' && $derived !== $paymentMethod->code) {
            $data['code'] = $this->uniqueCode($derived, $paymentMethod->id);
        }

        $paymentMethod->update($data);

        return redirect()->route('admin.payment-methods')
            ->with('success', 'Payment method updated successfully.');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        if ($paymentMethod->image)      Storage::disk('public')->delete($paymentMethod->image);
        if ($paymentMethod->qr_scanner) Storage::disk('public')->delete($paymentMethod->qr_scanner);
        $paymentMethod->delete();

        return redirect()->route('admin.payment-methods')
            ->with('success', 'Payment method deleted successfully.');
    }

    /* -------------------- helpers -------------------- */

    private function validated(Request $request): array
    {
        $typeCodes = PaymentMethodType::where('is_active', true)->pluck('code')->toArray();
        
        return $request->validate([
            'image'                     => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'type'                      => ['required', Rule::in($typeCodes)],
            'account_type'              => ['required', 'string', 'max:120'],
            'bank_name'                 => ['nullable', 'string', 'max:120', 'required_if:type,bank'],
            'account_name'              => ['nullable', 'string', 'max:120'],
            'account_number'            => ['nullable', 'string', 'max:120', 'required_unless:type,rast'],
            'till_id'                   => ['nullable', 'string', 'max:120', 'required_if:type,rast'],
            'qr_scanner'                => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'is_active'                 => ['nullable'],
            'allowed_for_deposit'       => ['nullable'],
            'allowed_for_withdrawal'    => ['nullable'],
        ]);
    }

    private function normalize(Request $request, array $data): array
    {
        $data['is_active']              = $request->boolean('is_active');
        $data['allowed_for_deposit']    = $request->boolean('allowed_for_deposit');
        $data['allowed_for_withdrawal'] = $request->boolean('allowed_for_withdrawal');

        // Friendly display name = "{Service} – {Bank}" when bank is present, else just the service.
        $name = $data['account_type'] ?? '';
        if (!empty($data['bank_name']) && $data['type'] === 'bank') {
            $name .= ' – '.$data['bank_name'];
        }
        $data['name'] = $name;

        return $data;
    }

    private function deriveCode(array $data): string
    {
        $parts = array_filter([$data['type'] ?? '', $data['account_type'] ?? '', $data['bank_name'] ?? '']);
        return Str::slug(implode(' ', $parts));
    }

    private function uniqueCode(string $value, ?int $ignoreId = null): string
    {
        $base = $value !== '' ? $value : 'method';
        $code = $base;
        $i = 1;
        while (PaymentMethod::where('code', $code)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $code = $base.'-'.$i++;
        }
        return $code;
    }
}
