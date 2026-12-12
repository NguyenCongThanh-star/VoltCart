@extends('layouts.admin')

@section('title', $customer->name)
@section('heading', $customer->name)

@section('actions')
    <a href="{{ route('admin.customers.index') }}" class="btn btn-outline">← Danh sách</a>
@endsection

@section('content')
    <div class="admin-card">
        <dl class="admin-details">
            <div>
                <dt>Email</dt>
                <dd>{{ $customer->email }}</dd>
            </div>
            <div>
                <dt>Số điện thoại</dt>
                <dd>{{ $customer->phone ?? '—' }}</dd>
            </div>
            <div>
                <dt>Địa chỉ</dt>
                <dd>{{ $customer->address ?? '—' }}</dd>
            </div>
            <div>
                <dt>Ngày đăng ký</dt>
                <dd>{{ $customer->created_at?->format('d/m/Y H:i') }}</dd>
            </div>
            <div>
                <dt>Trạng thái</dt>
                <dd>
                    @if ($customer->isLocked())
                        <span class="badge badge--off">Đã khoá</span>
                    @else
                        <span class="badge badge--on">Hoạt động</span>
                    @endif
                </dd>
            </div>
        </dl>

        <div class="admin-toolbar" style="margin-top: var(--space-4)">
            @include('admin.customers.partials.toggle', ['customer' => $customer])
        </div>
    </div>

    <h2 class="card-title">Đơn hàng ({{ $orders->count() }})</h2>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Ngày đặt</th>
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
                        <td class="text-right">{{ number_format($order->total(), 0, ',', '.') }} ₫</td>
                        <td><span class="badge badge--{{ $order->status }}">{{ $statusLabels[$order->status] ?? $order->status }}</span></td>
                        <td class="text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline btn-sm">Xem</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="admin-empty">Khách hàng chưa có đơn hàng nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
