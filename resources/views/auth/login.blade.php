@extends('layouts.app')

@section('title', 'লগইন - CF Club (সিএফ ক্লাব)')

@section('content')
<div class="container" style="max-width: 460px; margin: 50px auto 90px auto;">
    <div class="form-card" style="padding: 36px;">
        
        <div style="text-align: center; margin-bottom: 24px;">
            <div style="width: 56px; height: 56px; background: var(--primary-light); color: var(--primary-dark); border-radius: 16px; display: inline-flex; align-items: center; justify-content: center; font-size: 28px; margin-bottom: 12px;">
                🏋️‍♂️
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

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <div class="input-group" style="margin-bottom: 16px;">
                <label class="input-label">ইমেইল / মোবাইল নম্বর / মেম্বার আইডি</label>
                <input type="text" name="login" class="input-control" value="{{ old('login') }}" required autofocus placeholder="ইমেইল বা 01XXXXXXXXX">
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
                লগইন করুন 🚀
            </button>
        </form>

        <div style="margin-top: 20px; text-align: center; font-size: 13.5px; border-top: 1px solid var(--border-color); padding-top: 16px;">
            <span>এখনো সদস্যপদ আবেদন করেননি?</span> 
            <a href="{{ route('register') }}" style="font-weight: 700; color: var(--primary);">এখানে আবেদন করুন →</a>
        </div>

        <!-- Quick Demo Credentials Box -->
        <div style="margin-top: 20px; font-size: 12px; color: var(--text-muted); background: #f8fafc; padding: 12px; border-radius: var(--radius-sm); border: 1px dashed var(--border-color);">
            <div>👑 <strong>সুপার অ্যাডমিন:</strong> <code>shakilaust1@gmail.com</code> | পাসওয়ার্ড: <code>12121990</code></div>
            <div style="margin-top: 4px;">👤 <strong>সাধারণ অ্যাডমিন:</strong> <code>admin@cfclub.org</code> | পাসওয়ার্ড: <code>password123</code></div>
            <div style="margin-top: 4px;">🏃 <strong>সদস্য টেস্ট লগইন:</strong> <code>shakil@example.com</code> বা <code>01711002233</code> | পাসওয়ার্ড: <code>01711002233</code></div>
        </div>

    </div>
</div>
@endsection
