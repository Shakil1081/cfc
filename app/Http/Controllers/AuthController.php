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
        return view('auth.login');
    }

    /**
     * Show dedicated Admin login form.
     */
    public function showAdminLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isStaff()) {
                return redirect()->route($user->isOnlyEventManager() ? 'admin.events.index' : 'admin.dashboard');
            }
            return redirect()->route('member.dashboard');
        }
        return view('admin.auth.login');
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

        $user = $this->findLoginUser($loginInput, $password);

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

        \App\Support\SecurityLog::write('ভুল লগইন (সদস্য পোর্টাল)', ['login' => $loginInput, 'account_found' => (bool) $user], $request);

        return back()->withErrors([
            'login' => 'প্রদত্ত লগইন আইডি/ইমেইল অথবা পাসওয়ার্ড সঠিক নয়।',
        ])->onlyInput('login');
    }

    /**
     * Handle dedicated Admin login request (Supports Mobile, Email, or Member ID).
     */
    public function adminLogin(Request $request)
    {
        $request->validate([
            'login' => 'nullable|string',
            'email' => 'nullable|string',
            'password' => 'required|string',
        ]);

        $loginInput = trim($request->input('login', $request->input('email', '')));
        $password = $request->input('password');

        if (empty($loginInput)) {
            return back()->withErrors(['login' => 'ইমেইল, মোবাইল নম্বর বা মেম্বার আইডি লিখুন।'])->onlyInput('login');
        }

        $user = $this->findLoginUser($loginInput, $password, true);

        if ($user && $this->attemptLogin($user, $password, $request->filled('remember'))) {
            if (!$user->isStaff()) {
                Auth::logout();
                \App\Support\SecurityLog::write('অ্যাডমিন প্যানেলে ঢোকার চেষ্টা (অনুমতি নেই)', ['login' => $loginInput, 'user_id' => $user->id], $request);
                return back()->withErrors([
                    'login' => 'এই পোর্টালে প্রবেশের জন্য আপনার প্রশাসনিক পারমিশন নেই। সাধারণ সদস্যদের জন্য মূল লগইন পেজ ব্যবহার করুন।',
                ])->onlyInput('login');
            }

            $request->session()->regenerate();
            return redirect()->route($user->isOnlyEventManager() ? 'admin.events.index' : 'admin.dashboard')
                ->with('success', 'স্বাগতম, ' . $user->name . '! অ্যাডমিন প্যানেলে সফলভাবে প্রবেশ করেছেন।');
        }

        \App\Support\SecurityLog::write('ভুল লগইন (অ্যাডমিন)', ['login' => $loginInput, 'account_found' => (bool) $user], $request);

        return back()->withErrors([
            'login' => 'প্রদত্ত লগইন আইডি/মোবাইল/ইমেইল অথবা পাসওয়ার্ড সঠিক নয়।',
        ])->onlyInput('login');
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

        return redirect()->route('admin.login')
            ->with('success', 'অ্যাডমিন অ্যাকাউন্ট থেকে সফলভাবে লগআউট করা হয়েছে।');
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
        $input = trim($input);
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
        $memberUserIds = Member::where(fn ($q) => $q->where('form_id', $input)->orWhere('member_id', $input))->whereNotNull('user_id')->pluck('user_id');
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
