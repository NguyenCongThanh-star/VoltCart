<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    private const ALLOWED_STATUSES = [
        Order::STATUS_PENDING,
        Order::STATUS_CONFIRMED,
        Order::STATUS_SHIPPING,
        Order::STATUS_COMPLETED,
        Order::STATUS_CANCELLED,
    ];

    /** GET /account/orders (C-17) */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $selectedStatus = in_array($status, self::ALLOWED_STATUSES, true) ? $status : null;

        // R-25: members can only see their own orders.
        $orders = $request->user()
            ->orders()
            ->with(['items', 'coupon'])
            ->when($selectedStatus, fn ($query) => $query->where('status', $selectedStatus))
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('account.orders.index', [
            'orders' => $orders,
            'selectedStatus' => $selectedStatus,
            'statusLabels' => self::statusLabels(),
        ]);
    }

    /** GET /account/orders/{order} (C-17) */
    public function show(Request $request, Order $order): View
    {
        // R-25: block access to another member's order or a guest order.
        if ($order->user_id === null || (int) $order->user_id !== (int) $request->user()->id) {
            abort(403, 'Bạn không có quyền xem đơn hàng này.');
        }

        $order->load(['items.product', 'coupon']);

        return view('account.orders.show', [
            'order' => $order,
            'statusLabels' => self::statusLabels(),
        ]);
    }

    /**
     * @return array<string, string>
     */
    public static function statusLabels(): array
    {
        return [
            Order::STATUS_PENDING => 'Chờ xác nhận',
            Order::STATUS_CONFIRMED => 'Đã xác nhận',
            Order::STATUS_SHIPPING => 'Đang giao hàng',
            Order::STATUS_COMPLETED => 'Hoàn thành',
            Order::STATUS_CANCELLED => 'Đã hủy',
        ];
    }
}
