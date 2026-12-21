@props(['step', 'labels' => ['Giỏ hàng', 'Thanh toán', 'Hoàn tất'], 'title' => 'Tiến trình đặt hàng'])
<ol class="purchase-steps" aria-label="{{ $title }}">
    @foreach (array_values($labels) as $index => $label)
        @php $number = $index + 1; @endphp
        <li @class(['is-done' => $number < $step]) @if ($number === $step) aria-current="step" @endif>
            <span aria-hidden="true">{{ $number < $step ? '✓' : $number }}</span>
            {{ $label }}
        </li>
    @endforeach
</ol>
