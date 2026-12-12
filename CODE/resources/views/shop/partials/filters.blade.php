
@php
    $selectedCategories = (array) ($filters['category'] ?? []);
    $selectedBrands = (array) ($filters['brand'] ?? []);
    $selectedRam = array_map('intval', (array) ($filters['ram'] ?? []));
@endphp

<form
    id="{{ $formId ?? 'filter-form' }}"
    action="{{ route('products.index') }}"
    method="GET"
    class="filter-form"
>

    <input type="hidden" name="sort"
           value="{{ $filters['sort'] ?? 'newest' }}">

    <div class="filter-group">
        <h3>Tìm kiếm</h3>

        <input
            type="search"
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

    <div class="filter-group">
        <h3>Thương hiệu</h3>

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
    </div>

    <div class="filter-group">
        <h3>Khoảng giá</h3>

        <div class="price-range-fields">
            <input
                type="number"
                name="min_price"
                min="0"
                placeholder="Từ"
                value="{{ $filters['min_price'] ?? '' }}"
            >

            <input
                type="number"
                name="max_price"
                min="0"
                placeholder="Đến"
                value="{{ $filters['max_price'] ?? '' }}"
            >
        </div>

        @error('min_price')
            <p class="filter-error">{{ $message }}</p>
        @enderror

        @error('max_price')
            <p class="filter-error">{{ $message }}</p>
        @enderror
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

        <a href="{{ route('products.index') }}"
           class="btn btn-outline btn-block">
            Xóa bộ lọc
        </a>
    </div>

</form>
