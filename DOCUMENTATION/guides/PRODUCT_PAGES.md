# Trang chủ, danh sách và chi tiết sản phẩm

Tài liệu cho Mẫn (view) và Thành (backend), viết ngày 02/12/2026.
Code backend nằm ở `CODE/app/Http/Controllers/Shop/HomeController.php` và `ProductController.php`.
View do Mẫn viết. Backend chỉ truyền biến vào view.

## 1. Route

| Trang | URL | Tên route | View |
|---|---|---|---|
| Trang chủ (C-01) | `GET /` | `home` | `shop/home.blade.php` |
| Danh sách, tìm, lọc, sắp xếp (C-02 → C-04) | `GET /products` | `products.index` | `shop/products/index.blade.php` |
| Chi tiết (C-05) | `GET /products/{slug}` | `products.show` | `shop/products/show.blade.php` (**chưa có**) |

Link tới trang chi tiết: `route('products.show', $product->slug)`.
Sản phẩm bị ẩn, sản phẩm thuộc danh mục bị tắt, hoặc slug sai đều trả về trang 404.

## 2. Tham số trên URL của `/products`

Tên tham số giữ đúng như form `shop/partials/filters.blade.php` đang dùng.

| Tham số | Ví dụ | Ý nghĩa |
|---|---|---|
| `q` | `?q=iphone` | Tìm theo tên sản phẩm hoặc tên hãng |
| `category` | `?category=laptops` hoặc `?category[]=laptops&category[]=accessories` | Slug danh mục; truyền một giá trị (từ menu) hay mảng (từ form lọc) đều được |
| `brand[]` | `?brand[]=apple&brand[]=samsung` | **Slug của hãng** trong bảng `brands`, không phải `brand-a` |
| `ram[]` | `?ram[]=8&ram[]=16` | Số GB |
| `min_price`, `max_price` | `?min_price=5000000` | Lọc theo **giá mà người xem phải trả**: giá khách hoặc giá thành viên |
| `sort` | `newest` (mặc định), `price-asc`, `price-desc` | Sắp xếp theo giá cũng dùng giá mà người xem phải trả |
| `page` | `?page=2` | Mỗi trang 12 sản phẩm; link sang trang khác vẫn giữ nguyên các bộ lọc |

Khi một tham số sai (chẳng hạn giá thấp lớn hơn giá cao, hay giá không phải số), backend **bỏ qua tham số đó** và các bộ lọc còn lại vẫn áp dụng.
Câu báo lỗi nằm trong `$errors`, ví dụ `@error('min_price') ... @enderror`.

## 3. Biến truyền vào view

### `shop/home.blade.php`

| Biến | Kiểu | Nội dung |
|---|---|---|
| `$featured` | Collection of `Product` | Tối đa 8 sản phẩm có `is_featured`, mới nhất trước |
| `$categories` | Collection of `Category` | Danh mục đang bật, theo `sort_order` (`name`, `slug`) |
| `$priceType` | `"guest"` hoặc `"member"` | Người xem đang được tính giá khách hay giá thành viên |

### `shop/products/index.blade.php`

| Biến | Kiểu | Nội dung |
|---|---|---|
| `$products` | Paginator of `Product` | Kết quả của trang hiện tại. Có `$products->total()` (số kết quả) và `$products->links()` (nút phân trang) |
| `$filters` | array | Các bộ lọc **đang áp dụng** sau khi đã kiểm tra, ví dụ `$filters['brand'] ?? []`; luôn có `sort` |
| `$categories` | Collection of `Category` | Dùng để vẽ ô chọn danh mục (`value="{{ $c->slug }}"`) |
| `$brands` | Collection of `Brand` | Các hãng đang có sản phẩm hiển thị, theo thứ tự chữ cái. Checkbox: `value="{{ $b->slug }}"`, chữ hiện ra là `{{ $b->name }}` |
| `$ramOptions` | Collection of int | Các mức RAM đang có, ví dụ `[6, 8, 16]` |
| `$sorts` | array | `['newest' => 'Newest', 'price-asc' => ..., 'price-desc' => ...]` để vẽ `<select>` |
| `$priceType` | `"guest"` hoặc `"member"` | |

Khi không có kết quả (`$products->isEmpty()`), hiện câu "Không tìm thấy sản phẩm phù hợp" và link xóa bộ lọc.

### `shop/products/show.blade.php`

| Biến | Nội dung |
|---|---|
| `$product` | Sản phẩm, đã nạp sẵn `category`, `brand`, `images` và `specifications` |
| `$priceType` | `"guest"` hoặc `"member"` |

## 4. Mỗi `$product` có sẵn

| Thuộc tính | Ghi chú |
|---|---|
| `name`, `slug`, `ram_gb`, `storage_gb`, `screen_size` | `ram_gb`, `storage_gb` và `screen_size` có thể là `null` (ví dụ phụ kiện) |
| `brand->name`, `brand->slug` | Hãng sản xuất (bảng `brands`) |
| `guest_price`, `member_price` | Số nguyên VND. Trang danh sách và trang chi tiết hiện cả hai giá (C-05) |
| `price` | **Giá người xem phải trả** (R-02). Đây là giá nên làm nổi bật |
| `stock` | `0` nghĩa là hết hàng: hiện "Hết hàng" và khóa nút "Thêm vào giỏ" |
| `description` | Văn bản thường, in ra bằng `{{ }}` (không dùng `{!! !!}`) |
| `specifications` | Chỉ có ở trang chi tiết. Mỗi dòng có `label` và `value`, đã xếp theo thứ tự hiển thị. Vẽ thành bảng: `@foreach ($product->specifications as $spec) <tr><th>{{ $spec->label }}</th><td>{{ $spec->value }}</td></tr> @endforeach` |
| `is_featured` | Hiện nhãn "Nổi bật" |
| `image_url` | Ảnh chính, nếu không có thì ảnh đầu tiên; `null` khi sản phẩm chưa có ảnh, lúc đó dùng ảnh placeholder |
| `images` | Mọi ảnh, theo `sort_order`; mỗi ảnh có `path` và `alt_text`. URL ảnh: `asset('storage/'.$image->path)` |
| `category->name`, `category->slug` | |

Định dạng tiền dùng chung một cách cho mọi trang:

```blade
{{ number_format($product->price, 0, ',', '.') }} ₫
```

## 5. Nút "Thêm vào giỏ"

Nút này gọi API giỏ hàng bằng AJAX, theo `CART_API.md`:
`POST /cart/items` với `{ "product_id": {{ $product->id }}, "quantity": 1 }`.
Sau đó cập nhật số trên icon giỏ (`#cart-count`) bằng `data.cart.count`.

Để AJAX chạy được, layout `layouts/app.blade.php` cần thêm ba chỗ:
- Thêm `<meta name="csrf-token" content="{{ csrf_token() }}">` vào `<head>`.
- Đổi số `0` cứng thành `{{ $cartCount }}`.
- Đổi `url('/login')` và `url('/cart')` thành `route('login')` và `route('cart.index')`, vì hai route này đã có.
