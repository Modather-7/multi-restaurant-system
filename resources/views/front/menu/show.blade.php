<x-front-layout :title="$product->name">
    @php
        $price = $product->selling_price;
        $quantity = max(1, min(50, (int) old('quantity', 1)));
        $currency = config('app.currency', 'EGP');
    @endphp
    <section class="dish-page dots-bg">
        <div class="dish-shell">
            <nav class="dish-path" aria-label="{{ __('Menu') }}">
                <a href="{{ route('restaurant.menu.index', [$restaurant, $branch]) }}">{{ __('Menu') }}</a>
                @if ($product->category)
                    <span aria-hidden="true">/</span>
                    <bdi>{{ $product->category->name }}</bdi>
                @endif
            </nav>

            <div class="dish-spread">
                <div @class(['dish-photo', 'dish-photo-empty' => ! $product->image])>
                    <i class="lni lni-dinner" aria-hidden="true"></i>
                    @if ($product->image)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" fetchpriority="high" onerror="this.hidden = true">
                    @endif
                </div>

                <div class="dish-order">
                    <h1><bdi>{{ $product->name }}</bdi></h1>
                    <div class="dish-price">
                        <strong><bdi>{{ App\Helpers\Currency::format($price) }}</bdi></strong>
                        @if ($price < $product->price)
                            <del><bdi>{{ App\Helpers\Currency::format($product->price) }}</bdi></del>
                        @endif
                    </div>

                    @if ($product->ingredients)
                        <p class="dish-description" dir="auto">{{ $product->ingredients }}</p>
                    @endif

                    <form method="POST" action="{{ route('restaurant.cart.store', [$restaurant, $branch]) }}"
                        data-dish-order data-unit-price="{{ $price }}" data-currency="{{ $currency }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <label for="dish-notes">{{ __('Special Instructions') }}</label>
                        <textarea id="dish-notes" name="notes" rows="2" maxlength="200" placeholder="{{ __('Add notes, allergies...') }}">{{ old('notes') }}</textarea>
                        @error('notes') <p class="dish-error">{{ $message }}</p> @enderror

                        <label for="dish-quantity">{{ __('Quantity') }}</label>
                        <div class="dish-actions">
                            <div class="dish-quantity" dir="ltr">
                                <button type="button" data-quantity-step="-1" aria-label="{{ __('Decrease quantity') }}" disabled>−</button>
                                <input id="dish-quantity" name="quantity" type="number" inputmode="numeric"
                                    min="1" max="50" step="1" value="{{ $quantity }}" required>
                                <button type="button" data-quantity-step="1" aria-label="{{ __('Increase quantity') }}" disabled>+</button>
                            </div>
                            <button type="submit" class="dish-submit">
                                <span><i class="lni lni-cart-full" aria-hidden="true"></i>{{ __('Add To Cart') }}</span>
                                <bdi data-dish-total aria-live="polite">{{ App\Helpers\Currency::format($price * $quantity, $currency) }}</bdi>
                            </button>
                        </div>
                        @error('quantity') <p class="dish-error">{{ $message }}</p> @enderror
                    </form>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            {
                const form = document.querySelector('[data-dish-order]');
                const input = form.elements.quantity;
                const [decrease, increase] = form.querySelectorAll('[data-quantity-step]');
                const total = form.querySelector('[data-dish-total]');
                const min = Number(input.min);
                const max = Number(input.max);
                const unitPrice = Number(form.dataset.unitPrice);
                const money = new Intl.NumberFormat('en-US', {
                    style: 'currency',
                    currency: form.dataset.currency,
                    minimumFractionDigits: 0,
                });

                const updateOrder = () => {
                    const quantity = input.valueAsNumber;
                    decrease.disabled = quantity <= min;
                    increase.disabled = quantity >= max;
                    total.textContent = input.validity.valid ? money.format(unitPrice * quantity) : '—';
                };

                for (const button of [decrease, increase]) {
                    button.addEventListener('click', () => {
                        const quantity = Number.isFinite(input.valueAsNumber) ? Math.trunc(input.valueAsNumber) : min;
                        input.value = Math.max(min, Math.min(max, quantity + Number(button.dataset.quantityStep)));
                        updateOrder();
                    });
                }

                input.addEventListener('input', updateOrder);
                window.addEventListener('pageshow', updateOrder);
                updateOrder();
            }
        </script>
    @endpush
</x-front-layout>
