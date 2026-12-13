@extends('layouts.admin')

{{-- Q-02 dashboard. Receives $summary, $days (last 7 days), $latestOrders, $lowStock, $lowStockLimit, $statusLabels. --}}

@section('title', 'Tổng quan')
@section('heading', 'Tổng quan')

@section('content')
    <div class="stat-grid">
        <div class="stat-card">
            <span>Tổng đơn hàng</span>
            <strong>{{ number_format($summary['orders'], 0, ',', '.') }}</strong>
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}">{{ $summary['pending_orders'] }} đơn chờ xác nhận</a>
        </div>
        <div class="stat-card">
            <span>Doanh thu</span>
            <strong>{{ number_format($summary['revenue'], 0, ',', '.') }} ₫</strong>
            <small>Chỉ tính đơn đã hoàn thành</small>
        </div>
        <div class="stat-card">
            <span>Khách hàng</span>
            <strong>{{ number_format($summary['customers'], 0, ',', '.') }}</strong>
            <a href="{{ route('admin.customers.index') }}">Xem danh sách</a>
        </div>
        <div class="stat-card">
            <span>Sản phẩm</span>
            <strong>{{ number_format($summary['products'], 0, ',', '.') }}</strong>
            <a href="{{ route('admin.reports.low-stock') }}">{{ $summary['low_stock'] }} sản phẩm sắp hết hàng</a>
        </div>
    </div>

    <div class="dashboard-grid">
        <section class="admin-card">
            <div class="card-heading">
                <h2>Doanh thu 7 ngày gần nhất</h2>
                <a href="{{ route('admin.reports.revenue') }}">Xem báo cáo</a>
            </div>
            @include('admin.reports.partials.days-table', ['days' => $days])
        </section>

        <section class="admin-card">
            <div class="card-heading">
                <h2>Đơn hàng mới nhất</h2>
                <a href="{{ route('admin.orders.index') }}">Tất cả đơn</a>
            </div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <tbody>
                        @forelse ($latestOrders as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}"><strong>{{ $order->code }}</strong></a>
                                    <div class="text-muted">{{ $order->customer_name }} · {{ $order->created_at?->format('d/m H:i') }}</div>
                                </td>
                                <td class="text-right">{{ number_format($order->total(), 0, ',', '.') }} ₫</td>
                                <td><span class="badge badge--{{ $order->status }}">{{ $statusLabels[$order->status] ?? $order->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td class="admin-empty">Chưa có đơn hàng nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="admin-card">
            <div class="card-heading">
                <h2>Sắp hết hàng (còn {{ $lowStockLimit }} trở xuống)</h2>
                <a href="{{ route('admin.reports.low-stock') }}">Xem tất cả</a>
            </div>
            @include('admin.reports.partials.low-stock-table', ['products' => $lowStock])
        </section>
    </div>
@endsection
