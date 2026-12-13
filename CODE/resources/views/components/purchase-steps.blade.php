@props(['step'])
<ol class="purchase-steps" aria-label="Tiến trình đặt hàng">
    @foreach ([1 => 'Giỏ hàng', 2 => 'Thanh toán', 3 => 'Hoàn tất'] as $number => $label)
        <li @class(['is-done' => $number < $step]) @if ($number === $step) aria-current="step" @endif>
            <span aria-hidden="true">{{ $number < $step ? '✓' : $number }}</span>
            {{ $label }}
        </li>
    @endforeach
</ol>
