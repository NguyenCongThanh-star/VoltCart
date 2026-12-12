@guest
    <a class="vc-launch" href="{{ route('login') }}" aria-label="Đăng nhập để chat với VoltCart">
@else
    <button class="vc-launch" type="button" aria-haspopup="dialog" aria-controls="vc-chat" aria-label="Chat với VoltCart">
@endguest
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 11.5a9 9 0 0 1-13 8L3 21l1.5-5A9 9 0 1 1 21 11.5Z"/>
            <path d="M8 10h8m-8 4h5"/>
        </svg>
        <span>Chat với VoltCart</span>
@guest
    </a>
@else
    </button>
    <dialog id="vc-chat" aria-labelledby="vc-title" lang="vi"
            data-messages="{{ route('chat.messages') }}" data-read="{{ route('chat.read') }}"
            data-user="{{ auth()->id() }}">
        <header>
            <span class="vc-logo" aria-hidden="true">⚡</span>
            <h2 id="vc-title">Hỗ trợ VoltCart</h2>
            <button type="button" aria-label="Đóng trò chuyện" class="vc-close">×</button>
        </header>
        <div class="vc-history" role="log" tabindex="0" aria-label="Lịch sử trò chuyện">
            <div class="vc-empty" hidden>
                <strong>Chào bạn!</strong>
                <p>Bạn cần tư vấn sản phẩm hay hỗ trợ đơn hàng?</p>
            </div>
        </div>
        <p class="vc-status" role="status"></p>
        <form>
            <textarea rows="2" aria-label="Nội dung tin nhắn" placeholder="Nhập tin nhắn…" required autofocus
                      data-limit="{{ \App\Models\Message::MAX_LENGTH }}"></textarea>
            <button type="submit" aria-label="Gửi tin nhắn" disabled>
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true">
                    <path d="m3 3 19 9-19 9 3-9zM6 12h16"/>
                </svg>
            </button>
            <small>Enter để gửi · Shift + Enter để xuống dòng</small>
        </form>
    </dialog>
    <script src="{{ asset('js/chat.js') }}" defer></script>
@endguest
