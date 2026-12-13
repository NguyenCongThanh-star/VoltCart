
@extends('layouts.app')

@section('title', 'VoltCart - Technology for Everyone')

@section('content')

    <section class="banner" aria-labelledby="banner-title">
        <div class="site-container banner-inner">
            <div class="banner-art">
                <img src="{{ asset('images/legion-r7000p-koi.webp') }}" width="1536" height="1024"
                     fetchpriority="high" alt="Minh họa Lenovo Legion 5 R7000P với tranh cá koi vượt sóng">
            </div>
            <div class="banner-content">
                <div class="banner-brand">
                    <x-brand-icon />
                    VoltCart
                </div>
                <h1 id="banner-title">Công nghệ cho mọi người</h1>
                <div class="banner-links">
                    @foreach ($categories as $category)
                        <a href="{{ route('products.index', ['category' => $category->slug]) }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
                <a href="{{ route('products.index') }}" class="banner-button">
                    Khám phá sản phẩm <span aria-hidden="true">→</span>
                </a>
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
                    $photo = match ($category->slug) {
                        'smartphones' => 'smartphones.jpg',
                        'laptops' => 'laptops.webp',
                        'accessories' => 'accessories.jpg',
                        default => null,
                    };

                    $description = match ($category->slug) {
                        'smartphones' => 'Học tập, công việc và giải trí.',
                        'laptops' => 'Laptop cho học tập và làm việc.',
                        'accessories' => 'Phụ kiện công nghệ hằng ngày.',
                        default => 'Khám phá các sản phẩm công nghệ.',
                    };
                @endphp

                <article class="category-card">
                    <div class="category-photo">
                        @if ($photo)
                            <img src="{{ asset('images/categories/'.$photo) }}"
                                 class="category-photo-{{ $category->slug }}"
                                 width="800" height="{{ $category->slug === 'laptops' ? 800 : 600 }}" alt="" loading="lazy">
                        @else
                            <span aria-hidden="true">📦</span>
                        @endif
                    </div>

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

        <a class="featured-view-all" href="{{ route('products.index') }}">
            Xem tất cả sản phẩm
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m9 5 7 7-7 7"/>
            </svg>
        </a>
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
