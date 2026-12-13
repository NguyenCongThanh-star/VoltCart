@extends('layouts.admin')

{{-- M-03 products running low. Receives $products and $limit. --}}

@section('title', 'Sản phẩm sắp hết hàng')
@section('heading', 'Sản phẩm sắp hết hàng')

@section('content')
    <p class="text-muted">Sản phẩm đang bán còn {{ $limit }} chiếc trở xuống, ít nhất ở trên.</p>
    @include('admin.reports.partials.low-stock-table', ['products' => $products])
@endsection
