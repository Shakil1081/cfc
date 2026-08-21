@extends('layouts.app')

@section('title', 'অ্যাডমিন লগইন - CF Club')

@section('content')
<div class="container" style="max-width: 460px; margin: 60px auto 100px auto;">
    <div class="form-card" style="padding: 36px;">
        
        <div style="text-align: center; margin-bottom: 24px;">
            <div style="width: 56px; height: 56px; background: var(--primary-light); color: var(--primary-dark); border-radius: 16px; display: inline-flex; align-items: center; justify-content: center; font-size: 28px; margin-bottom: 12px;">
                🔒
            </div>
            <h2 style="font-size: 22px; color: var(--text-dark);">অফিস অ্যাডমিন প্যানেল</h2>
            <p style="font-size: 13.5px; color: var(--text-muted);">CF Club সদস্য ও আবেদন ব্যবস্থাপনা পোর্টাল</p>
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

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf

            <div class="input-group" style="margin-bottom: 16px;">
                <label class="input-label">ইমেইল এড্রেস (Email Address)</label>
                <input type="email" name="email" class="input-control" value="{{ old('email', 'shakilaust1@gmail.com') }}" required autofocus placeholder="shakilaust1@gmail.com">
            </div>

            <div class="input-group" style="margin-bottom: 20px;">
                <label class="input-label">পাসওয়ার্ড (Password)</label>
                <input type="password" name="password" class="input-control" required placeholder="••••••••" value="12121990">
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

        <div style="margin-top: 24px; font-size: 12.5px; color: var(--text-muted); background: #f8fafc; padding: 12px; border-radius: var(--radius-sm); border: 1px dashed var(--border-color);">
            <div>👑 <strong>সুপার অ্যাডমিন:</strong> <code>shakilaust1@gmail.com</code> | পাসওয়ার্ড: <code>12121990</code></div>
            <div style="margin-top: 4px;">👤 <strong>সাধারণ অ্যাডমিন:</strong> <code>admin@cfclub.org</code> | পাসওয়ার্ড: <code>password123</code></div>
        </div>

    </div>
</div>
@endsection
