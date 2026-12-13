@extends('layouts.app')

@section('title', 'Lịch sử đơn hàng - VoltCart')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/account.css') }}">
@endpush

@section('content')
<section class="account-section">
    <div class="site-container">
        <div class="account-layout">
            <aside class="account-sidebar" aria-label="Menu tài khoản">
                <div class="account-user-box">
                    <div class="account-user-name">{{ auth()->user()->name }}</div>
                    <div class="account-user-email">{{ auth()->user()->email }}</div>
                </div>
                <nav class="account-nav">
                    <a href="{{ route('account.profile.edit') }}">Hồ sơ cá nhân</a>
                    <a href="{{ route('account.orders.index') }}" class="is-active">Lịch sử đơn hàng</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-btn">Đăng xuất</button>
                    </form>
                </nav>
            </aside>

            <div class="account-card">
                <div class="account-header">
                    <div>
                        <h1>Lịch sử đơn hàng</h1>
                        <p class="account-subtitle">Theo dõi các đơn hàng bạn đã đặt và trạng thái xử lý mới nhất.</p>
                    </div>
                </div>

                <div class="status-filters" aria-label="Lọc theo trạng thái đơn">
                    <a href="{{ route('account.orders.index') }}"
                       class="status-filter-link {{ $selectedStatus === null ? 'is-active' : '' }}">
                        Tất cả
                    </a>
                    @foreach ($statusLabels as $statusKey => $label)
                        <a href="{{ route('account.orders.index', ['status' => $statusKey]) }}"
                           class="status-filter-link {{ $selectedStatus === $statusKey ? 'is-active' : '' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                @if ($orders->isEmpty())
                    <div class="empty-state">
                        <p>
                            @if ($selectedStatus)
                                Bạn chưa có đơn hàng nào ở trạng thái "{{ $statusLabels[$selectedStatus] ?? $selectedStatus }}".
                            @else
                                Bạn chưa có đơn hàng nào.
                            @endif
                        </p>
                        <a href="{{ route('products.index') }}" class="btn-primary-account">Khám phá sản phẩm</a>
                    </div>
                @else
                    <div class="orders-table-wrap">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th>Mã đơn</th>
                                    <th>Ngày đặt</th>
                                    <th>Sản phẩm</th>
                                    <th>Trạng thái</th>
                                    <th class="text-right">Tổng tiền</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <td class="order-code">{{ $order->code }}</td>
                                        <td>{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                                        <td>
                                            {{ $order->items->sum('quantity') }} sản phẩm
                                            @if ($order->items->isNotEmpty())
                                                <div class="field-hint">
                                                    {{ $order->items->first()->product_name }}@if ($order->items->count() > 1) (+{{ $order->items->count() - 1 }} khác)@endif
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="status-badge status-badge--{{ $order->status }}">
                                                {{ $statusLabels[$order->status] ?? $order->status }}
                                            </span>
                                        </td>
                                        <td class="text-right" data-label="Tổng tiền">
                                            <strong>{{ number_format($order->total(), 0, ',', '.') }} ₫</strong>
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('account.orders.show', $order) }}" class="btn-outline-account">
                                                Xem chi tiết
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($orders->hasPages())
                        <div class="account-pagination">
                            {{ $orders->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
