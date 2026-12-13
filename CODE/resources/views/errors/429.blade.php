@extends('layouts.app')

@section('title', '429 · Bạn thao tác quá nhanh | VoltCart')

@section('content')
    {{-- Week 7 review: every error a visitor can meet has a page in the shop's own look (same classes as 404). --}}
    <section class="site-container missing-page" aria-labelledby="error-title">
        <h1 id="error-title">Bạn thao tác quá nhanh</h1>
        <p>Bạn đã gửi quá nhiều yêu cầu trong thời gian ngắn. Vui lòng đợi một phút rồi thử lại.</p>
        <div class="missing-actions">
            <a class="btn btn-primary" href="{{ route('home') }}">
                <x-shop-icon name="home" /> Về trang chủ
            </a>
        </div>
    </section>
@endsection
