@extends('layouts.app')

@section('title', '403 · Không có quyền truy cập | VoltCart')

@section('content')
    {{-- Week 7 review: every error a visitor can meet has a page in the shop's own look (same classes as 404). --}}
    <section class="site-container missing-page" aria-labelledby="error-title">
        <h1 id="error-title">Không có quyền truy cập</h1>
        <p>Bạn không có quyền xem trang này. Nếu bạn là quản trị viên, hãy đăng nhập bằng tài khoản quản trị.</p>
        <div class="missing-actions">
            <a class="btn btn-primary" href="{{ route('home') }}">
                <x-shop-icon name="home" /> Về trang chủ
            </a>
        </div>
    </section>
@endsection
