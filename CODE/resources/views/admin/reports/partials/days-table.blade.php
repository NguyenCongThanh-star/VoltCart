{{-- Revenue per day with a small bar for each day (no chart library needed). $days from ReportService::revenueByDay(). --}}
@php($peak = max(1, ...array_column($days, 'revenue')))
<div class="admin-table-wrap">
    <table class="admin-table revenue-table">
        <thead>
            <tr>
                <th>Ngày</th>
                <th class="text-right">Đơn hoàn thành</th>
                <th class="text-right">Doanh thu</th>
                <th class="revenue-bar-cell" aria-hidden="true"></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($days as $day)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($day['date'])->format('d/m/Y') }}</td>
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
