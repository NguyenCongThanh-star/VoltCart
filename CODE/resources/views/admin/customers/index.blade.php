@extends('layouts.admin')

@section('title', 'Khách hàng')
@section('heading', 'Khách hàng')

@section('content')
    <form action="{{ route('admin.customers.index') }}" method="GET" class="admin-toolbar" role="search">
        <input type="search" name="q" value="{{ $q }}" class="form-control"
               placeholder="Tên, email hoặc số điện thoại" aria-label="Tìm khách hàng">
        <button type="submit" class="btn btn-primary">Tìm</button>
        @if ($q !== '')
            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline">Xoá tìm kiếm</a>
        @endif
    </form>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Khách hàng</th>
                    <th>Số điện thoại</th>
                    <th>Ngày đăng ký</th>
                    <th class="text-right">Đơn hàng</th>
                    <th>Trạng thái</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>
                            <strong>{{ $customer->name }}</strong>
                            <div class="text-muted">{{ $customer->email }}</div>
                        </td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $customer->created_at?->format('d/m/Y') }}</td>
                        <td class="text-right">{{ $customer->orders_count }}</td>
                        <td>
                            @if ($customer->isLocked())
                                <span class="badge badge--off">Đã khoá</span>
                            @else
                                <span class="badge badge--on">Hoạt động</span>
                            @endif
                        </td>
                        <td>
                            <div class="admin-actions">
                                <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-outline btn-sm">Xem</a>
                                @include('admin.customers.partials.toggle', ['customer' => $customer])
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="admin-empty">Không có khách hàng nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $customers->links('pagination::default') }}
@endsection
