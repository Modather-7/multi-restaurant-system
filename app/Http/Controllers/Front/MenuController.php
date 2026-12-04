<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Restaurant;

class MenuController extends Controller
{
    public function index(Restaurant $restaurant, Branch $branch)
    {
        $categories = $restaurant->categories()
            ->withWhereHas('products', fn ($query) => $query
                ->where('restaurant_id', $restaurant->id)
                ->availableAtBranch($branch))
            ->latest('id')
            ->get();

        return view('front.menu.index', compact('categories', 'restaurant', 'branch'));
    }

    public function show(Restaurant $restaurant, Branch $branch, Product $product)
    {
        abort_unless($restaurant->products()->whereKey($product->id)->availableAtBranch($branch)->exists(), 404);

        return view('front.menu.show', compact('restaurant', 'branch', 'product'));
    }
}
