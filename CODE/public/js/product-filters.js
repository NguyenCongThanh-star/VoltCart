(() => {
    const form = document.querySelector('#filter-form');
    const panel = form.closest('details');
    const count = document.querySelector('#product-count');
    const results = document.querySelector('#product-results');
    const mobile = matchMedia('(max-width: 768px)');
    let timer;
    let pending;

    panel.open = !mobile.matches;
    mobile.addEventListener('change', () => panel.open = !mobile.matches);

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
            count.textContent = page.querySelector('#product-count').textContent;
            results.replaceChildren(...next.children);
            history.replaceState(null, '', url);

            // Keep the header search and category highlight in sync.
            document.querySelector('.search-form input').value = form.elements.q.value;
            const nav = document.querySelector('.nav-content');
            nav.replaceChildren(...page.querySelector('.nav-content').children);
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

    form.addEventListener('input', event => {
        if (!event.isComposing) schedule(event.target.type === 'checkbox' ? 0 : 500);
    });
    document.querySelector('#sort').addEventListener('change', () => schedule(0));
    form.addEventListener('submit', event => {
        event.preventDefault();
        schedule(0);
        if (mobile.matches) panel.open = false;
        document.querySelector('.listing-toolbar').scrollIntoView({ block: 'nearest' });
    });
})();
