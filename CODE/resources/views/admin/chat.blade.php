@extends('layouts.app')

@section('title', 'Hộp thư khách hàng - VoltCart')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/chat.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-chat.css') }}">
@endpush

@section('content')
    <section class="site-container inbox" data-url="{{ route('admin.chat.index') }}">
        <a href="{{ route('admin.dashboard') }}">← Trang quản trị</a>
        <h1>Hộp thư khách hàng</h1>
        <div class="inbox-grid">
            <aside aria-label="Cuộc trò chuyện">
                <div class="inbox-tools">
                    <input type="search" placeholder="Tìm tên khách hàng" aria-label="Tìm tên khách hàng">
                    <label><input type="checkbox"> Chưa đọc <span class="inbox-count"></span></label>
                </div>
                <p class="inbox-status" role="status">Đang tải hộp thư…</p>
                <div class="inbox-list"></div>
            </aside>
            <div class="inbox-placeholder">Chọn một cuộc trò chuyện để xem tin nhắn</div>
            <section id="vc-chat" aria-labelledby="vc-title" hidden>
                <header>
                    <button class="vc-close" type="button" aria-label="Quay lại hộp thư">‹</button>
                    <h2 id="vc-title"></h2>
                </header>
                <div class="vc-history" role="log" tabindex="0" aria-label="Lịch sử trò chuyện"></div>
                <p class="vc-status" role="status"></p>
                <form>
                    <textarea rows="2" aria-label="Nội dung trả lời" placeholder="Trả lời khách hàng…" required
                              data-limit="{{ \App\Models\Message::MAX_LENGTH }}"></textarea>
                    <button type="submit" disabled>Gửi</button>
                    <small>Enter để gửi · Shift + Enter để xuống dòng</small>
                </form>
            </section>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/chat.js') }}" defer></script>
    <script src="{{ asset('js/admin-chat.js') }}" defer></script>
@endpush
