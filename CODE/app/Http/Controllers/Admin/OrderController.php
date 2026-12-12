<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\BusinessRuleException;
use App\Http\Controllers\Account\OrderController as AccountOrderController;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Orders (Q-07) and their status (Q-08). Follows activity diagram AD-05 and sequence diagram SQ-05.
 * Views: resources/views/admin/orders.
 *
 * The status and the stock are only ever changed through OrderService::changeStatus(),
 * which checks the life cycle (R-17 to R-19) and returns the stock on cancel (R-09).
 */
class OrderController extends Controller
{
    public const PER_PAGE = 20;

    public function __construct(private readonly OrderService $orders)
    {
    }

    /** GET /admin/orders?q=&status=  search by order code, email or phone; filter by status */
    public function index(Request $request): View
    {
        $labels = AccountOrderController::statusLabels();
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $status = $request->query('status');
        $status = is_string($status) && isset($labels[$status]) ? $status : null;

        $orders = Order::with('items')
            ->when($q !== '', function ($query) use ($q) {
                $like = '%'.addcslashes($q, '%_\\').'%';
                $query->where(fn ($match) => $match->where('code', 'like', $like)
                    ->orWhere('customer_email', 'like', $like)
                    ->orWhere('customer_phone', 'like', $like));
            })
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'q' => $q,
            'selectedStatus' => $status,
            'statusLabels' => $labels,
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load(['items', 'coupon', 'user']),
            'nextStatuses' => $this->orders->allowedNextStatuses($order),
            'statusLabels' => AccountOrderController::statusLabels(),
        ]);
    }

    /** PATCH /admin/orders/{order}/status  { status } */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $labels = AccountOrderController::statusLabels();
        $status = $request->validate(['status' => ['required', 'string']])['status'];

        try {
            $this->orders->changeStatus($order, $status);
        } catch (BusinessRuleException) {
            // Another admin may have changed the order meanwhile: show the life-cycle rule (AD-05).
            return redirect()->route('admin.orders.show', $order)->with('error', sprintf(
                'Không thể chuyển đơn %s từ "%s" sang "%s".',
                $order->code,
                $labels[$order->fresh()->status] ?? $order->status,
                $labels[$status] ?? $status,
            ));
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('status', 'Đã chuyển đơn sang "'.$labels[$status].'".');
    }
}
