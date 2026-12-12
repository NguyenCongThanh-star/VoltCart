
@extends('layouts.app')

@section('title', 'VoltCart - Technology for Everyone')

@section('content')

    <section class="site-container banner">
        <div class="banner-content">
            <p class="banner-label">
                VOLTCART TECHNOLOGY STORE
            </p>

            <h1>Nâng cấp trải nghiệm công nghệ của bạn</h1>

            <p>
                Khám phá điện thoại, laptop và phụ kiện phù hợp
                với nhu cầu học tập và làm việc.
                Tìm sản phẩm theo thương hiệu, mức giá và cấu hình bạn cần.
            </p>

            <div class="hero-actions">
                <a href="{{ route('products.index') }}"
                   class="banner-button">
                    Khám phá sản phẩm
                </a>

                <span>Mua hàng không cần đăng ký tài khoản</span>
            </div>
        </div>

        <div class="hero-visual" aria-hidden="true">
            <div class="hero-glow"></div>

            <div class="laptop-illustration">
                <div class="laptop-display">
                    <div class="display-topline">
                        <span>VOLTCART</span>
                        <span>● ● ●</span>
                    </div>

                    <div class="display-content">
                        <p>TECHNOLOGY FOR EVERYONE</p>
                        <h2>Find the right device.</h2>
                        <span>
                            Smartphones · Laptops · Accessories
                        </span>
                    </div>
                </div>

                <div class="laptop-base"></div>
            </div>

            <div class="hero-note">
                <span class="note-dot"></span>

                <div>
                    <strong>Member Price</strong>
                    <p>Ưu đãi dành cho thành viên</p>
                </div>
            </div>
        </div>
    </section>

    <section class="site-container category-section">
        <div class="section-heading">
            <div>
                <p class="brand-subtitle">SHOP BY CATEGORY</p>
                <h2 class="section-title">Danh mục sản phẩm</h2>
            </div>

            <a href="{{ route('products.index') }}">
                Xem tất cả →
            </a>
        </div>

        <div class="category-grid">
            @forelse ($categories as $category)

                @php
                    $icon = match ($category->slug) {
                        'smartphones' => '📱',
                        'laptops' => '💻',
                        'accessories' => '🎧',
                        default => '📦',
                    };

                    $description = match ($category->slug) {
                        'smartphones' => 'Học tập, công việc và giải trí.',
                        'laptops' => 'Laptop cho học tập và làm việc.',
                        'accessories' => 'Phụ kiện công nghệ hằng ngày.',
                        default => 'Khám phá các sản phẩm công nghệ.',
                    };
                @endphp

                <article class="category-card">
                    <span class="category-icon" aria-hidden="true">
                        {{ $icon }}
                    </span>

                    <h3>{{ $category->name }}</h3>

                    <p>{{ $description }}</p>

                    <a href="{{ route('products.index', [
                        'category' => $category->slug
                    ]) }}">
                        Xem sản phẩm →
                    </a>
                </article>

            @empty
                <p class="text-muted">
                    Chưa có danh mục sản phẩm.
                </p>
            @endforelse
        </div>
    </section>

    <section class="site-container product-section">
        <div class="section-heading">
            <div>
                <p class="brand-subtitle">FEATURED PRODUCTS</p>
                <h2 class="section-title">Sản phẩm nổi bật</h2>
            </div>

            <a href="{{ route('products.index') }}">
                Xem tất cả →
            </a>
        </div>

        @if ($featured->isEmpty())
            <div class="alert alert-info">
                Chưa có sản phẩm nổi bật.
            </div>
        @else
            <div class="product-grid">
                @foreach ($featured as $product)
                    @include('shop.partials.product-card', [
                        'product' => $product
                    ])
                @endforeach
            </div>
        @endif
    </section>

    <section class="site-container home-benefits">
        <div class="home-benefit">
            <h3>Mua hàng dễ dàng</h3>
            <p>Không cần đăng ký tài khoản để đặt hàng.</p>
        </div>

        <div class="home-benefit">
            <h3>Giá thành viên</h3>
            <p>Ưu đãi dành riêng cho khách hàng thành viên.</p>
        </div>

        <div class="home-benefit">
            <h3>Thông tin rõ ràng</h3>
            <p>Thông số, giá và tình trạng kho minh bạch.</p>
        </div>
    </section>
    
@endsection
