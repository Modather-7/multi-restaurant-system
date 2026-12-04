<?php

namespace App\Http\Controllers\Front;

use App\Actions\PlaceOrder;
use App\Exceptions\InvalidOrderException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Front\CheckoutRequest;
use App\Models\Branch;
use App\Models\Restaurant;
use App\Repositories\Cart\CartRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(CartRepository $cart, Restaurant $restaurant, Branch $branch): View
    {
        if ($cart->get()->isEmpty()) {
            throw new InvalidOrderException(trans('Cart is empty!'));
        }

        $areas = $branch->deliveryAreas()->get();

        return view('front.checkout', compact('cart', 'restaurant', 'branch', 'areas'));
    }

    public function store(CheckoutRequest $request, PlaceOrder $placeOrder, Restaurant $restaurant, Branch $branch): RedirectResponse
    {
        if ($placeOrder->handle($branch, $request->validated(), $request->user()?->id) === null) {
            return redirect()->route('restaurant.menu.index', [$restaurant, $branch]);
        }

        return redirect()->route('restaurant.home', $restaurant)
            ->with('success', __('Your order was placed successfully.'));
    }
}
