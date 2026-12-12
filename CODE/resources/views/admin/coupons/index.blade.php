@extends('layouts.admin')

@section('title', 'Mã giảm giá')
@section('heading', 'Mã giảm giá')

@section('actions')
    <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">+ Thêm mã</a>
@endsection

@section('content')
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã</th>
                    <th class="text-right">Giảm</th>
                    <th class="text-right">Đơn tối thiểu</th>
                    <th class="text-right">Đã dùng</th>
                    <th>Trạng thái</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($coupons as $coupon)
                    <tr>
                        <td><strong>{{ $coupon->code }}</strong></td>
                        <td class="text-right">{{ number_format($coupon->discount_amount, 0, ',', '.') }} ₫</td>
                        <td class="text-right">{{ number_format($coupon->min_order_amount, 0, ',', '.') }} ₫</td>
                        <td class="text-right">{{ $coupon->orders_count }} đơn</td>
                        <td>
                            @if ($coupon->is_active)
                                <span class="badge badge--on">Đang bật</span>
                            @else
                                <span class="badge badge--off">Đã tắt</span>
                            @endif
                        </td>
                        <td>
                            <div class="admin-actions">
                                <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-outline btn-sm">Sửa</a>
                                <form action="{{ route('admin.coupons.toggle', $coupon) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" @class(['btn', 'btn-sm', 'btn-danger' => $coupon->is_active, 'btn-primary' => ! $coupon->is_active])>
                                        {{ $coupon->is_active ? 'Tắt' : 'Bật' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="admin-empty">Chưa có mã giảm giá nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
