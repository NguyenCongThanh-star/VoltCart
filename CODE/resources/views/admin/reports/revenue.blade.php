@extends('layouts.admin')

{{-- Q-11 revenue report. Receives $from, $to (CarbonImmutable), $days, $group, $groups, $totalOrders, $totalRevenue. --}}

@section('title', 'Báo cáo doanh thu')
@section('heading', 'Báo cáo doanh thu')

@section('content')
    <form action="{{ route('admin.reports.revenue') }}" method="GET" class="admin-toolbar">
        <label>Từ ngày
            <input type="date" name="from" value="{{ old('from', $from->toDateString()) }}" max="{{ today()->toDateString() }}" class="form-control">
        </label>
        <label>Đến ngày
            <input type="date" name="to" value="{{ old('to', $to->toDateString()) }}" class="form-control">
        </label>
        <label>Nhóm
            <select name="group" class="form-control">
                @foreach ($groups as $value => $text)
                    <option value="{{ $value }}" @selected($group === $value)>{{ $text }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit" class="btn btn-primary">Xem</button>
    </form>

    @if ($errors->any())
        <div class="alert alert-error" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="stat-grid">
        <div class="stat-card">
            <span>Khoảng thời gian</span>
            <strong class="stat-small">{{ $from->format('d/m/Y') }} – {{ $to->format('d/m/Y') }}</strong>
        </div>
        <div class="stat-card">
            <span>Đơn hoàn thành</span>
            <strong>{{ number_format($totalOrders, 0, ',', '.') }}</strong>
        </div>
        <div class="stat-card">
            <span>Doanh thu</span>
            <strong>{{ number_format($totalRevenue, 0, ',', '.') }} ₫</strong>
        </div>
    </div>

    <p class="text-muted">
        Chỉ tính đơn ở trạng thái "Hoàn thành". Doanh thu của một đơn = tạm tính − giảm giá + phí giao hàng,
        tính theo ngày đặt đơn.
    </p>

    <section class="admin-card">
        @include('admin.reports.partials.days-table', ['days' => $days])
    </section>
@endsection
