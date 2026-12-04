@php
    $price = $product->selling_price;
    $discount = $product->price > 0 && $price < $product->price
        ? round(100 * (1 - $price / $product->price))
        : 0;
@endphp

<a class="menu-card" href="{{ route('restaurant.menu.show', [$restaurant, $branch, $product->slug]) }}"
    aria-labelledby="menu-product-{{ $product->id }}">
    <div class="menu-card-photo">
        <i class="lni lni-dinner" aria-hidden="true"></i>
        @if ($product->image)
            <img src="{{ $product->image_url }}" alt="" loading="lazy" decoding="async" onerror="this.hidden = true">
        @endif
        @if ($discount > 0)
            <span class="menu-card-discount"><bdi dir="ltr">−{{ $discount }}%</bdi></span>
        @endif
    </div>
    <div class="menu-card-body">
        <h4 id="menu-product-{{ $product->id }}"><bdi>{{ $product->name }}</bdi></h4>
        @if ($product->ingredients)
            <p dir="auto">{{ $product->ingredients }}</p>
        @endif
        <div class="menu-card-price">
            <strong><bdi>{{ App\Helpers\Currency::format($price) }}</bdi></strong>
            @if ($price < $product->price)
                <del><bdi>{{ App\Helpers\Currency::format($product->price) }}</bdi></del>
            @endif
        </div>
    </div>
</a>

<form class="menu-card-add" method="POST" action="{{ route('restaurant.cart.store', [$restaurant, $branch]) }}">
    @csrf
    <input type="hidden" name="product_id" value="{{ $product->id }}">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" aria-label="{{ __('Add To Cart') }} — {{ $product->name }}">
        <i class="lni lni-cart-full" aria-hidden="true"></i>
    </button>
</form>
