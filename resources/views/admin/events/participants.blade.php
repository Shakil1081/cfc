@extends('layouts.admin')

@section('title', "অংশগ্রহণকারী - {$event->title_bn}")

@section('content')
@php
    $methods = \App\Http\Controllers\AdminEventParticipantController::METHODS;
    $isSuper = auth()->user()->isSuperAdmin();
    $payBadge = [
        'paid' => ['✓ পরিশোধিত', '#d1fae5', '#065f46'],
        'partial' => ['◐ আংশিক', '#fef3c7', '#b45309'],
        'unpaid' => ['✕ বাকি', '#fee2e2', '#b91c1c'],
        'free' => ['ফ্রি', '#e0f2fe', '#0369a1'],
    ];
    $filtering = request()->hasAny(['type', 'pay', 'search']) && (request('type') || request('pay') || request('search'));
@endphp

<style>
    .pt-head { margin-bottom: 18px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
    .pt-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; margin-bottom: 20px; }
    .pt-stats .stat-card { padding: 14px; }
    .pt-forms { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px; }
    .pt-forms .form-card { margin: 0; padding: 16px 18px; }
    .pt-forms h3 { font-size: 15.5px; margin: 0 0 10px; color: var(--primary-dark); }
    .pt-res { max-height: 260px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 8px; margin-top: 8px; display: none; }
    .pt-res label { display: flex; align-items: center; gap: 10px; padding: 7px 10px; border-bottom: 1px solid #f1f5f9; cursor: pointer; font-size: 13.5px; }
    .pt-res label:hover { background: #f8fafc; }
    .pt-res label.added { opacity: .55; cursor: default; }
    .pt-res img, .pt-av { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; flex-shrink: 0; }
    .pt-av { background: #ecfdf5; color: #059669; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; }
    .pt-small { font-size: 12px; color: var(--text-muted); }
    .pt-table td { vertical-align: middle; }
    .pt-table .nm { font-weight: 700; color: var(--text-dark); }
    .pt-badge { display: inline-block; padding: 2px 9px; border-radius: 20px; font-size: 11.5px; font-weight: 700; white-space: nowrap; }
    .pt-type { display: inline-block; padding: 1px 7px; border-radius: 6px; font-size: 10.5px; font-weight: 700; }
    .pt-filter { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; padding: 12px 14px; border-bottom: 1px solid #e2e8f0; }
    .pt-filter .input-control { width: auto; min-width: 120px; padding: 7px 10px; font-size: 13px; }
    .pt-edit summary { list-style: none; cursor: pointer; display: inline-block; }
    .pt-edit summary::-webkit-details-marker { display: none; }
    .pt-edit[open] .pt-pop { display: flex; }
    .pt-pop { display: none; gap: 6px; align-items: center; margin-top: 6px; flex-wrap: wrap; justify-content: flex-end; }
    .pt-pop .input-control { width: 90px; padding: 5px 8px; font-size: 12.5px; }
    #payForm { border: 2px solid var(--primary); }
    @media (max-width: 820px) {
        .pt-forms { grid-template-columns: 1fr; }
        .pt-table thead { display: none; }
        .pt-table, .pt-table tbody, .pt-table tr, .pt-table td { display: block; width: 100%; }
        .pt-table tr { border-bottom: 1px solid #e2e8f0; padding: 10px 12px; }
        .pt-table td { border: 0 !important; padding: 2px 0 !important; text-align: left !important; }
        .pt-table td[data-label]::before { content: attr(data-label) ': '; color: var(--text-muted); font-size: 12px; }
        .pt-table td.c-sl { display: none; }
        .pt-table td.c-act { margin-top: 6px; }
    }
</style>

<div class="pt-head">
    <div>
        <a href="{{ route('admin.events.index') }}" style="color: var(--text-muted); font-size: 13.5px;">← ইভেন্ট তালিকায় ফিরে যান</a>
        <h1 style="font-size: 23px; color: var(--text-dark); margin-top: 4px;">{{ $event->title_bn }} — অংশগ্রহণকারী</h1>
        <div class="pt-small">
            সদস্য ফি: <b>৳{{ bn_num(number_format($event->member_fee)) }}</b> •
            অতিথি ফি: <b>৳{{ bn_num(number_format($event->guest_fee)) }}</b>
            <a href="{{ route('admin.events.edit', $event->id) }}" style="margin-left: 6px;">(ফি বদলান)</a>
        </div>
    </div>
    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <a href="{{ route('admin.events.participants.pdf', [$event->id] + request()->only(['type', 'pay', 'search'])) }}" class="btn btn-primary btn-sm">📄 তালিকা PDF</a>
        <a href="{{ route('admin.events.participants.pdf', [$event->id, 'nopay' => 1] + request()->only(['type', 'pay', 'search'])) }}" class="btn btn-outline btn-sm" title="টাকার কলাম ছাড়া — হাজিরা/স্বাক্ষরের জন্য">📄 হাজিরা শিট</a>
        <a href="{{ route('admin.events.accounts', $event->id) }}" class="btn btn-outline btn-sm">আয়-ব্যয়ের হিসাব</a>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger" style="margin-bottom: 16px;">
        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
    </div>
@endif
@if(session('receipt_no'))
    <div class="alert alert-success" style="margin-bottom: 16px;">
        🧾 <a href="{{ route('events.receipt', session('receipt_no')) }}" target="_blank" style="font-weight: 700;">মানি রিসিট দেখুন / প্রিন্ট করুন ({{ session('receipt_no') }}) ↗</a>
    </div>
@endif

<div class="pt-stats">
    <div class="stat-card"><div class="stat-icon" style="background: #ecfdf5; color: #059669;">👤</div>
        <div><div class="stat-val">{{ bn_num($stats['members']) }}</div><div class="stat-label">সদস্য</div></div></div>
    <div class="stat-card"><div class="stat-icon" style="background: #ede9fe; color: #7c3aed;">🧑‍🤝‍🧑</div>
        <div><div class="stat-val">{{ bn_num($stats['guests']) }}</div><div class="stat-label">অতিথি</div></div></div>
    <div class="stat-card"><div class="stat-icon" style="background: #e0f2fe; color: #0369a1;">৳</div>
        <div><div class="stat-val">৳{{ bn_num(number_format($stats['fee'])) }}</div><div class="stat-label">মোট ফি</div></div></div>
    <div class="stat-card"><div class="stat-icon" style="background: #d1fae5; color: #065f46;">✓</div>
        <div><div class="stat-val" style="color: #059669;">৳{{ bn_num(number_format($stats['paid'])) }}</div><div class="stat-label">আদায় হয়েছে</div></div></div>
    <div class="stat-card"><div class="stat-icon" style="background: #fee2e2; color: #b91c1c;">⏳</div>
        <div><div class="stat-val" style="color: #dc2626;">৳{{ bn_num(number_format($stats['due'])) }}</div><div class="stat-label">বাকি ({{ bn_num($stats['unpaid']) }} জন)</div></div></div>
</div>

{{-- Take a payment --}}
@if($payFor)
<div class="form-card" id="payForm" style="margin: 0 0 20px; padding: 16px 18px;">
    <h3 style="font-size: 16px; margin: 0 0 4px; color: var(--primary-dark);">💵 ফি জমা নিন: {{ $payFor->display_name }}</h3>
    <div class="pt-small" style="margin-bottom: 10px;">
        {{ $payFor->isGuest() ? 'অতিথি' : 'সদস্য' }} • ফি ৳{{ bn_num(number_format($payFor->fee)) }} •
        জমা ৳{{ bn_num(number_format($payFor->paid)) }} • <b style="color: #b91c1c;">বাকি ৳{{ bn_num(number_format($payFor->due)) }}</b>
    </div>
    <form action="{{ route('admin.events.participants.pay', $payFor->id) }}" method="POST" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: end;">
        @csrf
        <div><label class="input-label">টাকা ৳ *</label>
            <input type="number" name="amount" class="input-control" min="1" step="1" value="{{ old('amount', (int) ($payFor->due ?: $payFor->fee)) }}" required style="width: 130px;"></div>
        <div><label class="input-label">মাধ্যম *</label>
            <select name="payment_method" class="input-control" style="width: 150px;">
                @foreach($methods as $k => $label)<option value="{{ $k }}" {{ old('payment_method') == $k ? 'selected' : '' }}>{{ $label }}</option>@endforeach
            </select></div>
        <div><label class="input-label">ট্রানজেকশন আইডি (ঐচ্ছিক)</label>
            <input type="text" name="transaction_id" class="input-control" value="{{ old('transaction_id') }}" style="width: 190px;"></div>
        <button type="submit" class="btn btn-primary">✓ জমা করুন ও রিসিট দিন</button>
        <a href="{{ route('admin.events.participants', $event->id) }}" class="btn btn-outline">বাতিল</a>
    </form>
    <div class="pt-small" style="margin-top: 8px;">এই টাকা ইভেন্টের আয়-ব্যয়ের হিসাবে স্বয়ংক্রিয়ভাবে যোগ হবে।</div>
</div>
@endif

<div class="pt-forms">
    {{-- Add members --}}
    <div class="form-card">
        <h3>👤 সদস্য যোগ করুন <span class="pt-small">(ফি ৳{{ bn_num(number_format($event->member_fee)) }})</span></h3>
        <form action="{{ route('admin.events.participants.members', $event->id) }}" method="POST" id="memberAddForm">
            @csrf
            <input type="text" id="memberSearch" class="input-control" placeholder="নাম, সদস্য আইডি বা মোবাইল দিয়ে খুঁজুন..." autocomplete="off">
            <div class="pt-res" id="memberResults"></div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px; gap: 8px; flex-wrap: wrap;">
                <span class="pt-small" id="pickedCount">কাউকে বাছাই করা হয়নি</span>
                <button type="submit" class="btn btn-primary btn-sm" id="addPickedBtn" disabled>বাছাইকৃতদের যোগ করুন</button>
            </div>
        </form>
        <form action="{{ route('admin.events.participants.members', $event->id) }}" method="POST" style="display: flex; gap: 8px; margin-top: 12px; padding-top: 12px; border-top: 1px dashed #e2e8f0; flex-wrap: wrap;">
            @csrf
            <select name="activity" class="input-control" style="flex: 1; min-width: 160px;">
                <option value="">— একসাথে একটি গ্রুপ যোগ —</option>
                @foreach($activities as $k => $label)<option value="{{ $k }}">{{ $label }} গ্রুপের সবাই</option>@endforeach
            </select>
            <button type="submit" class="btn btn-outline btn-sm" onclick="if (!this.form.activity.value) { alert('একটি গ্রুপ বেছে নিন।'); return false; } return confirm('এই গ্রুপের সব অনুমোদিত সদস্যকে যোগ করবেন?')">গ্রুপ যোগ</button>
            <button type="submit" name="all_members" value="1" class="btn btn-outline btn-sm" formnovalidate
                    onclick="return confirm('সকল অনুমোদিত সদস্যকে তালিকায় যোগ করবেন?')">সকল সদস্য</button>
        </form>
    </div>

    {{-- Add guest --}}
    <div class="form-card">
        <h3>🧑‍🤝‍🧑 অতিথি যোগ করুন <span class="pt-small">(ফি ৳{{ bn_num(number_format($event->guest_fee)) }})</span></h3>
        <form action="{{ route('admin.events.participants.guest', $event->id) }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                <div><label class="input-label">অতিথির নাম *</label>
                    <input type="text" name="guest_name" class="input-control" value="{{ old('guest_name') }}" required></div>
                <div><label class="input-label">মোবাইল</label>
                    <input type="tel" name="guest_phone" class="input-control" value="{{ old('guest_phone') }}" placeholder="01XXXXXXXXX"></div>
                <div style="position: relative;"><label class="input-label">কোন সদস্যের অতিথি</label>
                    <input type="text" id="hostSearch" class="input-control" placeholder="সদস্য খুঁজুন (ঐচ্ছিক)" autocomplete="off">
                    <input type="hidden" name="brought_by" id="hostId" value="{{ old('brought_by') }}">
                    <div class="pt-res" id="hostResults" style="position: absolute; left: 0; right: 0; background: #fff; z-index: 20;"></div></div>
                <div style="display: grid; grid-template-columns: 70px 1fr; gap: 8px;">
                    <div><label class="input-label">জন</label>
                        <input type="number" name="qty" class="input-control" min="1" max="20" value="{{ old('qty', 1) }}"></div>
                    <div><label class="input-label">নোট</label>
                        <input type="text" name="note" class="input-control" value="{{ old('note') }}" placeholder="যেমন: স্ত্রী, সন্তান"></div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-sm" style="margin-top: 10px;">+ অতিথি যোগ করুন</button>
        </form>
    </div>
</div>

{{-- List --}}
<div class="form-card" style="margin-top: 0; padding: 0; overflow: hidden;">
    <form method="GET" class="pt-filter">
        <input type="text" name="search" class="input-control" value="{{ request('search') }}" placeholder="নাম / আইডি / মোবাইল" style="flex: 1;">
        <select name="type" class="input-control">
            <option value="">সবাই</option>
            <option value="member" {{ request('type') === 'member' ? 'selected' : '' }}>শুধু সদস্য</option>
            <option value="guest" {{ request('type') === 'guest' ? 'selected' : '' }}>শুধু অতিথি</option>
        </select>
        <select name="pay" class="input-control">
            <option value="">সব পেমেন্ট</option>
            @foreach($payBadge as $k => [$label])<option value="{{ $k }}" {{ request('pay') === $k ? 'selected' : '' }}>{{ $label }}</option>@endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm">খুঁজুন</button>
        @if($filtering)<a href="{{ route('admin.events.participants', $event->id) }}" class="btn btn-outline btn-sm">রিসেট</a>@endif
        <span class="pt-small" style="margin-left: auto;">{{ bn_num($list->count()) }} জন</span>
    </form>
    <div style="overflow-x: auto;">
        <table class="table pt-table" style="margin: 0; width: 100%; font-size: 13.5px;">
            <thead>
                <tr><th style="width: 40px;">#</th><th>নাম</th><th>মোবাইল</th><th style="text-align: right;">ফি</th><th style="text-align: right;">জমা</th><th style="text-align: right;">বাকি</th><th>অবস্থা</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($list as $i => $p)
                    @php [$bl, $bbg, $bfg] = $payBadge[$p->pay_status]; @endphp
                    <tr>
                        <td class="c-sl" style="color: var(--text-muted);">{{ bn_num($i + 1) }}</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                @if(!$p->isGuest() && $p->member && $p->member->photo_path)
                                    <img src="{{ $p->member->photo_url }}" class="pt-av" alt="">
                                @else
                                    <span class="pt-av" style="{{ $p->isGuest() ? 'background:#ede9fe;color:#7c3aed;' : '' }}">{{ mb_substr($p->display_name, 0, 1) }}</span>
                                @endif
                                <div>
                                    <div class="nm">{{ $p->display_name }}</div>
                                    @if($p->isGuest())
                                        <span class="pt-type" style="background: #ede9fe; color: #6d28d9;">অতিথি</span>
                                        @if($p->broughtBy)<span class="pt-small">— {{ $p->broughtBy->name_bn ?: $p->broughtBy->name_en }}-এর অতিথি</span>@endif
                                    @else
                                        <span class="pt-type" style="background: #ecfdf5; color: #047857;">{{ $p->member->member_id ?? 'সদস্য' }}</span>
                                    @endif
                                    @if($p->note)<div class="pt-small" style="font-style: italic;">{{ $p->note }}</div>@endif
                                </div>
                            </div>
                        </td>
                        <td data-label="মোবাইল" style="white-space: nowrap;">{{ $p->phone ?: '—' }}</td>
                        <td data-label="ফি" style="text-align: right;">৳{{ bn_num(number_format($p->fee)) }}</td>
                        <td data-label="জমা" style="text-align: right; color: #059669; font-weight: 700;">৳{{ bn_num(number_format($p->paid)) }}</td>
                        <td data-label="বাকি" style="text-align: right; color: {{ $p->due > 0 ? '#dc2626' : 'var(--text-muted)' }}; font-weight: 700;">৳{{ bn_num(number_format($p->due)) }}</td>
                        <td><span class="pt-badge" style="background: {{ $bbg }}; color: {{ $bfg }};">{{ $bl }}</span></td>
                        <td class="c-act" style="text-align: right; white-space: nowrap;">
                            @if($p->due > 0)
                                <a href="{{ route('admin.events.participants', [$event->id, 'pay_for' => $p->id] + request()->only(['type', 'pay', 'search'])) }}#payForm" class="btn btn-sm btn-primary" style="font-size: 12px;">💵 জমা</a>
                            @endif
                            <details class="pt-edit" style="display: inline-block;">
                                <summary class="btn btn-sm btn-outline" style="font-size: 12px;">✎ ফি</summary>
                                <form action="{{ route('admin.events.participants.update', $p->id) }}" method="POST" class="pt-pop">
                                    @csrf @method('PUT')
                                    <input type="number" name="fee" class="input-control" min="0" step="1" value="{{ (int) $p->fee }}" title="ফি (ছাড় দিতে কমান, ০ = ফ্রি)">
                                    <input type="text" name="note" class="input-control" value="{{ $p->note }}" placeholder="নোট" style="width: 130px;">
                                    <button type="submit" class="btn btn-sm btn-primary" style="font-size: 12px;">সংরক্ষণ</button>
                                </form>
                            </details>
                            @if($p->paid <= 0 || $isSuper)
                                <form action="{{ route('admin.events.participants.destroy', $p->id) }}" method="POST" style="display: inline;"
                                      onsubmit="return confirm('{{ $p->display_name }} — তালিকা থেকে সরাবেন?{{ $p->paid > 0 ? ' (জমা টাকা হিসাবে থেকে যাবে)' : '' }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline" style="color: #b91c1c; font-size: 12px;" title="তালিকা থেকে সরান">✕</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align: center; padding: 30px; color: var(--text-muted);">
                        {{ $filtering ? 'এই ফিল্টারে কেউ নেই।' : 'এখনও কেউ যোগ হয়নি। উপরে সদস্য বা অতিথি যোগ করুন।' }}
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
(function () {
    var url = {!! json_encode(route('admin.events.participants.search', $event->id)) !!};
    function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); }
    function avatar(m) { return m.photo ? '<img src="' + esc(m.photo) + '" alt="">' : '<span class="pt-av">' + esc((m.name || '?').charAt(0)) + '</span>'; }
    function lookup(input, box, render) {
        var t;
        input.addEventListener('input', function () {
            clearTimeout(t);
            var q = input.value.trim();
            if (!q) { box.style.display = 'none'; box.innerHTML = ''; return; }
            t = setTimeout(function () {
                fetch(url + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (rows) {
                        box.innerHTML = rows.length ? rows.map(render).join('') : '<div class="pt-small" style="padding: 10px;">কোনো অনুমোদিত সদস্য পাওয়া যায়নি।</div>';
                        box.style.display = 'block';
                    });
            }, 250);
        });
    }

    // Member picker: ticked members are kept even when the search text changes
    var picked = {};
    var form = document.getElementById('memberAddForm');
    var box = document.getElementById('memberResults');
    var count = document.getElementById('pickedCount');
    var btn = document.getElementById('addPickedBtn');
    function sync() {
        form.querySelectorAll('input[name="member_ids[]"]').forEach(function (h) { h.remove(); });
        var ids = Object.keys(picked);
        ids.forEach(function (id) {
            var h = document.createElement('input'); h.type = 'hidden'; h.name = 'member_ids[]'; h.value = id; form.appendChild(h);
        });
        count.textContent = ids.length ? ids.length + ' জন বাছাই: ' + ids.map(function (i) { return picked[i]; }).join(', ') : 'কাউকে বাছাই করা হয়নি';
        btn.disabled = !ids.length;
    }
    lookup(document.getElementById('memberSearch'), box, function (m) {
        return '<label class="' + (m.added ? 'added' : '') + '">' +
            '<input type="checkbox" data-id="' + m.id + '" data-name="' + esc(m.name) + '"' + (m.added ? ' disabled checked' : (picked[m.id] ? ' checked' : '')) + '>' +
            avatar(m) + '<span><b>' + esc(m.name) + '</b><br><span class="pt-small">' + esc(m.mid || '') + ' • ' + esc(m.phone || '') +
            (m.added ? ' • ইতিমধ্যে তালিকায়' : '') + '</span></span></label>';
    });
    box.addEventListener('change', function (e) {
        var c = e.target; if (!c.dataset.id) return;
        if (c.checked) picked[c.dataset.id] = c.dataset.name; else delete picked[c.dataset.id];
        sync();
    });

    // Host member for a guest
    var hBox = document.getElementById('hostResults');
    var hIn = document.getElementById('hostSearch');
    lookup(hIn, hBox, function (m) {
        return '<label data-id="' + m.id + '" data-name="' + esc(m.name) + '">' + avatar(m) + '<span><b>' + esc(m.name) + '</b><br><span class="pt-small">' + esc(m.mid || '') + '</span></span></label>';
    });
    hBox.addEventListener('click', function (e) {
        var l = e.target.closest('label'); if (!l) return;
        document.getElementById('hostId').value = l.dataset.id;
        hIn.value = l.dataset.name; hBox.style.display = 'none';
    });
    hIn.addEventListener('input', function () { if (!hIn.value.trim()) document.getElementById('hostId').value = ''; });
})();
</script>
@endsection
