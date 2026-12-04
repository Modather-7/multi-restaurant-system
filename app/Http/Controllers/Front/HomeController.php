<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function restaurants(): View
    {
        $restaurants = Restaurant::where('status', 'active')->orderBy('name')->paginate(20);

        return view('front.restaurants', compact('restaurants'));
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Restaurant $restaurant)
    {
        return view('front.home', compact('restaurant'));
    }
}
