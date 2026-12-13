<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RevenueReportRequest;
use App\Services\ReportService;
use Illuminate\View\View;

/**
 * Reports: revenue for a chosen date range (Q-11) and products running low (M-03).
 */
class ReportController extends Controller
{
    public function __construct(private readonly ReportService $reports) {}

    /** GET /admin/reports/revenue?from=&to=&group= */
    public function revenue(RevenueReportRequest $request): View
    {
        [$from, $to] = $request->range();
        $group = $request->group();
        $days = $this->reports->revenueByPeriod($from, $to, $group);

        return view('admin.reports.revenue', [
            'from' => $from,
            'to' => $to,
            'days' => $days,
            'group' => $group,
            'groups' => ReportService::GROUPS,
            'totalOrders' => array_sum(array_column($days, 'orders')),
            'totalRevenue' => array_sum(array_column($days, 'revenue')),
        ]);
    }

    /** GET /admin/reports/low-stock */
    public function lowStock(): View
    {
        return view('admin.reports.low-stock', [
            'products' => $this->reports->lowStock(200),
            'limit' => ReportService::LOW_STOCK_LIMIT,
        ]);
    }
}
