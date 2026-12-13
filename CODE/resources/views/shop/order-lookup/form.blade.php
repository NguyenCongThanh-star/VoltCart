@extends('layouts.app')

{{-- M-01 guest order lookup: the form. Backend: Shop\OrderLookupController, guide: DOCUMENTATION/guides/ORDER_LOOKUP.md --}}

@section('title', 'Tra cứu đơn hàng - VoltCart')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/account.css') }}">
@endpush

@section('content')
<section class="account-section">
    <div class="site-container">
        <div class="account-card lookup-card">
            <div class="account-header">
                <div>
                    <h1>Tra cứu đơn hàng</h1>
                    <p class="account-subtitle">
                        Dành cho đơn đặt không cần tài khoản. Nhập mã đơn và email bạn đã dùng khi đặt hàng.
                    </p>
                </div>
            </div>

            <form action="{{ route('order-lookup.store') }}" method="POST" class="profile-form" novalidate>
                @csrf

                <div class="form-group">
                    <label for="order_code">Mã đơn hàng *</label>
                    <input
                        type="text"
                        id="order_code"
                        name="order_code"
                        value="{{ old('order_code') }}"
                        placeholder="VC-20261213-0001"
                        maxlength="30"
                        autocomplete="off"
                        required
                        class="@error('order_code') is-invalid @enderror">
                    @error('order_code')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email đặt hàng *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        maxlength="255"
                        autocomplete="email"
                        required
                        class="@error('email') is-invalid @enderror">
                    @error('email')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <button type="submit" class="btn-primary-account">Tra cứu</button>
                </div>
            </form>

            <p class="account-subtitle lookup-note">
                Bạn có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a> để xem mọi đơn trong Lịch sử đơn hàng.
            </p>
        </div>
    </div>
</section>
@endsection
