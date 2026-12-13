@extends('layouts.admin')

@section('title', 'Đơn hàng')
@section('heading', 'Đơn hàng')

@section('content')
    <form action="{{ route('admin.orders.index') }}" method="GET" class="admin-toolbar" role="search">
        <input type="search" name="q" value="{{ $q }}" class="form-control"
               placeholder="Mã đơn, email hoặc số điện thoại" aria-label="Tìm đơn hàng">
        <select name="status" class="form-control" aria-label="Lọc theo trạng thái">
            <option value="">Tất cả trạng thái</option>
            @foreach ($statusLabels as $value => $label)
                <option value="{{ $value }}" @selected($selectedStatus === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Lọc</button>
        @if ($q !== '' || $selectedStatus)
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline">Xoá bộ lọc</a>
        @endif
    </form>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Ngày đặt</th>
                    <th>Khách hàng</th>
                    <th class="text-right">Số lượng</th>
                    <th class="text-right">Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td><strong>{{ $order->code }}</strong></td>
                        <td>{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                        <td>
                            {{ $order->customer_name }}
                            <div class="text-muted">{{ $order->customer_email }} · {{ $order->customer_phone }}</div>
                        </td>
                        <td class="text-right">{{ $order->items->sum('quantity') }}</td>
                        <td class="text-right">{{ number_format($order->total(), 0, ',', '.') }} ₫</td>
                        <td><span class="badge badge--{{ $order->status }}">{{ $statusLabels[$order->status] ?? $order->status }}</span></td>
                        <td class="text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline btn-sm">Xem</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="admin-empty">Không có đơn hàng nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $orders->links('pagination::default') }}
@endsection
