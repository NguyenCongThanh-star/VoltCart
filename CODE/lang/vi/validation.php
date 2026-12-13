<?php

/*
|--------------------------------------------------------------------------
| Vietnamese validation messages
|--------------------------------------------------------------------------
| The whole site is in Vietnamese (decided in week 7). These are the default messages of the
| rules used in the app; a FormRequest::messages() entry still wins over them.
| :attribute is replaced by the name in "attributes" at the bottom.
*/

return [
    'accepted' => ':Attribute phải được chấp nhận.',
    'array' => ':Attribute không hợp lệ.',
    'boolean' => ':Attribute chỉ nhận đúng hoặc sai.',
    'confirmed' => ':Attribute xác nhận không khớp.',
    'current_password' => 'Mật khẩu hiện tại không đúng.',
    'date' => ':Attribute không phải là ngày hợp lệ.',
    'after_or_equal' => ':Attribute phải từ ngày :date trở về sau.',
    'before_or_equal' => ':Attribute phải từ ngày :date trở về trước.',
    'distinct' => ':Attribute bị trùng.',
    'email' => ':Attribute chưa đúng định dạng email.',
    'exists' => ':Attribute đã chọn không tồn tại.',
    'file' => ':Attribute phải là một tệp.',
    'image' => ':Attribute phải là hình ảnh.',
    'in' => ':Attribute đã chọn không hợp lệ.',
    'integer' => ':Attribute phải là số nguyên.',
    'lte' => [
        'numeric' => ':Attribute không được lớn hơn :value.',
    ],
    'gte' => [
        'numeric' => ':Attribute không được nhỏ hơn :value.',
    ],
    'max' => [
        'array' => ':Attribute không được quá :max mục.',
        'file' => ':Attribute không được lớn hơn :max KB.',
        'numeric' => ':Attribute không được lớn hơn :max.',
        'string' => ':Attribute không được dài quá :max ký tự.',
    ],
    'mimes' => ':Attribute phải là tệp loại: :values.',
    'min' => [
        'array' => ':Attribute phải có ít nhất :min mục.',
        'file' => ':Attribute phải lớn hơn :min KB.',
        'numeric' => ':Attribute phải từ :min trở lên.',
        'string' => ':Attribute phải có ít nhất :min ký tự.',
    ],
    'missing' => 'Không được gửi :attribute.',
    'numeric' => ':Attribute phải là số.',
    'password' => [
        'letters' => ':Attribute phải có ít nhất một chữ cái.',
        'mixed' => ':Attribute phải có cả chữ hoa và chữ thường.',
        'numbers' => ':Attribute phải có ít nhất một chữ số.',
        'symbols' => ':Attribute phải có ít nhất một ký tự đặc biệt.',
        'uncompromised' => ':Attribute này đã bị lộ trong một vụ rò rỉ dữ liệu. Vui lòng chọn mật khẩu khác.',
    ],
    'prohibited' => 'Không được gửi :attribute.',
    'regex' => ':Attribute chưa đúng định dạng.',
    'required' => 'Vui lòng nhập :attribute.',
    'required_with' => 'Vui lòng nhập :attribute.',
    'size' => [
        'string' => ':Attribute phải có đúng :size ký tự.',
    ],
    'string' => ':Attribute phải là chuỗi ký tự.',
    'unique' => ':Attribute đã được sử dụng.',
    'url' => ':Attribute chưa đúng định dạng đường dẫn.',
    'uploaded' => 'Tải :attribute lên không thành công.',

    'custom' => [],

    // Field names as shown to the customer, used for :attribute.
    'attributes' => [
        'name' => 'họ và tên',
        'email' => 'email',
        'password' => 'mật khẩu',
        'current_password' => 'mật khẩu hiện tại',
        'phone' => 'số điện thoại',
        'address' => 'địa chỉ',
        'customer_name' => 'họ và tên',
        'customer_email' => 'email',
        'customer_phone' => 'số điện thoại',
        'shipping_address' => 'địa chỉ giao hàng',
        'payment_method' => 'phương thức thanh toán',
        'order_code' => 'mã đơn hàng',
        'code' => 'mã giảm giá',
        'quantity' => 'số lượng',
        'product_id' => 'sản phẩm',
        'body' => 'nội dung tin nhắn',
        'min_price' => 'giá thấp nhất',
        'max_price' => 'giá cao nhất',
        'sort' => 'cách sắp xếp',
        'status' => 'trạng thái',
        'category_id' => 'danh mục',
        'brand_id' => 'hãng',
        'guest_price' => 'giá khách',
        'member_price' => 'giá thành viên',
        'stock' => 'tồn kho',
        'description' => 'mô tả',
        'images.*' => 'ảnh',
        'discount_amount' => 'số tiền giảm',
        'min_order_amount' => 'đơn tối thiểu',
        'from' => 'từ ngày',
        'to' => 'đến ngày',
    ],
];
