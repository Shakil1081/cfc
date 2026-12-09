@extends('layouts.app')

@section('title', 'কমিটি ও কার্যনির্বাহী পরিষদ - চন্দ্রিমা ফিটনেস ক্লাব')
@section('meta_description', 'চন্দ্রিমা ফিটনেস ক্লাব (CF Club)-এর কার্যনির্বাহী কমিটি ও পরিষদের সদস্যদের তালিকা।')

@section('robots', 'noindex, nofollow')

@section('content')
<!-- Hero Header -->
<section class="hero-banner" style="padding: 28px 0 34px 0;">
    <div class="container hero-content">
        <div class="hero-badge">পরিচালনা পরিষদ ও উপ-কমিটি</div>
        <h1 class="hero-title" style="font-size: 30px;">চন্দ্রিমা ফিটনেস ক্লাব — কমিটি ও কার্যনির্বাহী পরিষদ</h1>
        <p class="hero-subtitle">ক্লাব পরিচালনা, মাঠ ব্যবস্থাপনা ও ফিটনেস কার্যক্রমে নেতৃত্বদানকারী ব্যক্তিবর্গ</p>
        @if(\App\Models\Committee::applicationsOpen())
        <div style="margin-top: 14px;">
            <a href="{{ route('committee.apply') }}" class="btn btn-primary" style="box-shadow: 0 4px 14px rgba(0,0,0,0.25);">
                কমিটি সদস্যপদের জন্য আবেদন করুন →
            </a>
        </div>
        @endif
    </div>
</section>

<div class="container" style="margin-top: 24px; margin-bottom: 60px;">

    @if($activeCommittees->isEmpty())
        <div class="form-card" style="text-align: center; padding: 40px;">
            <h3 style="margin: 12px 0; color: var(--text-dark);">বর্তমানে কোনো সক্রিয় কমিটি পাওয়া যায়নি</h3>
            <p style="color: var(--text-muted); margin-bottom: 20px;">নতুন কমিটি গঠন প্রক্রিয়াধীন রয়েছে।</p>
            @if(\App\Models\Committee::applicationsOpen())<a href="{{ route('committee.apply') }}" class="btn btn-primary">কমিটিতে যুক্ত হতে আবেদন করুন</a>@endif
        </div>
    @else
        @foreach($activeCommittees as $committee)
            <div class="form-card" style="margin-bottom: 36px; padding: 30px 24px;">
                
                <!-- Committee Header Info -->
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; border-bottom: 2px solid var(--primary-light); padding-bottom: 16px; margin-bottom: 24px;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                            <span class="badge badge-success">সক্রিয় কমিটি</span>
                            <span style="font-size: 13px; color: var(--text-muted); font-weight: 600;">মেয়াদ / সেশন: {{ $committee->session_year }}</span>
                        </div>
                        <h2 style="font-size: 22px; color: var(--primary-dark); margin: 0;">{{ $committee->name_bn }}</h2>
                        <div style="font-size: 14px; color: var(--text-muted);">{{ $committee->name_en }} • {{ $committee->type_label }}</div>
                    </div>

                    <div style="background: #f8fafc; border: 1px dashed var(--border-color); padding: 10px 16px; border-radius: var(--radius-md); font-size: 13px; text-align: right;">
                        <div><strong>কার্যকাল:</strong> {{ $committee->term_start ? $committee->term_start->format('d M, Y') : 'শুরু' }} হতে {{ $committee->term_end ? $committee->term_end->format('d M, Y') : 'চলমান' }}</div>
                        <div style="color: var(--text-muted); margin-top: 2px;">মোট সদস্য: <strong>{{ $committee->members->count() }} জন</strong></div>
                    </div>
                </div>

                @if($committee->description)
                    <p style="font-size: 14px; color: var(--text-body); margin-bottom: 24px; background: #ecfdf5; padding: 12px 16px; border-radius: var(--radius-md); border-left: 4px solid var(--primary);">
                        {{ $committee->description }}
                    </p>
                @endif

                <!-- Committee Members Grid -->
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 18px;">
                    @forelse($committee->members as $cm)
                        <div style="background: #fff; border: 1.5px solid var(--border-color); border-radius: var(--radius-lg); padding: 18px 14px; text-align: center; box-shadow: var(--shadow-sm); transition: all 0.2s ease; position: relative;">
                            
                            <div style="width: 80px; height: 90px; border-radius: 12px; border: 2px solid var(--primary); margin: 0 auto 12px auto; overflow: hidden; background: #ecfdf5; display: flex; align-items: center; justify-content: center;">
                                @if($cm->member && $cm->member->photo_path)
                                    <img src="{{ $cm->member->photo_url }}" alt="Photo" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                @endif
                            </div>

                            <span class="badge badge-info" style="font-size: 12px; padding: 4px 10px; margin-bottom: 8px;">
                                {{ $cm->designation_bn }}
                            </span>
                            @if($cm->designation_en && !\Illuminate\Support\Str::contains($cm->designation_bn, $cm->designation_en))
                                <div style="font-size: 11px; color: var(--text-muted); margin-top: -4px; margin-bottom: 6px;">{{ $cm->designation_en }}</div>
                            @endif

                            <h4 style="font-size: 15px; color: var(--text-dark); margin-bottom: 2px;">
                                {{ $cm->member ? $cm->member->name_bn : 'নাম অপ্রাপ্ত' }}
                            </h4>
                            <div style="font-size: 12.5px; color: var(--text-muted); margin-bottom: 6px;">
                                {{ $cm->member ? $cm->member->name_en : '' }}
                            </div>

                            @if($cm->member && $cm->member->member_id)
                                <div style="font-size: 11.5px; color: var(--primary); font-weight: 600;">
                                    আইডি: {{ $cm->member->member_id }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <div style="grid-column: 1 / -1; text-align: center; padding: 24px; color: var(--text-muted);">
                            এই কমিটিতে এখনও কোনো সদস্য যুক্ত করা হয়নি।
                        </div>
                    @endforelse
                </div>

            </div>
        @endforeach
    @endif

    <!-- Past Committees Section (if any) -->
    @if($pastCommittees->isNotEmpty())
        <div style="margin-top: 40px;">
            <h3 style="font-size: 18px; color: var(--text-dark); margin-bottom: 16px;">পূর্ববর্তী কমিটিসমূহ (Former Committees)</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
                @foreach($pastCommittees as $past)
                    <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 18px; box-shadow: var(--shadow-sm);">
                        <h4 style="font-size: 16px; color: var(--text-dark);">{{ $past->name_bn }}</h4>
                        <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 8px;">সেশন: {{ $past->session_year }} • সদস্য: {{ $past->members->count() }} জন</div>
                        <span class="badge badge-secondary">মেয়াদ সমাপ্ত</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
