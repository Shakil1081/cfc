@extends('layouts.app')

@section('title', 'কমিটি আবেদন সফল - চন্দ্রিমা ফিটনেস ক্লাব')
@section('meta_description', 'কমিটি আবেদন সফলভাবে জমা হয়েছে।')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="container" style="max-width: 600px; margin: 40px auto 80px auto;">
    <div class="form-card" style="text-align: center; padding: 40px 28px;">
        
        <div style="width: 72px; height: 72px; background: #ecfdf5; color: #059669; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 36px; margin-bottom: 16px; border: 2px solid #a7f3d0;">
            ✓
        </div>

        <h2 style="font-size: 24px; color: var(--primary-dark); margin-bottom: 6px;">কমিটি সদস্যপদ আবেদন সফল!</h2>
        <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 24px;">আপনার আবেদনটি ক্লাব কর্তৃপক্ষের নিকট সফলভাবে পৌঁছানো হয়েছে।</p>

        <div style="background: #f8fafc; border: 1.5px dashed var(--border-color); border-radius: var(--radius-md); padding: 18px; margin-bottom: 24px; text-align: left; font-size: 14px;">
            <div style="margin-bottom: 8px;"><strong>আবেদন নম্বর (Tracking No):</strong> <span style="color: var(--primary); font-weight: 700; font-size: 16px;">{{ $application->application_no }}</span></div>
            <div style="margin-bottom: 8px;"><strong>আবেদনকারীর নাম:</strong> {{ $application->name_bn }} ({{ $application->name_en }})</div>
            <div style="margin-bottom: 8px;"><strong>কমিটি:</strong> {{ $application->committee ? $application->committee->name_bn : '-' }}</div>
            <div style="margin-bottom: 8px;"><strong>কাঙ্খিত পদবী:</strong> <span class="badge badge-info">{{ $application->preferred_designation }}</span></div>
            <div><strong>স্ট্যাটাস:</strong> <span class="badge badge-warning">অপেক্ষমাণ (Pending Review)</span></div>
        </div>

        <div style="display: flex; justify-content: center; gap: 12px; flex-wrap: wrap;">
            <a href="{{ route('committees.index') }}" class="btn btn-primary">🏛️ কমিটি তালিকা দেখুন</a>
            <a href="{{ route('home') }}" class="btn btn-secondary">🏠 হোমপেজ</a>
        </div>

    </div>
</div>
@endsection
