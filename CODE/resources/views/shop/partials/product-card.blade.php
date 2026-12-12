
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
        <p class="product-category">
            {{ $product->category?->name }}
        </p>

        <h3>{{ $product->name }}</h3>

        <p class="product-spec">
            {{ $product->brand?->name }}

            @if ($product->ram_gb)
                | RAM: {{ $product->ram_gb }}GB
            @endif

            @if ($product->storage_gb)
                | Bộ nhớ: {{ $product->storage_gb }}GB
            @endif
        </p>

        <div class="product-prices">
            <p class="product-current-price">
                {{ number_format($product->price, 0, ',', '.') }} ₫
            </p>

            <p class="guest-price">
                Giá khách:
                {{ number_format($product->guest_price, 0, ',', '.') }} ₫
            </p>

            <p class="member-price">
                Giá thành viên:
                {{ number_format($product->member_price, 0, ',', '.') }} ₫
            </p>
        </div>

        @if ($product->stock > 0)
            <p class="stock-status in-stock">Còn hàng</p>
        @else
            <p class="stock-status out-of-stock">Hết hàng</p>
        @endif

        <a
            class="product-detail-link"
            href="{{ route('products.show', $product->slug) }}"
        >
            Xem sản phẩm
        </a>
    </div>
</article>
