<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show general login form (for both Members & Admins).
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectAuthenticatedUser(Auth::user());
        }
        // never cache the login page: a phone re-showing an old copy would send an expired token (419)
        return response()->view('auth.login')->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    /**
     * Show dedicated Admin login form.
     */
    public function showAdminLoginForm()
    {
        // One login page for everyone; the old admin address forwards there
        return Auth::check() ? $this->redirectAuthenticatedUser(Auth::user()) : redirect()->route('login');
    }

    /**
     * Handle user/admin login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginInput = trim($request->input('login'));
        $password = $request->input('password');

        $user = $this->findLoginUser($loginInput, $password, true);

        if ($user && $this->attemptLogin($user, $password, $request->filled('remember'))) {
            if ($user->role === 'member' && !$user->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'login' => 'আপনার আবেদনটি বর্তমানে অপেক্ষমাণ (Pending)। ক্লাবের অফিসে তথ্য যাচাই ও অনুমোদনের পর আপনার অ্যাকাউন্ট সক্রিয় হলে লগইন করতে পারবেন।',
                ])->onlyInput('login');
            }

            $request->session()->regenerate();
            return $this->redirectAuthenticatedUser($user)
                ->with('success', 'স্বাগতম, ' . $user->name . '! আপনি সফলভাবে লগইন করেছেন।');
        }

        \App\Support\SecurityLog::write('ভুল লগইন', ['login' => $loginInput, 'account_found' => (bool) $user], $request);

        return back()->withErrors([
            'login' => 'প্রদত্ত লগইন আইডি/ইমেইল অথবা পাসওয়ার্ড সঠিক নয়।',
        ])->onlyInput('login');
    }

    /**
     * Handle dedicated Admin login request (Supports Mobile, Email, or Member ID).
     */
    public function adminLogin(Request $request)
    {
        // Old admin login form: same single login (accepts the old "email" field too)
        if (!$request->filled('login') && $request->filled('email')) {
            $request->merge(['login' => $request->input('email')]);
        }

        return $this->login($request);
    }

    /**
     * Redirect authenticated user based on their role.
     */
    protected function redirectAuthenticatedUser($user)
    {
        if ($user->isStaff()) {
            return redirect()->intended(route($user->isOnlyEventManager() ? 'admin.events.index' : 'admin.dashboard'));
        }
        return redirect()->intended(route('member.dashboard'));
    }

    /**
     * Handle user logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'আপনি সফলভাবে লগআউট করেছেন।');
    }

    /**
     * Handle admin logout.
     */
    public function adminLogout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'আপনি সফলভাবে লগআউট করেছেন।');
    }

    /**
     * Find the account for a login: email, mobile number (any format: spaces, dashes, +88),
     * member ID or form ID. The number can be on the user or on the linked member record.
     */
    protected function findLoginUser(string $input, ?string $password = null, bool $preferAdmin = false): ?User
    {
        $candidates = $this->loginCandidates($input);
        if ($candidates->isEmpty()) {
            return null;
        }
        // Same number can belong to more than one account (e.g. an admin who is also a member):
        // use the account whose password matches; on the admin portal try admin accounts first.
        if ($preferAdmin) {
            $candidates = $candidates->sortByDesc(fn (User $u) => $u->isAdmin() || $u->isSuperAdmin() || $u->role === 'verifier')->values();
        }
        if ($password !== null) {
            foreach ($candidates as $u) {
                if (\Illuminate\Support\Facades\Hash::check($password, (string) $u->password)) {
                    return $u;
                }
            }
        }
        return $candidates->first();
    }

    /** All accounts a login text could mean: email, mobile number (any format), member ID or form ID. */
    protected function loginCandidates(string $input): \Illuminate\Support\Collection
    {
        $input = search_term($input);
        if ($input === '') {
            return collect();
        }
        if (str_contains($input, '@')) {
            return User::where('email', $input)->get();
        }

        $users = collect();
        $phone = Member::cleanPhone($input);
        if ($phone && preg_match('/^01[3-9]\d{8}$/', $phone)) {
            $variants = [$phone, '88' . $phone, '+88' . $phone];
            $users = $users->merge(User::whereIn('phone', $variants)->get());
            $memberUserIds = Member::whereIn('phone', $variants)->whereNotNull('user_id')->pluck('user_id');
            if ($memberUserIds->isNotEmpty()) {
                $users = $users->merge(User::whereIn('id', $memberUserIds)->get());
            }
        }
        // Member ID / form ID, in full or just the number part ("1030" = CFC-PERM-1030 / CFC-2026-1030); the password picks the account
        $tail = (ctype_digit($input) && strlen($input) >= 3 && strlen($input) <= 6) ? $input : null;
        $memberUserIds = Member::where(function ($q) use ($input, $tail) {
            $q->where('form_id', $input)->orWhere('member_id', $input);
            if ($tail) {
                $q->orWhere('member_id', 'like', '%-' . $tail)->orWhere('form_id', 'like', '%-' . $tail);
            }
        })->whereNotNull('user_id')->pluck('user_id');
        if ($memberUserIds->isNotEmpty()) {
            $users = $users->merge(User::whereIn('id', $memberUserIds)->get());
        }
        return $users->unique('id')->values();
    }

    /** Check the password against this exact account (works even if the account has no email). */
    protected function attemptLogin(User $user, string $password, bool $remember): bool
    {
        if (!\Illuminate\Support\Facades\Hash::check($password, (string) $user->password)) {
            return false;
        }
        Auth::login($user, $remember);
        return true;
    }
}
