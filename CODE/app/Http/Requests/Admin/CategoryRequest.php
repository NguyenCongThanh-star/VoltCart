<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Checks the category form (Q-03). Fields: name, description, sort_order, is_active (checkbox).
 * The slug is made from the name when the category is created and never changes afterwards,
 * so links such as /products?category=laptops keep working.
 */
class CategoryRequest extends FormRequest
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
        return [
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên danh mục.',
            'sort_order.integer' => 'Thứ tự phải là số nguyên.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // An unticked checkbox is not sent at all: it means "off".
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }
}
