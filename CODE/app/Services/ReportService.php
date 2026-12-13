<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Figures for the admin dashboard (Q-02) and the revenue report (Q-11).
 *
 * Revenue counts **completed orders only** (TIMELINE.md, week 7): money of a pending, confirmed or
 * shipping order may still not come in, and a cancelled order brings nothing.
 * The revenue of an order is what the customer paid: subtotal - discount + shipping fee (R-15).
 * The subtotal is not stored (BCNF), so it is summed from order_items (unit_price × quantity).
 *
 * An order is counted on the day it was placed (orders.created_at): the table has no completion date.
 */
class ReportService
{
    // A product with this many or fewer left is "running low" (M-03).
    public const LOW_STOCK_LIMIT = 5;

    // How the revenue report groups its rows.
    public const GROUPS = ['day' => 'Theo ngày', 'week' => 'Theo tuần', 'month' => 'Theo tháng'];

    /**
     * The four headline numbers of the dashboard.
     *
     * @return array{orders: int, revenue: int, customers: int, products: int, pending_orders: int, low_stock: int}
     */
    public function summary(): array
    {
        return [
            'orders' => Order::count(),
            'revenue' => (int) DB::query()->fromSub($this->completedOrderTotals(), 't')->sum('t.total'),
            'customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'products' => Product::count(),
            'pending_orders' => Order::where('status', Order::STATUS_PENDING)->count(),
            'low_stock' => $this->lowStockQuery()->count(),
        ];
    }

    /**
     * Completed orders and revenue for each day from $from to $to (both included).
     * Days without a completed order are listed with 0, so a table or chart has no gaps.
     *
     * @return list<array{date: string, label: string, orders: int, revenue: int}>
     */
    public function revenueByDay(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $rows = DB::query()
            ->fromSub($this->completedOrderTotals(), 't')
            ->whereBetween('t.created_at', [$from->startOfDay(), $to->endOfDay()])
            ->selectRaw('DATE(t.created_at) AS day, COUNT(*) AS orders, SUM(t.total) AS revenue')
            ->groupBy('day')
            ->get()
            ->keyBy('day');

        $days = [];
        foreach (CarbonPeriod::create($from->startOfDay(), $to->startOfDay()) as $day) {
            $key = $day->toDateString();
            $days[] = [
                'date' => $key,
                'label' => $day->format('d/m/Y'),
                'orders' => (int) ($rows[$key]->orders ?? 0),
                'revenue' => (int) ($rows[$key]->revenue ?? 0),
            ];
        }

        return $days;
    }

    /**
     * Same figures grouped by day, by week (Monday to Sunday) or by calendar month.
     * A week or month cut by the range only counts the days inside the range, and its label says so.
     *
     * @return list<array{date: string, label: string, orders: int, revenue: int}>
     */
    public function revenueByPeriod(CarbonImmutable $from, CarbonImmutable $to, string $group = 'day'): array
    {
        $days = $this->revenueByDay($from, $to);
        if ($group === 'day') {
            return $days;
        }

        $buckets = [];
        foreach ($days as $day) {
            $date = CarbonImmutable::parse($day['date']);
            $key = $group === 'week' ? $date->startOfWeek()->toDateString() : $date->format('Y-m');
            $buckets[$key] ??= ['first' => $date, 'last' => $date, 'orders' => 0, 'revenue' => 0];
            $buckets[$key]['last'] = $date;
            $buckets[$key]['orders'] += $day['orders'];
            $buckets[$key]['revenue'] += $day['revenue'];
        }

        return array_values(array_map(fn (array $b) => [
            'date' => $b['first']->toDateString(),
            'label' => $group === 'week'
                ? $b['first']->format('d/m').' – '.$b['last']->format('d/m/Y')
                : 'Tháng '.$b['first']->format('m/Y'),
            'orders' => $b['orders'],
            'revenue' => $b['revenue'],
        ], $buckets));
    }

    /**
     * Active products with LOW_STOCK_LIMIT or fewer left, fewest first (M-03).
     *
     * @return Collection<int, Product>
     */
    public function lowStock(int $limit = 50): Collection
    {
        return $this->lowStockQuery()
            ->with(['category:id,name', 'brand:id,name'])
            ->orderBy('stock')
            ->orderBy('name')
            ->limit($limit)
            ->get();
    }

    /** One row per completed order: id, created_at and the amount paid. */
    private function completedOrderTotals(): Builder
    {
        $subtotals = DB::table('order_items')
            ->select('order_id')
            ->selectRaw('SUM(unit_price * quantity) AS subtotal')
            ->groupBy('order_id');

        return DB::table('orders')
            ->joinSub($subtotals, 's', 's.order_id', '=', 'orders.id')
            ->where('orders.status', Order::STATUS_COMPLETED)
            ->select('orders.id', 'orders.created_at')
            // Fixed SQL only, no user input: the discount can never exceed the subtotal (CouponService).
            ->selectRaw('s.subtotal - orders.discount + orders.shipping_fee AS total');
    }

    private function lowStockQuery()
    {
        return Product::where('status', Product::STATUS_ACTIVE)->where('stock', '<=', self::LOW_STOCK_LIMIT);
    }
}
