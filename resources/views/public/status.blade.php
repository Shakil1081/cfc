@extends('layouts.app')

@section('title', 'সদস্যপদ আবেদনের স্ট্যাটাস যাচাই - চন্দ্রিমা ফিটনেস ক্লাব')
@section('meta_description', 'সদস্যপদ আবেদনের বর্তমান অবস্থা ফর্ম আইডি বা মোবাইল নম্বর দিয়ে যাচাই করুন।')
@section('robots', 'noindex, nofollow')

@section('content')
<section class="hero-banner" style="padding: 28px 0 32px 0;">
    <div class="container hero-content">
        <h1 class="hero-title" style="font-size: 30px;">আবেদনের স্ট্যাটাস যাচাই</h1>
        <p class="hero-subtitle">আপনার ফর্ম আইডি অথবা মোবাইল নম্বর এবং আপনার জন্ম তারিখ দিয়ে স্ট্যাটাস জানুন</p>
    </div>
</section>

<div class="container" style="max-width: 800px; margin-top: 24px; margin-bottom: 60px;">
    
    <!-- Search Card -->
    <div class="form-card" style="padding: 30px; margin-bottom: 24px;">
        <form action="{{ route('status.query') }}" method="POST">
            @csrf
            @if(session('verify_notice'))
                <div class="alert alert-info" style="margin-bottom: 12px; background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; padding: 10px 14px; border-radius: 8px;">🔒 {{ session('verify_notice') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 12px;">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
            @endif
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <input type="text" name="query" class="input-control" placeholder="ফর্ম আইডি (CFC-2026-XXXX) বা মোবাইল নম্বর" value="{{ old('query', request('query')) }}" required autofocus style="flex: 2; min-width: 200px;">
                <input type="date" name="dob" class="input-control" value="{{ old('dob', request('dob')) }}" required title="জন্ম তারিখ" style="flex: 1; min-width: 150px;">
                <button type="submit" class="btn btn-primary" style="white-space: nowrap;">
                    অনুসন্ধান করুন
                </button>
            </div>
        </form>
    </div>

    <!-- Search Results -->
    @if($searched)
        @if($member)
            <div class="form-card" style="padding: 32px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--border-color); padding-bottom: 16px; margin-bottom: 20px;">
                    <div>
                        <h3 style="font-size: 22px; color: var(--primary-dark); margin-bottom: 4px;">
                            {{ $member->name_bn }} ({{ $member->name_en }})
                        </h3>
                        <span style="font-size: 14px; color: var(--text-muted);">
                            আবেদন আইডি: <strong>{{ $member->form_id }}</strong>
                        </span>
                    </div>
                    <div>
                        <span class="badge {{ $member->status_badge['class'] }}" style="font-size: 14px; padding: 6px 14px;">
                            ● {{ $member->status_badge['label_bn'] }} ({{ $member->status_badge['label_en'] }})
                        </span>
                    </div>
                </div>

                <!-- Status Progress Flow -->
                <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; margin-bottom: 24px;">
                    <div style="display: flex; justify-content: space-between; text-align: center;">
                        
                        <!-- Step 1 -->
                        <div style="flex: 1;">
                            <div style="width: 32px; height: 32px; border-radius: 50%; background: #059669; color: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-size: 14px; font-weight: bold;">✓</div>
                            <strong style="font-size: 13px; color: #059669;">আবেদন জমা</strong>
                            <div style="font-size: 11px; color: var(--text-muted);">{{ $member->created_at->format('d/m/Y') }}</div>
                        </div>

                        <!-- Step 2 -->
                        <div style="flex: 1;">
                            @if(in_array($member->status, ['verified', 'id_card_issued']))
                                <div style="width: 32px; height: 32px; border-radius: 50%; background: #2563eb; color: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-size: 14px; font-weight: bold;">✓</div>
                                <strong style="font-size: 13px; color: #2563eb;">তথ্য যাচাইকৃত</strong>
                                <div style="font-size: 11px; color: var(--text-muted);">অনুমোদিত</div>
                            @elseif($member->status == 'rejected')
                                <div style="width: 32px; height: 32px; border-radius: 50%; background: #dc2626; color: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-size: 14px; font-weight: bold;">✕</div>
                                <strong style="font-size: 13px; color: #dc2626;">বাতিলকৃত</strong>
                            @else
                                <div style="width: 32px; height: 32px; border-radius: 50%; background: #fef3c7; color: #b45309; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-size: 14px; font-weight: bold;">⏳</div>
                                <strong style="font-size: 13px; color: #b45309;">যাচাই প্রক্রিয়াধীন</strong>
                                <div style="font-size: 11px; color: var(--text-muted);">অপেক্ষমাণ</div>
                            @endif
                        </div>

                        <!-- Step 3 -->
                        <div style="flex: 1;">
                            @if($member->status == 'id_card_issued')
                                <div style="width: 32px; height: 32px; border-radius: 50%; background: #059669; color: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-size: 14px; font-weight: bold;">✓</div>
                                <strong style="font-size: 13px; color: #059669;">কার্ড ইস্যু সম্পন্ন</strong>
                                <div style="font-size: 11px; color: var(--text-muted);">ID: {{ $member->member_id }}</div>
                            @else
                                <div style="width: 32px; height: 32px; border-radius: 50%; background: #f1f5f9; color: #94a3b8; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-size: 14px; font-weight: bold;">3</div>
                                <strong style="font-size: 13px; color: #94a3b8;">আইডি কার্ড</strong>
                                <div style="font-size: 11px; color: var(--text-muted);">যাচাই শেষে</div>
                            @endif
                        </div>

                    </div>
                </div>

                <!-- Info Table -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; font-size: 14.5px; margin-bottom: 24px;">
                    <div><strong>মোবাইল নম্বর:</strong> {{ substr($member->phone, 0, 3) . '*****' . substr($member->phone, -3) }}</div>
                    <div><strong>শিফট:</strong> {{ $member->shift_label }}</div>
                    <div><strong>রক্তের গ্রুপ:</strong> {{ $member->blood_group ?? 'উল্লেখ নেই' }}</div>
                    <div><strong>অফিসিয়াল মেম্বার আইডি:</strong> <span style="color: var(--primary); font-weight: bold;">{{ $member->member_id ?? 'প্রক্রিয়াধীন' }}</span></div>
                </div>

                <!-- Actions -->
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href="{{ route('print.form', $member->form_id) }}" target="_blank" class="btn btn-primary btn-sm">
                        আবেদন ফর্ম দেখুন / প্রিন্ট করুন
                    </a>
                    @if($member->member_id)
                        <a href="{{ route('id.card', $member->member_id) }}" target="_blank" class="btn btn-outline btn-sm">
                            ডিজিটাল আইডি কার্ড দেখুন
                        </a>
                    @endif
                </div>
            </div>
        @else
            <div class="form-card" style="text-align: center; padding: 40px;">
                <h3 style="color: var(--text-dark); margin-bottom: 8px;">কোনো আবেদন খুঁজে পাওয়া যায়নি!</h3>
                <p style="color: var(--text-muted); margin-bottom: 20px;">
                    আপনার প্রদত্ত অনুসন্ধান তথ্যের সাথে কোনো সদস্য রেকর্ডের মিল নেই। অনুগ্রহ করে ফর্ম আইডি বা মোবাইল নম্বর পুনরায় সঠিক কিনা যাচাই করুন।
                </p>
                <a href="{{ route('register') }}" class="btn btn-primary">
                    নতুন সদস্য আবেদন করুন
                </a>
            </div>
        @endif
    @endif

</div>
@endsection
