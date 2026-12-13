@extends('layouts.app')

@section('title', '419 · Phiên làm việc đã hết hạn | VoltCart')

@section('content')
    {{-- Week 7 review: every error a visitor can meet has a page in the shop's own look (same classes as 404). --}}
    <section class="site-container missing-page" aria-labelledby="error-title">
        <h1 id="error-title">Phiên làm việc đã hết hạn</h1>
        <p>Trang đã mở quá lâu nên phiên làm việc hết hạn. Vui lòng quay lại, tải lại trang rồi thử lại.</p>
        <div class="missing-actions">
            <a class="btn btn-primary" href="{{ route('home') }}">
                <x-shop-icon name="home" /> Về trang chủ
            </a>
        </div>
    </section>
@endsection
