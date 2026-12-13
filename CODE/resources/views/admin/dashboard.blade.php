@extends('layouts.admin')

@section('title', 'Tổng quan')
@section('heading', 'Tổng quan')

@section('content')
    {{-- Placeholder: the real dashboard (Q-02) replaces this page. --}}
    <div class="admin-card">
        <p>Xin chào {{ auth()->user()->name }}. Bảng điều khiển đang được xây dựng; dùng menu bên trái để quản lý cửa hàng.</p>
    </div>
@endsection
