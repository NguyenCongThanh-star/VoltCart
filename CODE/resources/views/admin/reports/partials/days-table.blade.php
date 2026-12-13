{{-- Revenue per day, week or month with a small bar per row (no chart library needed). $days from ReportService::revenueByPeriod(). --}}
@php($peak = max(1, ...array_column($days, 'revenue')))
<div class="admin-table-wrap">
    <table class="admin-table revenue-table">
        <thead>
            <tr>
                <th>Thời gian</th>
                <th class="text-right">Đơn hoàn thành</th>
                <th class="text-right">Doanh thu</th>
                <th class="revenue-bar-cell" aria-hidden="true"></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($days as $day)
                <tr>
                    <td>{{ $day['label'] }}</td>
                    <td class="text-right">{{ $day['orders'] }}</td>
                    <td class="text-right">{{ number_format($day['revenue'], 0, ',', '.') }} ₫</td>
                    <td class="revenue-bar-cell" aria-hidden="true">
                        <span class="revenue-bar" style="width: {{ round($day['revenue'] / $peak * 100) }}%"></span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
