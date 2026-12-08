@extends('layouts.app')

@section('title', 'অভিযোগের স্ট্যাটাস ট্র্যাকিং - চন্দ্রিমা ফিটনেস ক্লাব')
@section('meta_description', 'অভিযোগ বা পরামর্শের বর্তমান অবস্থা ট্র্যাকিং নম্বর দিয়ে দেখুন।')
@section('robots', 'noindex, nofollow')

@section('content')
<section class="hero-banner" style="padding: 28px 0 34px 0;">
    <div class="container hero-content">
        <div class="hero-badge">অভিযোগ ট্র্যাকিং সিস্টেম</div>
        <h1 class="hero-title" style="font-size: 30px;">অভিযোগ ও পরামর্শের স্ট্যাটাস জানুন</h1>
        <p class="hero-subtitle">আপনার ট্র্যাকিং আইডি (যেমন: CFC-COMP-2026-1001) বা মোবাইল নম্বর দিয়ে অগ্রগতি দেখুন</p>
    </div>
</section>

<div class="container" style="max-width: 840px; margin-top: 24px; margin-bottom: 60px;">
    
    <!-- Tab navigation -->
    <div style="display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 2px solid var(--border-color); padding-bottom: 8px;">
        <a href="{{ route('complaints.index') }}" class="btn btn-outline btn-sm">
            নতুন অভিযোগ / পরামর্শ জমা দিন
        </a>
        <a href="{{ route('complaints.track') }}" class="btn btn-primary btn-sm">
            অভিযোগের স্ট্যাটাস ট্র্যাক করুন
        </a>
    </div>

    <!-- Search Box -->
    <div class="form-card" style="padding: 26px; margin-bottom: 24px;">
        <form action="{{ route('complaints.track') }}" method="GET">
            <div style="display: flex; gap: 12px;">
                <input type="text" name="tracking_no" class="input-control" placeholder="ট্র্যাকিং আইডি (CFC-COMP-2026-XXXX) বা মোবাইল নম্বর..." value="{{ $trackingNo }}" required autofocus>
                <button type="submit" class="btn btn-primary" style="white-space: nowrap;">
                    অনুসন্ধান করুন
                </button>
            </div>
        </form>
    </div>

    <!-- Results Section -->
    @if($searched)
        @if($complaints->isNotEmpty())
            <div style="display: flex; flex-direction: column; gap: 20px;">
                @foreach($complaints as $c)
                    <div class="form-card" style="padding: 28px;">
                        
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; border-bottom: 1px solid var(--border-color); padding-bottom: 16px; margin-bottom: 18px;">
                            <div>
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                                    <span style="font-size: 13px; font-weight: 700; color: var(--primary);">{{ $c->tracking_no }}</span>
                                    <span class="badge badge-info">{{ $c->category_label }}</span>
                                </div>
                                <h3 style="font-size: 19px; color: var(--text-dark); margin: 0;">{{ $c->subject }}</h3>
                                <div style="font-size: 13px; color: var(--text-muted); margin-top: 2px;">
                                    জমা দেওয়ার তারিখ: {{ $c->created_at->format('d F, Y (h:i A)') }}
                                </div>
                            </div>

                            <span class="badge {{ $c->status_badge['class'] }}" style="font-size: 13.5px; padding: 6px 14px;">
                                ● {{ $c->status_badge['label_bn'] }} ({{ $c->status_badge['label_en'] }})
                            </span>
                        </div>

                        <!-- Timeline Progress -->
                        <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; margin-bottom: 20px;">
                            <div style="display: flex; justify-content: space-between; text-align: center;">
                                
                                <div style="flex: 1;">
                                    <div style="width: 32px; height: 32px; border-radius: 50%; background: #059669; color: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-size: 14px; font-weight: bold;">✓</div>
                                    <strong style="font-size: 13px; color: #059669;">অভিযোগ গৃহীত</strong>
                                    <div style="font-size: 11px; color: var(--text-muted);">{{ $c->created_at->format('d/m/Y') }}</div>
                                </div>

                                <div style="flex: 1;">
                                    @if(in_array($c->status, ['in_progress', 'resolved']))
                                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #2563eb; color: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-size: 14px; font-weight: bold;">✓</div>
                                        <strong style="font-size: 13px; color: #2563eb;">পর্যালোচনাধীন</strong>
                                        <div style="font-size: 11px; color: var(--text-muted);">কমিটি তদন্তাধীন</div>
                                    @elseif($c->status == 'rejected')
                                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #dc2626; color: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-size: 14px; font-weight: bold;">✕</div>
                                        <strong style="font-size: 13px; color: #dc2626;">বাতিলকৃত</strong>
                                        <div style="font-size: 11px; color: var(--text-muted);">অপ্রাসঙ্গিক</div>
                                    @else
                                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #fef3c7; color: #b45309; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-size: 14px; font-weight: bold;">⏳</div>
                                        <strong style="font-size: 13px; color: #b45309;">অপেক্ষমাণ</strong>
                                        <div style="font-size: 11px; color: var(--text-muted);">পর্যালোচনার অপেক্ষায়</div>
                                    @endif
                                </div>

                                <div style="flex: 1;">
                                    @if($c->status == 'resolved')
                                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #059669; color: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-size: 14px; font-weight: bold;">✓</div>
                                        <strong style="font-size: 13px; color: #059669;">সমাধান সম্পন্ন</strong>
                                        <div style="font-size: 11px; color: var(--text-muted);">{{ $c->resolved_at ? $c->resolved_at->format('d/m/Y') : 'সম্পন্ন' }}</div>
                                    @else
                                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #f1f5f9; color: #94a3b8; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-size: 14px; font-weight: bold;">3</div>
                                        <strong style="font-size: 13px; color: #94a3b8;">চূড়ান্ত সমাধান</strong>
                                        <div style="font-size: 11px; color: var(--text-muted);">প্রক্রিয়াধীন</div>
                                    @endif
                                </div>

                            </div>
                        </div>

                        <!-- Message Body -->
                        <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px; margin-bottom: 16px; font-size: 14px; line-height: 1.6;">
                            <strong>আপনার বার্তা:</strong>
                            <p style="margin-top: 6px; color: var(--text-dark);">{{ $c->message }}</p>
                        </div>

                        <!-- Admin Response / Action Note (if any) -->
                        @if($c->admin_notes)
                            <div style="background: #eff6ff; border: 1.5px solid #bfdbfe; border-radius: var(--radius-md); padding: 16px; margin-bottom: 16px;">
                                <strong style="color: #1e40af; font-size: 14px;">কমিটির অফিশিয়াল সিদ্ধান্ত / গৃহীত পদক্ষেপ:</strong>
                                <p style="margin-top: 6px; color: #1e3a8a; font-size: 13.5px; line-height: 1.5;">{{ $c->admin_notes }}</p>
                                @if($c->resolved_by)
                                    <div style="font-size: 12px; color: #3b82f6; margin-top: 8px;">
                                        পদক্ষেপ গ্রহণকারী: {{ $c->resolved_by }} • {{ $c->resolved_at ? $c->resolved_at->format('d M, Y (h:i A)') : '' }}
                                    </div>
                                @endif
                            </div>
                        @endif

                    </div>
                @endforeach
            </div>
        @else
            <div class="form-card" style="text-align: center; padding: 40px;">
                <h3 style="color: var(--text-dark); margin-bottom: 8px;">কোনো রেকর্ড খুঁজে পাওয়া যায়নি!</h3>
                <p style="color: var(--text-muted); margin-bottom: 20px;">
                    আপনার প্রদত্ত ট্র্যাকিং আইডি বা মোবাইল নম্বরে কোনো অভিযোগ বা পরামর্শ রেকর্ড পাওয়া যায়নি।
                </p>
                <a href="{{ route('complaints.index') }}" class="btn btn-primary">
                    নতুন অভিযোগ জমা দিন
                </a>
            </div>
        @endif
    @endif

</div>
@endsection
