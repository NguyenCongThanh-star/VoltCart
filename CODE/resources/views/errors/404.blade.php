@extends('layouts.app')

@section('title', '404 · Không tìm thấy trang | VoltCart')

@section('content')
    <section class="site-container missing-page" aria-labelledby="missing-title">
        <svg viewBox="0 0 420 180" class="missing-art" aria-hidden="true" fill="none">
            <defs>
                <linearGradient id="ocean" x2="0.4" y2="1">
                    <stop stop-color="#11c5eb"/>
                    <stop offset="1" stop-color="#0756c4"/>
                </linearGradient>
                <path id="four" d="M99 43 50 112h88M116 64v75" />
            </defs>
            <ellipse cx="210" cy="90" rx="199" ry="56" transform="rotate(-9 210 90)" stroke="#b4def7"/>
            <g stroke="url(#ocean)" stroke-width="19" stroke-linecap="round" stroke-linejoin="round">
                <use href="#four"/>
                <use href="#four" x="232"/>
                <path d="m243 118 28 30" stroke="#075bc0"/>
                <circle cx="210" cy="85" r="46" fill="white"/>
            </g>
            <g stroke="#0879bf" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                <path d="M187 68h8l6 24h24l5-17h-32"/>
                <path d="M205 101h1m14 0h1" stroke-width="6"/>
            </g>
            <path d="M39 39v16m-8-8h16m323 78v12m-6-6h12" stroke="#0dbad9" stroke-width="4" stroke-linecap="round"/>
            <circle cx="150" cy="151" r="4" fill="#1085df"/>
            <circle cx="284" cy="23" r="5" fill="#13c4e8"/>
        </svg>
        <h1 id="missing-title">Không tìm thấy trang</h1>
        <p>Đường dẫn có thể đã thay đổi hoặc trang này không còn tồn tại.</p>
        <div class="missing-actions">
            <a class="btn btn-primary" href="{{ route('products.index') }}">
                <x-shop-icon name="grid" /> Khám phá sản phẩm
            </a>
            <a class="btn btn-outline" href="{{ route('home') }}">
                <x-shop-icon name="home" /> Về trang chủ
            </a>
        </div>
    </section>
@endsection
