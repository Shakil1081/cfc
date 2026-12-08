@extends('layouts.app')

@section('title', 'আবেদন সফল হয়েছে - চন্দ্রিমা ফিটনেস ক্লাব')
@section('meta_description', 'সদস্যপদ আবেদন সফলভাবে জমা হয়েছে।')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="container" style="max-width: 800px; margin: 40px auto 60px auto;">
    <div class="form-card sx-main" style="text-align: center; padding: 48px 36px;">
        <div class="sx-tick" aria-hidden="true">
            <svg viewBox="0 0 120 120" width="110" height="110">
                <circle class="sx-ring" cx="60" cy="60" r="52" fill="none" stroke="#10b981" stroke-width="7" stroke-linecap="round"/>
                <path class="sx-check" d="M36 62 L53 78 L86 44" fill="none" stroke="#059669" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <h2 class="sx-up" style="--d:.55s; color: var(--primary-dark); font-size: 28px; margin-bottom: 8px;">
            অভিনন্দন, {{ $member->name_bn }}!
        </h2>
        <p class="sx-up" style="--d:.7s; color: var(--text-muted); font-size: 16px; margin-bottom: 24px;">
            আপনার স্থায়ী সদস্যপদ আবেদনটি সফলভাবে জমা নেওয়া হয়েছে।
        </p>

        <!-- Tracking Card -->
        <div class="sx-up" style="--d:.85s; background: #f8fafc; border: 2px dashed var(--border-color); border-radius: var(--radius-lg); padding: 24px; margin-bottom: 30px; text-align: left;">
            <div class="sx-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; font-size: 15px;">
                <div>
                    <span style="color: var(--text-muted); font-size: 13px; display: block;">আবেদন / ফরম আইডি (Form ID):</span>
                    <strong style="font-size: 18px; color: var(--primary);">{{ $member->form_id }}</strong>
                </div>
                <div>
                    <span style="color: var(--text-muted); font-size: 13px; display: block;">বর্তমান স্ট্যাটাস:</span>
                    <span class="badge {{ $member->status_badge['class'] }}">
                        {{ $member->status_badge['label_bn'] }} ({{ $member->status_badge['label_en'] }})
                    </span>
                </div>
                <div>
                    <span style="color: var(--text-muted); font-size: 13px; display: block;">আবেদনকারীর নাম (English):</span>
                    <strong>{{ $member->name_en }}</strong>
                </div>
                <div>
                    <span style="color: var(--text-muted); font-size: 13px; display: block;">নির্বাচিত শিফট:</span>
                    <strong>{{ $member->shift_label }}</strong>
                </div>
                <div>
                    <span style="color: var(--text-muted); font-size: 13px; display: block;">যোগাযোগের নম্বর:</span>
                    <strong>{{ $member->phone }}</strong>
                </div>
                <div>
                    <span style="color: var(--text-muted); font-size: 13px; display: block;">আবেদনের তারিখ:</span>
                    <strong>{{ $member->created_at->format('d F, Y - h:i A') }}</strong>
                </div>
            </div>
        </div>

        <!-- Workflow Step Tracker -->
        <div class="sx-up" style="--d:1s; margin-bottom: 32px; background: #fff; border: 1px solid var(--border-color); padding: 20px; border-radius: var(--radius-lg);">
            <h4 style="font-size: 15px; color: var(--text-dark); margin-bottom: 16px;">পরবর্তী পদক্ষেপ ও স্ট্যাটাস ট্র্যাকিং</h4>
            <div style="display: flex; justify-content: space-between; position: relative;">
                <div style="flex: 1; text-align: center;">
                    <div style="width: 32px; height: 32px; background: var(--primary); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-weight: bold;">1</div>
                    <strong style="font-size: 13px; color: var(--primary);">আবেদন জমা</strong>
                    <div style="font-size: 11px; color: var(--text-muted);">সম্পন্ন</div>
                </div>
                <div style="flex: 1; text-align: center;">
                    <div style="width: 32px; height: 32px; background: #e2e8f0; color: #64748b; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-weight: bold;">2</div>
                    <strong style="font-size: 13px; color: var(--text-muted);">তথ্য যাচাই</strong>
                    <div style="font-size: 11px; color: var(--text-muted);">প্রক্রিয়াধীন</div>
                </div>
                <div style="flex: 1; text-align: center;">
                    <div style="width: 32px; height: 32px; background: #e2e8f0; color: #64748b; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-weight: bold;">3</div>
                    <strong style="font-size: 13px; color: var(--text-muted);">আইডি কার্ড প্রদান</strong>
                    <div style="font-size: 11px; color: var(--text-muted);">যাচাই শেষে</div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div style="display: flex; justify-content: center; gap: 14px; flex-wrap: wrap;">
            <a href="{{ route('print.form', $member->form_id) }}" target="_blank" class="btn btn-primary">
                🖨️ আবেদন কপি প্রিন্ট / PDF সেভ করুন
            </a>
            <a href="{{ route('status.check') }}" class="btn btn-outline">
                🔍 স্ট্যাটাস চেক করুন
            </a>
            <a href="{{ route('home') }}" class="btn btn-secondary">
                🏠 হোমপেজে ফিরুন
            </a>
        </div>

    </div>
</div>
@include('partials.success-celebration', ['formId' => $member->form_id])
@endsection
