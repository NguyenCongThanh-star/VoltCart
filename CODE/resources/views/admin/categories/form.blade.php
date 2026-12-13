@extends('layouts.admin')

@php $title = $category->exists ? 'Sửa danh mục' : 'Thêm danh mục'; @endphp

@section('title', $title)
@section('heading', $title)

@section('actions')
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">← Danh sách</a>
@endsection

@section('content')
    <form method="POST" class="admin-card"
          action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($category->exists)
            @method('PUT')
        @endif

        <div class="admin-form-grid">
            <div class="form-group">
                <label class="form-label" for="name">Tên danh mục *</label>
                <input id="name" name="name" type="text" maxlength="100" required
                       value="{{ old('name', $category->name) }}"
                       @class(['form-control', 'is-invalid' => $errors->has('name')])>
                @error('name') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="sort_order">Thứ tự hiển thị *</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="65535" required
                       value="{{ old('sort_order', $category->sort_order) }}"
                       @class(['form-control', 'is-invalid' => $errors->has('sort_order')])>
                <span class="form-hint">Số nhỏ hiện trước.</span>
                @error('sort_order') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group form-group--wide">
                <label class="form-label" for="description">Mô tả</label>
                <textarea id="description" name="description" rows="3" maxlength="255"
                          @class(['form-control', 'is-invalid' => $errors->has('description')])>{{ old('description', $category->description) }}</textarea>
                @error('description') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>

        @if ($category->exists)
            <p class="form-hint">Đường dẫn: <code>{{ $category->slug }}</code> (không đổi khi sửa tên).</p>
        @endif

        <label class="admin-check">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active))>
            Hiện trên cửa hàng (tắt để ẩn danh mục và các sản phẩm của nó)
        </label>

        <button type="submit" class="btn btn-primary">Lưu</button>
    </form>
@endsection
