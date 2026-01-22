import './bootstrap';

const qs = (selector, context = document) => context.querySelector(selector);
const qsa = (selector, context = document) => Array.from(context.querySelectorAll(selector));

let toastTimeout;

const toastEl = qs('#app-toast');
const toastText = toastEl?.querySelector('[data-toast-text]');

function showToast(message, type = 'success') {
    if (!toastEl || !toastText || !message) return;

    toastText.textContent = message;
    toastEl.dataset.type = type;
    toastEl.classList.remove('hidden', 'opacity-0');

    requestAnimationFrame(() => {
        toastEl.classList.remove('opacity-0', '-translate-y-2');
    });

    clearTimeout(toastTimeout);
    toastTimeout = setTimeout(() => {
        hideToast();
    }, 3400);
}

window.showToast = showToast;

function hideToast() {
    if (!toastEl) return;
    toastEl.classList.add('opacity-0', '-translate-y-2');
    setTimeout(() => toastEl.classList.add('hidden'), 240);
}

function initToast() {
    const closeBtn = toastEl?.querySelector('[data-toast-close]');
    closeBtn?.addEventListener('click', hideToast);

    const flashMessage = toastEl?.dataset.message;
    if (flashMessage) {
        showToast(flashMessage);
    }
}

function initNav() {
    const toggle = qs('[data-nav-toggle]');
    const menu = qs('#mobile-nav');
    if (!toggle || !menu) return;

    toggle.addEventListener('click', () => {
        const isOpen = menu.classList.toggle('hidden');
        toggle.setAttribute('aria-expanded', (!isOpen).toString());
    });
}

function initMenuFilters() {
    const search = qs('#menu-search');
    const dietary = qs('#dietary-filter');
    const categoryButtons = qsa('[data-category-filter]');
    const sections = qsa('[data-category-section]');
    const emptyState = qs('#menu-empty');

    if (!search && !dietary) return;

    let activeCategory = '';

    const applyFilters = () => {
        const query = (search?.value || '').trim().toLowerCase();
        const diet = (dietary?.value || '').toLowerCase();
        let visibleCount = 0;

        sections.forEach((section) => {
            const cards = qsa('[data-item-card]', section);
            let hasVisible = false;

            cards.forEach((card) => {
                const name = card.dataset.name || '';
                const tags = (card.dataset.tags || '').toLowerCase();
                const category = card.dataset.category || '';

                const matchesSearch = !query || name.includes(query);
                const matchesDiet = !diet || tags.includes(diet);
                const matchesCategory = !activeCategory || category === activeCategory;

                const show = matchesSearch && matchesDiet && matchesCategory;
                card.classList.toggle('hidden', !show);

                if (show) {
                    hasVisible = true;
                    visibleCount += 1;
                }
            });

            section.classList.toggle('hidden', !hasVisible);
        });

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    };

    search?.addEventListener('input', applyFilters);
    dietary?.addEventListener('change', applyFilters);

    categoryButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeCategory = btn.dataset.categoryFilter || '';
            categoryButtons.forEach((b) => b.classList.remove('bg-forest', 'text-card'));
            if (activeCategory === '') {
                btn.classList.add('bg-forest', 'text-card');
            } else {
                btn.classList.add('bg-forest', 'text-card');
            }
            applyFilters();
        });
    });

    document.addEventListener('keydown', (event) => {
        const isSearchShortcut = (event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k';
        if (isSearchShortcut && search) {
            event.preventDefault();
            search.focus();
        }
    });

    applyFilters();
}

function initModal() {
    const modal = qs('#item-modal');
    if (!modal) return;

    const closeButtons = qsa('.js-modal-close', modal);
    const nameEl = qs('#modal-item-name', modal);
    const categoryEl = qs('#modal-item-category', modal);
    const descEl = qs('#modal-item-description', modal);
    const priceEl = qs('#modal-item-price', modal);
    const tagsEl = qs('#modal-item-tags', modal);
    const imageEl = qs('#modal-item-image', modal);

    const openModal = (data) => {
        if (nameEl) nameEl.textContent = data.name || 'Menu item';
        if (categoryEl) categoryEl.textContent = data.category || 'Bean & Bloom';
        if (descEl) descEl.textContent = data.description || '';
        if (priceEl) priceEl.textContent = `$${data.price || '0.00'}`;
        if (imageEl) {
            if (data.image) {
                imageEl.src = data.image;
            } else {
                imageEl.src = 'https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=900&q=80';
            }
            imageEl.alt = data.name || 'Menu item';
        }

        if (tagsEl) {
            tagsEl.innerHTML = '';
            (data.tags || []).forEach((tag) => {
                const chip = document.createElement('span');
                chip.className = 'rounded-full bg-soft px-3 py-1 text-xs font-semibold text-forest shadow-sm';
                chip.textContent = tag;
                tagsEl.appendChild(chip);
            });
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-open-modal="item-modal"]');
        if (trigger) {
            const tags = (trigger.dataset.itemTags || '').split(',').filter(Boolean);
            openModal({
                name: trigger.dataset.itemName,
                category: trigger.dataset.itemCategory,
                description: trigger.dataset.itemDescription,
                price: trigger.dataset.itemPrice,
                tags,
                image: trigger.dataset.itemImage,
            });
        }
    });

    closeButtons.forEach((btn) => btn.addEventListener('click', closeModal));
    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeModal();
    });
}

function initCart() {
    const addButtons = qsa('[data-add-to-cart]');
    if (!addButtons.length) return;

    const cartItemsEl = qs('#cart-items');
    const cartEmptyEl = qs('#cart-empty');
    const cartTotalEl = qs('#cart-total');
    const cartCountEl = qs('#cart-count');
    const cartInput = qs('#cart-json');
    const checkoutForm = qs('#checkout-form');
    const submitBtn = checkoutForm?.querySelector('button[type="submit"]');
    const pickupInput = checkoutForm?.querySelector('input[name="pickup_time"]');

    const cart = {};
    const itemLookup = {};

    addButtons.forEach((btn) => {
        const id = parseInt(btn.dataset.id || '0', 10);
        const price = parseFloat(btn.dataset.price || '0');
        if (id && !Number.isNaN(price)) {
            itemLookup[id] = {
                name: btn.dataset.name || 'Item',
                price,
            };
        }
    });

    const renderCart = () => {
        const items = Object.values(cart);

        if (!items.length) {
            cartItemsEl?.classList.add('hidden');
            cartEmptyEl?.classList.remove('hidden');
            if (cartTotalEl) cartTotalEl.textContent = '$0.00';
            if (cartCountEl) cartCountEl.textContent = '0 items';
            if (cartInput) cartInput.value = '[]';
            return;
        }

        if (cartItemsEl) {
            cartItemsEl.innerHTML = '';
        }

        let total = 0;

        items.forEach((item) => {
            const lineTotal = item.price * item.quantity;
            total += lineTotal;

            if (cartItemsEl) {
                const row = document.createElement('div');
                row.className = 'flex items-center justify-between gap-3 rounded-xl border border-border bg-card px-3 py-3';
                row.innerHTML = `
                    <div>
                        <p class="text-sm font-semibold text-ink">${item.name}</p>
                        <p class="text-xs text-muted">$${item.price.toFixed(2)} • Qty ${item.quantity}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="rounded-full border border-border px-3 py-1 text-sm focus-ring" data-cart-action="dec" data-id="${item.id}" aria-label="Decrease ${item.name}">-</button>
                        <span class="text-sm font-semibold">${item.quantity}</span>
                        <button class="rounded-full border border-border px-3 py-1 text-sm focus-ring" data-cart-action="inc" data-id="${item.id}" aria-label="Increase ${item.name}">+</button>
                    </div>
                `;
                cartItemsEl.appendChild(row);
            }
        });

        if (cartItemsEl) cartItemsEl.classList.remove('hidden');
        cartEmptyEl?.classList.add('hidden');
        if (cartTotalEl) cartTotalEl.textContent = `$${total.toFixed(2)}`;
        if (cartCountEl) cartCountEl.textContent = `${items.length} item${items.length !== 1 ? 's' : ''}`;
        if (cartInput) cartInput.value = JSON.stringify(items.map(({ id, quantity }) => ({ id, quantity })));
    };

    try {
        const existingCart = cartInput?.value ? JSON.parse(cartInput.value) : [];
        existingCart.forEach((item) => {
            const meta = itemLookup[item.id];
            if (!meta) return;
            cart[item.id] = {
                id: item.id,
                name: meta.name,
                price: meta.price,
                quantity: Math.max(1, item.quantity || 1),
            };
        });
    } catch (error) {
        console.warn('Could not parse saved cart payload', error);
    }

    addButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = parseInt(btn.dataset.id || '0', 10);
            const name = btn.dataset.name || 'Item';
            const price = parseFloat(btn.dataset.price || '0');

            if (!id || Number.isNaN(price)) return;

            if (!cart[id]) {
                cart[id] = { id, name, price, quantity: 0 };
            }
            cart[id].quantity += 1;

            renderCart();
            showToast(`${name} added to cart`);
        });
    });

    cartItemsEl?.addEventListener('click', (event) => {
        const actionBtn = event.target.closest('[data-cart-action]');
        if (!actionBtn) return;

        const id = parseInt(actionBtn.dataset.id || '0', 10);
        const action = actionBtn.dataset.cartAction;

        if (!cart[id]) return;

        if (action === 'inc') {
            cart[id].quantity += 1;
        } else if (action === 'dec') {
            cart[id].quantity -= 1;
            if (cart[id].quantity <= 0) {
                delete cart[id];
            }
        }

        renderCart();
    });

    checkoutForm?.addEventListener('submit', (event) => {
        if (!Object.keys(cart).length) {
            event.preventDefault();
            showToast('Add at least one item before checking out.', 'error');
            return;
        }

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';
        }
    });

    if (pickupInput) {
        const now = new Date();
        const iso = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 16);
        pickupInput.min = iso;
    }

    renderCart();
}

document.addEventListener('DOMContentLoaded', () => {
    initNav();
    initToast();
    initMenuFilters();
    initModal();
    initCart();
    initImageGenerator();
    initOrderFeed();
    initAdminSearch();
    initMenuDrawer();
});

function initImageGenerator() {
    const container = qs('#image-generator');
    if (!container) return;
    const url = container.dataset.url;
    if (!url) return;

    qsa('[data-generate-image]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            try {
                const res = await fetch(url);
                const data = await res.json();
                const form = btn.closest('form');
                const input = form?.querySelector('input[name="image"]');
                if (input && data.url) {
                    input.value = data.url;
                    showToast('Image URL generated');
                }
            } catch (error) {
                console.error('Generate image failed', error);
                showToast('Could not generate image', 'error');
            }
        });
    });
}

function initOrderFeed() {
    const feed = qs('#order-feed');
    if (!feed) return;

    let lastId = parseInt(feed.dataset.lastId || '0', 10);
    let lastCancel = feed.dataset.lastCancel || '';
    const url = feed.dataset.url;
    if (!url) return;

    const poll = async () => {
        try {
            const params = new URLSearchParams({
                last_id: lastId.toString(),
                last_cancel: lastCancel || '',
            });
            const res = await fetch(`${url}?${params.toString()}`);
            if (!res.ok) throw new Error('bad response');
            const data = await res.json();
            if (data.latest_id) lastId = data.latest_id;
            if (data.latest_cancel) lastCancel = data.latest_cancel;

            if (data.new_orders?.length) {
                data.new_orders.forEach((order) => {
                    showToast(`New order #${order.code} - ${order.customer_name}`);
                });
            }

            if (data.cancelled?.length) {
                data.cancelled.forEach((order) => {
                    showToast(`Order #${order.code} was cancelled`, 'error');
                });
            }
        } catch (error) {
            console.warn('Order feed poll failed', error);
        } finally {
            setTimeout(poll, 8000);
        }
    };

    poll();
}

function initAdminSearch() {
    const modal = qs('#admin-search');
    if (!modal) return;
    const input = qs('#admin-search-input', modal);
    const resultsEl = qs('#admin-search-results', modal);
    const closeBtn = qs('[data-admin-search-close]', modal);
    const trigger = qs('[data-admin-search-trigger]');
    const url = modal.dataset.url;
    let abortController;

    const open = () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        input?.focus();
    };

    const close = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        if (abortController) abortController.abort();
    };

    const renderResults = (orders = [], menu = []) => {
        if (!resultsEl) return;
        resultsEl.innerHTML = '';
        if (!orders.length && !menu.length) {
            resultsEl.innerHTML = '<p class="text-sm text-muted px-2">No results yet.</p>';
            return;
        }

        const section = (title, items) => {
            const wrap = document.createElement('div');
            wrap.className = 'space-y-1';
            const h = document.createElement('p');
            h.className = 'text-xs uppercase tracking-[0.08em] text-muted px-1';
            h.textContent = title;
            wrap.appendChild(h);
            items.forEach((item) => {
                const row = document.createElement('a');
                row.href = item.url;
                row.className = 'flex items-center justify-between rounded-lg border border-border bg-card px-3 py-2 transition hover:border-forest hover:-translate-y-0.5';
                row.innerHTML = `<span class="text-sm font-semibold text-ink">${item.label}</span>${item.status ? `<span class="text-xs text-muted">${item.status}</span>` : ''}`;
                wrap.appendChild(row);
            });
            resultsEl.appendChild(wrap);
        };

        if (orders.length) section('Orders', orders);
        if (menu.length) section('Menu items', menu);
    };

    const search = async (term) => {
        if (!url || term.length < 2) {
            renderResults();
            return;
        }
        if (abortController) abortController.abort();
        abortController = new AbortController();
        try {
            const res = await fetch(`${url}?q=${encodeURIComponent(term)}`, { signal: abortController.signal });
            if (!res.ok) throw new Error('bad response');
            const data = await res.json();
            renderResults(data.orders || [], data.menu || []);
        } catch (error) {
            if (error.name !== 'AbortError') console.warn('Search failed', error);
        }
    };

    input?.addEventListener('input', (e) => search(e.target.value));
    closeBtn?.addEventListener('click', close);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) close();
    });
    document.addEventListener('keydown', (e) => {
        if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            open();
        }
        if (e.key === 'Escape') close();
    });
    trigger?.addEventListener('click', open);
}

function initMenuDrawer() {
    const drawer = qs('#menu-drawer');
    if (!drawer) return;
    const form = qs('#menu-drawer-form', drawer);
    const deleteBtn = qs('[data-menu-drawer-delete]', drawer);
    const closeBtn = qs('[data-menu-drawer-close]', drawer);

    const openDrawer = (data) => {
        if (!form) return;
        form.action = data.updateUrl;
        form.querySelector('input[name="name"]').value = data.name || '';
        form.querySelector('select[name="category_id"]').value = data.category || '';
        form.querySelector('input[name="price"]').value = data.price || '';
        form.querySelector('input[name="dietary_tags"]').value = data.tags || '';
        form.querySelector('input[name="image"]').value = data.image || '';
        const desc = form.querySelector('textarea[name="description"]');
        if (desc) desc.value = data.description || '';
        const featured = form.querySelector('input[name="is_featured"]');
        const active = form.querySelector('input[name="is_active"]');
        if (featured) featured.checked = data.featured === '1';
        if (active) active.checked = data.active === '1';
        deleteBtn.dataset.url = data.deleteUrl;
        drawer.classList.remove('hidden');
        drawer.classList.add('flex');
    };

    qsa('[data-menu-edit]').forEach((btn) => {
        btn.addEventListener('click', () => {
            openDrawer({
                updateUrl: btn.dataset.updateUrl,
                deleteUrl: btn.dataset.deleteUrl,
                name: btn.dataset.name,
                category: btn.dataset.category,
                price: btn.dataset.price,
                tags: btn.dataset.tags,
                image: btn.dataset.image,
                description: btn.dataset.description,
                featured: btn.dataset.featured,
                active: btn.dataset.active,
            });
        });
    });

    closeBtn?.addEventListener('click', () => {
        drawer.classList.add('hidden');
        drawer.classList.remove('flex');
    });
    drawer.addEventListener('click', (e) => {
        if (e.target === drawer) {
            drawer.classList.add('hidden');
            drawer.classList.remove('flex');
        }
    });

    deleteBtn?.addEventListener('click', () => {
        const url = deleteBtn.dataset.url;
        if (!url) return;
        const confirmDelete = window.confirm('Delete this menu item?');
        if (!confirmDelete) return;

        const formDelete = document.createElement('form');
        formDelete.method = 'POST';
        formDelete.action = url;
        formDelete.innerHTML = '<input type="hidden" name="_token" value="' + document.querySelector('meta[name=csrf-token]')?.content + '"><input type="hidden" name="_method" value="DELETE">';
        document.body.appendChild(formDelete);
        formDelete.submit();
    });
}
