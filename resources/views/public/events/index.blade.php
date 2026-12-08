@extends('layouts.app')

@section('title', 'ক্লাব ইভেন্ট ও তহবিল সংগ্রহ - চন্দ্রিমা ফিটনেস ক্লাব')
@section('meta_description', 'CF Club-এর আসন্ন ও সম্পন্ন ইভেন্ট, দৌড় প্রতিযোগিতা ও সামাজিক কার্যক্রম। বিকাশ, নগদ বা রকেটে অনলাইনে অংশগ্রহণ ও অনুদান দিন।')

@section('content')
<!-- Hero Header -->
<section class="hero-banner" style="padding: 32px 0 40px 0;">
    <div class="container hero-content">
        <div class="hero-badge">সামাজিক উৎসব ও ক্রীড়া প্রতিযোগিতা</div>
        <h1 class="hero-title" style="font-size: 32px;">সিএফ ক্লাব ইভেন্ট ও তহবিল সংগ্রহ পোর্টাল</h1>
        <p class="hero-subtitle">ক্লাবের বিভিন্ন সামাজিক, ক্রীড়া ও উন্নয়নমূলক ইভেন্টে অংশগ্রহণ করুন এবং তহবিল অনুদান দিন</p>
        
        <div style="display: flex; gap: 20px; justify-content: center; margin-top: 18px; flex-wrap: wrap;">
            <div style="background: rgba(255,255,255,0.12); padding: 8px 18px; border-radius: 20px; font-size: 13.5px; border: 1px solid rgba(255,255,255,0.2);">
                সংগৃহীত মোট ইভেন্ট তহবিল: <strong>৳ {{ number_format($totalFundsCollected, 0) }}</strong>
            </div>
            <div style="background: rgba(255,255,255,0.12); padding: 8px 18px; border-radius: 20px; font-size: 13.5px; border: 1px solid rgba(255,255,255,0.2);">
                মোট অংশগ্রহণকারী ও দাতা: <strong>{{ $totalContributors }} জন</strong>
            </div>
        </div>
    </div>
</section>

<div class="container" style="max-width: 1060px; margin-top: 36px; margin-bottom: 60px;">

    <!-- Section 1: Upcoming & Active Events -->
    <div style="margin-bottom: 30px;">
        <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 18px;">
            <a href="{{ route('events.index') }}" class="btn btn-sm {{ request('type') ? 'btn-outline' : 'btn-primary' }}">সব ইভেন্ট</a>
            @foreach(\App\Models\Event::TYPES as $tk => $tl)
                <a href="{{ route('events.index', ['type' => $tk]) }}" class="btn btn-sm {{ request('type') === $tk ? 'btn-primary' : 'btn-outline' }}">{{ $tl }}</a>
            @endforeach
        </div>
        <h2 style="font-size: 22px; color: var(--text-dark); margin-bottom: 8px;">আসন্ন ও চলমান ইভেন্টসমূহ</h2>
        <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 20px;">অনলাইনে তহবিল প্রদান করুন এবং অফিসিয়াল মানি রিসিট সংগ্রহ করুন</p>

        @if($upcomingEvents->isNotEmpty())
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px;">
                @foreach($upcomingEvents as $event)
                    <div class="form-card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column; height: 100%; transition: transform 0.2s ease, box-shadow 0.2s ease;">
                        
                        <!-- Event Banner / Placeholder -->
                        <div style="height: 180px; background: linear-gradient(135deg, #064e3b, #059669); position: relative; overflow: hidden;">
                            @if($event->banner_path)
                                <img src="{{ storage_asset($event->banner_path) }}" alt="{{ $event->title_bn }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,0.3);">
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                </div>
                            @endif

                            <span class="badge {{ $event->status_badge['class'] }}" style="position: absolute; top: 12px; right: 12px; font-size: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
                                {{ $event->status_badge['label_bn'] }}
                            </span>
                        </div>

                        <!-- Card Content -->
                        <div style="padding: 22px; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <div style="display: flex; align-items: center; gap: 6px; font-size: 13px; color: var(--primary); font-weight: 600; margin-bottom: 6px;">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    {{ $event->event_date->format('d F, Y') }} {{ $event->event_time ? "• {$event->event_time}" : '' }}
                                </div>

                                @if($event->type_label)
                                    <span class="badge badge-info" style="font-size: 12px; margin-bottom: 6px;">{{ $event->type_label }}</span>
                                @endif
                                <h3 style="font-size: 18px; color: var(--text-dark); margin-bottom: 8px; line-height: 1.4;">
                                    <a href="{{ route('events.show', $event->slug) }}" style="color: inherit; text-decoration: none;">
                                        {{ $event->title_bn }}
                                    </a>
                                </h3>

                                <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 14px; display: flex; align-items: center; gap: 4px;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    {{ $event->venue }}
                                </div>

                                <p style="font-size: 13.5px; color: var(--text-muted); line-height: 1.5; margin-bottom: 16px;">
                                    {{ Str::limit(strip_tags($event->description), 110) }}
                                </p>
                            </div>

                            @if($event->is_free)
                            <div style="background: #ecfdf5; border: 1px solid #6ee7b7; border-radius: var(--radius-md); padding: 12px 14px; margin-bottom: 18px; font-weight: 700; color: #065f46; text-align: center;">
                                🆓 সদস্যদের জন্য সম্পূর্ণ ফ্রি
                            </div>
                            <a href="{{ route('events.show', $event->slug) }}" class="btn btn-primary" style="width: 100%; justify-content: center;">বিস্তারিত দেখুন →</a>
                            @elseif($event->details_pending)
                            <div style="background: #fffbeb; border: 1px solid #fcd34d; border-radius: var(--radius-md); padding: 12px 14px; margin-bottom: 18px; font-weight: 700; color: #92400e; text-align: center;">
                                📢 বিস্তারিত আসছে খুব শিগগিরই!
                            </div>
                            <a href="{{ route('events.show', $event->slug) }}" class="btn btn-primary" style="width: 100%; justify-content: center;">বিস্তারিত দেখুন →</a>
                            @else
                            <!-- Financial Progress Bar -->
                            <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 14px; margin-bottom: 18px;">
                                <div style="display: flex; justify-content: space-between; font-size: 12.5px; margin-bottom: 6px;">
                                    <span style="color: var(--text-muted);">সংগৃহীত তহবিল:</span>
                                    <strong style="color: var(--primary);">৳ {{ number_format($event->raised_fund, 0) }} / ৳ {{ number_format($event->target_fund, 0) }}</strong>
                                </div>

                                <div style="background: #e2e8f0; border-radius: 10px; height: 10px; overflow: hidden; margin-bottom: 6px;">
                                    <div style="background: linear-gradient(90deg, #059669, #10b981); height: 100%; width: {{ $event->progress_percentage }}%; border-radius: 10px;"></div>
                                </div>

                                <div style="display: flex; justify-content: space-between; font-size: 11.5px; color: var(--text-muted);">
                                    <span>{{ $event->progress_percentage }}% সম্পন্ন</span>
                                    <span>{{ $event->donations()->where('status', 'verified')->count() }} জন অংশ নিয়েছেন</span>
                                </div>
                            </div>

                            <!-- Action Button -->
                            <a href="{{ route('events.show', $event->slug) }}" class="btn btn-primary" style="width: 100%; justify-content: center;">
                                বিস্তারিত ও তহবিল অনুদান দিন →
                            </a>
                            @endif

                        </div>

                    </div>
                @endforeach
            </div>
        @else
            <div class="form-card" style="text-align: center; padding: 40px;">
                <h3 style="color: var(--text-dark); margin-bottom: 8px;">বর্তমানে কোনো আসন্ন ইভেন্ট নেই</h3>
                <p style="color: var(--text-muted);">নতুন ইভেন্ট ঘোষিত হলে এখানে বিস্তারিত ও তহবিল সংগ্রহের লিংক প্রদর্শিত হবে।</p>
            </div>
        @endif
    </div>

    <!-- Section 2: Completed Past Events (if any) -->
    @if($completedEvents->isNotEmpty())
        <div style="margin-top: 50px; border-top: 1px solid var(--border-color); padding-top: 30px;">
            <h2 style="font-size: 20px; color: var(--text-dark); margin-bottom: 16px;">সম্পন্ন হওয়া পূর্ববর্তী ইভেন্টসমূহ</h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
                @foreach($completedEvents as $event)
                    <div class="form-card" style="padding: 18px; background: #f8fafc;">
                        <span class="badge badge-secondary" style="font-size: 11px; margin-bottom: 6px;">সম্পন্ন</span>
                        @if($event->type_label)<span class="badge badge-info" style="font-size: 11px; margin-bottom: 6px;">{{ $event->type_label }}</span>@endif
                        <h4 style="font-size: 16px; margin: 4px 0 8px 0; color: var(--text-dark);">
                            <a href="{{ route('events.show', $event->slug) }}" style="color: inherit; text-decoration: none;">
                                {{ $event->title_bn }}
                            </a>
                        </h4>
                        <div style="font-size: 12.5px; color: var(--text-muted);">
                            তারিখ: {{ $event->event_date->format('d/m/Y') }} • স্থান: {{ $event->venue }}
                        </div>
                        <div style="font-size: 12.5px; color: #059669; font-weight: 700; margin-top: 6px;">
                            মোট সংগৃহীত তহবিল: ৳ {{ number_format($event->raised_fund, 0) }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
