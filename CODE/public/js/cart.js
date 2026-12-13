
const config = window.cartConfig;

let cart = window.cartInitialData.cart;
let busy = false;

const cartItems = document.getElementById('cart-items');
const cartContent = document.getElementById('cart-content');
const cartEmpty = document.getElementById('cart-empty');
const cartMessage = document.getElementById('cart-message');
const cartNotices = document.getElementById('cart-notices');

const couponForm = document.getElementById('coupon-form');
const couponCode = document.getElementById('coupon-code');
const couponError = document.getElementById('coupon-error');

const checkoutButton = document.getElementById('checkout-button');

const currency = new Intl.NumberFormat('vi-VN');

function money(value) {
    return currency.format(value) + ' ₫';
}

function escapeHtml(value) {
    const element = document.createElement('div');
    element.textContent = String(value ?? '');
    return element.innerHTML
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function safeUrl(value, fallback = '#') {
    try {
        const url = new URL(value, window.location.origin);

        if (url.protocol === 'http:' || url.protocol === 'https:') {
            return escapeHtml(url.href);
        }
    } catch {
        return fallback;
    }

    return fallback;
}

function showMessage(message, type = 'success') {
    cartMessage.hidden = !message;
    cartMessage.textContent = message;

    cartMessage.className =
        'cart-alert cart-alert-' + type;
}

function renderNotices(notices) {
    cartNotices.replaceChildren();

    notices.forEach(notice => {
        const element = document.createElement('div');

        element.className = 'cart-alert cart-alert-warning';
        element.textContent = notice.message;

        cartNotices.appendChild(element);
    });
}

function getProblemMessage(item) {
    switch (item.problem) {
        case 'not_enough_stock':
            return `Chỉ còn ${item.stock} sản phẩm trong kho.`;

        case 'out_of_stock':
            return 'Sản phẩm đã hết hàng.';

        case 'unavailable':
            return 'Sản phẩm đã ngừng kinh doanh.';

        default:
            return '';
    }
}

function renderCart() {
    const isEmpty = cart.items.length === 0;

    cartEmpty.hidden = !isEmpty;
    cartContent.hidden = isEmpty;

    const headerCount = document.getElementById('cart-count');

    if (headerCount) {
        headerCount.textContent = cart.count;
    }

    document.getElementById('cart-item-count').textContent =
        cart.count + ' sản phẩm';

    const rows = document.createDocumentFragment();

    cart.items.forEach(item => {
        const id = Number(item.product_id);
        const quantity = Number(item.quantity);
        const stock = Number(item.stock);

        const unavailable =
            item.problem === 'out_of_stock' ||
            item.problem === 'unavailable';

        const problemMessage = getProblemMessage(item);

        const row = document.createElement('article');

        row.className = 'cart-item';

        if (item.problem) {
            row.classList.add('cart-item-problem');
        }

        if (unavailable) {
            row.classList.add('cart-item-unavailable');
        }

        row.dataset.id = id;

        row.innerHTML = `
            <a href="${safeUrl(item.url)}"
               class="cart-item-image">

                <img
                    src="${safeUrl(item.image || config.placeholder)}"
                    alt="${escapeHtml(item.name)}"
                >

            </a>

            <div class="cart-item-info">

                <a href="${safeUrl(item.url)}"
                   class="cart-item-name">

                    ${escapeHtml(item.name)}

                </a>

                <p class="cart-unit-price">
                    ${money(item.unit_price)}
                </p>

                <p class="cart-item-stock">
                    Tồn kho: ${stock}
                </p>

                ${problemMessage ? `
                    <p class="cart-item-warning">
                        ${escapeHtml(problemMessage)}
                    </p>
                ` : ''}

                <div class="cart-item-actions">

                    <div class="cart-quantity">

                        <button
                            type="button"
                            data-action="decrease"
                            aria-label="Giảm số lượng"
                            ${unavailable || quantity <= 1 ? 'disabled' : ''}
                        >−</button>

                        <input
                            type="number"
                            class="cart-quantity-input"
                            min="1"
                            max="${Math.max(1, Math.min(stock, 999))}"
                            value="${quantity}"
                            aria-label="Số lượng"
                            ${unavailable ? 'disabled' : ''}
                        >

                        <button
                            type="button"
                            data-action="increase"
                            aria-label="Tăng số lượng"
                            ${unavailable || quantity >= Math.min(stock, 999) ? 'disabled' : ''}
                        >+</button>

                    </div>

                    <button
                        type="button"
                        class="cart-remove"
                        data-action="remove"
                    >
                        Xóa
                    </button>

                </div>

            </div>

            <div class="cart-line-total">
                ${money(item.line_total)}
            </div>
        `;

        rows.appendChild(row);
    });
    cartItems.replaceChildren(rows);

    document.getElementById('cart-subtotal').textContent =
        money(cart.subtotal);

    document.getElementById('cart-shipping').textContent =
        money(cart.shipping_fee);

    document.getElementById('cart-discount').textContent =
        cart.discount > 0 ? '−' + money(cart.discount) : money(0);

    document.getElementById('cart-total').textContent =
        money(cart.total);

    document.getElementById('cart-price-type').textContent =
        cart.price_type === 'member'
            ? 'Đang áp dụng giá thành viên'
            : 'Đang áp dụng giá khách';

    const couponApplied =
        document.getElementById('coupon-applied');

    couponApplied.hidden = !cart.coupon;

    document.getElementById('coupon-name').textContent =
        cart.coupon ? cart.coupon.code : '';

    checkoutButton.disabled = !cart.can_checkout || busy;

    document.getElementById('checkout-warning').hidden =
        isEmpty || cart.can_checkout;
}

function setBusy(value) {
    busy = value;

    cartContent.classList.toggle('is-loading', value);
    cartContent.setAttribute('aria-busy', String(value));

    if (value) {
        cartContent
            .querySelectorAll('button, input')
            .forEach(element => {
                element.disabled = true;
            });
    } else {
        couponForm.querySelectorAll('button, input')
            .forEach(element => {
                element.disabled = false;
            });

        document.getElementById('remove-coupon').disabled = false;

        renderCart();
    }
}

async function cartRequest(url, method, body = null) {
    if (busy) {
        return;
    }

    showMessage('');
    couponError.textContent = '';

    setBusy(true);

    try {
        const options = {
            method: method,

            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',

                'X-CSRF-TOKEN': document.querySelector(
                    'meta[name="csrf-token"]'
                ).content
            }
        };

        if (body !== null) {
            options.body = JSON.stringify(body);
        }

        const response = await fetch(url, options);

        if (response.status === 419) {
            showMessage(
                'Phiên làm việc đã hết hạn. Trang sẽ được tải lại.',
                'error'
            );

            setTimeout(() => location.reload(), 1500);
            return;
        }

        if (response.status >= 500) {
            showMessage(
                'Máy chủ đang gặp lỗi. Vui lòng thử lại.',
                'error'
            );

            return;
        }

        const data = await response.json();

        // setBusy(false) renders the updated cart once, including disabled controls.
        if (data.cart) cart = data.cart;

        if (Array.isArray(data.notices)) {
            renderNotices(data.notices);
        }

        if (!response.ok || !data.ok) {
            switch (data.code) {
                case 'COUPON_INVALID':
                case 'COUPON_MIN_NOT_MET':
                    couponError.textContent = data.message;
                    break;

                case 'VALIDATION':
                    const errors = Object.values(
                        data.errors || {}
                    ).flat();

                    showMessage(
                        errors.join(' ') || data.message,
                        'error'
                    );
                    break;

                case 'NOT_ENOUGH_STOCK':
                case 'PRODUCT_UNAVAILABLE':
                case 'NOT_IN_CART':
                    showMessage(data.message, 'error');
                    break;

                // R-23: the account was locked while logged in; the server has logged it out.
                case 'ACCOUNT_LOCKED':
                    showMessage(data.message, 'error');
                    setTimeout(() => location.assign('/login'), 1500);
                    break;

                case 'TOO_MANY_REQUESTS':
                    couponError.textContent = data.message;
                    break;

                default:
                    showMessage(
                        data.message || 'Không thể cập nhật giỏ hàng.',
                        'error'
                    );
            }

            return;
        }

        showMessage(data.message);

        if (method === 'POST' && url === config.couponUrl) {
            couponCode.value = '';
        }

    } catch (error) {
        showMessage(
            'Không thể kết nối hoặc đọc phản hồi từ máy chủ.',
            'error'
        );

        console.error(error);

    } finally {
        setBusy(false);
    }
}

function updateQuantity(id, quantity) {
    const item = cart.items.find(
        product => Number(product.product_id) === id
    );

    if (!item) {
        return;
    }

    if (
        !Number.isInteger(quantity) ||
        quantity < 1 ||
        quantity > Math.min(item.stock, 999)
    ) {
        showMessage(
            `Số lượng phải từ 1 đến ${Math.min(item.stock, 999)}.`,
            'error'
        );

        renderCart();
        return;
    }

    if (quantity === Number(item.quantity)) {
        return;
    }

    cartRequest(
        `${config.itemsUrl}/${id}`,
        'PATCH',
        { quantity: quantity }
    );
}

cartItems.addEventListener('click', event => {
    const button = event.target.closest('button[data-action]');

    if (!button || busy) {
        return;
    }

    const row = button.closest('.cart-item');
    const id = Number(row.dataset.id);

    const item = cart.items.find(
        product => Number(product.product_id) === id
    );

    if (!item) {
        return;
    }

    const action = button.dataset.action;

    if (action === 'increase') {
        updateQuantity(id, Number(item.quantity) + 1);
    }

    if (action === 'decrease') {
        const quantity = Number(item.quantity) - 1;

        updateQuantity(
            id,
            Math.min(quantity, Number(item.stock), 999)
        );
    }

    if (action === 'remove') {
        cartRequest(
            `${config.itemsUrl}/${id}`,
            'DELETE'
        );
    }
});

cartItems.addEventListener('change', event => {
    if (
        !event.target.matches('.cart-quantity-input') ||
        busy
    ) {
        return;
    }

    const row = event.target.closest('.cart-item');
    const id = Number(row.dataset.id);

    updateQuantity(id, Number(event.target.value));
});

couponForm.addEventListener('submit', event => {
    event.preventDefault();

    const code = couponCode.value.trim();

    if (!code) {
        couponError.textContent = 'Vui lòng nhập mã giảm giá.';
        return;
    }

    cartRequest(
        config.couponUrl,
        'POST',
        { code: code }
    );
});

document.getElementById('remove-coupon')
    .addEventListener('click', () => {
        cartRequest(config.couponUrl, 'DELETE');
    });

checkoutButton.addEventListener('click', () => {
    if (cart.can_checkout && !busy) {
        window.location.href = checkoutButton.dataset.url;
    }
});

renderCart();

renderNotices(window.cartInitialData.notices);

// A restored page may contain a cart that was already checked out.
window.addEventListener('pageshow', event => {
    if (event.persisted) location.reload();
});
