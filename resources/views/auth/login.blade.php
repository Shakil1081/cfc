@extends('layouts.app')

@section('title', 'লগইন - চন্দ্রিমা ফিটনেস ক্লাব')
@section('meta_description', 'সদস্য লগইন — মোবাইল নম্বর বা মেম্বার আইডি দিয়ে প্রবেশ করে প্রোফাইল, আইডি কার্ড ও ইভেন্ট দেখুন।')

@section('content')
<div class="container" style="max-width: 460px; margin: 50px auto 90px auto;">
    <div class="form-card" style="padding: 36px;">
        
        <div style="text-align: center; margin-bottom: 24px;">
            <div style="width: 56px; height: 56px; background: var(--primary-light); color: var(--primary-dark); border-radius: 16px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </div>
            <h2 style="font-size: 22px; color: var(--text-dark);">CF Club লগইন পোর্টাল</h2>
            <p style="font-size: 13.5px; color: var(--text-muted);">সদস্য ও অ্যাডমিন একাউন্টে প্রবেশ করুন</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" style="font-size: 13.5px;">
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST" onsubmit="if (this.dataset.sent) return false; this.dataset.sent = 1; var b = this.querySelector('button[type=submit]'); if (b) { b.style.opacity = .7; b.innerHTML = 'লগইন হচ্ছে...'; }">
            @csrf

            <div class="input-group" style="margin-bottom: 16px;">
                <label class="input-label">ইমেইল / মোবাইল নম্বর / মেম্বার আইডি</label>
                <input type="text" name="login" class="input-control" value="{{ old('login') }}" required autofocus placeholder="মোবাইল নম্বর (01XXXXXXXXX), মেম্বার আইডি বা ইমেইল" autocomplete="username" inputmode="text">
                <span class="input-help">সদস্যগণ তাদের নিবন্ধিত মোবাইল নম্বর দিয়েও লগইন করতে পারবেন</span>
            </div>

            <div class="input-group" style="margin-bottom: 20px;">
                <label class="input-label">পাসওয়ার্ড (Password)</label>
                <input type="password" name="password" class="input-control" required placeholder="••••••••">
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; font-size: 13.5px;">
                <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer;">
                    <input type="checkbox" name="remember" value="1" checked>
                    <span>আমাকে মনে রাখুন</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; font-size: 16px; padding: 12px;">
                লগইন করুন
            </button>
        </form>

        <div style="margin-top: 20px; text-align: center; font-size: 13.5px; border-top: 1px solid var(--border-color); padding-top: 16px;">
            <span>এখনো সদস্যপদ আবেদন করেননি?</span> 
            <a href="{{ route('register') }}" style="font-weight: 700; color: var(--primary);">এখানে আবেদন করুন →</a>
        </div>

    </div>
</div>
@endsection
