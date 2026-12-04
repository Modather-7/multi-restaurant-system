<?php

namespace App\Http\Controllers\Front;

use App\Helpers\CurrentBranchId;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Cart;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class BranchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Restaurant $restaurant)
    {
        if (request()->boolean('resume') && ($branchId = CurrentBranchId::getBranchId())) {
            $branch = $restaurant->branches()->where('status', 'active')->find($branchId);
            if ($branch) {
                return redirect()->route('restaurant.menu.index', [$restaurant, $branch]);
            }
        }

        $branches = $restaurant->branches()
            ->where('status', 'active')
            ->get();

        $next = request()->query('next', 'menu');
        $next = in_array($next, ['cart', 'contact'], true) ? $next : 'menu';
        $query = request()->query('q');
        $query = is_string($query) ? mb_substr($query, 0, 160) : '';

        return view('front.branch', compact('restaurant', 'branches', 'next', 'query'));
    }

    public function select(Restaurant $restaurant, Branch $branch)
    {
        $destination = request()->validate([
            'next' => ['nullable', 'in:menu,cart,contact'],
            'q' => ['nullable', 'string', 'max:160'],
        ]);
        $branch = $restaurant->branches()->where('status', 'active')->findOrFail($branch->id);
        $currentBranch = CurrentBranchId::getBranchId();

        if (Cart::currentCookieId() && $currentBranch && $currentBranch != $branch->id) {
            Cart::where('restaurant_id', $restaurant->id)
                ->delete();
        } // delete the cart after customer change branch

        Cookie::queue("res_{$restaurant->id}_branch", $branch->id, 60*24*30);

        $next = $destination['next'] ?? 'menu';
        $parameters = [$restaurant, $branch];
        if ($next === 'menu' && !empty($destination['q'])) {
            $parameters['q'] = $destination['q'];
        }
        return redirect()->route("restaurant.{$next}.index", $parameters);
    }
}
