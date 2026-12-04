<x-front-layout title="Checkout">

@php($subtotal = $cart->total())

<form action="{{ route('restaurant.checkout', [$restaurant, $branch]) }}" method="POST" data-checkout>
    @csrf

    <div class="checkout-page dots-bg">
        <div class="container">
            <div class="row g-4">

                {{-- LEFT --}}
                <div class="col-lg-7">

                    {{-- ORDER TYPE --}}
                    <div class="checkout-card">

                        <h4 class="checkout-title">{{ trans('Order Type') }}</h4>

                        <div class="d-flex gap-3">

                            <label class="payment-option w-100">
                                <input type="radio" name="order_type" value="delivery" @checked(old('order_type', 'delivery') === 'delivery')>
                                <span>{{ trans('Delivery') }}</span>
                            </label>

                            <label class="payment-option w-100">
                                <input type="radio" name="order_type" value="pickup" @checked(old('order_type') === 'pickup')>
                                <span>{{ trans('Pickup') }}</span>
                            </label>

                        </div>

                    </div>

                    {{-- DELIVERY --}}
                    <div id="delivery-box" class="checkout-card mt-4">

                        <h4 class="checkout-title">{{ trans('Delivery Details') }}</h4>

                        <div class="mb-3">
                            <label for="checkout-area">{{ trans('Area') }}</label>
                            <select name="delivery_area_id" id="checkout-area" class="form-control @error('delivery_area_id') is-invalid @enderror">
                                <option value="">{{ trans('Select Area') }}</option>
                                @foreach($areas as $area)
                                    <option value="{{ $area->id }}"
                                        data-fee="{{ App\Helpers\Currency::format($area->delivery_fee) }}"
                                        data-total="{{ App\Helpers\Currency::format($subtotal + $area->delivery_fee) }}"
                                        @selected((string) old('delivery_area_id') === (string) $area->id)>
                                        {{ App\Helpers\Currency::format($area->delivery_fee) }} - {{ $area->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('delivery_area_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div>
                            <label for="checkout-address">{{ trans('Street Address') }}</label>
                            <textarea id="checkout-address" name="street_address" autocomplete="street-address" rows="3" maxlength="255" class="form-control @error('street_address') is-invalid @enderror">{{ old('street_address') }}</textarea>
                            @error('street_address')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                    </div>

                    {{-- CUSTOMER INFO --}}
                    <div class="checkout-card mt-4">

                        <h4 class="checkout-title">{{ trans('Customer Info') }}</h4>

                        <input type="text" name="customer_name" autocomplete="name" required maxlength="100" aria-label="{{ __('Full Name') }}" class="form-control mb-2 @error('customer_name') is-invalid @enderror" placeholder="{{ trans('Full Name') }}"
                        value="{{ old('customer_name', auth()->user()?->name) }}">
                        @error('customer_name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <input type="tel" name="customer_phone" autocomplete="tel" inputmode="numeric" required maxlength="15" aria-label="{{ __('Phone') }}" class="form-control mb-2 @error('customer_phone') is-invalid @enderror" placeholder="{{ trans('Phone') }}" value="{{ old('customer_phone') }}">
                        @error('customer_phone')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <input type="email" name="customer_email" autocomplete="email" maxlength="255" aria-label="{{ __('Email (optional)') }}" class="form-control @error('customer_email') is-invalid @enderror" placeholder="{{ trans('Email (optional)') }}" value="{{ old('customer_email') }}">
                        @error('customer_email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- PAYMENT --}}
                    <div class="checkout-card mt-4">

                        <h4 class="checkout-title">{{ trans('Payment Method') }}</h4>

                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="cod" checked>
                            <span>💵 {{ trans('Cash') }}</span>
                        </label>

                        <label class="payment-option mt-2 opacity-50">
                            <input type="radio" disabled>
                            <span>💳 {{ trans('Online Payment (Coming Soon)') }}</span>
                        </label>

                    </div>

                </div>

                {{-- RIGHT --}}
                <div class="col-lg-5">

                    <div class="checkout-card">

                        <h4 class="checkout-title">{{ trans('Order Summary') }}</h4>

                        <div class="summary-row">
                            <span>{{ trans('Subtotal') }}</span>
                            <span>{{ App\Helpers\Currency::format($subtotal) }}</span>
                        </div>

                        <div class="summary-row">
                            <span>{{ trans('Delivery') }}</span>
                            <span id="delivery-fee">{{ App\Helpers\Currency::format(0) }}</span>
                        </div>

                        <div class="summary-row total">
                            <span>{{ trans('Total') }}</span>
                            <span id="total-price">
                                {{ App\Helpers\Currency::format($subtotal) }}
                            </span>
                        </div>

                        <button type="submit" class="checkout-btn">
                            {{ trans('Place Order') }}
                        </button>

                    </div>
                </div>
            </div>
        </div>
    </div>

</form>

@push('scripts')
        @vite(['resources/js/checkout.js'])
@endpush

</x-front-layout>
