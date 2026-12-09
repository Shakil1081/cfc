@extends('layouts.admin')

@section('title', 'ইভেন্ট ও তহবিল ব্যবস্থাপনা - চন্দ্রিমা ফিটনেস ক্লাব Admin')

@section('content')
@php
    $months = ['জানু', 'ফেব্রু', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টে', 'অক্টো', 'নভে', 'ডিসে'];
    $tk = fn ($n) => '৳' . bn_num(number_format((float) $n));
    $tabs = ['' => 'সব', 'active' => 'চলমান', 'upcoming' => 'আসন্ন', 'completed' => 'সম্পন্ন', 'cancelled' => 'বাতিল'];
    $typeIcon = ['running' => '🏃', 'morning_exercise' => '🧘', 'badminton' => '🏸', 'entertainment' => '🎉', 'other' => '📌'];
    $today = now('Asia/Dhaka')->startOfDay();
@endphp

<style>
    .ev-head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; }
    .ev-head h1 { font-size: 23px; color: var(--text-dark); margin: 0 0 2px; }
    .ev-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 18px; }
    .ev-stat { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 14px 16px; display: flex; gap: 12px; align-items: center; }
    .ev-stat .ic { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 19px; flex-shrink: 0; }
    .ev-stat .v { font-size: 20px; font-weight: 800; color: var(--text-dark); line-height: 1.15; }
    .ev-stat .l { font-size: 12px; color: var(--text-muted); }
    .ev-stat a.l { color: #b45309; font-weight: 700; }

    .ev-bar { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 16px; }
    .ev-tabs { display: flex; gap: 4px; background: #f1f5f9; padding: 4px; border-radius: 12px; overflow-x: auto; }
    .ev-tabs a { padding: 7px 13px; border-radius: 9px; font-size: 13.5px; font-weight: 600; color: #475569; white-space: nowrap; text-decoration: none; }
    .ev-tabs a.on { background: #fff; color: var(--primary-dark, #065f46); box-shadow: 0 1px 3px rgba(0,0,0,.1); }
    .ev-tabs a span { font-size: 11.5px; color: #94a3b8; margin-left: 3px; }
    .ev-bar form { display: flex; gap: 8px; margin-left: auto; flex-wrap: wrap; }
    .ev-bar .input-control { padding: 8px 11px; font-size: 13.5px; width: auto; }

    .ev-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(330px, 1fr)); gap: 16px; }
    .ev-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; transition: box-shadow .15s, transform .15s; }
    .ev-card:hover { box-shadow: 0 10px 28px rgba(15,23,42,.09); transform: translateY(-2px); }
    .ev-top { display: flex; gap: 12px; padding: 14px 14px 10px; }
    .ev-date { width: 58px; flex-shrink: 0; border-radius: 12px; overflow: hidden; text-align: center; border: 1px solid #d1fae5; align-self: flex-start; }
    .ev-date .m { background: #059669; color: #fff; font-size: 11.5px; font-weight: 700; padding: 2px 0; }
    .ev-date .d { font-size: 22px; font-weight: 800; color: #064e3b; line-height: 1.25; }
    .ev-date .y { font-size: 10.5px; color: #64748b; padding-bottom: 3px; }
    .ev-ban { width: 58px; height: 58px; border-radius: 12px; object-fit: cover; flex-shrink: 0; }
    .ev-title { font-size: 16px; font-weight: 800; color: var(--text-dark); line-height: 1.3; margin: 0; }
    .ev-title a { color: inherit; text-decoration: none; }
    .ev-title a:hover { color: var(--primary); }
    .ev-meta { font-size: 12.5px; color: var(--text-muted); margin-top: 3px; }
    .ev-chips { display: flex; gap: 5px; flex-wrap: wrap; margin-top: 7px; }
    .ev-chip { font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 20px; white-space: nowrap; }
    .ev-body { padding: 0 14px 12px; flex: 1; }
    .ev-prog { margin-top: 4px; }
    .ev-prog .row { display: flex; justify-content: space-between; font-size: 12.5px; margin-bottom: 5px; }
    .ev-prog .track { background: #e2e8f0; border-radius: 6px; height: 7px; overflow: hidden; }
    .ev-prog .fill { background: linear-gradient(90deg, #10b981, #059669); height: 100%; border-radius: 6px; }
    .ev-nums { display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px; margin-top: 12px; }
    .ev-nums a { background: #f8fafc; border: 1px solid #eef2f7; border-radius: 10px; padding: 7px 8px; text-decoration: none; text-align: center; }
    .ev-nums a:hover { border-color: #a7f3d0; background: #f0fdf4; }
    .ev-nums b { display: block; font-size: 14.5px; color: var(--text-dark); }
    .ev-nums span { font-size: 11px; color: var(--text-muted); }
    .ev-foot { display: flex; gap: 6px; padding: 10px 14px; border-top: 1px solid #f1f5f9; background: #fcfdfd; align-items: center; }
    .ev-foot .btn { font-size: 12.5px; }
    .ev-empty { background: #fff; border: 1px dashed #cbd5e1; border-radius: 16px; padding: 46px 20px; text-align: center; color: var(--text-muted); }
    @media (max-width: 900px) { .ev-stats { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 560px) {
        .ev-grid { grid-template-columns: 1fr; }
        .ev-stat { padding: 11px; } .ev-stat .v { font-size: 17px; } .ev-stat .ic { width: 36px; height: 36px; font-size: 16px; }
        .ev-bar form { margin-left: 0; width: 100%; } .ev-bar form .input-control:first-child { flex: 1; }
        .ev-head .btn { width: 100%; justify-content: center; }
    }
</style>

<div class="ev-head">
    <div>
        <h1>ইভেন্ট ও তহবিল</h1>
        <div style="font-size: 13px; color: var(--text-muted);">ইভেন্ট, অংশগ্রহণকারী, তহবিল, স্পন্সর ও আয়-ব্যয় — এক জায়গায়</div>
    </div>
    <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        নতুন ইভেন্ট
    </a>
</div>

<div class="ev-stats">
    <div class="ev-stat"><div class="ic" style="background: #e0e7ff;">📅</div>
        <div><div class="v">{{ bn_num($stats['total_events']) }}</div><div class="l">মোট ইভেন্ট • চলমান {{ bn_num($stats['active']) }}, আসন্ন {{ bn_num($stats['upcoming']) }}</div></div></div>
    <div class="ev-stat"><div class="ic" style="background: #d1fae5;">💰</div>
        <div><div class="v" style="color: #059669;">{{ $tk($stats['total_raised']) }}</div><div class="l">মোট সংগৃহীত (অনুমোদিত)</div></div></div>
    <div class="ev-stat"><div class="ic" style="background: #ede9fe;">👥</div>
        <div><div class="v">{{ bn_num($stats['participants']) }}</div><div class="l">মোট অংশগ্রহণকারী</div></div></div>
    <div class="ev-stat"><div class="ic" style="background: #fef3c7;">⏳</div>
        <div><div class="v" style="color: {{ $stats['pending_verifications'] ? '#d97706' : 'inherit' }};">{{ bn_num($stats['pending_verifications']) }}</div>
            <div class="l">পেমেন্ট যাচাই বাকি</div></div></div>
</div>

<div class="ev-bar">
    <div class="ev-tabs">
        @foreach($tabs as $k => $label)
            @php $c = $k === '' ? $stats['total_events'] : ($stats['by_status'][$k] ?? 0); @endphp
            <a href="{{ route('admin.events.index', array_filter(['status' => $k, 'type' => request('type'), 'search' => request('search')])) }}"
               class="{{ (string) request('status') === $k ? 'on' : '' }}">{{ $label }}<span>{{ bn_num($c) }}</span></a>
        @endforeach
    </div>
    <form method="GET">
        @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <input type="text" name="search" class="input-control" value="{{ request('search') }}" placeholder="🔍 ইভেন্ট বা স্থান খুঁজুন">
        <select name="type" class="input-control" onchange="this.form.submit()">
            <option value="">সব ধরন</option>
            @foreach(\App\Models\Event::TYPES as $k => $label)<option value="{{ $k }}" {{ request('type') === $k ? 'selected' : '' }}>{{ $label }}</option>@endforeach
        </select>
        @if(request('search') || request('type'))<a href="{{ route('admin.events.index', array_filter(['status' => request('status')])) }}" class="btn btn-outline btn-sm">✕</a>@endif
    </form>
</div>

@if($events->count())
<div class="ev-grid">
    @foreach($events as $ev)
        @php
            $sb = $ev->status_badge;
            $raised = $ev->raised_fund;
            $pct = min(100, (int) $ev->progress_percentage);
            $days = $today->diffInDays($ev->event_date->copy()->startOfDay(), false);
        @endphp
        <div class="ev-card">
            <div class="ev-top">
                @if($ev->banner_path)
                    <img src="{{ storage_asset($ev->banner_path) }}" class="ev-ban" alt="">
                @endif
                <div class="ev-date">
                    <div class="m">{{ $months[$ev->event_date->month - 1] }}</div>
                    <div class="d">{{ bn_num($ev->event_date->day) }}</div>
                    <div class="y">{{ bn_num($ev->event_date->year) }}</div>
                </div>
                <div style="min-width: 0; flex: 1;">
                    <h3 class="ev-title"><a href="{{ route('admin.events.participants', $ev->id) }}">{{ $ev->title_bn }}</a></h3>
                    <div class="ev-meta">📍 {{ $ev->venue ?: '—' }}@if($ev->event_time) • 🕒 {{ $ev->event_time }}@endif</div>
                    <div class="ev-chips">
                        <span class="ev-chip" style="background: {{ $sb['bg'] }}; color: {{ $sb['color'] }};">{{ $sb['label_bn'] }}</span>
                        @if($ev->event_type)<span class="ev-chip" style="background: #f1f5f9; color: #334155;">{{ $typeIcon[$ev->event_type] ?? '' }} {{ trim(preg_replace('/\s*\(.*\)$/u', '', preg_replace('/^\S+\s/u', '', $ev->type_label))) }}</span>@endif
                        @if($ev->is_free)<span class="ev-chip" style="background: #ecfdf5; color: #047857;">🆓 ফ্রি</span>@endif
                        @if(in_array($ev->status, ['upcoming', 'active']) && $days >= 0)
                            <span class="ev-chip" style="background: #fff7ed; color: #c2410c;">{{ $days == 0 ? 'আজ!' : ($days == 1 ? 'আগামীকাল' : bn_num($days) . ' দিন বাকি') }}</span>
                        @endif
                        @unless($ev->is_published)<span class="ev-chip" style="background: #fef2f2; color: #b91c1c;">🔒 অপ্রকাশিত</span>@endunless
                    </div>
                </div>
            </div>

            <div class="ev-body">
                @if(!$ev->is_free && $ev->target_fund > 0)
                    <div class="ev-prog">
                        <div class="row"><span><b style="color: #059669;">{{ $tk($raised) }}</b> <span style="color: var(--text-muted);">/ {{ $tk($ev->target_fund) }}</span></span><b>{{ bn_num($pct) }}%</b></div>
                        <div class="track"><div class="fill" style="width: {{ $pct }}%;"></div></div>
                        @if($ev->pending_fund > 0)<div style="font-size: 11.5px; color: #d97706; margin-top: 4px;">+ {{ $tk($ev->pending_fund) }} যাচাইয়ের অপেক্ষায়</div>@endif
                    </div>
                @elseif($raised > 0)
                    <div style="font-size: 13px;">সংগৃহীত: <b style="color: #059669;">{{ $tk($raised) }}</b></div>
                @endif
                @if($ev->member_fee > 0 || $ev->guest_fee > 0)
                    <div style="font-size: 12px; color: var(--text-muted); margin-top: 6px;">ফি: সদস্য {{ $tk($ev->member_fee) }} • অতিথি {{ $tk($ev->guest_fee) }}</div>
                @endif

                <div class="ev-nums">
                    <a href="{{ route('admin.events.participants', $ev->id) }}"><b>{{ bn_num($ev->participants_count) }}</b><span>অংশগ্রহণকারী</span></a>
                    <a href="{{ route('admin.events.donations', $ev->id) }}"><b>{{ bn_num($ev->donations_count) }}</b><span>পেমেন্ট/অনুদান</span></a>
                    @php $bal = $ev->balance; @endphp
                    <a href="{{ route('admin.events.accounts', $ev->id) }}"><b style="color: {{ $bal < 0 ? '#dc2626' : '#059669' }};">{{ $bal < 0 ? '-' : '' }}{{ $tk(abs($bal)) }}</b><span>ব্যালেন্স</span></a>
                </div>
            </div>

            <div class="ev-foot">
                <a href="{{ route('admin.events.participants', $ev->id) }}" class="btn btn-sm btn-primary" style="flex: 1; text-align: center;">👥 অংশগ্রহণকারী</a>
                <a href="{{ route('admin.events.donations', $ev->id) }}" class="btn btn-sm btn-outline" style="flex: 1; text-align: center;">💰 তহবিল</a>
                <details class="act-dd">
                    <summary class="btn btn-sm btn-outline" title="আরও">⋯</summary>
                    <div class="act-menu">
                        <a href="{{ route('admin.events.accounts', $ev->id) }}">📊 আয়-ব্যয়ের হিসাব</a>
                        <a href="{{ route('admin.events.sponsors', $ev->id) }}">⭐ স্পন্সর</a>
                        <a href="{{ route('admin.events.report', $ev->id) }}">📑 ইভেন্ট রিপোর্ট PDF (সম্পূর্ণ)</a>
                        <a href="{{ route('admin.events.report', [$ev->id, 'short' => 1]) }}">📄 সংক্ষিপ্ত রিপোর্ট PDF</a>
                        <a href="{{ route('admin.events.participants.pdf', $ev->id) }}">📄 অংশগ্রহণকারী PDF</a>
                        <a href="{{ route('admin.events.edit', $ev->id) }}">✎ এডিট</a>
                        <a href="{{ route('events.show', $ev->slug) }}" target="_blank">↗ পাবলিক পেজ</a>
                        @if(auth()->user()->isSuperAdmin())
                            <form action="{{ route('admin.events.destroy', $ev->id) }}" method="POST" onsubmit="return confirm('“{{ $ev->title_bn }}” ইভেন্টটি মুছে ফেলতে চান? এর সব তথ্য মুছে যাবে।')">
                                @csrf @method('DELETE')
                                <button type="submit" class="act-del">🗑 মুছুন</button>
                            </form>
                        @endif
                    </div>
                </details>
            </div>
        </div>
    @endforeach
</div>

@if($events->hasPages())
    <div style="margin-top: 18px;">{{ $events->links() }}</div>
@endif
@else
    <div class="ev-empty">
        <div style="font-size: 40px; margin-bottom: 6px;">📅</div>
        @if(request()->hasAny(['status', 'search', 'type']) && (request('status') || request('search') || request('type')))
            এই ফিল্টারে কোনো ইভেন্ট নেই। <a href="{{ route('admin.events.index') }}">সব দেখুন</a>
        @else
            এখনও কোনো ইভেন্ট নেই।<br>
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm" style="margin-top: 12px;">+ প্রথম ইভেন্ট তৈরি করুন</a>
        @endif
    </div>
@endif

@include('partials.action-dropdown')
@endsection
