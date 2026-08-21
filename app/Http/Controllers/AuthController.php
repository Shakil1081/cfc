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
            $request->session()->regenerate();
            return $this->redirectAuthenticatedUser($user)
                ->with('success', 'স্বাগতম, ' . $user->name . '! আপনি সফলভাবে লগইন করেছেন।');
        }

        return back()->withErrors([
            'login' => 'প্রদত্ত লগইন আইডি/ইমেইল অথবা পাসওয়ার্ড সঠিক নয়।',
        ])->onlyInput('login');
    }

    /**
     * Redirect authenticated user based on their role.
     */
    protected function redirectAuthenticatedUser($user)
    {
        if ($user->isAdmin() || $user->hasRole('super_admin') || $user->hasRole('admin') || $user->hasRole('verifier')) {
            return redirect()->intended(route('admin.dashboard'));
        }
        return redirect()->intended(route('member.dashboard'));
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'আপনি সফলভাবে লগআউট করেছেন।');
    }
}
