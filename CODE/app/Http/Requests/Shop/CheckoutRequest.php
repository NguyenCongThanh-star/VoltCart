<?php

namespace App\Http\Requests\Shop;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Checks the checkout form (C-12, C-15).
 *
 * Form fields: customer_name, customer_email, customer_phone, shipping_address,
 * payment_method (cod | bank_transfer).
 */
class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // guests may check out too (R-20)
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'string', 'email', 'max:255'],
            'customer_phone' => ['required', 'regex:/^0[0-9]{9}$/'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', Rule::in([Order::PAYMENT_COD, Order::PAYMENT_BANK_TRANSFER])],
            // Hidden field: the cart.total shown on the page, so a price change is never charged unseen.
            'expected_total' => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_phone.regex' => 'The phone number must have 10 digits and start with 0.',
            'payment_method.in' => 'Please choose cash on delivery or bank transfer.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Only strings are tidied; anything else (e.g. an array) is left for the rules to refuse.
        $name = $this->input('customer_name');
        $email = $this->input('customer_email');
        $phone = $this->input('customer_phone');
        $address = $this->input('shipping_address');

        $this->merge([
            'customer_name' => is_string($name) ? trim($name) : $name,
            'customer_email' => is_string($email) ? strtolower(trim($email)) : $email,
            'customer_phone' => is_string($phone) ? preg_replace('/\s+/', '', $phone) : $phone,
            'shipping_address' => is_string($address) ? trim($address) : $address,
        ]);
    }

    /**
     * The delivery details, ready for OrderService::place().
     *
     * @return array{customer_name: string, customer_email: string, customer_phone: string, shipping_address: string}
     */
    public function customer(): array
    {
        return $this->safe()->only(['customer_name', 'customer_email', 'customer_phone', 'shipping_address']);
    }
}
