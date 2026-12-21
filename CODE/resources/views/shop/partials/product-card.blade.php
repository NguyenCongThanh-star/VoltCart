
@php
    $placeholder = match ($product->category?->slug) {
        'laptops' => 'images/products/laptop-placeholder.svg',
        'accessories' => 'images/products/earbuds-placeholder.svg',
        default => 'images/products/phone-placeholder.svg',
    };
@endphp

<article class="product-card">
    <div class="product-image">
        @if ($product->is_featured)
            <span class="product-label">Nổi bật</span>
        @endif

        <a href="{{ route('products.show', $product->slug) }}">
            <img
                src="{{ $product->image_url ?: asset($placeholder) }}"
                alt="{{ $product->name }}"
                width="320"
                height="220"
                loading="lazy"
            >
        </a>
    </div>

    <div class="product-info">
        <div class="card-meta">
            <p class="product-category">
                {{ $product->category?->name }}
                @if ($product->brand)
                    <span>{{ $product->brand->name }}</span>
                @endif
            </p>
            @if ($product->stock > 0)
                <p class="stock-status in-stock">Còn hàng</p>
            @else
                <p class="stock-status out-of-stock">Hết hàng</p>
            @endif
        </div>

        <h3><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>

        @if ($product->ram_gb || $product->storage_gb)
            <p class="product-spec">
                @if ($product->ram_gb)
                    <span>RAM {{ $product->ram_gb }} GB</span>
                @endif
                @if ($product->storage_gb)
                    <span>Bộ nhớ {{ $product->storageLabel() }}</span>
                @endif
            </p>
        @endif

        <div class="product-prices">
            @foreach (['guest' => 'Giá khách', 'member' => 'Giá thành viên'] as $type => $label)
                <p @class([$type.'-price', 'product-current-price' => $type === $priceType])>
                    {{ $label }}
                    <strong>{{ number_format($product->{$type.'_price'}, 0, ',', '.') }} ₫</strong>
                </p>
            @endforeach
        </div>

        <div class="card-actions">
            <a class="product-detail-link" href="{{ route('products.show', $product->slug) }}">Xem sản phẩm</a>
            <button type="button" class="quick-cart" data-id="{{ $product->id }}"
                    aria-label="Thêm {{ $product->name }} vào giỏ hàng" title="Thêm vào giỏ hàng"
                    @disabled($product->stock <= 0)>
                <x-shop-icon name="cart" />
            </button>
        </div>
    </div>
</article>
