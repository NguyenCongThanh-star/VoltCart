# Home page, product list and product detail

For Mẫn (views) and Thành (backend), written on 02/12/2026.
The backend code is in `CODE/app/Http/Controllers/Shop/HomeController.php` and `ProductController.php`.
Mẫn writes the views. The backend only passes variables to the views.

## 1. Routes

| Page | URL | Route name | View |
|---|---|---|---|
| Home (C-01) | `GET /` | `home` | `shop/home.blade.php` |
| List, search, filter, sort (C-02 → C-04) | `GET /products` | `products.index` | `shop/products/index.blade.php` |
| Detail (C-05) | `GET /products/{slug}` | `products.show` | `shop/products/show.blade.php` (**not written yet**) |

Link to the detail page: `route('products.show', $product->slug)`.
A hidden product, a product in a switched-off category, or a wrong slug all return the 404 page.

## 2. URL parameters of `/products`

The parameter names are the same as in the form `shop/partials/filters.blade.php`.

| Parameter | Example | Meaning |
|---|---|---|
| `q` | `?q=iphone` | Searches the product name or the brand name |
| `category` | `?category=laptops` or `?category[]=laptops&category[]=accessories` | Category slug; one value (from the menu) or an array (from the filter form) both work |
| `brand[]` | `?brand[]=apple&brand[]=samsung` | **Brand slug** from the `brands` table, not `brand-a` |
| `ram[]` | `?ram[]=8&ram[]=16` | Number of GB |
| `min_price`, `max_price` | `?min_price=5000000` | Filter by **the price the visitor pays**: guest price or member price |
| `sort` | `newest` (default), `price-asc`, `price-desc` | Sorting by price also uses the price the visitor pays |
| `page` | `?page=2` | 12 products per page; links to other pages keep the filters |

When a parameter is wrong (for example the lowest price is higher than the highest price, or a price is not a number), the backend **ignores that parameter** and the other filters still apply.
The error message is in `$errors`, for example `@error('min_price') ... @enderror`.

## 3. Variables passed to the views

### `shop/home.blade.php`

| Variable | Type | Content |
|---|---|---|
| `$featured` | Collection of `Product` | Up to 8 products with `is_featured`, newest first |
| `$categories` | Collection of `Category` | Active categories, by `sort_order` (`name`, `slug`) |
| `$priceType` | `"guest"` or `"member"` | Whether the visitor gets guest prices or member prices |

### `shop/products/index.blade.php`

| Variable | Type | Content |
|---|---|---|
| `$products` | Paginator of `Product` | Results of the current page. `$products->total()` gives the number of results, `$products->links()` the paging buttons |
| `$filters` | array | The filters **in use** after validation, for example `$filters['brand'] ?? []`; always contains `sort` |
| `$categories` | Collection of `Category` | For the category checkboxes (`value="{{ $c->slug }}"`) |
| `$brands` | Collection of `Brand` | Brands that have products on show, in alphabetical order. Checkbox: `value="{{ $b->slug }}"`, label `{{ $b->name }}` |
| `$ramOptions` | Collection of int | RAM sizes available, for example `[6, 8, 16]` |
| `$sorts` | array | `['newest' => 'Newest', 'price-asc' => ..., 'price-desc' => ...]` for the `<select>` |
| `$priceType` | `"guest"` or `"member"` | |

When there are no results (`$products->isEmpty()`), show "No matching products found" and a link that clears the filters.

### `shop/products/show.blade.php`

| Variable | Content |
|---|---|
| `$product` | The product, with `category`, `brand`, `images` and `specifications` already loaded |
| `$priceType` | `"guest"` or `"member"` |

## 4. What every `$product` has

| Attribute | Notes |
|---|---|
| `name`, `slug`, `ram_gb`, `storage_gb`, `screen_size` | `ram_gb`, `storage_gb` and `screen_size` may be `null` (for example accessories) |
| `brand->name`, `brand->slug` | Manufacturer (`brands` table) |
| `guest_price`, `member_price` | Whole numbers in VND. The list and the detail page show both prices (C-05) |
| `price` | **The price the visitor pays** (R-02). This is the price to highlight |
| `stock` | `0` means out of stock: show "Out of stock" and disable "Add to cart" |
| `description` | Plain text, print it with `{{ }}` (not `{!! !!}`) |
| `specifications` | Detail page only. Each line has `label` and `value`, already in display order. Draw a table: `@foreach ($product->specifications as $spec) <tr><th>{{ $spec->label }}</th><td>{{ $spec->value }}</td></tr> @endforeach` |
| `is_featured` | Show a "Featured" label |
| `image_url` | The primary image, otherwise the first image; `null` when the product has no image, then use a placeholder |
| `images` | All images, by `sort_order`; each has `path` and `alt_text`. Image URL: `asset('storage/'.$image->path)` |
| `category->name`, `category->slug` | |

Format money the same way on every page:

```blade
{{ number_format($product->price, 0, ',', '.') }} ₫
```

## 5. "Add to cart" button

The button calls the cart API with AJAX, as described in `CART_API.md`:
`POST /cart/items` with `{ "product_id": {{ $product->id }}, "quantity": 1 }`.
Then update the number on the cart icon (`#cart-count`) with `data.cart.count`.

For AJAX to work, the layout `layouts/app.blade.php` needs three changes:
- Add `<meta name="csrf-token" content="{{ csrf_token() }}">` to `<head>`.
- Replace the fixed `0` with `{{ $cartCount }}`.
- Replace `url('/login')` and `url('/cart')` with `route('login')` and `route('cart.index')`, since both routes now exist.
