@extends('layouts.admin')

@php $title = $product->exists ? 'Sửa sản phẩm' : 'Thêm sản phẩm'; @endphp

@section('title', $title)
@section('heading', $title)

@section('actions')
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline">← Danh sách</a>
@endsection

@section('content')
    <form method="POST" enctype="multipart/form-data" class="admin-card"
          action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif

        <div class="admin-form-grid">
            <div class="form-group form-group--wide">
                <label class="form-label" for="name">Tên sản phẩm *</label>
                <input id="name" name="name" type="text" maxlength="200" required
                       value="{{ old('name', $product->name) }}"
                       @class(['form-control', 'is-invalid' => $errors->has('name')])>
                <span class="form-hint">Ghi dung lượng trong tên, ví dụ "MacBook Pro M6 16GB 1TB", thì RAM và bộ nhớ tự điền.</span>
                @error('name') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="category_id">Danh mục *</label>
                <select id="category_id" name="category_id" required
                        @class(['form-control', 'is-invalid' => $errors->has('category_id')])>
                    <option value="">-- Chọn danh mục --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>
                            {{ $category->name }}{{ $category->is_active ? '' : ' (đã tắt)' }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="brand_id">Thương hiệu *</label>
                <select id="brand_id" name="brand_id" required
                        @class(['form-control', 'is-invalid' => $errors->has('brand_id')])>
                    <option value="">-- Chọn thương hiệu --</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" @selected((int) old('brand_id', $product->brand_id) === $brand->id)>{{ $brand->name }}</option>
                    @endforeach
                </select>
                @error('brand_id') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="guest_price">Giá khách (VND) *</label>
                <input id="guest_price" name="guest_price" type="text" inputmode="numeric" data-money required
                       value="{{ old('guest_price', $product->guest_price) }}"
                       @class(['form-control', 'is-invalid' => $errors->has('guest_price')])>
                @error('guest_price') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="member_price">Giá thành viên (VND) *</label>
                <input id="member_price" name="member_price" type="text" inputmode="numeric" data-money required
                       value="{{ old('member_price', $product->member_price) }}"
                       @class(['form-control', 'is-invalid' => $errors->has('member_price')])>
                <span class="form-hint">Không cao hơn giá khách.</span>
                @error('member_price') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="stock">Tồn kho *</label>
                <input id="stock" name="stock" type="number" min="0" required
                       value="{{ old('stock', $product->stock) }}"
                       @class(['form-control', 'is-invalid' => $errors->has('stock')])>
                @if ($product->exists)
                    <input type="hidden" name="stock_before" value="{{ old('stock_before', $product->stock) }}">
                @endif
                @error('stock') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="status">Trạng thái *</label>
                <select id="status" name="status" class="form-control">
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $product->status) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <span class="form-hint">"Ẩn": không hiện và không bán, nhưng giữ cho các đơn hàng cũ.</span>
                @error('status') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="ram_gb">RAM (GB)</label>
                <input id="ram_gb" name="ram_gb" type="number" min="1" max="1024"
                       value="{{ old('ram_gb', $product->ram_gb) }}"
                       @class(['form-control', 'is-invalid' => $errors->has('ram_gb')])>
                @error('ram_gb') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="storage_gb">Bộ nhớ</label>
                <input id="storage_gb" name="storage_gb" type="text" maxlength="10" placeholder="VD: 512GB hoặc 1TB"
                       value="{{ old('storage_gb', $product->storageLabel()) }}"
                       @class(['form-control', 'is-invalid' => $errors->has('storage_gb')])>
                @error('storage_gb') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="screen_size">Màn hình (inch)</label>
                <input id="screen_size" name="screen_size" type="number" min="1" max="99.9" step="0.1"
                       value="{{ old('screen_size', $product->screen_size) }}"
                       @class(['form-control', 'is-invalid' => $errors->has('screen_size')])>
                @error('screen_size') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group form-group--wide">
                <label class="form-label" for="description">Mô tả</label>
                <textarea id="description" name="description" rows="4" maxlength="5000"
                          @class(['form-control', 'is-invalid' => $errors->has('description')])>{{ old('description', $product->description) }}</textarea>
                @error('description') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group form-group--wide">
                <label class="form-label" for="specifications">Thông số kỹ thuật</label>
                <textarea id="specifications" name="specifications" rows="6" maxlength="5000"
                          placeholder="Mỗi dòng một thông số, ví dụ:&#10;Chip: Apple A18&#10;Pin: 3561 mAh"
                          @class(['form-control', 'is-invalid' => $errors->has('specifications')])>{{ old('specifications', $specificationsText) }}</textarea>
                <span class="form-hint">Mỗi dòng theo dạng <code>Tên: giá trị</code>.</span>
                @error('specifications') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <label class="admin-check">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))>
            Sản phẩm nổi bật (hiện ở trang chủ)
        </label>

        <h2 class="card-title">Hình ảnh</h2>

        @if ($product->images->isNotEmpty())
            <div class="admin-images">
                @foreach ($product->images as $image)
                    <div class="admin-image">
                        <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $image->alt_text ?? $product->name }}">
                        <label>
                            <input type="radio" name="primary_image" value="{{ $image->id }}" @checked($image->is_primary)>
                            Ảnh chính
                        </label>
                        <label>
                            <input type="checkbox" name="delete_images[]" value="{{ $image->id }}">
                            Xoá ảnh
                        </label>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="form-group">
            <label class="form-label" for="images">Thêm ảnh (jpg, png, webp; tối đa 2 MB mỗi ảnh)</label>
            <input id="images" name="images[]" type="file" multiple accept="image/jpeg,image/png,image/webp"
                   @class(['form-control', 'is-invalid' => $errors->has('images') || $errors->has('images.*')])>
            @error('images') <span class="form-error">{{ $message }}</span> @enderror
            @error('images.*') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Lưu</button>
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('js/money-input.js') }}" defer></script>
    <script src="{{ asset('js/product-autofill.js') }}" defer></script>
@endpush
