# Guest order lookup (M-01)

For Mẫn (views) and Thành (backend), written on 13/12/2026.
The backend code is in `CODE/app/Http/Controllers/Shop/OrderLookupController.php` and
`CODE/app/Http/Requests/Shop/OrderLookupRequest.php`. The tests are in `CODE/tests/Feature/Http/OrderLookupTest.php`.
Mẫn writes the two views. The backend only passes variables to them.

## 1. What it does

A guest who ordered without an account types the **order code** and the **email** used at checkout,
and sees the order: status, items, prices, delivery details. Nothing can be changed or cancelled from this page.

- Only **guest orders** can be looked up (R-20). For a member's order the form shows
  "Đơn hàng này thuộc tài khoản thành viên…"; a member who is already logged in and owns the order
  is sent straight to `account.orders.show`.
- A wrong code and a wrong email get **the same message**, so nobody can learn which order codes exist.
- After **5 wrong attempts in a minute** from the same IP address the form is blocked for a minute.
- The result is shown **once**. Reloading the result page, or opening its address, goes back to the form.
  This is on purpose: on a shared computer, the next person must not see the order.

## 2. Routes

| Page | URL | Route name | View |
|---|---|---|---|
| Form | `GET /order-lookup` | `order-lookup.create` | `shop/order-lookup/form.blade.php` (**not written yet**) |
| Send the form | `POST /order-lookup` | `order-lookup.store` | none: redirects |
| Result | `GET /order-lookup/result` | `order-lookup.show` | `shop/order-lookup/result.blade.php` (**not written yet**) |

## 3. The form: `shop/order-lookup/form.blade.php`

No variables. A normal form (no `fetch` needed):

```blade
<form method="POST" action="{{ route('order-lookup.store') }}">
    @csrf
    <input name="order_code" value="{{ old('order_code') }}" placeholder="VC-20261213-0001">
    @error('order_code') <p>{{ $message }}</p> @enderror

    <input type="email" name="email" value="{{ old('email') }}">
    @error('email') <p>{{ $message }}</p> @enderror

    <button type="submit">Tra cứu</button>
</form>
```

All the messages (not found, member order, too many attempts) come back as the error of `order_code`.
Spaces and letter case typed in the code or the email do not matter.

## 4. The result: `shop/order-lookup/result.blade.php`

| Variable | Type | Notes |
|---|---|---|
| `$order` | `App\Models\Order` | `items` and `coupon` already loaded |
| `$statusLabels` | `array<string, string>` | `pending` → "Chờ xác nhận", … (same as the member order history) |

What to show, all already in `$order`:

- `$order->code`, `$order->created_at`, `$statusLabels[$order->status]`
- `customer_name`, `customer_phone`, `shipping_address`, `payment_method` (`cod` or `bank_transfer`)
- each line: `$item->product_name`, `$item->quantity`, `$item->unit_price`, `$item->lineTotal()`
  (the name and price **at the time of ordering**, R-04; do not read them from `$item->product`)
- `$order->subtotal()`, `$order->discount` (with `$order->coupon?->code`), `$order->shipping_fee`, `$order->total()`

The page `account/orders/show.blade.php` (member order detail) shows the same things and can be reused.

## 5. Links to add

- In the footer or the header: "Tra cứu đơn hàng" → `route('order-lookup.create')`, for guests.
- On `shop/order-confirmation.blade.php`, for a guest order (`$order->user_id === null`):
  tell the buyer to keep the order code, and link to `route('order-lookup.create')`.

## 6. After the views are written

Add two tests to `OrderLookupTest.php`: the form page returns 200, and the result page after a lookup
shows the order code and returns 200.
