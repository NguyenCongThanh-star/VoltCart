@extends('layouts.app')

@section('title', 'Đặt hàng thành công - VoltCart')

@section('content')

<section class="site-container confirmation-page">

    <x-purchase-steps :step="3" />

    <div class="confirmation-header">

        <div class="confirmation-icon">
            ✓
        </div>

        <h1>Đặt hàng thành công!</h1>

        <p>Cảm ơn bạn đã mua sắm tại VoltCart.</p>

        <div class="confirmation-code">
            <span>Mã đơn hàng</span>
            <strong>{{ $order->code }}</strong>
        </div>

        <p>
            Hãy lưu mã đơn hàng để tra cứu khi cần hỗ trợ.
        </p>

        {{-- M-01: a guest has no order history, so point to the lookup page. --}}
        @if ($order->user_id === null)
            <p>
                Bạn có thể xem lại trạng thái đơn bất cứ lúc nào tại
                <a href="{{ route('order-lookup.create') }}">Tra cứu đơn hàng</a>
                bằng mã đơn và email {{ $order->customer_email }}.
            </p>
        @else
            <p>
                <a href="{{ route('account.orders.show', $order) }}">Theo dõi đơn hàng này</a>
            </p>
        @endif

    </div>

    <div class="checkout-layout">

        <div class="checkout-left">

            <section class="checkout-panel">

                <h2>Thông tin nhận hàng</h2>

                <div class="confirmation-info">

                    <p>
                        <strong>Họ và tên:</strong>
                        {{ $order->customer_name }}
                    </p>

                    <p>
                        <strong>Email:</strong>
                        {{ $order->customer_email }}
                    </p>

                    <p>
                        <strong>Số điện thoại:</strong>
                        {{ $order->customer_phone }}
                    </p>

                    <p>
                        <strong>Địa chỉ:</strong>
                        {{ $order->shipping_address }}
                    </p>

                    <p>
                        <strong>Phương thức thanh toán:</strong>

                        {{ $order->payment_method === 'cod'
                            ? 'Thanh toán khi nhận hàng'
                            : 'Chuyển khoản ngân hàng' }}
                    </p>

                    <p>
                        <strong>Trạng thái:</strong>

                        <span class="confirmation-status">
                            {{ [
                                'pending' => 'Chờ xác nhận',
                                'confirmed' => 'Đã xác nhận',
                                'shipping' => 'Đang giao hàng',
                                'completed' => 'Hoàn thành',
                                'cancelled' => 'Đã hủy'
                            ][$order->status] ?? $order->status }}
                        </span>
                    </p>

                </div>

            </section>

            @if ($order->payment_method === 'bank_transfer')

                <section class="checkout-panel">

                    <h2>Thông tin chuyển khoản</h2>

                    <div class="checkout-notice">
                        Thanh toán mô phỏng.
                        Vui lòng không chuyển tiền thật.
                    </div>

                    <div class="confirmation-info">

                        <p>
                            <strong>Ngân hàng:</strong>
                            {{ $bankTransfer['bank_name'] }}
                        </p>

                        <p>
                            <strong>Số tài khoản:</strong>
                            {{ $bankTransfer['account_number'] }}
                        </p>

                        <p>
                            <strong>Chủ tài khoản:</strong>
                            {{ $bankTransfer['account_name'] }}
                        </p>

                        <p>
                            <strong>Số tiền:</strong>
                            {{ number_format($order->total(), 0, ',', '.') }} ₫
                        </p>

                        <p>
                            <strong>Nội dung chuyển khoản:</strong>
                            {{ $order->code }}
                        </p>

                    </div>

                </section>

            @endif

            <section class="checkout-panel">

                <h2>Sản phẩm đã đặt</h2>

                @foreach ($order->items as $item)

                    <div class="confirmation-product">

                        <div>

                            <strong>
                                {{ $item->product_name }}
                            </strong>

                            <p>
                                {{ number_format($item->unit_price, 0, ',', '.') }} ₫
                                × {{ $item->quantity }}
                            </p>

                        </div>

                        <strong>
                            {{ number_format($item->lineTotal(), 0, ',', '.') }} ₫
                        </strong>

                    </div>

                @endforeach

            </section>

        </div>

        <aside class="checkout-right">

            <section class="checkout-panel">

                <h2>Tóm tắt đơn hàng</h2>

                <div class="checkout-summary-row">
                    <span>Tạm tính</span>

                    <strong>
                        {{ number_format($order->subtotal(), 0, ',', '.') }} ₫
                    </strong>
                </div>

                <div class="checkout-summary-row">
                    <span>Phí vận chuyển</span>

                    <strong>
                        {{ number_format($order->shipping_fee, 0, ',', '.') }} ₫
                    </strong>
                </div>

                <div class="checkout-summary-row">
                    <span>Giảm giá</span>

                    <strong class="checkout-discount">
                        -{{ number_format($order->discount, 0, ',', '.') }} ₫
                    </strong>
                </div>

                <div class="checkout-total">

                    <strong>Tổng thanh toán</strong>

                    <strong>
                        {{ number_format($order->total(), 0, ',', '.') }} ₫
                    </strong>

                </div>

                <a
                    href="{{ route('products.index') }}"
                    class="btn btn-primary btn-block checkout-submit"
                >
                    Tiếp tục mua sắm
                </a>

                <a
                    href="{{ route('home') }}"
                    class="btn btn-outline btn-block confirmation-home"
                >
                    Về trang chủ
                </a>

            </section>

        </aside>

    </div>

</section>

@endsection
