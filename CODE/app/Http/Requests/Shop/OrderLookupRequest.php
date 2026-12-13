<?php

namespace App\Http\Requests\Shop;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/**
 * Checks the guest order lookup form (M-01) and limits wrong attempts,
 * so nobody can try many order codes to find other people's orders.
 *
 * Form fields: order_code, email.
 */
class OrderLookupRequest extends FormRequest
{
    // After this many wrong attempts the visitor must wait (counted per IP address).
    public const MAX_ATTEMPTS = 5;
    public const DECAY_SECONDS = 60;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            // VC-YYYYMMDD-XXXX; a looser pattern so a typo gets "not found", not a format lecture.
            'order_code' => ['required', 'string', 'max:30'],
            'email' => ['required', 'string', 'email', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'order_code.required' => 'Vui lòng nhập mã đơn hàng.',
            'order_code.max' => 'Mã đơn hàng không đúng.',
            'email.required' => 'Vui lòng nhập email đã dùng khi đặt hàng.',
            'email.email' => 'Địa chỉ email chưa đúng định dạng.',
            'email.max' => 'Địa chỉ email quá dài.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $code = $this->input('order_code');
        $email = $this->input('email');

        // Only strings are tidied; anything else (e.g. an array) is left for the rules to refuse.
        // Checkout stores the email in lower case, and order codes are upper case.
        $this->merge([
            'order_code' => is_string($code) ? strtoupper(preg_replace('/\s+/', '', $code)) : $code,
            'email' => is_string($email) ? strtolower(trim($email)) : $email,
        ]);
    }

    /**
     * Stops with an error if there were too many wrong attempts.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), self::MAX_ATTEMPTS)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'order_code' => "Bạn đã thử quá nhiều lần. Vui lòng thử lại sau {$seconds} giây.",
        ]);
    }

    /** Counts one wrong attempt. */
    public function hitRateLimiter(): void
    {
        RateLimiter::hit($this->throttleKey(), self::DECAY_SECONDS);
    }

    /** Forgets the wrong attempts after a successful lookup. */
    public function clearRateLimiter(): void
    {
        RateLimiter::clear($this->throttleKey());
    }

    // Per IP only (not per order code), so trying many codes from one computer is what gets slowed down.
    private function throttleKey(): string
    {
        return 'order-lookup|'.$this->ip();
    }
}
