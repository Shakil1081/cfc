@extends('layouts.app')

@section('title', 'অ্যাডমিন লগইন - চন্দ্রিমা ফিটনেস ক্লাব')
@section('meta_description', 'অ্যাডমিন প্যানেলে প্রবেশ — শুধুমাত্র ক্লাবের অনুমোদিত কর্মকর্তাদের জন্য।')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="container" style="max-width: 460px; margin: 60px auto 100px auto;">
    <div class="form-card" style="padding: 36px;">
        
        <div style="text-align: center; margin-bottom: 24px;">
            <div style="width: 56px; height: 56px; background: var(--primary-light); color: var(--primary-dark); border-radius: 16px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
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
                <label class="input-label">ইমেইল / মোবাইল নম্বর / মেম্বার আইডি</label>
                <input type="text" name="login" class="input-control" value="{{ old('login') ?? old('email') }}" required autofocus placeholder="যেমন: 01711XXXXXX বা admin@cfclub.org বা CFC-PERM-1001">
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

    </div>
</div>
@endsection
