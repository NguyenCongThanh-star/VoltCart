{{-- Products running low (M-03). $products from ReportService::lowStock(). --}}
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Danh mục</th>
                <th class="text-right">Tồn kho</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>
                        {{ $product->name }}
                        <div class="text-muted">{{ $product->brand?->name }}</div>
                    </td>
                    <td>{{ $product->category?->name }}</td>
                    <td class="text-right">
                        <span class="badge {{ $product->stock === 0 ? 'badge--cancelled' : 'badge--pending' }}">
                            {{ $product->stock === 0 ? 'Hết hàng' : 'Còn '.$product->stock }}
                        </span>
                    </td>
                    <td class="text-right">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline btn-sm">Nhập thêm</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="admin-empty">Không có sản phẩm nào sắp hết hàng.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
