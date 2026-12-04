<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UpdateUserLastActiveAt
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $now = now();
        if ($user && ($user->last_active_at === null || $user->last_active_at->lte($now->copy()->subMinutes(5)))) {
            $user->forceFill(['last_active_at' => $now])->save();
        }
        return $next($request);
    }
}
