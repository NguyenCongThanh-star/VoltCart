
@php
    $selectedCategories = (array) ($filters['category'] ?? []);
    $selectedBrands = (array) ($filters['brand'] ?? []);
    $selectedRam = array_map('intval', (array) ($filters['ram'] ?? []));
@endphp

<form
    id="filter-form"
    action="{{ route('products.index') }}"
    method="GET"
    class="filter-form"
>

    <a href="{{ route('products.index') }}" class="filter-reset">Xóa bộ lọc</a>

    <div class="filter-group">
        <h3>Tìm kiếm</h3>

        <input
            type="search"
            aria-label="Tìm tên sản phẩm, hãng"
            maxlength="100"
            name="q"
            class="filter-search-input"
            placeholder="Tên sản phẩm, hãng..."
            value="{{ $filters['q'] ?? '' }}"
        >
    </div>

    <div class="filter-group">
        <h3>Danh mục</h3>

        @foreach ($categories as $category)
            <label class="filter-option">
                <input
                    type="checkbox"
                    name="category[]"
                    value="{{ $category->slug }}"
                    @checked(in_array($category->slug, $selectedCategories))
                >

                <span>{{ $category->name }}</span>
            </label>
        @endforeach
    </div>

    <details class="filter-group filter-brands" @if ($selectedBrands) open @endif>
        <summary>Thương hiệu ({{ $brands->count() }})</summary>

        @foreach ($brands as $brand)
            <label class="filter-option">
                <input
                    type="checkbox"
                    name="brand[]"
                    value="{{ $brand->slug }}"
                    @checked(in_array($brand->slug, $selectedBrands))
                >

                <span>{{ $brand->name }}</span>
            </label>
        @endforeach
    </details>

    <div class="filter-group">
        <h3>Khoảng giá (₫)</h3>
        <div class="price-sliders" hidden>
            <input type="range" min="0" max="{{ $priceCeiling }}" step="100000" value="0"
                   aria-label="Kéo chọn giá thấp nhất" data-field="min_price">
            <input type="range" min="0" max="{{ $priceCeiling }}" step="100000" value="{{ $priceCeiling }}"
                   aria-label="Kéo chọn giá cao nhất" data-field="max_price">
        </div>

        <div class="price-range-fields">
            <input
                type="number"
                name="min_price"
                aria-label="Giá thấp nhất"
                min="0"
                placeholder="Từ"
                value="{{ $filters['min_price'] ?? '' }}"
            >

            <input
                type="number"
                name="max_price"
                aria-label="Giá cao nhất"
                min="0"
                placeholder="Đến"
                value="{{ $filters['max_price'] ?? '' }}"
            >
        </div>

    </div>

    <div class="filter-group">
        <h3>Dung lượng RAM</h3>

        @foreach ($ramOptions as $ram)
            <label class="filter-option">
                <input
                    type="checkbox"
                    name="ram[]"
                    value="{{ $ram }}"
                    @checked(in_array((int) $ram, $selectedRam))
                >

                <span>{{ $ram }} GB</span>
            </label>
        @endforeach
    </div>

    <div class="filter-actions">
        <button type="submit"
                class="btn btn-primary btn-block">
            Áp dụng bộ lọc
        </button>

    </div>

</form>
