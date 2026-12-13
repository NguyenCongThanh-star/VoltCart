# Cart, coupon and checkout API

For Mẫn (JavaScript, interface) and Thành (backend). Format agreed on 22/11/2026.
Code: `CODE/app/Http/Controllers/Shop/CartController.php`, `CODE/app/Services/CartService.php`.

## 1. Endpoints

| Action | Method + URL | Request body | Route name |
|---|---|---|---|
| Get the current cart | `GET /cart` (with `Accept: application/json`) | — | `cart.index` |
| Add to cart (quantities add up) | `POST /cart/items` | `{ "product_id": 12, "quantity": 1 }` | `cart.items.store` |
| Change the quantity | `PATCH /cart/items/{product_id}` | `{ "quantity": 3 }` | `cart.items.update` |
| Remove one product | `DELETE /cart/items/{product_id}` | — | `cart.items.destroy` |
| Apply a coupon | `POST /cart/coupon` | `{ "code": "VOLT200K" }` | `cart.coupon.store` |
| Remove the coupon | `DELETE /cart/coupon` | — | `cart.coupon.destroy` |

`GET /cart` opened in the browser returns the page `shop/cart.blade.php`; called with `fetch` and `Accept: application/json` it returns JSON.

**Required headers** for every `fetch`:

```js
const res = await fetch('/cart/items', {
  method: 'POST',
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
  },
  body: JSON.stringify({ product_id: 12, quantity: 1 }),
});
const data = await res.json();
```

The layout must have `<meta name="csrf-token" content="{{ csrf_token() }}">` in `<head>`.

## 2. Success response (HTTP 200)

```json
{
  "ok": true,
  "message": "Đã thêm sản phẩm vào giỏ hàng.",
  "cart": {
    "items": [
      {
        "product_id": 12,
        "name": "iPhone 15 128GB",
        "url": "http://127.0.0.1:8000/products/iphone-15-128gb",
        "image": "http://127.0.0.1:8000/storage/products/iphone-15.jpg",
        "unit_price": 19990000,
        "quantity": 1,
        "line_total": 19990000,
        "stock": 8,
        "problem": null
      }
    ],
    "count": 3,
    "subtotal": 21180000,
    "discount": 200000,
    "shipping_fee": 30000,
    "total": 21010000,
    "coupon": { "code": "VOLT200K", "discount_amount": 200000, "min_order_amount": 3000000 },
    "price_type": "member",
    "can_checkout": true
  },
  "notices": []
}
```

| Field | Meaning |
|---|---|
| `count` | Total quantity of all lines, shown on the cart icon |
| `subtotal` | Sum of the line totals of the lines **without** a `problem` |
| `discount` | Amount taken off by the coupon, 0 without a coupon |
| `shipping_fee` | 30,000 when there is something to pay for, 0 when the cart is empty (R-14) |
| `total` | `subtotal − discount + shipping_fee` (R-15) |
| `price_type` | `"member"` or `"guest"`: whether member prices or guest prices are used |
| `can_checkout` | `true` when there are items and no line has a `problem`; use it to enable / disable the "Checkout" button |
| `image` | `null` if the product has no image |

**Empty cart:** `items` is `[]`, every number is 0, `coupon` is `null`, `can_checkout` is `false`.

## 3. Error response (HTTP 422 or 404)

```json
{
  "ok": false,
  "code": "NOT_ENOUGH_STOCK",
  "message": "Kho còn 8 sản phẩm iPhone 15 128GB. Tối đa 8 sản phẩm trong giỏ.",
  "errors": { "quantity": ["Only 8 of iPhone 15 128GB left in stock. The maximum quantity is 8."] },
  "cart": { "...": "the current cart, unchanged" },
  "notices": []
}
```

JavaScript should decide what to do from `code`; the wording of `message` may change.

| HTTP | `code` | When | What JavaScript should do |
|---|---|---|---|
| 422 | `VALIDATION` | A field is missing, or the quantity is not a whole number from 1 to 999 | Show the errors from `errors` |
| 422 | `NOT_ENOUGH_STOCK` | The quantity is above the stock (R-06) | Reset the quantity box to the value in `cart`, show `message` |
| 422 | `PRODUCT_UNAVAILABLE` | The product does not exist, is hidden or is out of stock (R-05) | Show `message`, disable the add button |
| 422 | `COUPON_INVALID` | The code does not exist or is switched off (R-12) | Show the error under the code box |
| 422 | `COUPON_MIN_NOT_MET` | The subtotal is below the minimum; `message` says how much is missing | Show the error under the code box |
| 404 | `NOT_IN_CART` | Changing or removing a product that is not in the cart | Redraw the cart from `cart` |
| 403 | `ACCOUNT_LOCKED` | The account was locked while logged in (R-23); no `cart` | Go to `/login` |
| 429 | `TOO_MANY_REQUESTS` | More than 10 coupon tries or 20 chat messages a minute; header `Retry-After` | Show `message`, try again later |
| 419 | (Laravel) | Session expired, old CSRF token | Say "Your session has expired" and reload the page |
| 500 | (Laravel) | Server error | Show a general error, keep the cart as it is |

Errors 419 and 500 come from Laravel and have **no** `ok`, `code` or `cart`.

## 4. Extra messages: `notices`

Always present, usually `[]`. Each item is `{ "code", "message" }`. Show each notice as its own message line (for example in yellow).

| `code` | When |
|---|---|
| `COUPON_REMOVED` | The coupon was removed automatically because the subtotal fell below the minimum or the coupon was switched off (R-13) |

## 5. Lines with a problem: `problem`

| `problem` | Meaning | Interface suggestion |
|---|---|---|
| `null` | Normal | — |
| `"not_enough_stock"` | `quantity` is greater than `stock` | Yellow border, "Only N left" |
| `"out_of_stock"` | `stock` = 0 | Dim the line, "Out of stock", remove button |
| `"unavailable"` | The admin has hidden the product | Dim the line, "No longer sold", remove button |

Lines with a `problem` are not added to `subtotal`, and checkout is not possible until the customer fixes or removes the line (R-07).

## 6. Conventions

- Field names in `snake_case`.
- Money is a whole number of VND. JavaScript formats it with one shared function in `public/js/app.js`:
  ```js
  function formatVnd(n) { return new Intl.NumberFormat('vi-VN').format(n) + ' ₫'; }
  ```
- A missing value is `null`; fields are never left out.
- Messages are in **Vietnamese** for the whole site (decided in week 7; default validation messages are in `CODE/lang/vi/validation.php`).

## 7. Pages (not JSON)

| Page | View (written by Mẫn) | Variables received |
|---|---|---|
| `GET /cart` | `shop/cart.blade.php` | `$cart`, `$notices` (same as the JSON); `session('error')` when checkout sends the customer back |
| `GET /checkout` | `shop/checkout.blade.php` | `$cart`, `$notices`, `$prefill` (the member's profile details) |
| `GET /checkout/confirmation` | `shop/order-confirmation.blade.php` | `$order` (with `items`), `$bankTransfer` |
| Every layout | `layouts/*.blade.php` | `$cartCount`: the number on the cart icon when the page loads |

**Checkout form** posts to `POST /checkout` (route `checkout.store`) with: `customer_name`, `customer_email`, `customer_phone`, `shipping_address`, `payment_method` (`cod` or `bank_transfer`), `expected_total` (hidden: `<input type="hidden" name="expected_total" value="{{ $cart['total'] }}">`), plus `@csrf`.
If a price changed after the page was opened, the order is refused and the customer goes back to the cart with the message in `session('error')`.
Inputs use `old('customer_name', $prefill['customer_name'])` to keep the data after a validation error.
Disable the submit button after the first click (`form.addEventListener('submit', () => button.disabled = true)`), so a double click sends one order.

**Confirmation page:**
- Shown once, right after the order: reloading it goes to the home page, so the next person on a shared computer cannot see the buyer's details.
- Subtotal and total: `$order->subtotal()`, `$order->total()`.
- Each line: `$item->product_name`, `$item->unit_price`, `$item->quantity`, `$item->lineTotal()`.
- When `$order->payment_method === 'bank_transfer'`: show `$bankTransfer['bank_name']`, `account_number`, `account_name`, with the transfer note `$order->code`. Payment is simulated; no real money is involved.
