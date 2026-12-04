<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MarkNotificationAsRead
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $notificationId = $request->query('notification_id');
        if (is_string($notificationId) && $notificationId !== '') {
            $request->user()?->unreadNotifications()
                ->whereKey($notificationId)
                ->update(['read_at' => now()]);
        }
        return $next($request);
    }
}
