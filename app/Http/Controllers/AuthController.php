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
            if ($user->isAdmin() || $user->isSuperAdmin() || $user->hasRole('verifier')) {
                return redirect()->route('admin.dashboard');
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

        // Find user by Email, Phone, or linked Member Form ID / Member ID
        $user = User::where('email', $loginInput)
            ->orWhere('phone', $loginInput)
            ->first();

        if (!$user) {
            // Check if login is a Form ID or Member ID
            $member = Member::where('form_id', $loginInput)
                ->orWhere('member_id', $loginInput)
                ->first();

            if ($member && $member->user) {
                $user = $member->user;
            }
        }

        if ($user && Auth::attempt(['email' => $user->email, 'password' => $password], $request->filled('remember'))) {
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

        // 1. Find user by Email or Phone
        $user = User::where('email', $loginInput)
            ->orWhere('phone', $loginInput)
            ->first();

        // 2. Find user by Member ID or Form ID
        if (!$user) {
            $member = Member::where('form_id', $loginInput)
                ->orWhere('member_id', $loginInput)
                ->first();

            if ($member && $member->user) {
                $user = $member->user;
            }
        }

        if ($user && Auth::attempt(['email' => $user->email, 'password' => $password], $request->filled('remember'))) {
            if (!$user->isAdmin() && !$user->isSuperAdmin() && !$user->hasRole('verifier')) {
                Auth::logout();
                return back()->withErrors([
                    'login' => 'এই পোর্টালে প্রবেশের জন্য আপনার প্রশাসনিক পারমিশন নেই। সাধারণ সদস্যদের জন্য মূল লগইন পেজ ব্যবহার করুন।',
                ])->onlyInput('login');
            }

            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')
                ->with('success', 'স্বাগতম, ' . $user->name . '! অ্যাডমিন প্যানেলে সফলভাবে প্রবেশ করেছেন।');
        }

        return back()->withErrors([
            'login' => 'প্রদত্ত লগইন আইডি/মোবাইল/ইমেইল অথবা পাসওয়ার্ড সঠিক নয়।',
        ])->onlyInput('login');
    }

    /**
     * Redirect authenticated user based on their role.
     */
    protected function redirectAuthenticatedUser($user)
    {
        if ($user->isAdmin() || $user->isSuperAdmin() || $user->hasRole('verifier')) {
            return redirect()->intended(route('admin.dashboard'));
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
}
