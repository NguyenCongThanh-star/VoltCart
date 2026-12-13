<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Account\OrderController as AccountOrderController;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\ReportService;
use Carbon\CarbonImmutable;
use Illuminate\View\View;

/**
 * Admin dashboard (Q-02): totals, revenue of the last 7 days, newest orders, products running low.
 * Revenue counts completed orders only (see ReportService).
 */
class DashboardController extends Controller
{
    public const RECENT_DAYS = 7;

    /** GET /admin */
    public function index(ReportService $reports): View
    {
        $today = CarbonImmutable::today();

        return view('admin.dashboard', [
            'summary' => $reports->summary(),
            'days' => $reports->revenueByDay($today->subDays(self::RECENT_DAYS - 1), $today),
            'latestOrders' => Order::with('items')->latest('created_at')->latest('id')->limit(5)->get(),
            'lowStock' => $reports->lowStock(5),
            'lowStockLimit' => ReportService::LOW_STOCK_LIMIT,
            'statusLabels' => AccountOrderController::statusLabels(),
        ]);
    }
}
