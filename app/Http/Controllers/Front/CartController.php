<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Front\CartRequest;
use App\Models\Branch;
use App\Models\Cart;
use App\Models\Restaurant;
use App\Repositories\Cart\CartRepository;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function __construct(private CartRepository $cart) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Restaurant $restaurant, Branch $branch)
    {
        return view('front.cart.index', [
            'cart' => $this->cart,
            'restaurant' => $restaurant,
            'branch' => $branch,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CartRequest $request, Restaurant $restaurant, Branch $branch)
    {
        $data = $request->validated();
        $product = $restaurant->products()->availableAtBranch($branch)->find($data['product_id']);
        if ($product === null) {
            throw ValidationException::withMessages(['product_id' => __('validation.exists', ['attribute' => 'product'])]);
        }

        $this->cart->add($product, $data['quantity'], $data['notes'] ?? null);

        if($request->expectsJson()){
            return response()->json([
                'Item added to cart successfully',
            ], 201); // success and created
        }
        return redirect()->route('restaurant.menu.index', [$restaurant, $branch]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Restaurant $restaurant, Branch $branch, Cart $cart)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $this->cart->update($cart->id, $request->quantity);

        return response()->json(['success' => true]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Restaurant $restaurant, Branch $branch, Cart $cart)
    {
        $this->cart->delete($cart->id);

        return [
            'message' => 'Item deleted!',
        ];
    }
}
