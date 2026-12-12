<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Checks the coupon form (Q-10). Fields: code (only when creating), discount_amount, min_order_amount, is_active.
 * The code is fixed once created: past orders and printed promotions refer to it.
 */
class CouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // the "admin" middleware of routes/admin.php already checked the user
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $creating = $this->route('coupon') === null;

        return [
            'code' => $creating
                ? ['required', 'string', 'max:30', 'regex:/^[A-Z0-9_-]+$/', 'unique:coupons,code']
                : ['prohibited'],
            'discount_amount' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'min_order_amount' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Vui lòng nhập mã giảm giá.',
            'code.regex' => 'Mã chỉ gồm chữ không dấu, số, "-" và "_".',
            'code.unique' => 'Mã này đã tồn tại.',
            'discount_amount.required' => 'Vui lòng nhập số tiền giảm.',
            'discount_amount.min' => 'Số tiền giảm tối thiểu là 1.000 ₫.',
            'min_order_amount.required' => 'Vui lòng nhập giá trị đơn tối thiểu (0 nếu không yêu cầu).',
        ];
    }

    protected function prepareForValidation(): void
    {
        // CouponService looks codes up in upper case, so "volt100k" and "VOLT100K" must be the same code.
        if (is_string($code = $this->input('code'))) {
            $this->merge(['code' => strtoupper(trim($code))]);
        }

        // An unticked checkbox is not sent at all: it means "off".
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }
}
