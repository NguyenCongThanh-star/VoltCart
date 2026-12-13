(() => {
    const detail = document.querySelector('#add-to-cart');
    const notice = document.querySelector('.cart-notice, #cart-message');
    let timer;
    let busy = false;
    document.body.classList.add('quick-cart-ready');

    // Delegation also covers cards rendered after filtering.
    document.addEventListener('click', async event => {
        const button = event.target.closest('.quick-cart, #add-to-cart');
        if (!button || button.disabled || busy) return;
        busy = true;
        button.disabled = true;
        let unavailable = false;
        if (detail) detail.textContent = 'Đang thêm…';
        clearTimeout(timer);
        notice.hidden = false;
        if (detail) notice.className = 'alert';
        notice.textContent = 'Đang thêm vào giỏ hàng…';
        try {
            const response = await fetch(notice.dataset.url, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ product_id: Number(button.dataset.id), quantity: 1 }),
            });
            if (response.status === 419) {
                if (detail) notice.classList.add('alert-danger');
                notice.textContent = 'Phiên đã hết hạn. Vui lòng tải lại trang.';
                return;
            }
            const data = await response.json();
            if (data.cart) document.querySelector('#cart-count').textContent = data.cart.count;
            if (detail) notice.classList.add(response.ok && data.ok ? 'alert-success' : 'alert-danger');
            if (response.ok && data.ok) {
                notice.textContent = 'Đã thêm vào giỏ hàng';
                const link = document.createElement('a');
                link.href = document.querySelector('#cart-count').closest('a').href;
                link.textContent = 'Xem giỏ hàng';
                notice.append(' · ', link);
            } else if (data.code === 'ACCOUNT_LOCKED') {
                // R-23: locked while logged in; the server has logged the account out.
                notice.textContent = data.message;
                setTimeout(() => location.assign('/login'), 1500);
            } else if (data.code === 'NOT_ENOUGH_STOCK' || data.code === 'PRODUCT_UNAVAILABLE') {
                unavailable = data.code === 'PRODUCT_UNAVAILABLE';
                notice.textContent = data.message;
            } else {
                notice.textContent = 'Chưa thể thêm sản phẩm. Vui lòng tải lại trang.';
            }
            for (const item of data.notices || []) notice.append(' ', item.message);
        } catch {
            if (detail) notice.classList.add('alert-danger');
            notice.textContent = 'Mất kết nối. Hãy kiểm tra giỏ hàng trước khi thử lại.';
        } finally {
            busy = false;
            button.disabled = unavailable;
            if (detail) detail.textContent = unavailable ? 'Sản phẩm không khả dụng' : 'Thêm vào giỏ hàng';
            else timer = setTimeout(() => notice.hidden = true, 4500);
        }
    });
})();
