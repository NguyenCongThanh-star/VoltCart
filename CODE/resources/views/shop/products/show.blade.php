
@extends('layouts.app')

@section('title', $product->name . ' - VoltCart')

@section('content')

@php
    $placeholder = match ($product->category?->slug) {
        'laptops' => 'images/products/laptop-placeholder.svg',
        'accessories' => 'images/products/earbuds-placeholder.svg',
        default => 'images/products/phone-placeholder.svg',
    };
@endphp

<section class="site-container detail-page">

    <nav class="breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a>
        <span>/</span>
        <a href="{{ route('products.index') }}">Sản phẩm</a>
        <span>/</span>
        <span>{{ $product->name }}</span>
    </nav>

    <div class="detail-layout">

        <div class="detail-gallery">

            <div class="detail-main-image">
                <img
                    id="main-product-image"
                    src="{{ $product->image_url ?: asset($placeholder) }}"
                    alt="{{ $product->name }}"
                >
            </div>

            @if ($product->images->count() > 1)
                <div class="detail-thumbnails">

                    @foreach ($product->images as $image)
                        <button
                            type="button"
                            class="detail-thumbnail"
                            data-image="{{ asset('storage/' . $image->path) }}"
                        >
                            <img
                                src="{{ asset('storage/' . $image->path) }}"
                                alt="{{ $image->alt_text ?: $product->name }}"
                            >
                        </button>
                    @endforeach

                </div>
            @endif

        </div>

        <div class="detail-info">

            <p class="product-category">
                {{ $product->category?->name }}
            </p>

            <h1>{{ $product->name }}</h1>

            <p class="detail-brand">
                Thương hiệu:
                <strong>
                    {{ $product->brand?->name ?? 'Đang cập nhật' }}
                </strong>
            </p>

            @if ($product->stock > 0)
                <span class="detail-stock in-stock">
                    Còn hàng
                </span>
            @else
                <span class="detail-stock out-of-stock">
                    Hết hàng
                </span>
            @endif

            <div class="detail-price-box">

                <div class="detail-price-row">
                    <span>Giá khách</span>
                    <strong>
                        {{ number_format($product->guest_price, 0, ',', '.') }} ₫
                    </strong>
                </div>

                <div class="detail-price-row member">
                    <span>Giá thành viên</span>
                    <strong>
                        {{ number_format($product->member_price, 0, ',', '.') }} ₫
                    </strong>
                </div>

                <div class="detail-current-price">
                    <span>Giá áp dụng cho bạn</span>
                    <strong>
                        {{ number_format($product->price, 0, ',', '.') }} ₫
                    </strong>
                </div>

            </div>

            <div class="detail-basic-specs">

                @if ($product->ram_gb)
                    <p>
                        <strong>RAM:</strong>
                        {{ $product->ram_gb }} GB
                    </p>
                @endif

                @if ($product->storage_gb)
                    <p>
                        <strong>Bộ nhớ:</strong>
                        {{ $product->storage_gb }} GB
                    </p>
                @endif

                @if ($product->screen_size)
                    <p>
                        <strong>Màn hình:</strong>
                        {{ $product->screen_size }}
                    </p>
                @endif

                <p>
                    <strong>Tồn kho:</strong>
                    {{ $product->stock }}
                </p>

            </div>

            <div class="detail-actions">

                <button
                    type="button"
                    class="btn btn-primary btn-block"
                    id="add-to-cart"
                    data-product-id="{{ $product->id }}"
                    data-url="{{ route('cart.items.store') }}"
                    @disabled($product->stock <= 0)
                >
                    {{ $product->stock > 0
                        ? 'Thêm vào giỏ hàng'
                        : 'Hết hàng' }}
                </button>

                <a href="{{ route('products.index') }}"
                   class="btn btn-outline btn-block">
                    Tiếp tục mua sắm
                </a>

            </div>

            <div id="cart-message" role="status" hidden></div>

        </div>

    </div>

    <section class="detail-description card">

        <h2 class="card-title">Mô tả sản phẩm</h2>

        <p>
            {{ $product->description ?: 'Thông tin đang được cập nhật.' }}
        </p>

    </section>

    <section class="detail-specification card">

        <h2 class="card-title">Thông số kỹ thuật</h2>

        @forelse ($product->specifications as $spec)

            <div class="specification-row">
                <strong>{{ $spec->label }}</strong>
                <span>{{ $spec->value }}</span>
            </div>

        @empty

            <p class="text-muted">
                Thông số kỹ thuật đang được cập nhật.
            </p>

        @endforelse

    </section>

</section>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.detail-thumbnail').forEach(button => {
        button.addEventListener('click', () => {
            const mainImage = document.getElementById('main-product-image');
            mainImage.src = button.dataset.image;
            mainImage.alt = button.querySelector('img').alt;
        });
    });

    const addButton = document.getElementById('add-to-cart');
    const cartMessage = document.getElementById('cart-message');

    function showCartMessage(message, success) {
        cartMessage.hidden = false;
        cartMessage.textContent = message;
        cartMessage.className = success
            ? 'alert alert-success'
            : 'alert alert-danger';
    }

    addButton.addEventListener('click', async () => {
        addButton.disabled = true;
        addButton.textContent = 'Đang thêm...';

        let unavailable = false;

        try {
            const response = await fetch(addButton.dataset.url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content
                },
                body: JSON.stringify({
                    product_id: Number(addButton.dataset.productId),
                    quantity: 1
                })
            });

            if (response.status === 419) {
                alert('Phiên làm việc đã hết hạn.');
                window.location.reload();
                return;
            }

            if (response.status >= 500) {
                throw new Error('Server error');
            }

            const data = await response.json();

            if (data.cart) {
                const cartCount = document.getElementById('cart-count');

                if (cartCount) {
                    cartCount.textContent = data.cart.count;
                }
            }

            if (response.ok && data.ok) {
                showCartMessage(
                    'Đã thêm sản phẩm vào giỏ hàng.',
                    true
                );
            } else {
                showCartMessage(
                    data.message || 'Không thể thêm sản phẩm.',
                    false
                );

                unavailable = data.code === 'PRODUCT_UNAVAILABLE';
            }

            if (Array.isArray(data.notices)) {
                data.notices.forEach(notice => {
                    const line = document.createElement('p');
                    line.textContent = notice.message;
                    line.className = 'cart-notice';
                    cartMessage.appendChild(line);
                });
            }

        } catch (error) {
            showCartMessage(
                'Không thể kết nối máy chủ. Vui lòng thử lại.',
                false
            );
        } finally {
            addButton.disabled = unavailable;
            addButton.textContent = unavailable
                ? 'Sản phẩm không khả dụng'
                : 'Thêm vào giỏ hàng';
        }
    });
</script>
@endpush
