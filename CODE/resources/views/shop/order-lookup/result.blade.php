@extends('layouts.app')

{{--
    M-01 guest order lookup: the order found. Shown once (flashed); reloading goes back to the form.
    Receives $order (items and coupon loaded) and $statusLabels.
    Name and price come from order_items, copied when the order was placed (R-04).
--}}

@section('title', 'Đơn hàng ' . $order->code . ' - VoltCart')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/account.css') }}">
@endpush

@section('content')
<section class="account-section">
    <div class="site-container">
        <div class="account-card">
            <div class="account-header">
                <div>
                    <h1>Đơn hàng {{ $order->code }}</h1>
                    <p class="account-subtitle">Đặt lúc {{ $order->created_at?->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <span class="status-badge status-badge--{{ $order->status }}">
                        {{ $statusLabels[$order->status] ?? $order->status }}
                    </span>
                </div>
            </div>

            <div class="order-meta-grid">
                <div class="order-info-box">
                    <h2>Thông tin giao hàng</h2>
                    <p><strong>Người nhận:</strong> {{ $order->customer_name }}</p>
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
                    <p><strong>Mã giảm giá:</strong> {{ $order->coupon?->code ?? 'Không áp dụng' }}</p>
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
                                <td>{{ $item->product_name }}</td>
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

            <p class="account-subtitle lookup-note">
                Trang này chỉ hiện một lần. Muốn xem lại, hãy tra cứu lại bằng mã đơn và email.
            </p>
            <div class="lookup-actions">
                <a href="{{ route('order-lookup.create') }}" class="btn-outline-account">← Tra cứu đơn khác</a>
            </div>
        </div>
    </div>
</section>
@endsection
