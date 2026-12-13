
@extends('layouts.app')

@section('title', 'Giỏ hàng - VoltCart')

@section('content')

<section class="site-container cart-page">

    <nav class="breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a>
        <span>/</span>
        <span>Giỏ hàng</span>
    </nav>

    <x-purchase-steps :step="1" />
    <h1 class="cart-heading">Giỏ hàng của bạn</h1>
    <noscript>Vui lòng bật JavaScript để xem và cập nhật giỏ hàng.</noscript>

    <div id="cart-message" role="status" hidden></div>

    @if (session('error'))
        <div class="cart-alert cart-alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div id="cart-notices" role="status"></div>

    <div id="cart-empty" class="cart-empty" hidden>
        <div class="cart-empty-icon"><x-shop-icon name="cart" /></div>

        <h2>Giỏ hàng của bạn đang trống</h2>

        <p>Hãy khám phá và lựa chọn sản phẩm phù hợp với bạn.</p>

        <a href="{{ route('products.index') }}"
           class="btn btn-primary">
            Khám phá sản phẩm
        </a>
    </div>

    <div id="cart-content" class="cart-layout" hidden>

        <div class="cart-products">

            <div class="cart-products-heading">
                <h2>Sản phẩm</h2>
                <span id="cart-item-count"></span>
            </div>

            <div id="cart-items"></div>

            <a href="{{ route('products.index') }}"
               class="cart-continue">
                ← Tiếp tục mua sắm
            </a>

        </div>

        <aside class="cart-summary">

            <h2>Tóm tắt đơn hàng</h2>

            <p id="cart-price-type"
               class="cart-price-type"></p>

            <div class="cart-summary-row">
                <span>Tạm tính</span>
                <strong id="cart-subtotal">0 ₫</strong>
            </div>

            <div class="cart-summary-row">
                <span>Phí vận chuyển</span>
                <strong id="cart-shipping">0 ₫</strong>
            </div>

            <div class="cart-summary-row cart-discount">
                <span>Giảm giá</span>
                <strong id="cart-discount">0 ₫</strong>
            </div>

            <div class="cart-coupon">

                <h3>Mã giảm giá</h3>

                <form id="coupon-form">
                    <input
                        type="text"
                        id="coupon-code"
                        aria-label="Mã giảm giá"
                        aria-describedby="coupon-error"
                        placeholder="Nhập mã giảm giá"
                        maxlength="30"
                        required
                    >

                    <button type="submit"
                            class="btn btn-primary">
                        Áp dụng
                    </button>
                </form>

                <p id="coupon-error"
                   class="coupon-error"
                   role="alert"></p>

                <div id="coupon-applied" hidden>

                    <span id="coupon-name"></span>

                    <button type="button"
                            id="remove-coupon">
                        Xóa
                    </button>

                </div>

            </div>

            <div class="cart-total">
                <span>Tổng thanh toán</span>
                <strong id="cart-total">0 ₫</strong>
            </div>

            <button
                type="button"
                id="checkout-button"
                class="btn btn-primary btn-block"
                data-url="{{ route('checkout.create') }}"
                disabled
            >
                Tiến hành thanh toán
            </button>

            <p id="checkout-warning"
               class="checkout-warning"
               hidden>
                Vui lòng xử lý các sản phẩm không hợp lệ
                trước khi thanh toán.
            </p>

            <p class="cart-payment-note">
                Bạn có thể mua hàng mà không cần đăng ký tài khoản.
            </p>

        </aside>

    </div>

</section>

@endsection

@push('scripts')

<script>
    window.cartInitialData = {{ Illuminate\Support\Js::from([
        'cart' => $cart,
        'notices' => $notices
    ]) }};

    window.cartConfig = {{ Illuminate\Support\Js::from([
        'itemsUrl' => route('cart.items.store'),
        'couponUrl' => route('cart.coupon.store'),
        'placeholder' => asset('images/products/phone-placeholder.svg')
    ]) }};
</script>

<script src="{{ asset('js/cart.js') }}"></script>

@endpush
