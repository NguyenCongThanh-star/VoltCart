(() => {
    const inbox = document.querySelector('.inbox');
    const list = inbox.querySelector('.inbox-list');
    const status = inbox.querySelector('.inbox-status');
    const search = inbox.querySelector('[type=search]');
    const unread = inbox.querySelector('[type=checkbox]');
    const placeholder = inbox.querySelector('.inbox-placeholder');
    const clock = new Intl.DateTimeFormat('vi-VN', { day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit' });
    let threads = [];
    let selected = null;
    let timer;
    let loading = false;
    let queued = false;
    let error = '';

    function select(thread) {
        if (selected === thread?.id) return;
        selected = thread?.id ?? null;
        placeholder.hidden = Boolean(thread);
        inbox.dispatchEvent(new CustomEvent('chat:select', { detail: thread }));
        render();
        if (thread) inbox.querySelector('.vc-close').focus({ preventScroll: true });
        else search.focus();
    }

    function render() {
        const term = search.value.trim().toLocaleLowerCase('vi');
        const visible = threads.filter(t => (!unread.checked || t.unread_count > 0)
            && t.user.name.toLocaleLowerCase('vi').includes(term));
        const count = threads.filter(t => t.unread_count > 0).length;
        inbox.querySelector('.inbox-count').textContent = '(' + count + ')';
        status.textContent = error || (visible.length ? '' : threads.length ? 'Không có kết quả phù hợp.' : 'Chưa có cuộc trò chuyện.');
        const focused = document.activeElement?.dataset.thread;
        const rows = visible.map(thread => {
            const row = document.createElement('button');
            row.type = 'button';
            row.dataset.thread = thread.id;
            row.setAttribute('aria-current', String(thread.id === selected));
            const name = document.createElement('strong');
            name.textContent = thread.user.name;
            const time = document.createElement('time');
            const latest = thread.latest_message;
            if (latest) {
                time.dateTime = latest.created_at;
                time.textContent = clock.format(new Date(latest.created_at));
            }
            const preview = document.createElement('span');
            preview.textContent = latest ? (latest.sender_id === thread.user_id ? '' : 'VoltCart: ') + latest.body : '';
            row.append(name, time, preview);
            if (thread.unread_count) {
                const badge = document.createElement('b');
                badge.textContent = thread.unread_count;
                badge.setAttribute('aria-label', thread.unread_count + ' tin chưa đọc');
                row.append(badge);
            }
            row.addEventListener('click', () => select(thread));
            return row;
        });
        list.replaceChildren(...rows);
        if (focused) rows.find(row => row.dataset.thread === focused)?.focus({ preventScroll: true });
    }

    async function refresh() {
        clearTimeout(timer);
        if (document.hidden) return;
        if (loading) {
            queued = true;
            return;
        }
        loading = true;
        try {
            const response = await fetch(inbox.dataset.url, {
                headers: { Accept: 'application/json' },
                cache: 'no-store',
                signal: AbortSignal.timeout(15000),
            });
            if (!response.ok) throw new Error();
            const data = await response.json();
            threads = data.conversations;
            error = '';
            if (selected && !threads.some(t => t.id === selected)) select(null);
            else render();
        } catch {
            error = 'Không tải được hộp thư. Đang thử lại…';
            status.textContent = error;
        } finally {
            loading = false;
            if (!document.hidden) timer = setTimeout(refresh, queued ? 0 : 4000);
            queued = false;
        }
    }

    search.addEventListener('input', render);
    unread.addEventListener('change', render);
    inbox.querySelector('.vc-close').addEventListener('click', () => select(null));
    inbox.addEventListener('chat:changed', refresh);
    document.addEventListener('visibilitychange', refresh);
    refresh();
})();
