<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản trị') - VoltCart Admin</title>
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/voltcart-64.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/voltcart-180.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('styles')
</head>
<body class="admin-body">
    @php
        // [route of the link, routes that mark it active, label]
        $menu = [
            ['admin.dashboard', 'admin.dashboard', 'Tổng quan'],
            ['admin.categories.index', 'admin.categories.*', 'Danh mục'],
            ['admin.products.index', 'admin.products.*', 'Sản phẩm'],
            ['admin.orders.index', 'admin.orders.*', 'Đơn hàng'],
            ['admin.customers.index', 'admin.customers.*', 'Khách hàng'],
            ['admin.chat.index', 'admin.chat.*', 'Tin nhắn'],
            ['admin.coupons.index', 'admin.coupons.*', 'Mã giảm giá'],
            ['admin.reports.revenue', 'admin.reports.revenue', 'Doanh thu'],
            ['admin.reports.low-stock', 'admin.reports.low-stock', 'Sắp hết hàng'],
        ];
    @endphp

    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="brand admin-brand" href="{{ route('admin.dashboard') }}">
                <x-brand-icon class="brand-icon" />
                <span>VoltCart Admin</span>
            </a>

            <nav class="admin-nav" aria-label="Menu quản trị">
                @foreach ($menu as [$routeName, $activeWhen, $label])
                    <a href="{{ route($routeName) }}" @class(['is-active' => request()->routeIs($activeWhen)])>{{ $label }}</a>
                @endforeach
            </nav>

            <div class="admin-sidebar-footer">
                <span class="admin-user">{{ auth()->user()->name }}</span>
                <a href="{{ route('home') }}">Xem cửa hàng</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">Đăng xuất</button>
                </form>
            </div>
        </aside>

        <main class="admin-main">
            <header class="admin-page-header">
                <h1>@yield('heading')</h1>
                @yield('actions')
            </header>

            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error" role="alert">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
