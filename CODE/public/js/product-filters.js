(() => {
    const form = document.querySelector('#filter-form');
    const panel = form.closest('details');
    const count = document.querySelector('#product-count');
    const results = document.querySelector('#product-results');
    const header = document.querySelector('#catalog-header');
    const sliders = form.querySelector('.price-sliders');
    const [low, high] = sliders.querySelectorAll('input');
    const mobile = matchMedia('(max-width: 768px)');
    let timer;
    let pending;

    panel.open = !mobile.matches;
    mobile.addEventListener('change', () => panel.open = !mobile.matches);
    document.querySelector('.listing-page').classList.add('filters-ready');
    sliders.hidden = false;
    results.querySelectorAll('[data-clear]').forEach(labelClearButton);

    function labelClearButton(button) {
        button.setAttribute('aria-label', 'Bỏ lọc ' + button.textContent);
    }

    function syncPrices() {
        low.value = form.elements.min_price.value || low.min;
        high.value = form.elements.max_price.value || high.max;
        sliders.style.setProperty('--low', (100 * low.value / low.max) + '%');
        sliders.style.setProperty('--high', (100 * high.value / high.max) + '%');
        low.style.zIndex = low.value === low.max ? 2 : 1;
    }
    syncPrices();

    // Keep Laravel responsible for prices, validation, product cards and pagination.
    async function filter() {
        if (!form.reportValidity()) return;
        const url = new URL(form.action);
        for (const [name, value] of new FormData(form)) {
            if (value.trim()) url.searchParams.append(name, value.trim());
        }

        const request = new AbortController();
        pending = request;
        results.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(url, { signal: request.signal });
            if (!response.ok) throw new Error();
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            if (request.signal.aborted) return;
            const next = page.querySelector('#product-results');
            const nextHeader = page.querySelector('#catalog-header');
            if (!header.isEqualNode(nextHeader)) {
                const scroll = header.querySelector('.brand-rail').scrollLeft;
                header.replaceChildren(...nextHeader.childNodes);
                header.querySelector('.brand-rail').scrollLeft = scroll;
            }
            count.textContent = page.querySelector('#product-count').textContent;
            results.replaceChildren(...next.children);
            results.querySelectorAll('[data-clear]').forEach(labelClearButton);
            history.replaceState(null, '', url);

            // Keep the header search and category highlight in sync.
            document.querySelector('.search-form input').value = form.elements.q.value;
            const nav = document.querySelector('.nav-content');
            const nextNav = page.querySelector('.nav-content');
            if (!nav.isEqualNode(nextNav)) nav.replaceChildren(...nextNav.childNodes);
        } catch (error) {
            if (!request.signal.aborted) location.assign(url);
        } finally {
            if (pending === request) results.removeAttribute('aria-busy');
        }
    }

    function schedule(delay) {
        clearTimeout(timer);
        pending?.abort();
        timer = setTimeout(filter, delay);
    }

    results.addEventListener('click', event => {
        const button = event.target.closest('[data-clear]');
        if (!button) return;
        const field = Array.from(form.elements).find(input => input.name === button.dataset.clear
            && (input.type !== 'checkbox' || input.value === button.value));
        if (!field) return;
        if (field.type === 'checkbox') field.checked = false;
        else field.value = '';
        syncPrices();
        schedule(0);
    });

    form.addEventListener('input', event => {
        const input = event.target;
        if (input.type === 'range') {
            if (+low.value > +high.value) input.value = input === low ? high.value : low.value;
            const limit = input === low ? low.min : high.max;
            form.elements[input.dataset.field].value = input.value === limit ? '' : input.value;
        }
        if (input.type === 'number' || input.type === 'range') syncPrices();
        if (!event.isComposing) schedule(input.type === 'checkbox' ? 0 : 500);
    });
    document.querySelector('#sort').addEventListener('change', () => schedule(0));
    form.addEventListener('submit', event => {
        event.preventDefault();
        schedule(0);
        if (mobile.matches) panel.open = false;
        document.querySelector('.listing-toolbar').scrollIntoView({ block: 'nearest' });
    });
})();
