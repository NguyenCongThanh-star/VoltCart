@extends('layouts.admin')

@section('title', 'Sản phẩm')
@section('heading', 'Sản phẩm')

@section('actions')
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Thêm sản phẩm</a>
@endsection

@section('content')
    <form action="{{ route('admin.products.index') }}" method="GET" class="admin-toolbar" role="search">
        <input type="search" name="q" value="{{ $q }}" class="form-control"
               placeholder="Tìm theo tên sản phẩm" aria-label="Tìm theo tên sản phẩm">
        <button type="submit" class="btn btn-primary">Tìm</button>
        @if ($q !== '')
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline">Xoá tìm kiếm</a>
        @endif
    </form>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th></th>
                    <th>Sản phẩm</th>
                    <th>Danh mục</th>
                    <th class="text-right">Giá khách</th>
                    <th class="text-right">Giá thành viên</th>
                    <th class="text-right">Tồn kho</th>
                    <th>Trạng thái</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            @if ($image = $product->primaryImageUrl())
                                <img src="{{ $image }}" alt="{{ $product->name }}" class="admin-thumb" loading="lazy">
                            @endif
                        </td>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            <div class="text-muted">{{ $product->brand->name }}</div>
                        </td>
                        <td>{{ $product->category->name }}</td>
                        <td class="text-right">{{ number_format($product->guest_price, 0, ',', '.') }} ₫</td>
                        <td class="text-right">{{ number_format($product->member_price, 0, ',', '.') }} ₫</td>
                        <td class="text-right">
                            @if ($product->stock === 0)
                                <span class="badge badge--off">Hết hàng</span>
                            @else
                                {{ $product->stock }}
                            @endif
                        </td>
                        <td>
                            @if ($product->status === \App\Models\Product::STATUS_ACTIVE)
                                <span class="badge badge--on">Đang bán</span>
                            @else
                                <span class="badge badge--off">Ẩn</span>
                            @endif
                        </td>
                        <td>
                            <div class="admin-actions">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline btn-sm">Sửa</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                      onsubmit="return confirm('Xoá sản phẩm này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Xoá</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="admin-empty">
                            {{ $q !== '' ? 'Không tìm thấy sản phẩm nào.' : 'Chưa có sản phẩm nào.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $products->links('pagination::default') }}
@endsection
