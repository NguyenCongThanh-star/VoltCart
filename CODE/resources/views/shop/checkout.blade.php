@extends('layouts.app')

@section('title', 'Thanh toán - VoltCart')

@section('content')

<section class="site-container checkout-page">

    <nav class="breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a>
        <span>/</span>
        <a href="{{ route('cart.index') }}">Giỏ hàng</a>
        <span>/</span>
        <span>Thanh toán</span>
    </nav>

    <x-purchase-steps :step="2" />
    <h1 class="checkout-title">Thanh toán</h1>

    @foreach ($notices as $notice)
        <div class="checkout-notice">
            {{ $notice['message'] }}
        </div>
    @endforeach

    @if ($errors->any())
        <div class="checkout-error" role="alert">
            Vui lòng kiểm tra lại thông tin đặt hàng.
        </div>
    @endif

    <form
        id="checkout-form"
        action="{{ route('checkout.store') }}"
        method="POST"
    >
        @csrf

        <input
            type="hidden"
            name="expected_total"
            value="{{ $cart['total'] }}"
        >

        @error('expected_total')
            <p class="checkout-error">{{ $message }}</p>
        @enderror

        <div class="checkout-layout">

            <div class="checkout-left">

                <section class="checkout-panel">

                    <h2>Thông tin nhận hàng</h2>

                    @guest
                        <div class="checkout-notice">
                            Bạn có thể đặt hàng mà không cần tài khoản.
                            <a href="{{ route('login') }}">
                                Đăng nhập
                            </a>
                            để nhận giá thành viên.
                        </div>
                    @endguest

                    <div class="checkout-field">
                        <label for="customer_name">
                            Họ và tên
                        </label>

                        <input
                            id="customer_name"
                            type="text"
                            name="customer_name"
                            value="{{ old('customer_name', $prefill['customer_name']) }}"
                            placeholder="Nhập họ và tên"
                            maxlength="255"
                            autocomplete="name"
                            required
                        >

                        @error('customer_name')
                            <p class="checkout-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="checkout-field">
                        <label for="customer_email">
                            Email
                        </label>

                        <input
                            id="customer_email"
                            type="email"
                            name="customer_email"
                            value="{{ old('customer_email', $prefill['customer_email']) }}"
                            placeholder="Nhập địa chỉ email"
                            maxlength="255"
                            autocomplete="email"
                            required
                        >

                        @error('customer_email')
                            <p class="checkout-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="checkout-field">
                        <label for="customer_phone">
                            Số điện thoại
                        </label>

                        <input
                            id="customer_phone"
                            type="tel"
                            name="customer_phone"
                            value="{{ old('customer_phone', $prefill['customer_phone']) }}"
                            placeholder="Nhập số điện thoại"
                            pattern="0(\s*[0-9]){9}"
                            maxlength="19"
                            inputmode="numeric"
                            autocomplete="tel"
                            title="Số điện thoại gồm 10 chữ số và bắt đầu bằng 0"
                            required
                        >

                        @error('customer_phone')
                            <p class="checkout-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="checkout-field">
                        <label for="shipping_address">
                            Địa chỉ giao hàng
                        </label>

                        <textarea
                            id="shipping_address"
                            name="shipping_address"
                            rows="4"
                            maxlength="255"
                            autocomplete="street-address"
                            placeholder="Số nhà, tên đường, phường/xã, tỉnh/thành phố"
                            required
                        >{{ old('shipping_address', $prefill['shipping_address']) }}</textarea>

                        @error('shipping_address')
                            <p class="checkout-error">{{ $message }}</p>
                        @enderror
                    </div>

                </section>

                <section class="checkout-panel">

                    <h2>Phương thức thanh toán</h2>

                    <label class="checkout-payment">

                        <input
                            type="radio"
                            name="payment_method"
                            value="cod"
                            @checked(old('payment_method', 'cod') === 'cod')
                            required
                        >

                        <div>
                            <strong>
                                Thanh toán khi nhận hàng
                            </strong>

                            <p>
                                Thanh toán bằng tiền mặt khi nhận sản phẩm.
                            </p>
                        </div>

                    </label>

                    <label class="checkout-payment">

                        <input
                            type="radio"
                            name="payment_method"
                            value="bank_transfer"
                            @checked(old('payment_method') === 'bank_transfer')
                            required
                        >

                        <div>
                            <strong>
                                Chuyển khoản ngân hàng
                            </strong>

                            <p>
                                Thông tin chuyển khoản sẽ hiển thị sau khi đặt hàng.
                            </p>

                            <small>
                                Đây là phương thức thanh toán mô phỏng.
                            </small>
                        </div>

                    </label>

                    @error('payment_method')
                        <p class="checkout-error">{{ $message }}</p>
                    @enderror

                </section>

                <a
                    href="{{ route('cart.index') }}"
                    class="checkout-back"
                >
                    ← Quay lại giỏ hàng
                </a>

            </div>

            <aside class="checkout-right">

                <section class="checkout-panel">

                    <h2>Tóm tắt đơn hàng</h2>

                    <div class="checkout-notice">
                        {{ $cart['price_type'] === 'member'
                            ? 'Đang áp dụng giá thành viên'
                            : 'Đang áp dụng giá khách' }}
                    </div>

                    <div class="checkout-items">

                        @foreach ($cart['items'] as $item)

                            <div class="checkout-item">

                                <img
                                    src="{{ $item['image'] ?? asset('images/products/phone-placeholder.svg') }}"
                                    alt="{{ $item['name'] }}"
                                >

                                <div class="checkout-item-info">

                                    <a href="{{ $item['url'] }}">
                                        {{ $item['name'] }}
                                    </a>

                                    <p>
                                        Số lượng: {{ $item['quantity'] }}
                                    </p>

                                    <strong>
                                        {{ number_format($item['line_total'], 0, ',', '.') }} ₫
                                    </strong>

                                </div>

                            </div>

                        @endforeach

                    </div>

                    <div class="checkout-summary-row">
                        <span>Tạm tính</span>
                        <strong>
                            {{ number_format($cart['subtotal'], 0, ',', '.') }} ₫
                        </strong>
                    </div>

                    <div class="checkout-summary-row">
                        <span>Phí vận chuyển</span>
                        <strong>
                            {{ number_format($cart['shipping_fee'], 0, ',', '.') }} ₫
                        </strong>
                    </div>

                    <div class="checkout-summary-row">
                        <span>Giảm giá</span>
                        <strong class="checkout-discount">
                            -{{ number_format($cart['discount'], 0, ',', '.') }} ₫
                        </strong>
                    </div>

                    @if ($cart['coupon'])
                        <div class="checkout-coupon">
                            Mã giảm giá:
                            <strong>{{ $cart['coupon']['code'] }}</strong>
                        </div>
                    @endif

                    <div class="checkout-total">
                        <strong>Tổng thanh toán</strong>

                        <strong>
                            {{ number_format($cart['total'], 0, ',', '.') }} ₫
                        </strong>
                    </div>

                    <button
                        type="submit"
                        id="place-order-button"
                        class="btn btn-primary btn-block checkout-submit"
                        @disabled(!$cart['can_checkout'])
                    >
                        Đặt hàng
                    </button>

                    <p class="checkout-note">
                        Vui lòng kiểm tra thông tin trước khi đặt hàng.
                    </p>

                </section>

            </aside>

        </div>

    </form>

</section>

@endsection

@push('scripts')

<script>
    const checkoutForm = document.getElementById('checkout-form');
    const orderButton = document.getElementById('place-order-button');

    // Keep the server's field errors connected to the corresponding inputs.
    checkoutForm.querySelectorAll('.checkout-field .checkout-error').forEach(error => {
        const field = error.parentElement.querySelector('input, textarea');
        error.id = field.id + '-error';
        field.setAttribute('aria-invalid', 'true');
        field.setAttribute('aria-describedby', error.id);
        field.addEventListener('input', () => {
            field.removeAttribute('aria-invalid');
            field.removeAttribute('aria-describedby');
            error.hidden = true;
        }, { once: true });
    });
    checkoutForm.querySelector('[aria-invalid]')?.focus();

    let isSubmitting = false;

    checkoutForm.addEventListener('submit', function (event) {

        if (isSubmitting) {
            event.preventDefault();
            return;
        }

        isSubmitting = true;

        orderButton.disabled = true;
        orderButton.textContent = 'Đang xử lý đơn hàng...';
    });

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            isSubmitting = false;
            orderButton.disabled = @json(!$cart['can_checkout']);
            orderButton.textContent = 'Đặt hàng';
        }
    });
</script>

@endpush
