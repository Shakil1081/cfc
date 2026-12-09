{{-- Full event report for mPDF (Bangla font): details, participants, income, costs, balance, signatures. --}}
@php
  $siteName = setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব');
  $siteNameEn = setting('site_name_en', 'CF Club (Chandrima Fitness Club)');
  $address = setting('address_bn', 'এভিনিউ-০৬, গ্রীন সিটি, মোহাম্মদপুর, ঢাকা-১২০৭');
  $logo = null;
  $up = setting('site_logo');
  if ($up && is_file(storage_path('app/public/' . ltrim($up, '/')))) $logo = storage_path('app/public/' . ltrim($up, '/'));
  elseif ($up && is_file(public_path(ltrim($up, '/')))) $logo = public_path(ltrim($up, '/'));
  elseif (is_file(public_path('images/icon-192.png'))) $logo = public_path('images/icon-192.png');

  $months = ['জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর'];
  $bnDate = fn ($d) => $d ? bn_num($d->day) . ' ' . $months[$d->month - 1] . ' ' . bn_num($d->year) : '—';
  $now = now('Asia/Dhaka');
  $timeBn = bn_num($now->format('h:i')) . ' ' . ($now->format('A') === 'AM' ? 'পূর্বাহ্ন' : 'অপরাহ্ন');
  $tk = fn ($n) => '৳' . bn_num(number_format((float) $n));
  $methodsBn = ['cash' => 'নগদ (ক্যাশ)', 'bkash' => 'বিকাশ', 'nagad' => 'নগদ (Nagad)', 'rocket' => 'রকেট', 'bank' => 'ব্যাংক'];
  $statusBn = ['paid' => 'পরিশোধিত', 'partial' => 'আংশিক', 'unpaid' => 'বাকি', 'free' => 'ফ্রি'];
  $cats = \App\Models\EventExpense::CATEGORIES;
  $catBn = fn ($k) => trim(preg_replace('/\s*\(.*\)$/u', '', $cats[$k] ?? $k));
  $balance = $income - $cost;
  $mCount = $participants->where('type', 'member')->count();
  $gCount = $participants->where('type', 'guest')->count();
  $feeDue = $participants->sum(fn ($p) => (float) $p->fee);
  $feeLeft = $participants->sum(fn ($p) => $p->due);
  $typeBn = $event->event_type ? trim(preg_replace('/\s*\(.*\)$/u', '', preg_replace('/^\S+\s/u', '', $event->type_label))) : '—';
  $sec = 0;
@endphp
<html>
<head>
<meta charset="UTF-8">
<style>
  @page { margin-top: 32mm; margin-bottom: 16mm; margin-left: 12mm; margin-right: 12mm; margin-header: 8mm; margin-footer: 6mm; header: html_lh; footer: html_ft; }
  body { font-family: hindsiliguri; font-size: 9pt; color: #0f172a; }
  .club { font-size: 15pt; font-weight: bold; color: #065f46; }
  .club-en { font-size: 7pt; color: #047857; font-weight: bold; }
  .addr { font-size: 7.5pt; color: #475569; }
  .doc { font-size: 7.5pt; color: #475569; text-align: right; }
  .title { font-size: 11pt; font-weight: bold; color: #ffffff; background: #065f46; padding: 5px 9px; }
  .flt { font-size: 7.5pt; color: #d1fae5; background: #065f46; padding: 5px 9px; text-align: right; }
  h2 { font-size: 10.5pt; color: #065f46; border-bottom: 1.4px solid #065f46; padding-bottom: 2px; margin: 14px 0 6px; }
  table.g { width: 100%; border-collapse: collapse; border: 1.2px solid #000; }
  table.g th { background: #ecfdf5; color: #064e3b; font-weight: bold; font-size: 8pt; padding: 4px; border: 0.8px solid #000; }
  table.g td { border: 0.8px solid #000; padding: 3px 5px; font-size: 8.5pt; vertical-align: middle; }
  table.g tr.tot td { background: #ecfdf5; font-weight: bold; }
  table.g tr.even td { background: #f8fafc; }
  table.info td { padding: 3px 6px; font-size: 8.8pt; border-bottom: 0.5px solid #e2e8f0; }
  table.info td.k { color: #64748b; width: 26mm; }
  table.kpi { width: 100%; border-collapse: separate; border-spacing: 2.5mm 0; }
  table.kpi td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: center; width: 25%; }
  .kv { font-size: 13pt; font-weight: bold; }
  .kl { font-size: 7.5pt; color: #64748b; }
  .r { text-align: right; } .c { text-align: center; }
  .muted { color: #64748b; font-size: 7.5pt; }
  .gst { color: #6d28d9; font-size: 7pt; font-weight: bold; }
  .idn { color: #047857; font-size: 7pt; font-weight: bold; }
  .sig td { padding-top: 16mm; text-align: center; font-size: 8.5pt; }
  .sig span { border-top: 0.8px solid #000; padding-top: 2px; }
  .ft td { font-size: 6.5pt; color: #64748b; border-top: 0.6px solid #94a3b8; padding-top: 3px; }
</style>
</head>
<body>
<htmlpageheader name="lh">
  <table width="100%" style="border-collapse: collapse;">
    <tr>
      @if($logo)<td width="17mm" style="vertical-align: middle;"><img src="{{ $logo }}" style="width: 12mm; height: 12mm;"></td>@endif
      <td style="vertical-align: middle;">
        <div class="club">{{ $siteName }}</div>
        <div class="club-en">{{ strtoupper($siteNameEn) }}</div>
        <div class="addr">{{ $address }}</div>
      </td>
      <td width="55mm" class="doc" style="vertical-align: middle;">
        রিপোর্টের তারিখ: <b>{{ $bnDate($now) }}</b><br>
        ইভেন্টের তারিখ: <b>{{ $bnDate($event->event_date) }}</b>
      </td>
    </tr>
  </table>
  <table width="100%" style="border-collapse: collapse; margin-top: 2.5mm;">
    <tr><td class="title">{{ $title }}</td><td class="flt">{{ $event->status_badge['label_bn'] ?? '' }}</td></tr>
  </table>
</htmlpageheader>

<htmlpagefooter name="ft">
  <table class="ft" width="100%" style="border-collapse: collapse;">
    <tr>
      <td width="38%">শুধুমাত্র ক্লাবের অভ্যন্তরীণ ব্যবহারের জন্য</td>
      <td width="40%" style="text-align: center;">প্রস্তুতকারী: {{ auth()->user()->display_name_bn }} • {{ bn_num($now->format('d/m/Y')) }}, {{ $timeBn }}</td>
      <td width="22%" style="text-align: right; font-weight: bold; color: #065f46;">পৃষ্ঠা {PAGENO} / {nbpg}</td>
    </tr>
  </table>
</htmlpagefooter>

{{-- Key figures --}}
<table class="kpi">
  <tr>
    <td><div class="kv">{{ bn_num($participants->count()) }} জন</div><div class="kl">অংশগ্রহণকারী (সদস্য {{ bn_num($mCount) }} • অতিথি {{ bn_num($gCount) }})</div></td>
    <td><div class="kv" style="color: #047857;">{{ $tk($income) }}</div><div class="kl">মোট আয়</div></td>
    <td><div class="kv" style="color: #b91c1c;">{{ $tk($cost) }}</div><div class="kl">মোট ব্যয়</div></td>
    <td style="background: {{ $balance < 0 ? '#fef2f2' : '#ecfdf5' }};"><div class="kv" style="color: {{ $balance < 0 ? '#b91c1c' : '#065f46' }};">{{ $balance < 0 ? '-' : '' }}{{ $tk(abs($balance)) }}</div><div class="kl">{{ $balance < 0 ? 'ঘাটতি' : 'উদ্বৃত্ত / ব্যালেন্স' }}</div></td>
  </tr>
</table>

<h2>{{ bn_num(++$sec) }}. ইভেন্টের তথ্য</h2>
<table class="info" width="100%" style="border-collapse: collapse;">
  <tr><td class="k">ইভেন্ট</td><td><b>{{ $event->title_bn }}</b>@if($event->title_en) <span class="muted">({{ $event->title_en }})</span>@endif</td>
      <td class="k">ধরন</td><td>{{ $typeBn }}{{ $event->is_free ? ' • ফ্রি' : '' }}</td></tr>
  <tr><td class="k">তারিখ</td><td>{{ $bnDate($event->event_date) }}@if($event->end_date && !$event->end_date->eq($event->event_date)) — {{ $bnDate($event->end_date) }}@endif @if($event->event_time) • {{ $event->event_time }}@endif</td>
      <td class="k">স্থান</td><td>{{ $event->venue ?: '—' }}</td></tr>
  <tr><td class="k">সদস্য ফি</td><td>{{ $tk($event->member_fee) }}</td>
      <td class="k">অতিথি ফি</td><td>{{ $tk($event->guest_fee) }}</td></tr>
  @if(!$event->is_free && $event->target_fund > 0)
  <tr><td class="k">টার্গেট বাজেট</td><td>{{ $tk($event->target_fund) }}</td>
      <td class="k">অর্জন</td><td>{{ bn_num($event->target_fund > 0 ? min(999, round($income / $event->target_fund * 100)) : 0) }}%</td></tr>
  @endif
</table>

<h2>{{ bn_num(++$sec) }}. আয়ের হিসাব</h2>
<table width="100%" style="border-collapse: collapse;"><tr>
  <td width="55%" style="vertical-align: top; padding-right: 3mm;">
    <table class="g">
      <tr><th style="text-align: left;">আয়ের খাত</th><th class="r" style="width: 32mm;">টাকা</th></tr>
      <tr><td>অংশগ্রহণ ফি (সদস্য ও অতিথি)</td><td class="r">{{ $tk($feeIncome) }}</td></tr>
      <tr><td>অনুদান / চাঁদা</td><td class="r">{{ $tk($donationIncome) }}</td></tr>
      <tr><td>স্পন্সরশিপ (প্রাপ্ত)</td><td class="r">{{ $tk($event->sponsor_fund) }}</td></tr>
      <tr class="tot"><td>মোট আয়</td><td class="r">{{ $tk($income) }}</td></tr>
    </table>
  </td>
  <td width="45%" style="vertical-align: top;">
    <table class="g">
      <tr><th style="text-align: left;">পেমেন্ট মাধ্যম</th><th class="c" style="width: 14mm;">সংখ্যা</th><th class="r" style="width: 26mm;">টাকা</th></tr>
      @forelse($byMethod as $m)
        <tr><td>{{ $methodsBn[$m->payment_method] ?? $m->payment_method }}</td><td class="c">{{ bn_num($m->cnt) }}</td><td class="r">{{ $tk($m->total) }}</td></tr>
      @empty
        <tr><td colspan="3" class="c muted">কোনো পেমেন্ট নেই</td></tr>
      @endforelse
    </table>
  </td>
</tr></table>
@if($pending->count() || $event->sponsor_promised > 0)
  <div class="muted" style="margin-top: 4px;">
    @if($pending->count())* যাচাইয়ের অপেক্ষায়: {{ bn_num($pending->count()) }}টি পেমেন্ট, {{ $tk($pending->sum('amount')) }} — হিসাবে ধরা হয়নি। @endif
    @if($event->sponsor_promised > 0)* প্রতিশ্রুত স্পন্সরশিপ {{ $tk($event->sponsor_promised) }} — এখনও পাওয়া যায়নি, হিসাবে ধরা হয়নি।@endif
  </div>
@endif

<h2>{{ bn_num(++$sec) }}. ব্যয়ের হিসাব</h2>
@if($expenses->count())
  <table class="g" style="margin-bottom: 4mm;">
    <tr><th style="text-align: left;">খাত</th><th class="c" style="width: 18mm;">বিল সংখ্যা</th><th class="r" style="width: 32mm;">টাকা</th><th class="r" style="width: 18mm;">%</th></tr>
    @foreach($byCategory as $cat => $sum)
      <tr><td>{{ $catBn($cat) }}</td><td class="c">{{ bn_num($expenses->where('category', $cat)->count()) }}</td><td class="r">{{ $tk($sum) }}</td><td class="r">{{ bn_num($cost > 0 ? round($sum / $cost * 100) : 0) }}%</td></tr>
    @endforeach
    <tr class="tot"><td>মোট ব্যয়</td><td class="c">{{ bn_num($expenses->count()) }}</td><td class="r">{{ $tk($cost) }}</td><td class="r">১০০%</td></tr>
  </table>
  @unless($short)
  <table class="g" repeat_header="1">
    <thead><tr><th class="c" style="width: 8mm;">ক্র.</th><th class="c" style="width: 22mm;">তারিখ</th><th style="text-align: left;">বিবরণ</th><th style="text-align: left; width: 30mm;">খাত</th><th style="text-align: left; width: 32mm;">প্রাপক</th><th class="r" style="width: 24mm;">টাকা</th></tr></thead>
    <tbody>
    @foreach($expenses as $i => $x)
      <tr class="{{ $i % 2 ? 'even' : '' }}"><td class="c">{{ bn_num($i + 1) }}</td><td class="c">{{ $x->expense_date ? bn_num($x->expense_date->format('d/m/Y')) : '—' }}</td>
        <td>{{ $x->title }}@if($x->notes)<br><span class="muted">{{ $x->notes }}</span>@endif</td><td>{{ $catBn($x->category) }}</td><td>{{ $x->paid_to ?: '—' }}</td><td class="r">{{ $tk($x->amount) }}</td></tr>
    @endforeach
    <tr class="tot"><td colspan="5" class="r">সর্বমোট</td><td class="r">{{ $tk($cost) }}</td></tr>
    </tbody>
  </table>
  @endunless
@else
  <div class="muted">কোনো ব্যয় লেখা হয়নি।</div>
@endif

<h2>{{ bn_num(++$sec) }}. চূড়ান্ত হিসাব</h2>
<table class="g" style="width: 60%;">
  <tr><td>মোট আয়</td><td class="r" style="width: 34mm;">{{ $tk($income) }}</td></tr>
  <tr><td>(-) মোট ব্যয়</td><td class="r">{{ $tk($cost) }}</td></tr>
  <tr class="tot"><td>{{ $balance < 0 ? 'ঘাটতি' : 'উদ্বৃত্ত / অবশিষ্ট' }}</td><td class="r" style="color: {{ $balance < 0 ? '#b91c1c' : '#065f46' }};">{{ $balance < 0 ? '-' : '' }}{{ $tk(abs($balance)) }}</td></tr>
  @if($feeLeft > 0)<tr><td class="muted">অংশগ্রহণ ফি এখনও বাকি</td><td class="r muted">{{ $tk($feeLeft) }}</td></tr>@endif
</table>

@if($sponsors->count())
<h2>{{ bn_num(++$sec) }}. স্পন্সর</h2>
<table class="g">
  <tr><th class="c" style="width: 8mm;">ক্র.</th><th style="text-align: left;">স্পন্সর</th><th style="text-align: left; width: 30mm;">লেভেল</th><th style="text-align: left; width: 38mm;">পণ্য/সেবা</th><th class="c" style="width: 22mm;">অবস্থা</th><th class="r" style="width: 24mm;">টাকা</th></tr>
  @foreach($sponsors as $i => $sp)
    <tr><td class="c">{{ bn_num($i + 1) }}</td><td>{{ $sp->name }}</td><td>{{ trim(preg_replace('/\s*\(.*\)$/u', '', $sp->tier_label)) }}</td><td>{{ $sp->in_kind ?: '—' }}</td>
      <td class="c">{{ $sp->payment_status === 'received' ? 'প্রাপ্ত' : 'প্রতিশ্রুত' }}</td><td class="r">{{ $tk($sp->amount) }}</td></tr>
  @endforeach
</table>
@endif

@if($participants->count())
<h2>{{ bn_num(++$sec) }}. অংশগ্রহণকারী @if($short)<span class="muted">(সারসংক্ষেপ)</span>@endif</h2>
<table class="g" style="margin-bottom: 3mm;">
  <tr><th style="text-align: left;">ধরন</th><th class="c">জন</th><th class="r">মোট ফি</th><th class="r">জমা</th><th class="r">বাকি</th></tr>
  @foreach(['member' => 'সদস্য', 'guest' => 'অতিথি'] as $t => $lbl)
    @php $g = $participants->where('type', $t); @endphp
    <tr><td>{{ $lbl }}</td><td class="c">{{ bn_num($g->count()) }}</td><td class="r">{{ $tk($g->sum(fn ($p) => (float) $p->fee)) }}</td><td class="r">{{ $tk($g->sum(fn ($p) => $p->paid)) }}</td><td class="r">{{ $tk($g->sum(fn ($p) => $p->due)) }}</td></tr>
  @endforeach
  <tr class="tot"><td>মোট</td><td class="c">{{ bn_num($participants->count()) }}</td><td class="r">{{ $tk($feeDue) }}</td><td class="r">{{ $tk($participants->sum(fn ($p) => $p->paid)) }}</td><td class="r">{{ $tk($feeLeft) }}</td></tr>
</table>
@unless($short)
<table class="g" repeat_header="1">
  <thead><tr><th class="c" style="width: 8mm;">ক্র.</th><th style="text-align: left;">নাম ও পরিচয়</th><th class="c" style="width: 25mm;">মোবাইল</th><th class="r" style="width: 18mm;">ফি</th><th class="r" style="width: 18mm;">জমা</th><th class="r" style="width: 18mm;">বাকি</th><th class="c" style="width: 18mm;">অবস্থা</th></tr></thead>
  <tbody>
  @foreach($participants as $i => $p)
    <tr class="{{ $i % 2 ? 'even' : '' }}">
      <td class="c">{{ bn_num($i + 1) }}</td>
      <td><b>{{ $p->display_name }}</b>
        @if($p->isGuest())<br><span class="gst">অতিথি{{ $p->broughtBy ? ' — ' . ($p->broughtBy->name_bn ?: $p->broughtBy->name_en) . '-এর' : '' }}</span>
        @else<br><span class="idn">{{ $p->member->member_id ?? '' }}</span>@endif</td>
      <td class="c">{{ $p->phone ?: '—' }}</td>
      <td class="r">{{ $tk($p->fee) }}</td><td class="r">{{ $tk($p->paid) }}</td>
      <td class="r" style="color: {{ $p->due > 0 ? '#b91c1c' : '#64748b' }};">{{ $tk($p->due) }}</td>
      <td class="c" style="font-size: 7.5pt;">{{ $statusBn[$p->pay_status] }}</td>
    </tr>
  @endforeach
  </tbody>
</table>
@endunless
@endif

@if(!$short && $donations->count())
<h2>{{ bn_num(++$sec) }}. অনুদান / চাঁদার তালিকা</h2>
<table class="g" repeat_header="1">
  <thead><tr><th class="c" style="width: 8mm;">ক্র.</th><th style="text-align: left;">দাতা</th><th class="c" style="width: 34mm;">রিসিট নং</th><th class="c" style="width: 22mm;">মাধ্যম</th><th class="c" style="width: 22mm;">তারিখ</th><th class="r" style="width: 24mm;">টাকা</th></tr></thead>
  <tbody>
  @foreach($donations as $i => $d)
    <tr class="{{ $i % 2 ? 'even' : '' }}"><td class="c">{{ bn_num($i + 1) }}</td><td>{{ $d->donor_name }}@if($d->member_id) <span class="idn">{{ $d->member_id }}</span>@endif</td>
      <td class="c" style="font-size: 7.5pt;">{{ $d->receipt_no }}</td><td class="c">{{ $methodsBn[$d->payment_method] ?? $d->payment_method }}</td>
      <td class="c">{{ bn_num($d->created_at->format('d/m/Y')) }}</td><td class="r">{{ $tk($d->amount) }}</td></tr>
  @endforeach
  <tr class="tot"><td colspan="5" class="r">সর্বমোট</td><td class="r">{{ $tk($donationIncome) }}</td></tr>
  </tbody>
</table>
@endif

<table class="sig" width="100%" style="border-collapse: collapse; page-break-inside: avoid;">
  <tr>
    <td><span>প্রস্তুতকারী</span></td>
    <td><span>কোষাধ্যক্ষ</span></td>
    <td><span>সাধারণ সম্পাদক</span></td>
    <td><span>সভাপতি</span></td>
  </tr>
</table>
</body>
</html>
