document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('[data-checkout]');
    if (!form) return;
    const deliveryBox = document.getElementById('delivery-box');
    const area = deliveryBox.querySelector('select[name="delivery_area_id"]');
    const address = deliveryBox.querySelector('textarea');
    const submit = form.querySelector('button[type="submit"]');
    const orderTypes = document.querySelectorAll('input[name="order_type"]');
    const deliveryFee = document.getElementById('delivery-fee');
    const total = document.getElementById('total-price');
    const zeroFee = deliveryFee.textContent.trim();
    const subtotal = total.textContent.trim();

    function updateSummary() {
        const delivery = document.querySelector('input[name="order_type"]:checked').value === 'delivery';
        const selectedArea = delivery ? area.selectedOptions[0] : null;

        deliveryBox.classList.toggle('d-none', !delivery);
        area.disabled = address.disabled = !delivery;
        area.required = address.required = delivery;
        deliveryFee.textContent = selectedArea?.dataset.fee ?? zeroFee;
        total.textContent = selectedArea?.dataset.total ?? subtotal;
    }

    area.addEventListener('change', updateSummary);
    orderTypes.forEach((orderType) => orderType.addEventListener('change', updateSummary));
    form.addEventListener('submit', event => {
        if (submit.disabled) {
            event.preventDefault();
            return;
        }
        submit.disabled = true;
    });
    window.addEventListener('pageshow', () => {
        submit.disabled = false;
        updateSummary();
    });
    updateSummary();
});
