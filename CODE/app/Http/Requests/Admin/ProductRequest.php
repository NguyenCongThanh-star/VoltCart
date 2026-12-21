<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Checks the product form (Q-04, activity diagram AD-06).
 *
 * Form fields: category_id, brand_id, name, ram_gb, storage_gb ("512GB" or "1TB"), screen_size, guest_price, member_price,
 * stock, stock_before (edit form only: the stock when it was opened), description, is_featured (checkbox),
 * status, specifications ("Label: value" per line),
 * images[] (new files), delete_images[] (ids to remove), primary_image (id of the main image).
 */
class ProductRequest extends FormRequest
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
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'brand_id' => ['required', 'integer', 'exists:brands,id'],
            'name' => ['required', 'string', 'max:200'],
            'ram_gb' => ['nullable', 'integer', 'min:1', 'max:1024'],
            'storage_gb' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'screen_size' => ['nullable', 'numeric', 'min:1', 'max:99.9'],
            'guest_price' => ['required', 'integer', 'min:1000'],
            'member_price' => ['required', 'integer', 'min:1000', 'lte:guest_price'], // R-01
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'stock_before' => ['sometimes', 'integer'],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_featured' => ['boolean'],
            'status' => ['required', Rule::in([Product::STATUS_ACTIVE, Product::STATUS_HIDDEN])],
            'specifications' => ['nullable', 'string', 'max:5000'],
            'images' => ['array', 'max:8'],
            'images.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // KB
            'delete_images' => ['array'],
            'delete_images.*' => ['integer'],
            'primary_image' => ['nullable', 'integer'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên sản phẩm.',
            'guest_price.required' => 'Vui lòng nhập giá khách.',
            'member_price.required' => 'Vui lòng nhập giá thành viên.',
            'member_price.lte' => 'Giá thành viên không được cao hơn giá khách.',
            'storage_gb.integer' => 'Vui lòng nhập bộ nhớ dạng 512GB hoặc 1TB.',
            'stock.required' => 'Vui lòng nhập số lượng tồn kho.',
            'images.max' => 'Mỗi lần chỉ tải lên tối đa 8 ảnh.',
            'images.*.mimes' => 'Ảnh phải là tệp jpg, png hoặc webp.',
            'images.*.max' => 'Mỗi ảnh tối đa 2 MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // An unticked checkbox is not sent at all: it means "no".
        $this->merge(['is_featured' => $this->boolean('is_featured')]);

        // "512GB", "1 TB" or a plain number of GB; anything else is left for the integer rule to refuse.
        if (is_string($storage = $this->input('storage_gb')) && preg_match('/^\s*(\d+)\s*(GB|TB)?\s*$/i', $storage, $m)) {
            $this->merge(['storage_gb' => (int) $m[1] * (strtoupper($m[2] ?? '') === 'TB' ? 1024 : 1)]);
        }
    }

    /**
     * The columns of the products table.
     *
     * @return array<string, mixed>
     */
    public function productData(): array
    {
        return $this->safe()->except(['stock_before', 'specifications', 'images', 'delete_images', 'primary_image']);
    }

    /**
     * The "Label: value" lines of the specifications box. A label appears once per product
     * (unique key in product_specifications), so a repeated label keeps its last value.
     *
     * @return array<string, string> label => value
     */
    public function specifications(): array
    {
        $specifications = [];

        foreach (preg_split('/\R/', (string) $this->validated('specifications')) as $line) {
            [$label, $value] = array_map('trim', explode(':', $line, 2)) + [1 => ''];

            if ($label !== '' && $value !== '') {
                // Keyed case-insensitively: the unique (product_id, label) index treats "RAM" and "ram" as the same label.
                $specifications[mb_strtolower($label = mb_substr($label, 0, 60))] = [$label, mb_substr($value, 0, 255)];
            }
        }

        return array_column($specifications, 1, 0);
    }
}
