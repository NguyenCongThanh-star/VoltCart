@extends('layouts.admin')

@section('title', 'Danh mục')
@section('heading', 'Danh mục')

@section('actions')
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Thêm danh mục</a>
@endsection

@section('content')
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Tên</th>
                    <th>Đường dẫn</th>
                    <th class="text-right">Sản phẩm</th>
                    <th class="text-right">Thứ tự</th>
                    <th>Trạng thái</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td><strong>{{ $category->name }}</strong></td>
                        <td>{{ $category->slug }}</td>
                        <td class="text-right">{{ $category->products_count }}</td>
                        <td class="text-right">{{ $category->sort_order }}</td>
                        <td>
                            @if ($category->is_active)
                                <span class="badge badge--on">Đang hiện</span>
                            @else
                                <span class="badge badge--off">Đã tắt</span>
                            @endif
                        </td>
                        <td>
                            <div class="admin-actions">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline btn-sm">Sửa</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                      onsubmit="return confirm('Xoá danh mục này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Xoá</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="admin-empty">Chưa có danh mục nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
