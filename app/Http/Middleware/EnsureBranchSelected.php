<?php

namespace App\Http\Middleware;

use App\Helpers\CurrentBranchId;
use App\Models\Branch;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureBranchSelected
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $restaurant = $request->route('restaurant');
        $branch = $request->route('branch');
        $branchId = CurrentBranchId::getBranchId();

        if (! $branch instanceof Branch
            || (string) $branch->id !== (string) $branchId
            || (string) $branch->restaurant_id !== (string) $restaurant->id
            || $branch->status !== 'active') {
            return redirect()->route('restaurant.branches', $restaurant);
        }
        return $next($request);
    }
}
