@extends('layouts.admin')

@section('title', 'সদস্য তালিকা - চন্দ্রিমা ফিটনেস ক্লাব Admin')

@section('content')
<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 24px; color: var(--text-dark); margin-bottom: 4px;">সদস্য তালিকা ও আবেদনসমূহ</h1>
        <p style="color: var(--text-muted); font-size: 14px;">সকল নিবন্ধিত স্থায়ী সদস্য ও আবেদনকারীর তালিকা</p>
    </div>
    <div class="mem-actions" style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="{{ route('admin.members.index', ['joined' => '7']) }}" class="btn btn-sm" style="background: {{ request('joined') === '7' ? '#0369a1' : '#fff' }}; color: {{ request('joined') === '7' ? '#fff' : '#0369a1' }}; font-weight: 700; border: 1px solid #7dd3fc;" title="গত ৭ দিনে যারা নিবন্ধন করেছেন (নতুন আগে)">
            🆕 নতুন নিবন্ধন — ৭ দিন ({{ bn_num($newThisWeek) }}){{ $newToday ? ' • আজ ' . bn_num($newToday) : '' }}
        </a>
        <a href="{{ route('admin.members.index', ['birthday' => 'upcoming']) }}" class="btn btn-sm" style="background: {{ request('birthday') === 'upcoming' ? '#be185d' : '#fff' }}; color: {{ request('birthday') === 'upcoming' ? '#fff' : '#be185d' }}; font-weight: 700; border: 1px solid #f9a8d4;" title="আগামী ৭ দিনে যাদের জন্মদিন">
            📅 আসন্ন জন্মদিন — ৭ দিন ({{ $birthdaysUpcoming }})
        </a>
        @if($birthdaysTomorrow > 0)
            <a href="{{ route('admin.members.index', ['birthday' => 'tomorrow']) }}" class="btn btn-sm" style="background: #fce7f3; color: #be185d; font-weight: 700; border: 1px solid #f9a8d4;" title="আগামীকাল যাদের জন্মদিন">
                🎈 আগামীকাল জন্মদিন ({{ $birthdaysTomorrow }})
            </a>
        @endif
        @if($birthdaysToday->isNotEmpty())
            <a href="{{ route('admin.members.index', ['birthday' => 'today']) }}" class="btn btn-sm" style="background: #db2777; color: #fff; font-weight: 700;" title="আজ যাদের জন্মদিন">
                🎂 আজকের জন্মদিন ({{ $birthdaysToday->count() }})
            </a>
            @php
                $bdText = "আসসালামু আলাইকুম,
" . $birthdaysToday->map(fn ($b) => ($b->name_bn ?: $b->name_en))->implode("
")
                    . "
আল্লাহ তাআলা আপনাকে সুস্থতা, নেক হায়াত ও বরকতময় জীবন দান করুন। 🤲
— " . setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') . " পরিবার 💚";
            @endphp
            @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('admin.sms.index', ['target' => 'birthday_today']) }}" class="btn btn-sm" style="background: #7c3aed; color: #fff; font-weight: 700;" title="আজ যাদের জন্মদিন তাদের এসএমএস পাঠান (নিজে দেখে পাঠাবেন)">
                    📱 জন্মদিনের এসএমএস
                </a>
            @endif
            <a href="https://wa.me/?text={{ rawurlencode($bdText) }}" target="_blank" rel="noopener" class="btn btn-sm" style="background: #25D366; color: #fff; font-weight: 700;" title="দোয়া WhatsApp গ্রুপে পাঠান">
                🤲 দোয়া — WhatsApp
            </a>
        @endif
        @if($approvedToday->isNotEmpty())
            <a href="https://wa.me/?text={{ rawurlencode(\App\Models\Member::whatsappDailyText($approvedToday)) }}" target="_blank" rel="noopener"
               class="btn btn-sm" style="background: #25D366; color: #fff; font-weight: 700;" title="আজ অনুমোদিত সদস্যদের তালিকা WhatsApp গ্রুপে পাঠান">
                📢 আজকের নতুন সদস্য ({{ $approvedToday->count() }}) — WhatsApp
            </a>
        @endif
        @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('admin.members.pdf', request()->only(['search', 'shift', 'activity', 'status', 'blood_group', 'birthday', 'joined'])) }}" target="_blank" class="btn btn-outline btn-sm" title="এই তালিকা (ফিল্টার সহ) PDF / প্রিন্ট">📄 তালিকা PDF</a>
            <a href="{{ route('admin.export.csv') }}" class="btn btn-outline btn-sm">📥 এক্সপোর্ট (CSV)</a>
        @endif
        <a href="{{ route('register') }}" target="_blank" class="btn btn-primary btn-sm">+ নতুন সদস্য ফরম</a>
    </div>
</div>

@php
    $filtering = collect(request()->only(['search', 'shift', 'activity', 'status', 'blood_group', 'joined']))->filter()->isNotEmpty();
@endphp
<button type="button" class="mem-filter-toggle {{ $filtering ? 'on' : '' }}" onclick="document.getElementById('memFilter').classList.toggle('open'); this.classList.toggle('on')">
    🔍 খুঁজুন / ফিল্টার @if($filtering)<span style="font-size: 11px; background: #059669; color: #fff; border-radius: 20px; padding: 1px 8px; margin-left: 4px;">চালু</span>@endif <span class="chev">▾</span>
</button>
<!-- Search & Filter Bar -->
<div id="memFilter" class="mem-filter {{ $filtering ? 'open' : '' }}" style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 18px; margin-bottom: 20px; box-shadow: var(--shadow-sm);">
    <form action="{{ route('admin.members.index') }}" method="GET" class="adm-filter" style="display: grid; grid-template-columns: 2fr repeat(5, 1fr) auto; gap: 12px; align-items: end;">
        
        <div class="input-group">
            <label class="input-label" style="font-size: 12.5px;">নাম, আইডি, ফোন বা NID দিয়ে খুঁজুন</label>
            <input type="text" name="search" class="input-control" placeholder="অনুসন্ধান..." value="{{ request('search') }}">
        </div>

        <div class="input-group">
            <label class="input-label" style="font-size: 12.5px;">শিফট (Shift)</label>
            <select name="shift" class="input-control">
                <option value="">সকল শিফট</option>
                @foreach(\App\Models\Member::SHIFTS as $sk => $sl)
                    <option value="{{ $sk }}" {{ request('shift') == $sk ? 'selected' : '' }}>{{ $sl }}</option>
                @endforeach
            </select>
        </div>

        <div class="input-group">
            <label class="input-label" style="font-size: 12.5px;">কার্যক্রম (Activity)</label>
            <select name="activity" class="input-control">
                <option value="">সকল কার্যক্রম</option>
                @foreach(\App\Models\Member::ACTIVITIES as $ak => $al)
                    <option value="{{ $ak }}" {{ request('activity') == $ak ? 'selected' : '' }}>{{ $al }}</option>
                @endforeach
            </select>
        </div>

        <div class="input-group">
            <label class="input-label" style="font-size: 12.5px;">স্ট্যাটাস (Status)</label>
            <select name="status" class="input-control">
                <option value="">সকল স্ট্যাটাস</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>অপেক্ষমাণ (Pending)</option>
                <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>যাচাইকৃত (Verified)</option>
                <option value="id_card_issued" {{ request('status') == 'id_card_issued' ? 'selected' : '' }}>কার্ড ইস্যু সম্পন্ন</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>বাতিলকৃত (Rejected)</option>
            </select>
        </div>

        <div class="input-group">
            <label class="input-label" style="font-size: 12.5px;">নিবন্ধন (Registered)</label>
            <select name="joined" class="input-control">
                <option value="">যেকোনো সময়</option>
                @foreach(\App\Http\Controllers\AdminController::JOINED as $jk => $jl)
                    <option value="{{ $jk }}" {{ (string) request('joined') === (string) $jk ? 'selected' : '' }}>{{ $jl }}</option>
                @endforeach
            </select>
        </div>

        <div class="input-group">
            <label class="input-label" style="font-size: 12.5px;">রক্তের গ্রুপ</label>
            <select name="blood_group" class="input-control">
                <option value="">সকল গ্রুপ</option>
                @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
                    <option value="{{ $bg }}" {{ request('blood_group') == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <button type="submit" class="btn btn-primary" style="height: 42px;">ফিল্টার</button>
            <a href="{{ route('admin.members.index') }}" class="btn btn-secondary" style="height: 42px;">রিসেট</a>
        </div>

    </form>
</div>

@include('partials.action-dropdown')

@if(request('birthday') === 'today' && $birthdaysToday->isNotEmpty())
<!-- Birthday dua cards: download as image or share -->
<style>

.bd-cards{display:flex;gap:22px;flex-wrap:wrap;margin-bottom:22px;}
.bd-item{display:flex;flex-direction:column;gap:10px;align-items:center;}
.bd-card{width:400px;height:400px;position:relative;overflow:hidden;border-radius:22px;color:#fff;text-align:center;
  background:radial-gradient(circle at 50% 0%,#10b981 0%,#047857 45%,#064e3b 100%);font-family:'Hind Siliguri','Nirmala UI',sans-serif;
  box-shadow:0 10px 30px rgba(0,0,0,.18);}
.bd-card .frame{position:absolute;inset:12px;border:2px solid rgba(252,211,77,.85);border-radius:16px;pointer-events:none;}
.bd-card .orn{position:absolute;font-size:30px;opacity:.9}
.bd-card .salam{margin-top:30px;font-size:21px;font-weight:700;color:#fde68a;}
.bd-card .ph{width:120px;height:120px;border-radius:50%;object-fit:cover;border:4px solid #fcd34d;margin:14px auto 10px;display:block;background:#d1fae5;}
.bd-card .ini{width:120px;height:120px;border-radius:50%;border:4px solid #fcd34d;margin:14px auto 10px;display:flex;align-items:center;justify-content:center;font-size:54px;font-weight:800;background:#065f46;}
.bd-card .nm{font-size:23px;font-weight:800;line-height:1.3;padding:0 26px;}
.bd-card .du{font-size:15.5px;line-height:1.6;margin:10px 30px 0;opacity:.95;}
.bd-card .ft{position:absolute;left:0;right:0;bottom:22px;font-size:14px;font-weight:700;color:#fde68a;}
</style>
<div style="background: #fff; border: 1px solid #fbcfe8; border-radius: var(--radius-lg); padding: 18px; margin-bottom: 20px; box-shadow: var(--shadow-sm);">
    <h3 style="font-size: 16px; color: #be185d; margin-bottom: 14px;">🤲 আজকের দোয়া কার্ড — ছবি ডাউনলোড করে WhatsApp / ফেসবুকে পাঠান</h3>
    <div class="bd-cards">
        @foreach($birthdaysToday as $b)
            <div class="bd-item">
                <div class="bd-card" id="bdCard{{ $b->id }}">
                    <div class="frame"></div>
                    <span class="orn" style="left:24px;top:22px;">🌸</span><span class="orn" style="right:24px;top:22px;">🌸</span>
                    <div class="salam">আসসালামু আলাইকুম</div>
                    @if($b->photo_path)
                        <img class="ph" src="{{ storage_asset($b->photo_path) }}" alt="" crossorigin="anonymous">
                    @else
                        <div class="ini">{{ mb_substr($b->name_bn ?: $b->name_en, 0, 1) }}</div>
                    @endif
                    <div class="nm">{{ $b->name_bn ?: $b->name_en }}</div>
                    <div class="du">আল্লাহ তাআলা আপনাকে সুস্থতা, নেক হায়াত ও বরকতময় জীবন দান করুন। 🤲</div>
                    <div class="ft">— {{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }} পরিবার 💚</div>
                </div>
                <button type="button" class="btn btn-sm btn-primary" onclick="downloadBdCard({{ $b->id }}, @js('Dua-' . ($b->member_id ?: $b->form_id)))">⬇️ ছবি ডাউনলোড</button>
            </div>
        @endforeach
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
function downloadBdCard(id, name) {
    var el = document.getElementById('bdCard' + id);
    if (typeof html2canvas === 'undefined') { alert('ছবি তৈরির টুল লোড হয়নি। কার্ডের স্ক্রিনশট নিন।'); return; }
    html2canvas(el, { scale: 2.7, useCORS: true, backgroundColor: null }).then(function (canvas) {
        var a = document.createElement('a');
        a.download = name + '.png';
        a.href = canvas.toDataURL('image/png');
        a.click();
    });
}
</script>
@endif

<style>
.mem-filter-toggle { display: none; }
@media (max-width: 700px) {
  /* header: title smaller, buttons become one swipeable row of small chips */
  h1 { font-size: 20px !important; }
  .mem-actions { flex-wrap: nowrap !important; overflow-x: auto; gap: 6px !important; width: 100%; padding-bottom: 4px; scrollbar-width: none; -webkit-overflow-scrolling: touch; }
  .mem-actions::-webkit-scrollbar { display: none; }
  .mem-actions > a, .mem-actions > form button, .mem-actions .btn { padding: 6px 11px !important; font-size: 12.5px !important; white-space: nowrap; flex-shrink: 0; border-radius: 20px !important; box-shadow: none !important; }
  /* search & filters folded behind one button */
  .mem-filter-toggle { display: flex; align-items: center; gap: 6px; width: 100%; padding: 11px 14px; margin-bottom: 12px; background: #fff; border: 1px solid var(--border-color);
    border-radius: 12px; font-weight: 700; font-size: 14px; color: #0f172a; cursor: pointer; font-family: inherit; }
  .mem-filter-toggle .chev { margin-left: auto; transition: transform .2s; }
  .mem-filter-toggle.on .chev { transform: rotate(180deg); }
  .mem-filter { display: none; padding: 12px !important; }
  .mem-filter.open { display: block; }
  .mem-filter label { font-size: 12px !important; }
  .mem-filter .input-control, .mem-filter select, .mem-filter input { padding: 8px 10px !important; font-size: 13.5px !important; min-height: 0 !important; height: auto !important; }
  .mem-filter .btn { padding: 8px 14px !important; font-size: 13.5px !important; }
}
/* Phones: each member becomes a compact card instead of a wide table that scrolls sideways */
.mem-table .c-qk, .mem-table .ac-i { display: none; }
@media (max-width: 700px) {
  .mem-wrap { padding: 0 !important; background: transparent !important; border: 0 !important; box-shadow: none !important; }
  .mem-table, .mem-table tbody { display: block; width: 100%; min-width: 0 !important; }
  .mem-table thead { display: none; }
  .mem-table tr { display: grid; grid-template-columns: 50px auto 1fr auto; grid-template-areas:
      "ph nm nm ac" "ph id id id" "ph bl db db" "qk qk qk qk" "st st st st";
    gap: 4px 10px; align-items: center; background: #fff; border: 1px solid var(--border-color); border-radius: 14px; padding: 11px 12px; margin-bottom: 10px;
    box-shadow: 0 1px 2px rgba(0,0,0,.04); }
  .mem-table td { display: block; padding: 0 !important; border: 0 !important; width: auto !important; text-align: left !important; min-width: 0; }
  .mem-table td[data-label]::before { display: none; }
  .mem-table .c-ph { grid-area: ph; align-self: start; } .mem-table .c-ph img, .mem-table .c-ph > div { width: 50px !important; height: 58px !important; border-radius: 10px !important; }
  .mem-table .c-nm { grid-area: nm; font-size: 15px; line-height: 1.25; } .mem-table .c-nm div { display: none; }
  .mem-table .c-id { grid-area: id; font-size: 11.5px; color: #475569; } .mem-table .c-id br { display: none; } .mem-table .c-id span { margin-left: 6px; }
  .mem-table .c-ac { grid-area: ac; align-self: start; }
  .mem-table .c-ac summary { padding: 2px 10px !important; font-size: 18px !important; line-height: 1.2; border-radius: 10px !important; }
  .mem-table .ac-t { display: none; } .mem-table .ac-i { display: inline; }
  .mem-table .c-mo, .mem-table .c-fe.zero { display: none; }
  .mem-table .c-fe { grid-area: qk; display: none; }
  .mem-table .c-bl { grid-area: bl; } .mem-table .c-bl strong { display: inline-block; background: #fef2f2; border-radius: 6px; padding: 1px 7px; font-size: 12px; }
  .mem-table .c-db { grid-area: db; white-space: normal !important; font-size: 12px; display: flex !important; flex-wrap: wrap; gap: 4px; align-items: center; }
  .mem-table .c-db br, .mem-table .c-db .dob-full { display: none; }
  .mem-table .c-db .badge { margin: 0 !important; font-size: 11px !important; padding: 2px 7px !important; }
  .mem-table .c-db .dob-age { background: #f1f5f9; color: #334155 !important; border-radius: 6px; padding: 1px 7px; font-size: 12px !important; }
  .mem-table .c-qk { grid-area: qk; display: flex; gap: 6px; margin-top: 6px; }
  .mem-table .qk { flex: 1; text-align: center; padding: 7px 4px; border-radius: 10px; border: 1px solid var(--border-color); font-size: 12.5px; font-weight: 700; color: #334155; text-decoration: none; background: #f8fafc; white-space: nowrap; }
  .mem-table .qk-call { color: #0369a1; background: #f0f9ff; border-color: #bae6fd; }
  .mem-table .qk-wa { color: #15803d; background: #f0fdf4; border-color: #bbf7d0; }
  .mem-table .c-st { grid-area: st; margin-top: 2px; }
  .mem-table .c-st select { width: 100%; padding: 7px 10px !important; font-size: 13px !important; border-radius: 10px !important; }
  .mem-table tr:has(td[colspan]) { display: block; }
}
</style>

<!-- Table Card -->
<div class="mem-wrap" style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 18px; box-shadow: var(--shadow-sm);">
    <div class="table-responsive">
        <table class="data-table mem-table">
            <thead>
                <tr>
                    <th>ছবি</th>
                    <th>আইডি নম্বর</th>
                    <th>নাম (বাংলা ও English)</th>
                    <th>মোবাইল</th>
                    <th>জন্ম তারিখ</th>
                    <th>রক্ত</th>
                    <th>ফি / অর্থ</th>
                    <th>স্ট্যাটাস</th>
                    <th style="text-align: right;">একশন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $m)
                    <tr>
                        <td class="c-ph" style="width: 50px;">
                            @if($m->photo_path)
                                <img src="{{ $m->photo_url }}" alt="Photo" style="width: 40px; height: 45px; border-radius: 6px; object-fit: cover; border: 1px solid var(--border-color);">
                            @else
                                <div style="width: 40px; height: 45px; border-radius: 6px; background: #ecfdf5; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                </div>
                            @endif
                        </td>
                        <td class="c-id">
                            <strong>{{ $m->form_id }}</strong>
                            @if($m->member_id)
                                <br><span style="font-size: 11px; color: var(--primary); font-weight: bold;">{{ $m->member_id }}</span>
                            @endif
                        </td>
                        <td class="c-nm">
                            <strong>{{ $m->name_bn }}</strong>
                            <div style="font-size: 12px; color: var(--text-muted);">{{ $m->name_en }}</div>
                        </td>
                        <td class="c-mo" data-label="মোবাইল"><a href="tel:{{ $m->phone }}" style="color: inherit; text-decoration: none;">{{ $m->phone }}</a></td>
                        <td class="c-db" data-label="জন্ম তারিখ" style="white-space: nowrap;">
                            @if($m->dob)
                                @if($m->dob->format('m-d') === now('Asia/Dhaka')->format('m-d'))
                                    <span class="badge" style="background: #fce7f3; color: #be185d; font-size: 11.5px; margin-bottom: 3px;">🎂 আজ জন্মদিন!</span><br>
                                @elseif($m->dob->format('m-d') === now('Asia/Dhaka')->addDay()->format('m-d'))
                                    <span class="badge" style="background: #fdf2f8; color: #db2777; font-size: 11.5px; margin-bottom: 3px; border: 1px dashed #f9a8d4;">🎈 আগামীকাল জন্মদিন</span><br>
                                @elseif(($dtb = $m->days_to_birthday) !== null && $dtb <= 7)
                                    <span class="badge" style="background: #fdf2f8; color: #9d174d; font-size: 11.5px; margin-bottom: 3px;">📅 {{ strtr((string) $dtb, ['০','১','২','৩','৪','৫','৬','৭','৮','৯']) }} দিন পর জন্মদিন</span><br>
                                @endif
                                <span class="dob-full">{{ $m->dob->format('d/m/Y') }}</span>
                                <div class="dob-age" style="font-size: 11.5px; color: var(--text-muted);">{{ $m->dob->age }} বছর</div>
                            @else
                                -
                            @endif
                        </td>
                        <td class="c-bl" data-label="রক্ত"><strong style="color: #b91c1c;">{{ $m->blood_group ?? '-' }}</strong></td>
                        <td class="c-fe {{ $m->paid_amount > 0 ? '' : 'zero' }}" data-label="ফি" style="font-weight: 600;">৳ {{ number_format($m->paid_amount, 0) }}</td>
                        <td class="c-st" data-label="স্ট্যাটাস">
                            <form action="{{ route('admin.members.status', $m->admin_key) }}" method="POST" style="display: inline;">
                                @csrf
                                <select name="status" onchange="this.form.submit()" style="padding: 4px 8px; border-radius: 20px; font-size: 12px; font-weight: 600; cursor: pointer; border: 1px solid var(--border-color); background: {{ $m->status_badge['bg'] }}; color: {{ $m->status_badge['color'] }};">
                                    <option value="pending" {{ $m->status == 'pending' ? 'selected' : '' }}>⏳ অপেক্ষমাণ</option>
                                    <option value="verified" {{ $m->status == 'verified' ? 'selected' : '' }}>✓ যাচাইকৃত</option>
                                    <option value="id_card_issued" {{ $m->status == 'id_card_issued' ? 'selected' : '' }}>💳 কার্ড ইস্যু</option>
                                    <option value="rejected" {{ $m->status == 'rejected' ? 'selected' : '' }}>✕ বাতিল</option>
                                </select>
                            </form>
                        </td>
                        @php $waNum = preg_match('/^01[3-9]\d{8}$/', (string) $m->phone) ? '88' . $m->phone : null; @endphp
                        <td class="c-qk">
                            <a href="tel:{{ $m->phone }}" class="qk qk-call">📞 কল</a>
                            @if($waNum)<a href="https://wa.me/{{ $waNum }}?text={{ rawurlencode('আসসালামু আলাইকুম ' . ($m->name_bn ?: $m->name_en) . ",
") }}" target="_blank" rel="noopener" class="qk qk-wa">💬 WhatsApp</a>@endif
                            <a href="{{ route('admin.members.show', $m->admin_key) }}" class="qk">👁️ দেখুন</a>
                        </td>
                        <td class="c-ac" style="text-align: right; white-space: nowrap;">
                            <details class="act-dd">
                                <summary class="btn btn-sm btn-outline"><span class="ac-t">অ্যাকশন ▾</span><span class="ac-i">⋯</span></summary>
                                <div class="act-menu">
                                    <a href="{{ route('admin.members.show', $m->admin_key) }}">👁️ বিস্তারিত</a>
                                    <a href="{{ route('admin.members.edit', $m->admin_key) }}">✏️ সম্পাদনা</a>
                                    <a href="{{ route('print.form', $m->form_id) }}" target="_blank">🖨️ ফরম প্রিন্ট</a>
                                    @if($m->member_id)
                                        <a href="{{ route('id.card', $m->member_id) }}" target="_blank">🪪 আইডি কার্ড</a>
                                    @endif
                                    @if($waNum)
                                        <a href="https://wa.me/{{ $waNum }}?text={{ rawurlencode('আসসালামু আলাইকুম ' . ($m->name_bn ?: $m->name_en) . ",\n") }}" target="_blank" rel="noopener" style="color: #15803d;">💬 WhatsApp মেসেজ</a>
                                    @endif
                                    @if(auth()->user()->isSuperAdmin())
                                        <form action="{{ route('admin.members.destroy', $m->admin_key) }}" method="POST"
                                              onsubmit="return confirm(@js(($m->name_bn ?: $m->name_en) . ' (' . $m->form_id . ') — এই সদস্যকে স্থায়ীভাবে মুছে ফেলবেন? এটি আর ফেরত আনা যাবে না।'));">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="act-del">🗑️ মুছে ফেলুন</button>
                                        </form>
                                    @endif
                                </div>
                            </details>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 30px; color: var(--text-muted);">
                            কোনো সদস্য পাওয়া যায়নি।
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="margin-top: 18px;">
        {{ $members->links() }}
    </div>
</div>
@endsection
