@extends('layouts.admin')

@section('title', 'Đơn '.$order->code)
@section('heading', 'Đơn '.$order->code)

@section('actions')
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline">← Danh sách</a>
@endsection

@section('content')
    <div class="admin-card">
        <dl class="admin-details">
            <div>
                <dt>Trạng thái</dt>
                <dd><span class="badge badge--{{ $order->status }}">{{ $statusLabels[$order->status] ?? $order->status }}</span></dd>
            </div>
            <div>
                <dt>Ngày đặt</dt>
                <dd>{{ $order->created_at?->format('d/m/Y H:i') }}</dd>
            </div>
            <div>
                <dt>Khách hàng</dt>
                <dd>
                    {{ $order->customer_name }}
                    ({{ $order->user ? 'thành viên' : 'khách vãng lai' }})
                </dd>
            </div>
            <div>
                <dt>Liên hệ</dt>
                <dd>{{ $order->customer_email }} · {{ $order->customer_phone }}</dd>
            </div>
            <div>
                <dt>Địa chỉ giao hàng</dt>
                <dd>{{ $order->shipping_address }}</dd>
            </div>
            <div>
                <dt>Thanh toán</dt>
                <dd>{{ $order->payment_method === \App\Models\Order::PAYMENT_BANK_TRANSFER ? 'Chuyển khoản' : 'Thanh toán khi nhận hàng' }}</dd>
            </div>
        </dl>

        @if ($nextStatuses !== [])
            <div class="admin-toolbar" style="margin-top: var(--space-4)">
                @foreach ($nextStatuses as $next)
                    {{-- Every step is one way (R-17 to R-19), so each one asks first. --}}
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST"
                          onsubmit="return confirm('{{ $next === \App\Models\Order::STATUS_CANCELLED
                              ? 'Huỷ đơn này và trả hàng về kho?'
                              : 'Chuyển đơn sang “'.$statusLabels[$next].'”? Không thể quay lại bước trước.' }}')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $next }}">
                        <button type="submit" @class([
                            'btn',
                            'btn-danger' => $next === \App\Models\Order::STATUS_CANCELLED,
                            'btn-primary' => $next !== \App\Models\Order::STATUS_CANCELLED,
                        ])>
                            {{ $next === \App\Models\Order::STATUS_CANCELLED ? 'Huỷ đơn' : 'Chuyển sang "'.$statusLabels[$next].'"' }}
                        </button>
                    </form>
                @endforeach
            </div>
        @else
            <p class="text-muted">Đơn đã ở trạng thái cuối, không thể thay đổi.</p>
        @endif
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th class="text-right">Đơn giá</th>
                    <th class="text-right">Số lượng</th>
                    <th class="text-right">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td class="text-right">{{ number_format($item->unit_price, 0, ',', '.') }} ₫</td>
                        <td class="text-right">{{ $item->quantity }}</td>
                        <td class="text-right">{{ number_format($item->lineTotal(), 0, ',', '.') }} ₫</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right">Tạm tính</td>
                    <td class="text-right">{{ number_format($order->subtotal(), 0, ',', '.') }} ₫</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-right">Giảm giá{{ $order->coupon ? ' ('.$order->coupon->code.')' : '' }}</td>
                    <td class="text-right">-{{ number_format($order->discount, 0, ',', '.') }} ₫</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-right">Phí giao hàng</td>
                    <td class="text-right">{{ number_format($order->shipping_fee, 0, ',', '.') }} ₫</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-right"><strong>Tổng cộng</strong></td>
                    <td class="text-right"><strong>{{ number_format($order->total(), 0, ',', '.') }} ₫</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>
@endsection
