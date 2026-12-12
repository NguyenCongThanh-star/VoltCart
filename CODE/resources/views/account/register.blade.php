
@extends('layouts.app')

@section('title', 'Đăng ký - VoltCart')

@section('content')

<section class="site-container auth-page">

    <nav class="breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a>
        <span>/</span>
        <span>Đăng ký</span>
    </nav>

    <div class="auth-card register-card">

        <div class="auth-heading">
            <x-brand-icon class="auth-logo" />
            <h1>Tạo tài khoản</h1>
            <p>Trở thành thành viên của VoltCart</p>
        </div>

        <div class="auth-benefit">
            Đăng ký thành viên để nhận mức giá ưu đãi
            và theo dõi đơn hàng của bạn.
        </div>

        <form action="{{ route('register') }}"
              method="POST"
              class="auth-form">

            @csrf

            <div class="auth-field">

                <label for="name">Họ và tên</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Nhập họ và tên"
                    autocomplete="name"
                    required
                >

                @error('name')
                    <p class="auth-error">{{ $message }}</p>
                @enderror

            </div>

            <div class="auth-field">

                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Nhập địa chỉ email"
                    autocomplete="email"
                    required
                >

                @error('email')
                    <p class="auth-error">{{ $message }}</p>
                @enderror

            </div>

            <div class="auth-field">

                <label for="phone">Số điện thoại</label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="Nhập số điện thoại"
                    autocomplete="tel"
                >

                @error('phone')
                    <p class="auth-error">{{ $message }}</p>
                @enderror

            </div>

            <div class="auth-field">

                <label for="password">Mật khẩu</label>

                <div class="password-field">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Nhập mật khẩu"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        data-password-target="password"
                        aria-label="Hiện mật khẩu"
                        aria-pressed="false"
                    >
                        Hiện
                    </button>

                </div>

                @error('password')
                    <p class="auth-error">{{ $message }}</p>
                @enderror

            </div>

            <div class="auth-field">

                <label for="password_confirmation">
                    Xác nhận mật khẩu
                </label>

                <div class="password-field">

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Nhập lại mật khẩu"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        data-password-target="password_confirmation"
                        aria-label="Hiện mật khẩu"
                        aria-pressed="false"
                    >
                        Hiện
                    </button>

                </div>

                @error('password_confirmation')
                    <p class="auth-error">{{ $message }}</p>
                @enderror

            </div>

            <button type="submit"
                    class="btn btn-primary btn-block auth-submit">
                Tạo tài khoản
            </button>

        </form>

        <div class="auth-footer">

            <p>
                Đã có tài khoản?
                <a href="{{ route('login') }}">
                    Đăng nhập
                </a>
            </p>

            <a href="{{ route('products.index') }}"
               class="auth-continue">
                Tiếp tục mua sắm
            </a>

        </div>

    </div>

</section>

@endsection

@push('scripts')
    <script src="{{ asset('js/auth.js') }}" defer></script>
@endpush
