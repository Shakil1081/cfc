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
        // Registration form left open too long (session expired): show the form again with what was typed,
        // instead of a bare "419 Page Expired" that loses everything.
        if ($e instanceof \Illuminate\Session\TokenMismatchException && $request->isMethod('post') && $request->routeIs('register.store')) {
            try {
                \Illuminate\Support\Facades\Log::channel('registration')->warning('ফিরিয়ে দেওয়া: পেজের মেয়াদ শেষ (419) — তথ্য রেখে ফর্ম আবার দেখানো হয়েছে', array_filter([
                    'name' => $request->input('name_bn') ?: $request->input('name_en'),
                    'phone' => $request->input('phone'),
                    'ip' => $request->ip(),
                    'agent' => mb_substr((string) $request->userAgent(), 0, 200),
                ]));
            } catch (Throwable $ignored) {
            }

            return redirect()->route('register')
                ->withInput($request->except(['_token', 'photo', 'captcha', 'cfc_hp_note']))
                ->withErrors(['captcha' => 'পেজটি অনেকক্ষণ খোলা থাকায় মেয়াদ শেষ হয়ে গিয়েছিল। আপনার তথ্য রাখা আছে — ছবি আবার দিন, নিরাপত্তা প্রশ্নের উত্তর লিখে আবার জমা দিন।']);
        }

        // Login form with an old token (double tap on a phone, a cached / back-button page, a long-open tab).
        // A double tap means the first tap already logged in: just go on to the right page instead of "419".
        if ($e instanceof \Illuminate\Session\TokenMismatchException && $request->isMethod('post')
            && $request->routeIs('login.submit', 'admin.login.submit', 'logout', 'admin.logout')) {
            $user = $request->user();
            if ($request->routeIs('logout', 'admin.logout')) {
                if ($user) {
                    \Illuminate\Support\Facades\Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                }
                return redirect()->route('login');
            }
            if ($user) {
                if ($user->isStaff()) {
                    return redirect()->intended(route($user->isOnlyEventManager() ? 'admin.events.index' : 'admin.dashboard'));
                }
                return redirect()->intended(route('member.dashboard'));
            }
            return redirect()->route('login')
                ->withInput($request->only('login'))
                ->withErrors(['login' => 'পেজটির মেয়াদ শেষ হয়ে গিয়েছিল — পাসওয়ার্ড দিয়ে আবার লগইন করুন।']);
        }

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
