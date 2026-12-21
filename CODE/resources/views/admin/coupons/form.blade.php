@extends('layouts.admin')

@php $title = $coupon->exists ? 'Sửa mã '.$coupon->code : 'Thêm mã giảm giá'; @endphp

@section('title', $title)
@section('heading', $title)

@section('actions')
    <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline">← Danh sách</a>
@endsection

@section('content')
    <form method="POST" class="admin-card"
          action="{{ $coupon->exists ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}">
        @csrf
        @if ($coupon->exists)
            @method('PUT')
        @endif

        <div class="admin-form-grid">
            @unless ($coupon->exists)
                <div class="form-group form-group--wide">
                    <label class="form-label" for="code">Mã *</label>
                    <input id="code" name="code" type="text" maxlength="30" required
                           value="{{ old('code') }}" placeholder="VD: VOLT200K"
                           @class(['form-control', 'is-invalid' => $errors->has('code')])>
                    <span class="form-hint">Tự chuyển thành chữ in hoa. Không thể đổi mã sau khi tạo.</span>
                    @error('code') <span class="form-error">{{ $message }}</span> @enderror
                </div>
            @endunless

            <div class="form-group">
                <label class="form-label" for="discount_amount">Số tiền giảm (VND) *</label>
                <input id="discount_amount" name="discount_amount" type="text" inputmode="numeric" data-money required
                       value="{{ old('discount_amount', $coupon->discount_amount) }}"
                       @class(['form-control', 'is-invalid' => $errors->has('discount_amount')])>
                @error('discount_amount') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="min_order_amount">Đơn tối thiểu (VND) *</label>
                <input id="min_order_amount" name="min_order_amount" type="text" inputmode="numeric" data-money required
                       value="{{ old('min_order_amount', $coupon->min_order_amount) }}"
                       @class(['form-control', 'is-invalid' => $errors->has('min_order_amount')])>
                <span class="form-hint">Tạm tính của giỏ phải đạt mức này mới dùng được mã.</span>
                @error('min_order_amount') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <label class="admin-check">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon->is_active))>
            Đang bật (khách có thể dùng mã)
        </label>

        <button type="submit" class="btn btn-primary">Lưu</button>
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('js/money-input.js') }}" defer></script>
@endpush
