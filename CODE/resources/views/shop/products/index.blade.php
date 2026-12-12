
@extends('layouts.app')

@section('title', 'Tất cả sản phẩm - VoltCart')

@section('content')

<section class="site-container listing-page">

    <nav class="breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a>
        <span>/</span>
        <span>Sản phẩm</span>
    </nav>

    <div class="listing-heading">
        <h1>Tất cả sản phẩm</h1>

        <p class="text-muted">
            Khám phá điện thoại, laptop và phụ kiện công nghệ.
        </p>
    </div>

    <div class="listing-layout">

        <aside class="filter-panel desktop-filter">

            <h2 class="card-title">Bộ lọc sản phẩm</h2>

            @include('shop.partials.filters', [
                'formId' => 'filter-form-desktop'
            ])

        </aside>

        <main class="listing-content">

            <details class="mobile-filter">

                <summary>Bộ lọc sản phẩm</summary>

                @include('shop.partials.filters', [
                    'formId' => 'filter-form-mobile'
                ])

            </details>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="listing-toolbar">

                <div>
                    <strong>{{ $products->total() }}</strong>
                    sản phẩm

                    @if (!empty($filters['q']))
                        <p class="search-result-text">
                            Kết quả tìm kiếm:
                            "{{ $filters['q'] }}"
                        </p>
                    @endif
                </div>

                <form
                    action="{{ route('products.index') }}"
                    method="GET"
                    class="sort-control"
                >

                    @if (!empty($filters['q']))
                        <input
                            type="hidden"
                            name="q"
                            value="{{ $filters['q'] }}"
                        >
                    @endif

                    @foreach ((array) ($filters['category'] ?? []) as $category)
                        <input
                            type="hidden"
                            name="category[]"
                            value="{{ $category }}"
                        >
                    @endforeach

                    @foreach ((array) ($filters['brand'] ?? []) as $brand)
                        <input
                            type="hidden"
                            name="brand[]"
                            value="{{ $brand }}"
                        >
                    @endforeach

                    @foreach ((array) ($filters['ram'] ?? []) as $ram)
                        <input
                            type="hidden"
                            name="ram[]"
                            value="{{ $ram }}"
                        >
                    @endforeach

                    @if (isset($filters['min_price']))
                        <input
                            type="hidden"
                            name="min_price"
                            value="{{ $filters['min_price'] }}"
                        >
                    @endif

                    @if (isset($filters['max_price']))
                        <input
                            type="hidden"
                            name="max_price"
                            value="{{ $filters['max_price'] }}"
                        >
                    @endif

                    <label for="sort">Sắp xếp:</label>

                    <select
                        name="sort"
                        id="sort"
                        onchange="this.form.submit()"
                    >
                        <option value="newest"
                            @selected($filters['sort'] === 'newest')>
                            Mới nhất
                        </option>

                        <option value="price-asc"
                            @selected($filters['sort'] === 'price-asc')>
                            Giá thấp đến cao
                        </option>

                        <option value="price-desc"
                            @selected($filters['sort'] === 'price-desc')>
                            Giá cao đến thấp
                        </option>
                    </select>

                    <noscript>
                        <button type="submit">Sắp xếp</button>
                    </noscript>

                </form>

            </div>

            @if ($products->isEmpty())

                <div class="empty-products">

                    <span class="empty-products-icon">🔍</span>

                    <h2>Không tìm thấy sản phẩm</h2>

                    <p>
                        Hãy thử từ khóa khác hoặc thay đổi bộ lọc.
                    </p>

                    <a href="{{ route('products.index') }}"
                       class="btn btn-primary">
                        Xem tất cả sản phẩm
                    </a>

                </div>

            @else

                <div class="product-grid listing-grid">

                    @foreach ($products as $product)

                        @include('shop.partials.product-card', [
                            'product' => $product
                        ])

                    @endforeach

                </div>

                @if ($products->hasPages())

                    <nav class="pagination"
                         aria-label="Phân trang sản phẩm">

                        @if ($products->onFirstPage())

                            <span class="pagination-link is-disabled">
                                Trước
                            </span>

                        @else

                            <a class="pagination-link"
                               href="{{ $products->previousPageUrl() }}">
                                Trước
                            </a>

                        @endif

                        @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)

                            @if ($page === $products->currentPage())

                                <span
                                    class="pagination-link is-current"
                                    aria-current="page"
                                >
                                    {{ $page }}
                                </span>

                            @else

                                <a class="pagination-link"
                                   href="{{ $url }}">
                                    {{ $page }}
                                </a>

                            @endif

                        @endforeach

                        @if ($products->hasMorePages())

                            <a class="pagination-link"
                               href="{{ $products->nextPageUrl() }}">
                                Sau
                            </a>

                        @else

                            <span class="pagination-link is-disabled">
                                Sau
                            </span>

                        @endif

                    </nav>

                @endif

            @endif

        </main>

    </div>

</section>

@endsection
