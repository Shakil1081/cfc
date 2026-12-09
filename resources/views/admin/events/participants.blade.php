@extends('layouts.admin')

@section('title', "অংশগ্রহণকারী - {$event->title_bn}")

@section('content')
@php
    $methods = \App\Http\Controllers\AdminEventParticipantController::METHODS;
    $isSuper = auth()->user()->isSuperAdmin();
    $months = ['জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর'];
    $tk = fn ($n) => '৳' . bn_num(number_format((float) $n));
    $payBadge = [
        'paid' => ['পরিশোধিত', '#d1fae5', '#065f46', '✓'],
        'partial' => ['আংশিক', '#fef3c7', '#b45309', '◐'],
        'unpaid' => ['বাকি', '#fee2e2', '#b91c1c', '!'],
        'free' => ['ফ্রি', '#e0f2fe', '#0369a1', '•'],
    ];
    $keep = request()->only(['type', 'pay', 'search']);
    $chip = fn ($k, $v) => route('admin.events.participants', [$event->id] + array_filter(array_merge($keep, [$k => $v])));
    $filtering = (bool) array_filter($keep);
    $pct = $stats['fee'] > 0 ? min(100, round($stats['paid'] / $stats['fee'] * 100)) : 0;
@endphp

<style>
    .pp-hero { background: linear-gradient(135deg, #065f46, #047857 60%, #0d9488); color: #fff; border-radius: 18px; padding: 18px 20px; margin-bottom: 16px; position: relative; overflow: hidden; }
    .pp-hero::after { content: ''; position: absolute; right: -40px; top: -40px; width: 180px; height: 180px; border-radius: 50%; background: rgba(255,255,255,.07); }
    .pp-hero a.back { color: #a7f3d0; font-size: 13px; text-decoration: none; }
    .pp-hero h1 { font-size: 22px; margin: 4px 0 6px; color: #fff; }
    .pp-meta { display: flex; gap: 14px; flex-wrap: wrap; font-size: 13px; color: #d1fae5; }
    .pp-fees { display: flex; gap: 8px; margin-top: 12px; flex-wrap: wrap; position: relative; z-index: 1; }
    .pp-fee { background: rgba(255,255,255,.14); border: 1px solid rgba(255,255,255,.22); padding: 5px 12px; border-radius: 30px; font-size: 13px; }
    .pp-fee b { color: #fff; }
    .pp-fee a { color: #a7f3d0; margin-left: 4px; font-size: 12px; }
    .pp-actions { position: absolute; right: 18px; top: 18px; display: flex; gap: 6px; z-index: 2; }
    .pp-actions .btn { background: rgba(255,255,255,.95); color: #065f46; border: 0; font-weight: 700; }

    .pp-nav { display: flex; gap: 4px; background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 4px; margin-bottom: 16px; overflow-x: auto; }
    .pp-nav a { padding: 8px 14px; border-radius: 9px; font-size: 13.5px; font-weight: 600; color: #475569; text-decoration: none; white-space: nowrap; }
    .pp-nav a.on { background: #ecfdf5; color: #065f46; }
    .pp-nav a:hover:not(.on) { background: #f8fafc; }

    .pp-kpi { display: grid; grid-template-columns: 1.1fr 1.6fr; gap: 12px; margin-bottom: 16px; }
    .pp-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 14px 16px; }
    .pp-people { display: flex; gap: 10px; }
    .pp-people > div { flex: 1; text-align: center; padding: 6px; border-radius: 10px; }
    .pp-people b { display: block; font-size: 24px; line-height: 1.2; }
    .pp-people span { font-size: 12px; color: var(--text-muted); }
    .pp-money .row { display: flex; justify-content: space-between; align-items: baseline; gap: 10px; flex-wrap: wrap; }
    .pp-money .big { font-size: 22px; font-weight: 800; color: #059669; }
    .pp-track { background: #e2e8f0; height: 9px; border-radius: 6px; overflow: hidden; margin: 8px 0 6px; }
    .pp-track div { height: 100%; background: linear-gradient(90deg, #10b981, #059669); border-radius: 6px; }

    .pp-add { margin-bottom: 16px; padding: 0; overflow: visible; }
    .pp-tabs { display: flex; border-bottom: 1px solid #e5e7eb; }
    .pp-tabs button { flex: 1; background: none; border: 0; padding: 12px; font-size: 14.5px; font-weight: 700; color: #64748b; cursor: pointer; border-bottom: 2.5px solid transparent; font-family: inherit; }
    .pp-tabs button.on { color: #065f46; border-bottom-color: #059669; }
    .pp-pane { padding: 14px 16px; display: none; }
    .pp-pane.on { display: block; }
    .pp-res { max-height: 280px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 10px; margin-top: 8px; display: none; background: #fff; }
    .pp-res label { display: flex; align-items: center; gap: 10px; padding: 8px 10px; border-bottom: 1px solid #f1f5f9; cursor: pointer; font-size: 13.5px; }
    .pp-res label:hover { background: #f0fdf4; }
    .pp-res label.added { opacity: .5; cursor: default; }
    .pp-res input[type=checkbox] { width: 17px; height: 17px; accent-color: #059669; }
    .pp-av { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; flex-shrink: 0; background: #ecfdf5; color: #059669; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; }
    .pp-av.g { background: #ede9fe; color: #7c3aed; }
    .pp-picked { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 8px; }
    .pp-picked span { background: #ecfdf5; color: #065f46; border-radius: 20px; padding: 3px 6px 3px 10px; font-size: 12.5px; font-weight: 600; }
    .pp-picked button { background: none; border: 0; color: #059669; cursor: pointer; font-size: 13px; }
    .pp-small { font-size: 12px; color: var(--text-muted); }

    .pp-list { padding: 0; overflow: hidden; }
    .pp-filters { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; padding: 12px 14px; border-bottom: 1px solid #eef2f7; }
    .pp-pill { padding: 6px 12px; border-radius: 20px; font-size: 12.5px; font-weight: 700; text-decoration: none; background: #f1f5f9; color: #475569; white-space: nowrap; }
    .pp-pill.on { background: #065f46; color: #fff; }
    .pp-pill em { font-style: normal; opacity: .7; margin-left: 3px; }
    .pp-sep { width: 1px; height: 22px; background: #e2e8f0; }
    .pp-filters form { margin-left: auto; display: flex; gap: 6px; }
    .pp-filters .input-control { padding: 7px 11px; font-size: 13px; width: 210px; }

    .pp-row { display: grid; grid-template-columns: 34px minmax(0, 2.4fr) 1.1fr 1.6fr 110px 150px; gap: 12px; align-items: center; padding: 11px 14px; border-bottom: 1px solid #f1f5f9; }
    .pp-row:hover { background: #fafcfb; }
    .pp-row.hd { background: #f8fafc; font-size: 12px; font-weight: 700; color: #64748b; padding-top: 9px; padding-bottom: 9px; }
    .pp-sl { color: #94a3b8; font-size: 13px; }
    .pp-who { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .pp-who .nm { font-weight: 700; color: var(--text-dark); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .pp-tag { display: inline-block; padding: 1px 7px; border-radius: 6px; font-size: 10.5px; font-weight: 700; }
    .pp-pay .bar { background: #eef2f7; height: 5px; border-radius: 4px; overflow: hidden; margin-top: 4px; }
    .pp-pay .bar div { height: 100%; background: #10b981; }
    .pp-pay .t { font-size: 13px; }
    .pp-pay .d { font-size: 11.5px; color: #dc2626; font-weight: 700; }
    .pp-st { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; }
    .pp-act { display: flex; gap: 5px; justify-content: flex-end; }
    .pp-act .btn { font-size: 12px; padding: 5px 9px; }
    .pp-ibtn { width: 30px; height: 30px; border-radius: 8px; border: 1px solid #e2e8f0; background: #fff; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; color: #475569; font-size: 13px; }
    .pp-ibtn:hover { background: #f1f5f9; }
    .pp-ibtn.del:hover { background: #fef2f2; color: #dc2626; border-color: #fecaca; }
    .pp-empty { padding: 44px 16px; text-align: center; color: var(--text-muted); }

    dialog.pp-dlg { margin: auto; border: 0; border-radius: 16px; padding: 0; width: min(440px, 94vw); box-shadow: 0 24px 60px rgba(0,0,0,.25); }
    dialog.pp-dlg::backdrop { background: rgba(15,23,42,.45); }
    .pp-dlg .hd { padding: 14px 18px; background: #ecfdf5; display: flex; justify-content: space-between; align-items: center; }
    .pp-dlg .hd h3 { margin: 0; font-size: 16px; color: #065f46; }
    .pp-dlg .bd { padding: 16px 18px; }
    .pp-dlg .x { background: none; border: 0; font-size: 20px; cursor: pointer; color: #64748b; }
    .pp-sum { display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px; margin-bottom: 14px; text-align: center; }
    .pp-sum div { background: #f8fafc; border-radius: 10px; padding: 7px; font-size: 11.5px; color: #64748b; }
    .pp-sum b { display: block; font-size: 15px; color: var(--text-dark); }
    .pp-methods { display: flex; gap: 6px; flex-wrap: wrap; }
    .pp-methods label { flex: 1; min-width: 70px; }
    .pp-methods input { display: none; }
    .pp-methods span { display: block; text-align: center; padding: 8px 4px; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; }
    .pp-methods input:checked + span { border-color: #059669; background: #ecfdf5; color: #065f46; }
    .pp-quick { display: flex; gap: 6px; margin-top: 6px; }
    .pp-quick button { flex: 1; border: 1px dashed #cbd5e1; background: #fff; border-radius: 8px; padding: 5px; font-size: 12px; cursor: pointer; font-family: inherit; }

    @media (max-width: 900px) {
        .pp-kpi { grid-template-columns: 1fr; }
        .pp-actions { position: static; margin-top: 12px; }
        .pp-row.hd { display: none; }
        .pp-row { grid-template-columns: 1fr auto; grid-template-areas: "who st" "pay pay" "ph act"; gap: 8px; }
        .pp-row > .pp-sl { display: none; }
        .pp-row > .c-who { grid-area: who; } .pp-row > .c-st { grid-area: st; }
        .pp-row > .c-pay { grid-area: pay; } .pp-row > .c-ph { grid-area: ph; font-size: 12.5px; }
        .pp-row > .c-act { grid-area: act; }
        .pp-filters form { margin-left: 0; width: 100%; } .pp-filters .input-control { flex: 1; width: auto; }
        .pp-sep { display: none; }
    }
</style>

{{-- Hero --}}
<div class="pp-hero">
    <a href="{{ route('admin.events.index') }}" class="back">← সব ইভেন্ট</a>
    <h1>{{ $event->title_bn }}</h1>
    <div class="pp-meta">
        <span>📅 {{ bn_num($event->event_date->day) }} {{ $months[$event->event_date->month - 1] }} {{ bn_num($event->event_date->year) }}</span>
        @if($event->event_time)<span>🕒 {{ $event->event_time }}</span>@endif
        @if($event->venue)<span>📍 {{ $event->venue }}</span>@endif
        <span>{{ $event->status_badge['label_bn'] ?? '' }}</span>
    </div>
    <div class="pp-fees">
        <span class="pp-fee">👤 সদস্য ফি <b>{{ $tk($event->member_fee) }}</b></span>
        <span class="pp-fee">🧑‍🤝‍🧑 অতিথি ফি <b>{{ $tk($event->guest_fee) }}</b><a href="{{ route('admin.events.edit', $event->id) }}">বদলান</a></span>
    </div>
    <div class="pp-actions">
        <details class="act-dd">
            <summary class="btn btn-sm">📄 PDF ▾</summary>
            <div class="act-menu">
                <a href="{{ route('admin.events.participants.pdf', [$event->id] + $keep) }}">📄 অংশগ্রহণকারী তালিকা (ফি সহ)</a>
                <a href="{{ route('admin.events.participants.pdf', [$event->id, 'nopay' => 1] + $keep) }}">✍ হাজিরা / স্বাক্ষর শিট</a>
                <a href="{{ route('admin.events.report', $event->id) }}">📑 সম্পূর্ণ ইভেন্ট রিপোর্ট</a>
                <a href="{{ route('admin.events.report', [$event->id, 'short' => 1]) }}">📄 সংক্ষিপ্ত রিপোর্ট</a>
            </div>
        </details>
    </div>
</div>

<nav class="pp-nav">
    <a href="{{ route('admin.events.participants', $event->id) }}" class="on">👥 অংশগ্রহণকারী</a>
    <a href="{{ route('admin.events.donations', $event->id) }}">💰 তহবিল / অনুদান</a>
    <a href="{{ route('admin.events.accounts', $event->id) }}">📊 আয়-ব্যয়</a>
    <a href="{{ route('admin.events.sponsors', $event->id) }}">⭐ স্পন্সর</a>
    <a href="{{ route('admin.events.edit', $event->id) }}">✎ এডিট</a>
    <a href="{{ route('events.show', $event->slug) }}" target="_blank">↗ পাবলিক পেজ</a>
</nav>

@if($errors->any())
    <div class="alert alert-danger" style="margin-bottom: 14px;">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
@endif
@if(session('receipt_no'))
    <div class="alert alert-success" style="margin-bottom: 14px;">
        🧾 <a href="{{ route('events.receipt', session('receipt_no')) }}" target="_blank" style="font-weight: 700;">মানি রিসিট দেখুন / প্রিন্ট করুন ({{ session('receipt_no') }}) ↗</a>
    </div>
@endif

{{-- Figures --}}
<div class="pp-kpi">
    <div class="pp-card">
        <div class="pp-people">
            <div style="background: #f8fafc;"><b>{{ bn_num($stats['total']) }}</b><span>মোট</span></div>
            <div style="background: #ecfdf5;"><b style="color: #059669;">{{ bn_num($stats['members']) }}</b><span>সদস্য</span></div>
            <div style="background: #f5f3ff;"><b style="color: #7c3aed;">{{ bn_num($stats['guests']) }}</b><span>অতিথি</span></div>
        </div>
    </div>
    <div class="pp-card pp-money">
        <div class="row">
            <div><span class="big">{{ $tk($stats['paid']) }}</span> <span class="pp-small">/ {{ $tk($stats['fee']) }} আদায়</span></div>
            <b style="color: #065f46;">{{ bn_num($pct) }}%</b>
        </div>
        <div class="pp-track"><div style="width: {{ $pct }}%;"></div></div>
        <div class="row pp-small">
            <span>বাকি: <b style="color: #dc2626;">{{ $tk($stats['due']) }}</b> ({{ bn_num($stats['unpaid']) }} জন)</span>
            <span>ফি থেকে আয় ইভেন্টের হিসাবে যোগ হয়</span>
        </div>
    </div>
</div>

{{-- Add people --}}
<div class="pp-card pp-add">
    <div class="pp-tabs">
        <button type="button" class="on" data-pane="pm">👤 সদস্য যোগ করুন</button>
        <button type="button" data-pane="pg">🧑‍🤝‍🧑 অতিথি যোগ করুন</button>
    </div>

    <div class="pp-pane on" id="pm">
        <form action="{{ route('admin.events.participants.members', $event->id) }}" method="POST" id="memberAddForm">
            @csrf
            <input type="text" id="memberSearch" class="input-control" placeholder="🔍 নাম, সদস্য আইডি বা মোবাইল লিখে খুঁজুন — একাধিক জনকে টিক দিন" autocomplete="off">
            <div class="pp-res" id="memberResults"></div>
            <div class="pp-picked" id="picked"></div>
            <div style="display: flex; gap: 8px; align-items: center; margin-top: 10px; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary btn-sm" id="addPickedBtn" disabled>+ বাছাইকৃতদের যোগ করুন</button>
                <span class="pp-small">প্রতি জন {{ $tk($event->member_fee) }} ফি ধরা হবে</span>
            </div>
        </form>
        <form action="{{ route('admin.events.participants.members', $event->id) }}" method="POST" style="display: flex; gap: 8px; margin-top: 12px; padding-top: 12px; border-top: 1px dashed #e2e8f0; flex-wrap: wrap; align-items: center;">
            @csrf
            <span class="pp-small" style="font-weight: 700;">একসাথে:</span>
            <select name="activity" class="input-control" style="flex: 1; min-width: 170px; width: auto; padding: 7px 10px;">
                <option value="">— গ্রুপ বেছে নিন —</option>
                @foreach($activities as $k => $label)<option value="{{ $k }}">{{ $label }}</option>@endforeach
            </select>
            <button type="submit" class="btn btn-outline btn-sm" onclick="if (!this.form.activity.value) { alert('একটি গ্রুপ বেছে নিন।'); return false; } return confirm('এই গ্রুপের সব অনুমোদিত সদস্যকে যোগ করবেন?')">গ্রুপের সবাই</button>
            <button type="submit" name="all_members" value="1" class="btn btn-outline btn-sm" onclick="return confirm('সকল অনুমোদিত সদস্যকে তালিকায় যোগ করবেন?')">সকল সদস্য</button>
        </form>
    </div>

    <div class="pp-pane" id="pg">
        <form action="{{ route('admin.events.participants.guest', $event->id) }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px;">
                <div><label class="input-label">অতিথির নাম *</label>
                    <input type="text" name="guest_name" class="input-control" value="{{ old('guest_name') }}" required></div>
                <div><label class="input-label">মোবাইল</label>
                    <input type="tel" name="guest_phone" class="input-control" value="{{ old('guest_phone') }}" placeholder="01XXXXXXXXX"></div>
                <div style="position: relative;"><label class="input-label">কোন সদস্যের অতিথি</label>
                    <input type="text" id="hostSearch" class="input-control" placeholder="সদস্য খুঁজুন (ঐচ্ছিক)" autocomplete="off">
                    <input type="hidden" name="brought_by" id="hostId" value="{{ old('brought_by') }}">
                    <div class="pp-res" id="hostResults" style="position: absolute; left: 0; right: 0; z-index: 20; box-shadow: 0 10px 24px rgba(0,0,0,.1);"></div></div>
                <div style="display: grid; grid-template-columns: 74px 1fr; gap: 8px;">
                    <div><label class="input-label">কত জন</label>
                        <input type="number" name="qty" class="input-control" min="1" max="20" value="{{ old('qty', 1) }}"></div>
                    <div><label class="input-label">নোট</label>
                        <input type="text" name="note" class="input-control" value="{{ old('note') }}" placeholder="যেমন: স্ত্রী, সন্তান"></div>
                </div>
            </div>
            <div style="display: flex; gap: 8px; align-items: center; margin-top: 12px; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary btn-sm">+ অতিথি যোগ করুন</button>
                <span class="pp-small">প্রতি জন {{ $tk($event->guest_fee) }} ফি ধরা হবে</span>
            </div>
        </form>
    </div>
</div>

{{-- List --}}
<div class="pp-card pp-list">
    <div class="pp-filters">
        <a href="{{ $chip('type', null) }}" class="pp-pill {{ !request('type') ? 'on' : '' }}">সবাই<em>{{ bn_num($stats['total']) }}</em></a>
        <a href="{{ $chip('type', 'member') }}" class="pp-pill {{ request('type') === 'member' ? 'on' : '' }}">সদস্য<em>{{ bn_num($stats['members']) }}</em></a>
        <a href="{{ $chip('type', 'guest') }}" class="pp-pill {{ request('type') === 'guest' ? 'on' : '' }}">অতিথি<em>{{ bn_num($stats['guests']) }}</em></a>
        <span class="pp-sep"></span>
        @foreach(['unpaid' => 'বাকি', 'partial' => 'আংশিক', 'paid' => 'পরিশোধিত'] as $k => $label)
            <a href="{{ $chip('pay', request('pay') === $k ? null : $k) }}" class="pp-pill {{ request('pay') === $k ? 'on' : '' }}">{{ $label }}<em>{{ bn_num($stats['by_pay'][$k] ?? 0) }}</em></a>
        @endforeach
        <form method="GET">
            @foreach(['type', 'pay'] as $k)@if(request($k))<input type="hidden" name="{{ $k }}" value="{{ request($k) }}">@endif @endforeach
            <input type="text" name="search" class="input-control" value="{{ request('search') }}" placeholder="🔍 নাম / আইডি / মোবাইল">
            @if($filtering)<a href="{{ route('admin.events.participants', $event->id) }}" class="btn btn-outline btn-sm" title="ফিল্টার মুছুন">✕</a>@endif
        </form>
    </div>

    @if($list->count())
        <div class="pp-row hd"><span>#</span><span>নাম</span><span>মোবাইল</span><span>ফি ও জমা</span><span>অবস্থা</span><span style="text-align: right;">অ্যাকশন</span></div>
        @foreach($list as $i => $p)
            @php
                [$bl, $bbg, $bfg, $bi] = $payBadge[$p->pay_status];
                $ppct = $p->fee > 0 ? min(100, round($p->paid / $p->fee * 100)) : 100;
            @endphp
            <div class="pp-row">
                <span class="pp-sl">{{ bn_num($i + 1) }}</span>
                <div class="pp-who c-who">
                    @if(!$p->isGuest() && $p->member && $p->member->photo_path)
                        <img src="{{ $p->member->photo_url }}" class="pp-av" alt="">
                    @else
                        <span class="pp-av {{ $p->isGuest() ? 'g' : '' }}">{{ mb_substr($p->display_name, 0, 1) }}</span>
                    @endif
                    <div style="min-width: 0;">
                        <div class="nm">{{ $p->display_name }}</div>
                        @if($p->isGuest())
                            <span class="pp-tag" style="background: #ede9fe; color: #6d28d9;">অতিথি</span>
                            @if($p->broughtBy)<span class="pp-small">{{ $p->broughtBy->name_bn ?: $p->broughtBy->name_en }}-এর</span>@endif
                        @else
                            <span class="pp-tag" style="background: #ecfdf5; color: #047857;">{{ $p->member->member_id ?? 'সদস্য' }}</span>
                        @endif
                        @if($p->note)<span class="pp-small" style="font-style: italic;">• {{ $p->note }}</span>@endif
                    </div>
                </div>
                <div class="c-ph">
                    @if($p->phone)<a href="tel:{{ $p->phone }}" style="color: var(--text-dark); text-decoration: none;">📞 {{ $p->phone }}</a>@else<span class="pp-small">—</span>@endif
                </div>
                <div class="pp-pay c-pay">
                    <div class="t"><b style="color: #059669;">{{ $tk($p->paid) }}</b> <span class="pp-small">/ {{ $tk($p->fee) }}</span>
                        @if($p->due > 0)<span class="d"> • বাকি {{ $tk($p->due) }}</span>@endif</div>
                    @if($p->fee > 0)<div class="bar"><div style="width: {{ $ppct }}%;"></div></div>@endif
                </div>
                <div class="c-st"><span class="pp-st" style="background: {{ $bbg }}; color: {{ $bfg }};">{{ $bi }} {{ $bl }}</span></div>
                <div class="pp-act c-act">
                    @if($p->due > 0)
                        <button type="button" class="btn btn-sm btn-primary js-pay"
                                data-id="{{ $p->id }}" data-name="{{ $p->display_name }}" data-type="{{ $p->isGuest() ? 'অতিথি' : 'সদস্য' }}"
                                data-fee="{{ (int) $p->fee }}" data-paid="{{ (int) $p->paid }}" data-due="{{ (int) $p->due }}">💵 জমা</button>
                    @endif
                    <button type="button" class="pp-ibtn js-fee" title="ফি / নোট বদলান"
                            data-id="{{ $p->id }}" data-name="{{ $p->display_name }}" data-fee="{{ (int) $p->fee }}" data-note="{{ $p->note }}">✎</button>
                    @if($p->paid <= 0 || $isSuper)
                        <form action="{{ route('admin.events.participants.destroy', $p->id) }}" method="POST" style="display: inline;"
                              onsubmit="return confirm(this.dataset.msg)" data-msg="{{ $p->display_name }} — তালিকা থেকে সরাবেন?{{ $p->paid > 0 ? ' (জমা টাকা হিসাবে থেকে যাবে)' : '' }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="pp-ibtn del" title="তালিকা থেকে সরান">✕</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    @else
        <div class="pp-empty">
            <div style="font-size: 38px;">👥</div>
            {{ $filtering ? 'এই ফিল্টারে কেউ নেই।' : 'এখনও কেউ যোগ হয়নি — উপরে সদস্য বা অতিথি যোগ করুন।' }}
        </div>
    @endif
</div>

{{-- Payment dialog --}}
<dialog class="pp-dlg" id="payDlg">
    <form method="POST" id="payForm">
        @csrf
        <div class="hd"><h3>💵 ফি জমা নিন</h3><button type="button" class="x" data-close>×</button></div>
        <div class="bd">
            <div style="font-weight: 800; font-size: 16px;" id="payName"></div>
            <div class="pp-small" id="payType" style="margin-bottom: 10px;"></div>
            <div class="pp-sum">
                <div><b id="payFee"></b>ফি</div>
                <div><b id="payPaid" style="color: #059669;"></b>জমা</div>
                <div><b id="payDue" style="color: #dc2626;"></b>বাকি</div>
            </div>
            <label class="input-label">টাকার পরিমাণ ৳ *</label>
            <input type="number" name="amount" id="payAmount" class="input-control" min="1" step="1" required style="font-size: 18px; font-weight: 700;">
            <div class="pp-quick"><button type="button" data-q="due">পুরো বাকি</button><button type="button" data-q="half">অর্ধেক</button></div>
            <label class="input-label" style="margin-top: 12px;">মাধ্যম *</label>
            <div class="pp-methods">
                @foreach($methods as $k => $label)
                    <label><input type="radio" name="payment_method" value="{{ $k }}" {{ $loop->first ? 'checked' : '' }}><span>{{ $label }}</span></label>
                @endforeach
            </div>
            <label class="input-label" style="margin-top: 12px;">ট্রানজেকশন আইডি (ঐচ্ছিক)</label>
            <input type="text" name="transaction_id" class="input-control">
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 14px;">✓ জমা করুন ও রিসিট দিন</button>
            <div class="pp-small" style="text-align: center; margin-top: 6px;">টাকা ইভেন্টের আয়-ব্যয়ের হিসাবে যোগ হবে</div>
        </div>
    </form>
</dialog>

{{-- Fee / note dialog --}}
<dialog class="pp-dlg" id="feeDlg">
    <form method="POST" id="feeForm">
        @csrf @method('PUT')
        <div class="hd"><h3>✎ ফি / নোট</h3><button type="button" class="x" data-close>×</button></div>
        <div class="bd">
            <div style="font-weight: 800; font-size: 16px; margin-bottom: 10px;" id="feeName"></div>
            <label class="input-label">ফি ৳ (ছাড় দিতে কমান, ০ = ফ্রি)</label>
            <input type="number" name="fee" id="feeAmount" class="input-control" min="0" step="1" required>
            <label class="input-label" style="margin-top: 10px;">নোট</label>
            <input type="text" name="note" id="feeNote" class="input-control" placeholder="যেমন: কমিটি সদস্য — ছাড়">
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 14px;">সংরক্ষণ করুন</button>
        </div>
    </form>
</dialog>

@include('partials.action-dropdown')

<script>
(function () {
    var searchUrl = {!! json_encode(route('admin.events.participants.search', $event->id)) !!};
    var payUrl = {!! json_encode(route('admin.events.participants.pay', '__ID__')) !!};
    var feeUrl = {!! json_encode(route('admin.events.participants.update', '__ID__')) !!};
    var bn = function (n) { return String(n).replace(/\d/g, function (d) { return '০১২৩৪৫৬৭৮৯'[d]; }); };
    var tk = function (n) { return '৳' + bn(Number(n).toLocaleString('en-IN')); };
    function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); }
    function avatar(m) { return m.photo ? '<img src="' + esc(m.photo) + '" class="pp-av" alt="">' : '<span class="pp-av">' + esc((m.name || '?').charAt(0)) + '</span>'; }

    // Tabs
    document.querySelectorAll('.pp-tabs button').forEach(function (b) {
        b.addEventListener('click', function () {
            document.querySelectorAll('.pp-tabs button, .pp-pane').forEach(function (x) { x.classList.remove('on'); });
            b.classList.add('on'); document.getElementById(b.dataset.pane).classList.add('on');
        });
    });
    @if(old('guest_name')) document.querySelector('[data-pane="pg"]').click(); @endif

    function lookup(input, box, render) {
        var t;
        input.addEventListener('input', function () {
            clearTimeout(t);
            var q = input.value.trim();
            if (!q) { box.style.display = 'none'; box.innerHTML = ''; return; }
            t = setTimeout(function () {
                fetch(searchUrl + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (rows) {
                        box.innerHTML = rows.length ? rows.map(render).join('') : '<div class="pp-small" style="padding: 12px;">কোনো অনুমোদিত সদস্য পাওয়া যায়নি।</div>';
                        box.style.display = 'block';
                    });
            }, 250);
        });
    }

    // Member picker
    var picked = {};
    var form = document.getElementById('memberAddForm');
    var box = document.getElementById('memberResults');
    var chips = document.getElementById('picked');
    var btn = document.getElementById('addPickedBtn');
    function sync() {
        form.querySelectorAll('input[name="member_ids[]"]').forEach(function (h) { h.remove(); });
        var ids = Object.keys(picked);
        chips.innerHTML = ids.map(function (id) {
            return '<span>' + esc(picked[id]) + ' <button type="button" data-un="' + id + '">×</button></span>';
        }).join('');
        ids.forEach(function (id) {
            var h = document.createElement('input'); h.type = 'hidden'; h.name = 'member_ids[]'; h.value = id; form.appendChild(h);
        });
        btn.disabled = !ids.length;
        btn.textContent = ids.length ? '+ ' + bn(ids.length) + ' জনকে যোগ করুন' : '+ বাছাইকৃতদের যোগ করুন';
        box.querySelectorAll('input[data-id]').forEach(function (c) { if (!c.disabled) c.checked = !!picked[c.dataset.id]; });
    }
    lookup(document.getElementById('memberSearch'), box, function (m) {
        return '<label class="' + (m.added ? 'added' : '') + '">' +
            '<input type="checkbox" data-id="' + m.id + '" data-name="' + esc(m.name) + '"' + (m.added ? ' disabled checked' : (picked[m.id] ? ' checked' : '')) + '>' +
            avatar(m) + '<span><b>' + esc(m.name) + '</b><br><span class="pp-small">' + esc(m.mid || '') + ' • ' + esc(m.phone || '') +
            (m.added ? ' • ✓ ইতিমধ্যে তালিকায়' : '') + '</span></span></label>';
    });
    box.addEventListener('change', function (e) {
        var c = e.target; if (!c.dataset.id) return;
        if (c.checked) picked[c.dataset.id] = c.dataset.name; else delete picked[c.dataset.id];
        sync();
    });
    chips.addEventListener('click', function (e) { var id = e.target.dataset.un; if (id) { delete picked[id]; sync(); } });

    // Host member for a guest
    var hBox = document.getElementById('hostResults');
    var hIn = document.getElementById('hostSearch');
    lookup(hIn, hBox, function (m) {
        return '<label data-id="' + m.id + '" data-name="' + esc(m.name) + '">' + avatar(m) + '<span><b>' + esc(m.name) + '</b><br><span class="pp-small">' + esc(m.mid || '') + '</span></span></label>';
    });
    hBox.addEventListener('click', function (e) {
        var l = e.target.closest('label'); if (!l) return;
        document.getElementById('hostId').value = l.dataset.id;
        hIn.value = l.dataset.name; hBox.style.display = 'none';
    });
    hIn.addEventListener('input', function () { if (!hIn.value.trim()) document.getElementById('hostId').value = ''; });
    document.addEventListener('click', function (e) {
        if (!e.target.closest('#hostResults, #hostSearch')) hBox.style.display = 'none';
    });

    // Dialogs
    var payDlg = document.getElementById('payDlg'), feeDlg = document.getElementById('feeDlg'), cur = null;
    document.querySelectorAll('[data-close]').forEach(function (b) { b.addEventListener('click', function () { b.closest('dialog').close(); }); });
    [payDlg, feeDlg].forEach(function (d) { d.addEventListener('click', function (e) { if (e.target === d) d.close(); }); });
    document.addEventListener('click', function (e) {
        var p = e.target.closest('.js-pay');
        if (p) {
            cur = p.dataset;
            document.getElementById('payForm').action = payUrl.replace('__ID__', cur.id);
            document.getElementById('payName').textContent = cur.name;
            document.getElementById('payType').textContent = cur.type;
            document.getElementById('payFee').textContent = tk(cur.fee);
            document.getElementById('payPaid').textContent = tk(cur.paid);
            document.getElementById('payDue').textContent = tk(cur.due);
            document.getElementById('payAmount').value = cur.due;
            payDlg.showModal(); document.getElementById('payAmount').select();
        }
        var f = e.target.closest('.js-fee');
        if (f) {
            document.getElementById('feeForm').action = feeUrl.replace('__ID__', f.dataset.id);
            document.getElementById('feeName').textContent = f.dataset.name;
            document.getElementById('feeAmount').value = f.dataset.fee;
            document.getElementById('feeNote').value = f.dataset.note || '';
            feeDlg.showModal();
        }
    });
    document.querySelectorAll('.pp-quick button').forEach(function (b) {
        b.addEventListener('click', function () {
            if (!cur) return;
            document.getElementById('payAmount').value = b.dataset.q === 'due' ? cur.due : Math.ceil(cur.due / 2);
        });
    });
    @if($payFor)
        var pre = document.querySelector('.js-pay[data-id="{{ $payFor->id }}"]'); if (pre) pre.click();
    @endif
})();
</script>
@endsection
