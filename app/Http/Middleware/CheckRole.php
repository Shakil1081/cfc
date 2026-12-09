<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $roles (Pipe or comma separated, e.g. "super_admin|admin|verifier")
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        if (!Auth::check()) {
            // remember the page, so after login the person comes straight back to it
            return redirect()->guest(route('login'))->with('error', 'এই পেজে প্রবেশ করতে প্রথমে লগইন করুন।');
        }

        $user = Auth::user();

        // Parse roles allowed
        $allowedRoles = preg_split('/[\|,]/', $roles);
        $allowedRoles = array_map('trim', $allowedRoles);

        // Check if user has direct role or is super_admin
        if ($user->role === 'super_admin' || in_array($user->role, $allowedRoles)) {
            return $next($request);
        }

        // Check via Spatie Permission if role column didn't match
        try {
            if (method_exists($user, 'hasAnyRole') && $user->hasAnyRole($allowedRoles)) {
                return $next($request);
            }
        } catch (\Throwable $e) {
            // In case Spatie permission tables are not ready, fallback to user->role
        }

        // If user is a member trying to access admin panel, redirect to member dashboard
        if ($user->role === 'member' || ($user->member && !$user->isAdmin())) {
            return redirect()->route('member.dashboard')->with('error', 'আপনার এই পেজে প্রবেশের অনুমতি নেই।');
        }

        abort(403, 'আপনার এই অ্যাডমিন পেজে প্রবেশের অনুমতি নেই। (403 Unauthorized)');
    }
}
