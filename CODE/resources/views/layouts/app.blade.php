
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="description" content="VoltCart - cửa hàng điện thoại, laptop và phụ kiện công nghệ.">

    <title>@yield('title', 'VoltCart - Technology for Everyone')</title>
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/voltcart-64.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/voltcart-180.png') }}">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/storefront.css') }}">
    @php
        $showChat = !auth()->user()?->isAdmin() && !request()->routeIs('login', 'register');
    @endphp
    @if ($showChat)
        <link rel="stylesheet" href="{{ asset('css/chat.css') }}">
    @endif

    @stack('styles')
</head>

<body>

    <div class="topbar">
        <div class="site-container topbar-content">
            <span>VoltCart - Technology for Everyone</span>

            <div>
                {{-- An administrator's account page is the admin area, not the customer profile. --}}
                <a href="{{ match (true) {
                    ! auth()->check() => route('login'),
                    auth()->user()->isAdmin() => route('admin.dashboard'),
                    default => route('account.profile.edit'),
                } }}">
                    Tài khoản
                </a>

                <a href="mailto:support@voltcart.com">
                    Hỗ trợ: support@voltcart.com
                </a>
            </div>
        </div>
    </div>

    <header class="main-header">
        <div class="site-container main-header-content">

            <a class="brand"
               href="{{ route('home') }}"
               aria-label="VoltCart - Trang chủ">

                <x-brand-icon class="brand-icon" />
                <span>VoltCart</span>
            </a>

            <form class="search-form"
                  action="{{ route('products.index') }}"
                  method="GET"
                  role="search">

                <input
                    type="search"
                    name="q"
                    value="{{ is_string(request('q')) ? request('q') : '' }}"
                    placeholder="Tìm sản phẩm, hãng…"
                    aria-label="Tìm kiếm sản phẩm"
                >

                <button type="submit">
                    Tìm kiếm
                </button>

            </form>

            <div class="header-actions">

                @auth

                    <div class="header-account">

                        {{-- Administrators who open the shop get a way back to /admin. --}}
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="admin-return-link">
                                Trang quản trị
                            </a>
                        @else
                            <a href="{{ route('account.orders.index') }}">
                                <x-shop-icon name="orders" /> Đơn hàng
                            </a>
                        @endif

                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('account.profile.edit') }}"
                           class="account-name"
                           title="{{ auth()->user()->name }}">

                            <x-shop-icon name="user" /> Xin chào, {{ auth()->user()->name }}

                        </a>

                        <form action="{{ route('logout') }}"
                              method="POST"
                              class="logout-form">

                            @csrf

                            <button type="submit"
                                    class="logout-button">
                                Đăng xuất
                            </button>

                        </form>

                    </div>

                @else

                    <a href="{{ route('login') }}">
                        <x-shop-icon name="user" /> Đăng nhập
                    </a>

                @endauth

                <a href="{{ route('cart.index') }}">
                    <x-shop-icon name="cart" /> Giỏ hàng (<span id="cart-count">{{ $cartCount ?? 0 }}</span>)
                </a>

            </div>

        </div>
    </header>

    <nav class="main-nav" aria-label="Danh mục chính">
        <div class="site-container nav-content">

            @php
                $activeCategories = (array) request('category', []);
            @endphp

            <a href="{{ route('home') }}"
               @class(['is-active' => request()->routeIs('home')])>
                <x-shop-icon name="home" /> Trang chủ
            </a>

            <a href="{{ route('products.index', ['category' => 'smartphones']) }}"
               @class(['is-active' => in_array('smartphones', $activeCategories, true)])>
                <x-shop-icon name="smartphones" /> Điện thoại
            </a>

            <a href="{{ route('products.index', ['category' => 'laptops']) }}"
               @class(['is-active' => in_array('laptops', $activeCategories, true)])>
                <x-shop-icon name="laptops" /> Laptop
            </a>

            <a href="{{ route('products.index', ['category' => 'accessories']) }}"
               @class(['is-active' => in_array('accessories', $activeCategories, true)])>
                <x-shop-icon name="accessories" /> Phụ kiện
            </a>

            <a href="{{ route('products.index') }}"
               @class([
                   'is-active' => request()->routeIs('products.index')
                   && empty($activeCategories)
               ])>
                <x-shop-icon name="grid" /> <span>Tất cả<span class="nav-products-label"> sản phẩm</span></span>
            </a>

        </div>
    </nav>

    <main>
        {{-- Messages after a redirect (e.g. "your guest cart was merged" after logging in).
             The login, profile and cart pages show them in their own place. --}}
        @unless (request()->routeIs('login', 'account.profile.*', 'cart.index'))
            @foreach (['status' => 'alert-success', 'error' => 'alert-error'] as $key => $class)
                @if (session($key))
                    <div class="site-container">
                        <div class="alert {{ $class }} flash-message" role="{{ $key === 'error' ? 'alert' : 'status' }}">{{ session($key) }}</div>
                    </div>
                @endif
            @endforeach
        @endunless

        @yield('content')
    </main>

    <footer class="footer">

        <div class="footer-content">

            <div>
                <h2 class="footer-brand"><x-brand-icon class="brand-icon" /> VoltCart</h2>
                <p>Technology for Everyone</p>
                <p>Công nghệ phù hợp cho học tập và công việc.</p>
            </div>

            <div>
                <h3>Về VoltCart</h3>

                <p>
                    <a href="{{ route('home') }}">Trang chủ</a>
                </p>

                <p>
                    <a href="{{ route('products.index') }}">Sản phẩm</a>
                </p>
            </div>

            <div>
                <h3>Hỗ trợ khách hàng</h3>
                <p>
                    <a href="{{ route('order-lookup.create') }}">Tra cứu đơn hàng</a>
                </p>
                <p>Hướng dẫn mua hàng</p>
                <p>Chính sách giao hàng</p>
            </div>

            <div>
                <h3>Liên hệ</h3>
                <p>support@voltcart.com</p>
                <p>Ho Chi Minh City, Vietnam</p>
            </div>

        </div>

        <div class="copyright">
            <p>Copyright © 2026 VoltCart. All Rights Reserved.</p>
        </div>

    </footer>

    @if ($showChat)
        @include('shop.partials.chat')
    @endif

    @if (request()->routeIs('home', 'products.index'))
        <div class="cart-notice" data-url="{{ route('cart.items.store') }}" role="status" hidden></div>
        <script src="{{ asset('js/quick-cart.js') }}" defer></script>
    @endif
    @stack('scripts')

</body>
</html>
