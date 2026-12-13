
@extends('layouts.app')

@section('title', 'Đăng nhập - VoltCart')

@section('content')

<section class="site-container auth-page">

    <nav class="breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a>
        <span>/</span>
        <span>Đăng nhập</span>
    </nav>

    <div class="auth-card">

        <div class="auth-heading">
            <x-brand-icon class="auth-logo" />
            <h1>Đăng nhập</h1>
            <p>Chào mừng bạn trở lại VoltCart</p>
        </div>

        @if (session('status'))
            <div class="auth-alert auth-success">
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('login') }}"
              method="POST"
              class="auth-form">

            @csrf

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
                    autofocus
                >

                @error('email')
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
                        autocomplete="current-password"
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

            <label class="remember-option">

                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    @checked(old('remember'))
                >

                <span>Ghi nhớ đăng nhập</span>

            </label>

            <button type="submit"
                    class="btn btn-primary btn-block auth-submit">
                Đăng nhập
            </button>

        </form>

        <div class="auth-footer">

            <p>
                Chưa có tài khoản?
                <a href="{{ route('register') }}">
                    Đăng ký ngay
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
