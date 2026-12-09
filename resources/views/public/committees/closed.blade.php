@extends('layouts.app')

@section('title', 'কমিটি আবেদন বন্ধ - চন্দ্রিমা ফিটনেস ক্লাব')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="container" style="max-width: 560px; margin-top: 50px; margin-bottom: 70px;">
    <div class="form-card" style="text-align: center; padding: 36px 28px;">
        <div style="font-size: 48px; line-height: 1;">🔒</div>
        <h2 style="margin-top: 12px; color: var(--text-dark);">কমিটি আবেদন এখন বন্ধ আছে</h2>
        <p style="color: var(--text-muted); margin-top: 10px; line-height: 1.8;">
            বর্তমানে কমিটি সদস্যপদের জন্য নতুন আবেদন নেওয়া হচ্ছে না।<br>
            আবেদন আবার চালু হলে ক্লাবের পক্ষ থেকে জানিয়ে দেওয়া হবে।
        </p>
        <a href="{{ route('committees.index') }}" class="btn btn-primary" style="margin-top: 18px;">কমিটি দেখুন</a>
    </div>
</div>
@endsection
