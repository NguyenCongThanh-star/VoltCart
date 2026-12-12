@extends('layouts.app')

@section('title', 'Hồ sơ cá nhân - VoltCart')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/account.css') }}">
@endpush

@section('content')
<section class="account-section">
    <div class="site-container">
        <div class="account-layout">
            <aside class="account-sidebar" aria-label="Menu tài khoản">
                <div class="account-user-box">
                    <div class="account-user-name">{{ $user->name }}</div>
                    <div class="account-user-email">{{ $user->email }}</div>
                </div>
                <nav class="account-nav">
                    <a href="{{ route('account.profile.edit') }}" class="is-active">Hồ sơ cá nhân</a>
                    <a href="{{ route('account.orders.index') }}">Lịch sử đơn hàng</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-btn">Đăng xuất</button>
                    </form>
                </nav>
            </aside>

            <div class="account-card">
                <div class="account-header">
                    <div>
                        <h1>Hồ sơ cá nhân</h1>
                        <p class="account-subtitle">Thông tin này sẽ được điền sẵn khi bạn đặt hàng tại VoltCart.</p>
                    </div>
                </div>

                @if (session('status'))
                    <div class="account-alert account-alert--success" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="account-alert account-alert--error" role="alert">
                        Vui lòng kiểm tra lại các thông tin bên dưới.
                    </div>
                @endif

                <form action="{{ route('account.profile.update') }}" method="POST" class="profile-form" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="name">Họ và tên *</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            required
                            class="@error('name') is-invalid @enderror">
                        @error('name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            class="@error('email') is-invalid @enderror">
                        @error('email')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone">Số điện thoại</label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="{{ old('phone', $user->phone) }}"
                            placeholder="Ví dụ: 0912345678"
                            class="@error('phone') is-invalid @enderror">
                        <span class="field-hint">10 chữ số, bắt đầu bằng số 0.</span>
                        @error('phone')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="address">Địa chỉ giao hàng</label>
                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố"
                            class="@error('address') is-invalid @enderror">{{ old('address', $user->address) }}</textarea>
                        @error('address')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="current_password">Mật khẩu hiện tại</label>
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            autocomplete="current-password"
                            class="@error('current_password') is-invalid @enderror">
                        <span class="field-hint">Chỉ cần khi đổi email.</span>
                        @error('current_password')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <button type="submit" class="btn-primary-account">Lưu thay đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
