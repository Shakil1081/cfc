<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** An Event Manager may only open event pages in the admin panel. */
class EventManagerScope
{
    private const ALLOWED = ['admin.events.*', 'admin.donations.*', 'admin.logout'];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && method_exists($user, 'isOnlyEventManager') && $user->isOnlyEventManager()
            && !$request->routeIs(...self::ALLOWED)) {
            return redirect()->route('admin.events.index')
                ->with('error', 'ইভেন্ট ম্যানেজার শুধুমাত্র ইভেন্ট অংশ ব্যবহার করতে পারেন।');
        }
        return $next($request);
    }
}
