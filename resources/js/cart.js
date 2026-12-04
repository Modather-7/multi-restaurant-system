const cart = document.querySelector('[data-cart-currency]');
const wrapper = cart.querySelector('#cart-wrapper');
const error = cart.querySelector('[data-cart-error]');
const checkout = cart.querySelector('[data-cart-checkout]');
const currency = new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: cart.dataset.cartCurrency,
    minimumFractionDigits: 0,
});
let pending = 0;

function updateTotals() {
    let subtotal = 0;
    let quantity = 0;
    for (const row of wrapper.querySelectorAll('.cart-item')) {
        const count = Number(row.querySelector('.item-quantity').value);
        const total = count * Number(row.dataset.price);
        row.querySelector('.cart-total').textContent = currency.format(total);
        subtotal += total;
        quantity += count;
    }
    for (const total of wrapper.querySelectorAll('[data-cart-total]')) {
        total.textContent = currency.format(subtotal);
    }
    document.querySelector('#cart-badge-nav').textContent = quantity;
}

checkout?.addEventListener('click', event => {
    if (pending) event.preventDefault();
});

wrapper.addEventListener('click', async event => {
    const button = event.target.closest('button');
    const row = button?.closest('.cart-item');
    if (!row || row.getAttribute('aria-busy') === 'true') return;

    const minus = row.querySelector('.qty-minus');
    const plus = row.querySelector('.qty-plus');
    const remove = row.querySelector('.remove-item');
    if (button !== minus && button !== plus && button !== remove) return;

    const input = row.querySelector('.item-quantity');
    const nextQuantity = Math.max(1, Math.min(50, Number(input.value) + (button === plus ? 1 : -1)));
    const deleting = button === remove;
    error.hidden = true;
    row.setAttribute('aria-busy', 'true');
    minus.disabled = plus.disabled = remove.disabled = true;
    pending++;
    checkout.setAttribute('aria-disabled', 'true');

    try {
        const response = await fetch(row.dataset.cartUrl, {
            method: deleting ? 'DELETE' : 'PUT',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': cart.dataset.csrf,
            },
            body: deleting ? undefined : JSON.stringify({ quantity: nextQuantity }),
        });
        if (!response.ok || response.redirected) throw new Error('Cart request failed');

        if (deleting) {
            const adjacentRow = row.nextElementSibling ?? row.previousElementSibling;
            row.remove();
            if (!wrapper.querySelector('.cart-item')) {
                wrapper.replaceChildren(document.querySelector('#empty-cart-template').content.cloneNode(true));
            }
            (adjacentRow?.querySelector('.remove-item') ?? wrapper.querySelector('a'))?.focus();
        } else {
            input.value = nextQuantity;
        }
        updateTotals();
    } catch {
        error.hidden = false;
    } finally {
        pending--;
        row.removeAttribute('aria-busy');
        minus.disabled = Number(input.value) <= 1;
        plus.disabled = Number(input.value) >= 50;
        remove.disabled = false;
        if (!pending) checkout.removeAttribute('aria-disabled');
    }
});
