(() => {
    const chat = document.querySelector('#vc-chat');
    const inbox = document.querySelector('.inbox');
    const drafts = new Map();
    let generation = 0;
    const history = chat.querySelector('.vc-history');
    const empty = chat.querySelector('.vc-empty');
    const status = chat.querySelector('.vc-status');
    const form = chat.querySelector('form');
    const input = form.querySelector('textarea');
    const send = form.querySelector('button');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const clock = new Intl.DateTimeFormat('vi-VN', { dateStyle: 'short', timeStyle: 'short' });
    let lastId = 0;
    let unreadId = 0;
    let timer;
    let loading = false;
    let refreshAgain = false;
    let sending = false;
    let sendError = '';
    let loadError = '';

    async function request(url, method = 'GET', body) {
        const response = await fetch(url, {
            method,
            headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify(body),
            cache: 'no-store',
            signal: AbortSignal.timeout(15000),
        });
        if ([401, 403, 419].includes(response.status)) {
            throw new Error('Vui lòng tải lại trang và đăng nhập lại.');
        }
        if (!response.ok) throw new Error();
        return response.json();
    }

    function updateForm() {
        const length = Array.from(input.value.trim()).length;
        const tooLong = length > Number(input.dataset.limit);
        send.disabled = sending || !length || tooLong;
        status.textContent = tooLong ? 'Tin nhắn tối đa ' + input.dataset.limit + ' ký tự.' : sendError || loadError;
    }

    function append(message) {
        const mine = inbox ? message.sender.role === 'admin' : String(message.sender_id) === chat.dataset.user;
        const item = document.createElement('div');
        item.className = mine ? 'vc-message vc-mine' : 'vc-message';
        const text = document.createElement('p');
        text.textContent = message.body;
        const time = document.createElement('time');
        time.dateTime = message.created_at;
        const author = inbox ? message.sender.name : (mine ? 'Bạn' : 'VoltCart');
        time.textContent = author + ' · ' + clock.format(new Date(message.created_at));
        item.append(text, time);
        history.append(item);
        lastId = message.id;
        if (!mine && !Number(message.is_read)) unreadId = message.id;
    }

    const active = () => (inbox ? !chat.hidden : chat.open) && !document.hidden;
    const atBottom = () => history.scrollHeight - history.scrollTop - history.clientHeight < 32;

    async function refresh() {
        clearTimeout(timer);
        if (!active()) return;
        if (loading) {
            refreshAgain = true;
            return;
        }
        loading = true;
        const current = generation;
        try {
            const { messages } = await request(chat.dataset.messages + '?after_id=' + lastId);
            if (!active() || current !== generation) return;
            const follow = !lastId || atBottom();
            messages.forEach(append);
            if (empty) empty.hidden = lastId !== 0;
            if (follow) history.scrollTop = history.scrollHeight;
            if (unreadId && atBottom()) {
                await request(chat.dataset.read, 'PATCH', { through_id: unreadId });
                if (current !== generation) return;
                unreadId = 0;
                inbox?.dispatchEvent(new Event('chat:changed'));
            }
            loadError = '';
        } catch (error) {
            if (current === generation) loadError = error.message.startsWith('Vui lòng') ? error.message : 'Chưa thể cập nhật tin nhắn. Đang thử lại…';
        } finally {
            if (current === generation) {
                loading = false;
                updateForm();
                if (active()) timer = setTimeout(refresh, refreshAgain ? 0 : 4000);
                refreshAgain = false;
            }
        }
    }

    if (inbox) {
        inbox.addEventListener('chat:select', ({ detail: thread }) => {
            if (chat.dataset.messages) drafts.set(chat.dataset.messages, input.value);
            // A pending response from the previous customer must never enter the new history.
            generation++;
            clearTimeout(timer);
            history.replaceChildren();
            lastId = unreadId = 0;
            loading = refreshAgain = sending = false;
            sendError = loadError = '';
            chat.hidden = !thread;
            if (!thread) return;
            chat.querySelector('h2').textContent = thread.user.name;
            chat.dataset.messages = inbox.dataset.url + '/' + thread.id + '/messages';
            chat.dataset.read = inbox.dataset.url + '/' + thread.id + '/read';
            input.value = drafts.get(chat.dataset.messages) || '';
            updateForm();
            refresh();
        });
    } else {
        document.querySelector('.vc-launch').addEventListener('click', () => {
            chat.showModal();
            refresh();
        });
        chat.querySelector('.vc-close').addEventListener('click', () => chat.close());
        chat.addEventListener('close', () => clearTimeout(timer));
    }
    document.addEventListener('visibilitychange', refresh);
    input.addEventListener('input', () => {
        sendError = '';
        updateForm();
    });
    input.addEventListener('keydown', event => {
        if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
            event.preventDefault();
            if (!send.disabled) form.requestSubmit();
        }
    });
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (send.disabled) return;
        sending = true;
        sendError = '';
        updateForm();
        const draft = input.value;
        const current = generation;
        const url = chat.dataset.messages;
        try {
            await request(url, 'POST', { body: draft.trim() });
            inbox?.dispatchEvent(new Event('chat:changed'));
            if (current !== generation) {
                if (drafts.get(url) === draft) drafts.delete(url);
                return;
            }
            if (input.value === draft) input.value = '';
            history.scrollTop = history.scrollHeight;
            // Fetch from the previous cursor so a concurrent reply is never skipped.
            refresh();
        } catch (error) {
            if (current === generation) sendError = error.message.startsWith('Vui lòng') ? error.message : 'Chưa xác nhận được tin đã gửi. Hãy kiểm tra lại lịch sử.';
        } finally {
            if (current === generation) {
                sending = false;
                updateForm();
                if (active()) input.focus();
            }
        }
    });
})();
