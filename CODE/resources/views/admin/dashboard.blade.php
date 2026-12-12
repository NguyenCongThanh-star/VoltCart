@extends('layouts.app')

@section('title', 'Quản trị - VoltCart')

@section('content')
    {{-- Placeholder: the real dashboard (Q-02) replaces this page. --}}
    <section class="site-container">
        <h1>Trang quản trị</h1>
        <a href="{{ route('admin.chat.index') }}" style="color: var(--brand-hover); text-decoration: underline">Mở hộp thư khách hàng →</a>
        <p>Xin chào {{ auth()->user()->name }}. Bảng điều khiển đang được xây dựng.</p>
    </section>
@endsection
