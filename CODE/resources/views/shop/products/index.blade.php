
@extends('layouts.app')

@section('title', 'Tất cả sản phẩm - VoltCart')

@section('content')

<section class="site-container listing-page">

    <nav class="breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a>
        <span>/</span>
        <span>Sản phẩm</span>
    </nav>

    <div id="catalog-header">
        @include('shop.partials.catalog-header')
    </div>

    <div class="listing-layout">

        <details class="filter-panel product-filters" open>
            <summary><x-shop-icon name="filter" /> Bộ lọc sản phẩm</summary>
            @include('shop.partials.filters')
        </details>

        <div class="listing-content">
            <div class="listing-toolbar">
                <strong id="product-count" role="status">{{ $products->total() }} sản phẩm</strong>

                <div class="sort-control">
                    <label for="sort">Sắp xếp:</label>
                    <select name="sort" id="sort" form="filter-form">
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
                        <button type="submit" form="filter-form">Sắp xếp</button>
                    </noscript>
                </div>
            </div>

            <div id="product-results">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="active-filters">
                    @if (isset($filters['q']))
                        <button type="button" data-clear="q">Tìm kiếm “{{ $filters['q'] }}”</button>
                    @endif
                    @foreach ($categories->whereIn('slug', $filters['category'] ?? []) as $category)
                        <button type="button" data-clear="category[]" value="{{ $category->slug }}">{{ $category->name }}</button>
                    @endforeach
                    @foreach ($brands->whereIn('slug', $filters['brand'] ?? []) as $brand)
                        <button type="button" data-clear="brand[]" value="{{ $brand->slug }}">{{ $brand->name }}</button>
                    @endforeach
                    @foreach ($filters['ram'] ?? [] as $ram)
                        <button type="button" data-clear="ram[]" value="{{ $ram }}">{{ $ram }} GB RAM</button>
                    @endforeach
                    @isset($filters['min_price'])
                        <button type="button" data-clear="min_price">Từ {{ number_format($filters['min_price'], 0, ',', '.') }} ₫</button>
                    @endisset
                    @isset($filters['max_price'])
                        <button type="button" data-clear="max_price">Đến {{ number_format($filters['max_price'], 0, ',', '.') }} ₫</button>
                    @endisset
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

            </div>
        </div>

    </div>

</section>

@endsection

@push('scripts')
    <script src="{{ asset('js/product-filters.js') }}" defer></script>
@endpush
