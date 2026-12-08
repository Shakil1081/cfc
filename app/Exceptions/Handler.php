<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /** Record blocked attempts (403 forbidden, 429 too many requests) in the security log. */
    public function render($request, Throwable $e)
    {
        try {
            $status = $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface ? $e->getStatusCode() : null;
            if (in_array($status, [403, 429], true)) {
                \App\Support\SecurityLog::write($status === 429 ? 'অনেক বেশি চেষ্টা (429 Too many requests)' : 'প্রবেশ নিষেধ (403 Forbidden)', [
                    'reason' => mb_substr((string) $e->getMessage(), 0, 160) ?: null,
                ], $request);
            }
        } catch (Throwable $ignored) {
            // logging must never break the error page
        }

        return parent::render($request, $e);
    }
}
