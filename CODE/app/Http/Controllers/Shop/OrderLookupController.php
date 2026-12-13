<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Account\OrderController as AccountOrderController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\OrderLookupRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Guest order lookup with order code + email (M-01).
 *
 * Only guest orders (user_id is null, R-20) can be looked up. A member's order is
 * seen in the order history after logging in (C-17, R-25).
 * The page only shows the order: nothing can be changed or cancelled from here.
 *
 * Views written by Mẫn (see DOCUMENTATION/guides/ORDER_LOOKUP.md):
 *   shop/order-lookup/form.blade.php    the form; posts order_code + email to route('order-lookup.store')
 *   shop/order-lookup/result.blade.php  receives $order (with items and coupon) and $statusLabels
 */
class OrderLookupController extends Controller
{
    // Session key of the order just found. Flashed, so it lasts for one page view:
    // the result has no address of its own that could be shared or reopened later.
    private const FOUND_ORDER = 'looked_up_order_id';

    // One message for a wrong code and a wrong email, so nobody can learn which order codes exist.
    public const NOT_FOUND = 'Không tìm thấy đơn hàng với mã đơn và email này. Vui lòng kiểm tra lại.';

    public const MEMBER_ORDER = 'Đơn hàng này thuộc tài khoản thành viên. Vui lòng đăng nhập để xem trong Lịch sử đơn hàng.';

    /** GET /order-lookup */
    public function create(): View
    {
        return view('shop.order-lookup.form');
    }

    /** POST /order-lookup */
    public function store(OrderLookupRequest $request): RedirectResponse
    {
        $request->ensureIsNotRateLimited();

        // Checkout stores the email in lower case (CheckoutRequest), so an exact match is enough.
        $order = Order::where('code', $request->validated('order_code'))
            ->where('customer_email', $request->validated('email'))
            ->first();

        if (! $order) {
            $request->hitRateLimiter();

            throw ValidationException::withMessages(['order_code' => self::NOT_FOUND]);
        }

        $request->clearRateLimiter();

        // A member's order: its owner, already logged in, goes to the order history page;
        // anyone else is told to log in. The code and the email were both right,
        // so this message tells nothing that the visitor did not already know.
        if ($order->user_id !== null) {
            if ((int) $request->user()?->id === (int) $order->user_id) {
                return redirect()->route('account.orders.show', $order);
            }

            throw ValidationException::withMessages(['order_code' => self::MEMBER_ORDER]);
        }

        $request->session()->flash(self::FOUND_ORDER, $order->id);

        return redirect()->route('order-lookup.show');
    }

    /** GET /order-lookup/result */
    public function show(Request $request): View|RedirectResponse
    {
        $order = Order::with(['items', 'coupon'])
            ->whereNull('user_id')
            ->find($request->session()->get(self::FOUND_ORDER));

        // Reloading the page, or opening the address directly, starts again from the form.
        if (! $order) {
            return redirect()->route('order-lookup.create');
        }

        return view('shop.order-lookup.result', [
            'order' => $order,
            'statusLabels' => AccountOrderController::statusLabels(),
        ]);
    }
}
