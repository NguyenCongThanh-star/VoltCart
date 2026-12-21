@extends('layouts.app')

@section('title', 'Chi tiết đơn ' . $order->code . ' - VoltCart')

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
                        <h1>Đơn hàng {{ $order->code }}</h1>
                        <p class="account-subtitle">
                            Đặt lúc {{ $order->created_at?->format('d/m/Y H:i') }}
                        </p>
                    </div>
                    <div>
                        <span class="status-badge status-badge--{{ $order->status }}">
                            {{ $statusLabels[$order->status] ?? $order->status }}
                        </span>
                    </div>
                </div>

                @if ($order->status === \App\Models\Order::STATUS_CANCELLED)
                    <div class="alert alert-error">Đơn hàng này đã bị hủy.</div>
                @else
                    @php
                        $steps = array_diff_key($statusLabels, [\App\Models\Order::STATUS_CANCELLED => true]);
                        // A completed order is past the last step, so every step shows a tick.
                        $step = array_search($order->status, array_keys($steps), true) + 1
                            + (int) ($order->status === \App\Models\Order::STATUS_COMPLETED);
                    @endphp
                    <x-purchase-steps :step="$step" :labels="$steps" title="Tiến trình giao hàng" />
                @endif

                <div class="order-meta-grid">
                    <div class="order-info-box">
                        <h2>Thông tin giao hàng</h2>
                        <p><strong>Người nhận:</strong> {{ $order->customer_name }}</p>
                        <p><strong>Email:</strong> {{ $order->customer_email }}</p>
                        <p><strong>Số điện thoại:</strong> {{ $order->customer_phone }}</p>
                        <p><strong>Địa chỉ:</strong> {{ $order->shipping_address }}</p>
                    </div>

                    <div class="order-info-box">
                        <h2>Thanh toán &amp; khuyến mãi</h2>
                        <p>
                            <strong>Phương thức:</strong>
                            {{ $order->payment_method === \App\Models\Order::PAYMENT_BANK_TRANSFER
                                ? 'Chuyển khoản ngân hàng (giả lập)'
                                : 'Thanh toán khi nhận hàng (COD)' }}
                        </p>
                        <p>
                            <strong>Mã giảm giá:</strong>
                            {{ $order->coupon ? $order->coupon->code : 'Không áp dụng' }}
                        </p>
                        <p>
                            <strong>Trạng thái hiện tại:</strong>
                            {{ $statusLabels[$order->status] ?? $order->status }}
                        </p>
                    </div>
                </div>

                <div class="orders-table-wrap">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-right">Đơn giá</th>
                                <th class="text-right">Số lượng</th>
                                <th class="text-right">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>
                                        @if ($item->product && $item->product->status === \App\Models\Product::STATUS_ACTIVE)
                                            <a href="{{ route('products.show', $item->product->slug) }}">
                                                {{ $item->product_name }}
                                            </a>
                                        @else
                                            {{ $item->product_name }}
                                        @endif
                                    </td>
                                    <td class="text-right" data-label="Đơn giá">{{ number_format($item->unit_price, 0, ',', '.') }} ₫</td>
                                    <td class="text-right" data-label="Số lượng">{{ $item->quantity }}</td>
                                    <td class="text-right" data-label="Thành tiền"><strong>{{ number_format($item->lineTotal(), 0, ',', '.') }} ₫</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="order-summary">
                    <div class="order-summary-row">
                        <span>Tạm tính</span>
                        <span>{{ number_format($order->subtotal(), 0, ',', '.') }} ₫</span>
                    </div>
                    <div class="order-summary-row">
                        <span>Giảm giá @if ($order->coupon)({{ $order->coupon->code }})@endif</span>
                        <span>{{ $order->discount > 0 ? '-' : '' }}{{ number_format($order->discount, 0, ',', '.') }} ₫</span>
                    </div>
                    <div class="order-summary-row">
                        <span>Phí giao hàng</span>
                        <span>{{ number_format($order->shipping_fee, 0, ',', '.') }} ₫</span>
                    </div>
                    <div class="order-summary-row order-summary-row--total">
                        <span>Tổng cộng</span>
                        <span>{{ number_format($order->total(), 0, ',', '.') }} ₫</span>
                    </div>
                </div>

                <div style="margin-top: 24px;">
                    <a href="{{ route('account.orders.index') }}" class="btn-outline-account">← Quay lại lịch sử đơn hàng</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
