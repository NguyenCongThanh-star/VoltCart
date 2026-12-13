@php
    $selected = $filters['category'] ?? [];
    $category = count($selected) === 1 ? $selected[0] : 'all';
    [$title, $description, $art] = match ($category) {
        'smartphones' => ['Điện thoại', 'Tìm chiếc điện thoại hợp với cách bạn chụp ảnh, làm việc và giải trí.', 'smartphones'],
        'laptops' => ['Laptop', 'Từ chiếc máy gọn nhẹ mang đi học đến cấu hình mạnh cho đồ họa và game.', 'laptops'],
        'accessories' => ['Phụ kiện', 'Tai nghe, bàn phím và phụ kiện cho góc làm việc của bạn.', 'accessories'],
        default => ['Tất cả sản phẩm', 'Khám phá điện thoại, laptop và phụ kiện công nghệ.', 'all'],
    };
@endphp
<div class="catalog-banner catalog-{{ $art }}">
    <div>
        <h1>{{ $title }}</h1>
        <p>{{ $description }}</p>
    </div>
    <div class="catalog-art" aria-hidden="true">
        @if ($art === 'laptops')
            <img class="art-legion" src="{{ asset('images/legion-r7000p-koi.webp') }}" alt="">
        @else
            @if ($art === 'all')
                <img class="art-laptop" src="{{ asset('images/categories/laptops.webp') }}" alt="">
            @endif
            @if ($art !== 'accessories')
                <img class="art-phone" src="{{ asset('images/categories/smartphones.jpg') }}" alt="">
            @endif
            @if ($art !== 'smartphones')
                <img class="art-audio" src="{{ asset('images/categories/accessories.jpg') }}" alt="">
            @endif
            @if ($art === 'accessories')
                <img class="art-keyboard" src="{{ asset('images/catalog/keyboard.jpg') }}" alt="">
                <img class="art-mouse" src="{{ asset('images/catalog/mouse.jpg') }}" alt="">
            @endif
        @endif
    </div>
</div>

{{-- Local SVG marks from Simple Icons v13. Use the brand name when no mark is available. --}}
<nav class="brand-rail" aria-label="Sản phẩm theo thương hiệu">
    @foreach ($brands->whereIn('id', $quickBrandIds) as $brand)
        <a href="{{ route('products.index', ['category' => $selected, 'brand' => [$brand->slug], 'sort' => $filters['sort']]) }}"
           title="{{ $brand->name }}" aria-label="{{ $brand->name }}"
           @if (($filters['brand'] ?? []) === [$brand->slug]) aria-current="page" @endif>
            @if (in_array($brand->slug, ['acer','apple','asus','dell','hp','lenovo','logitech','oppo','samsung','sony','xiaomi']))
                <span class="mark-{{ $brand->slug }}" style="--logo: url('{{ asset('images/brands/'.$brand->slug.'.svg') }}')"></span>
            @else
                {{ $brand->name }}
            @endif
        </a>
    @endforeach
</nav>
