<x-front-layout title="Cart">

    <section class="cart-page dots-bg" data-cart-currency="{{ config('app.currency', 'EGP') }}" data-csrf="{{ csrf_token() }}">
        <div class="container">
            <p class="alert alert-danger" data-cart-error role="alert" hidden>{{ __('Could not update your cart. Please try again.') }}</p>
            <div class="row g-4" id="cart-wrapper">

                @if ($cart->get()->isEmpty())
                    <div class="col-lg-8 mx-auto">
                        @include('front.cart._empty')
                    </div>
                @else

                    {{-- HEADER --}}
                    <div id="cart-header">
                        <div class="cart-header">
                            <div>
                                <h1>{{ trans('Your Cart') }}</h1>
                                <p>
                                    {{ trans('Review your selected meals and checkout or') }}
                                    <a href="{{ route('restaurant.menu.index', [$restaurant, $branch]) }}"
                                    class="continue-shopping">
                                        {{ trans('Continue Shopping') }}
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- CART ITEMS --}}
                    <div class="col-lg-8">

                        <div class="cart-card">

                            @foreach ($cart->get() as $item)
                                <div class="cart-item"
                                    data-cart-url="{{ route('restaurant.cart.update', [$restaurant, $branch, $item]) }}"
                                    data-price="{{ $item->product->selling_price }}">

                                    {{-- IMAGE --}}
                                    <div class="cart-item-image">
                                        <i class="lni lni-dinner" aria-hidden="true"></i>
                                        @if ($item->product->image)
                                            <img src="{{ $item->product->image_url }}" alt="" onerror="this.hidden = true">
                                        @endif
                                    </div>

                                    {{-- INFO --}}
                                    <div class="cart-item-info">
                                        <h5>
                                            <a href="{{ route('restaurant.menu.show', [$restaurant, $branch, $item->product->slug]) }}">
                                                {{ $item->product->name }}
                                            </a>
                                        </h5>

                                        <div class="cart-item-notes">
                                            @if ($item->notes)
                                                <span class="notes">( {{ $item->notes }} )</span>
                                            @endif
                                        </div>

                                    </div>

                                    {{-- QUANTITY --}}
                                    <div class="cart-quantity" dir="ltr">
                                        <button type="button" class="qty-minus" aria-label="{{ __('Decrease quantity') }}" @disabled($item->quantity <= 1)>−</button>

                                        <input type="text"
                                            value="{{ $item->quantity }}"
                                            class="item-quantity"
                                            aria-label="{{ __('Quantity') }}"
                                            readonly>

                                        <button type="button" class="qty-plus" aria-label="{{ __('Increase quantity') }}" @disabled($item->quantity >= 50)>+</button>
                                    </div>

                                    {{-- TOTAL --}}
                                    <div class="cart-total">
                                        {{ App\Helpers\Currency::format($item->quantity * $item->product->selling_price) }}
                                    </div>

                                    {{-- REMOVE --}}
                                    <div class="cart-remove">
                                        <button type="button" class="remove-item" aria-label="{{ __('Remove item') }} — {{ $item->product->name }}">
                                            <i class="lni lni-trash-can" aria-hidden="true"></i>
                                        </button>
                                    </div>

                                </div>
                            @endforeach

                        </div>

                    </div>

                    {{-- SUMMARY --}}
                    <div class="col-lg-4">

                        <div class="summary-card">

                            <h4>{{ trans('Order Summary') }}</h4>

                            <div class="summary-row">
                                <span>{{ trans('Subtotal') }}</span>
                                <span data-cart-total>{{ App\Helpers\Currency::format($cart->total()) }}</span>
                            </div>

                            <div class="summary-row total">
                                <span>{{ trans('Total') }}</span>
                                <span data-cart-total aria-live="polite">{{ App\Helpers\Currency::format($cart->total()) }}</span>
                            </div>

                            <a class="checkout-btn" data-cart-checkout href="{{ route('restaurant.checkout', [$restaurant, $branch]) }}">
                                {{ trans('Proceed to Checkout') }}
                            </a>

                        </div>

                    </div>

                @endif
                {{-- END CART ITEMS --}}

            </div>
        </div>
    </section>

    @push('scripts')
        @vite(['resources/js/cart.js'])

        <template id="empty-cart-template">
            <div class="col-lg-8 mx-auto">
                @include('front.cart._empty')
            </div>
        </template>
    @endpush

</x-front-layout>
