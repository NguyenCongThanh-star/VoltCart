(() => {
    const notice = document.querySelector('.cart-notice');
    let timer;
    let busy = false;
    document.body.classList.add('quick-cart-ready');

    // Delegation also covers cards rendered after filtering.
    document.addEventListener('click', async event => {
        const button = event.target.closest('.quick-cart');
        if (!button || button.disabled || busy) return;
        busy = true;
        button.disabled = true;
        clearTimeout(timer);
        notice.hidden = false;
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
            const data = await response.json();
            if (data.cart) document.querySelector('#cart-count').textContent = data.cart.count;
            if (response.ok && data.ok) {
                notice.textContent = 'Đã thêm vào giỏ hàng';
            } else if (data.code === 'NOT_ENOUGH_STOCK' || data.code === 'PRODUCT_UNAVAILABLE') {
                notice.textContent = 'Không đủ hàng để thêm sản phẩm này.';
            } else {
                notice.textContent = 'Chưa thể thêm sản phẩm. Vui lòng tải lại trang.';
            }
        } catch {
            notice.textContent = 'Mất kết nối. Hãy kiểm tra giỏ hàng trước khi thử lại.';
        } finally {
            busy = false;
            button.disabled = false;
            timer = setTimeout(() => notice.hidden = true, 3000);
        }
    });
})();
