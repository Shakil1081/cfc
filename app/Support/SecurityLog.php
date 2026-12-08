<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/** One line per suspicious event in storage/logs/security-*.log. Never logs passwords. */
class SecurityLog
{
    public static function write(string $event, array $context = [], ?Request $request = null): void
    {
        try {
            $request = $request ?: request();
            $user = auth()->user();
            Log::channel('security')->warning($event, array_filter([
                'ip' => $request->ip(),
                'method' => $request->method(),
                'url' => mb_substr($request->fullUrl(), 0, 300),
                'user' => $user ? ($user->name . ' #' . $user->id . ' (' . $user->role . ')') : null,
                'agent' => mb_substr((string) $request->userAgent(), 0, 200),
            ] + $context, fn ($v) => $v !== null && $v !== ''));
        } catch (\Throwable $e) {
            // never break a request because of logging
        }
    }
}
