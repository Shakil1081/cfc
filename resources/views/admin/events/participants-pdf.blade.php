{{-- Event participant list for mPDF (Bangla font). $withPay = false gives an attendance sheet with a signature column. --}}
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
  $bnDate = fn ($d) => bn_num($d->day) . ' ' . $months[$d->month - 1] . ' ' . bn_num($d->year);
  $now = now('Asia/Dhaka');
  $timeBn = bn_num($now->format('h:i')) . ' ' . ($now->format('A') === 'AM' ? 'পূর্বাহ্ন' : 'অপরাহ্ন');
  $statusBn = ['paid' => 'পরিশোধিত', 'partial' => 'আংশিক', 'unpaid' => 'বাকি', 'free' => 'ফ্রি'];
  $tk = fn ($n) => '৳' . bn_num(number_format($n));
  $members = $list->where('type', 'member')->count();
  $guests = $list->where('type', 'guest')->count();
@endphp
<html>
<head>
<meta charset="UTF-8">
<style>
  @page { margin-top: 32mm; margin-bottom: 16mm; margin-left: 10mm; margin-right: 10mm; margin-header: 8mm; margin-footer: 6mm; header: html_lh; footer: html_ft; }
  body { font-family: hindsiliguri; font-size: 8.5pt; color: #0f172a; }
  .club { font-size: 15pt; font-weight: bold; color: #065f46; }
  .club-en { font-size: 7pt; color: #047857; font-weight: bold; }
  .addr { font-size: 7.5pt; color: #475569; }
  .doc { font-size: 7.5pt; color: #475569; text-align: right; }
  .title { font-size: 10.5pt; font-weight: bold; color: #ffffff; background: #065f46; padding: 5px 8px; }
  .flt { font-size: 7.5pt; color: #d1fae5; background: #065f46; padding: 5px 8px; text-align: right; }
  table.list { width: 100%; border-collapse: collapse; border: 1.4px solid #000000; }
  table.list th { background: #ecfdf5; color: #064e3b; font-weight: bold; font-size: 8pt; padding: 4px 3px; border: 1px solid #000000; }
  table.list td { border: 1px solid #000000; padding: 3px 4px; vertical-align: middle; font-size: 8.5pt; }
  tr.even td { background: #f8fafc; }
  .nm { font-weight: bold; font-size: 9pt; }
  .idn { color: #047857; font-size: 7pt; font-weight: bold; }
  .gst { color: #6d28d9; font-size: 7pt; font-weight: bold; }
  .muted { color: #64748b; font-size: 7pt; }
  table.list tr.tot td { background: #ecfdf5; font-weight: bold; }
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
      <td width="60mm" class="doc" style="vertical-align: middle;">
        ইভেন্টের তারিখ: <b>{{ $bnDate($event->event_date) }}</b><br>
        @if($event->venue)স্থান: <b>{{ $event->venue }}</b><br>@endif
        সদস্য {{ bn_num($members) }} • অতিথি {{ bn_num($guests) }} • মোট <b>{{ bn_num($list->count()) }} জন</b>
      </td>
    </tr>
  </table>
  <table width="100%" style="border-collapse: collapse; margin-top: 2.5mm;">
    <tr>
      <td class="title">{{ $title }}</td>
      <td class="flt">সদস্য ফি {{ $tk($event->member_fee) }} • অতিথি ফি {{ $tk($event->guest_fee) }}</td>
    </tr>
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

<table class="list" repeat_header="1" autosize="1">
  <thead>
    <tr>
      <th style="width: 8mm; text-align: center;">ক্র.</th>
      <th style="text-align: left;">নাম ও পরিচয়</th>
      <th style="width: 25mm; text-align: center;">মোবাইল</th>
      @if($withPay)
        <th style="width: 17mm; text-align: right;">ফি</th>
        <th style="width: 17mm; text-align: right;">জমা</th>
        <th style="width: 17mm; text-align: right;">বাকি</th>
        <th style="width: 17mm; text-align: center;">অবস্থা</th>
      @else
        <th style="width: 30mm; text-align: center;">উপস্থিতি</th>
        <th style="width: 38mm; text-align: center;">স্বাক্ষর</th>
      @endif
    </tr>
  </thead>
  <tbody>
    @forelse($list as $i => $p)
      <tr class="{{ $i % 2 ? 'even' : '' }}">
        <td style="text-align: center; color: #475569;">{{ bn_num($i + 1) }}</td>
        <td>
          <div class="nm">{{ $p->display_name }}</div>
          @if($p->isGuest())
            <div class="gst">অতিথি{{ $p->broughtBy ? ' — ' . ($p->broughtBy->name_bn ?: $p->broughtBy->name_en) . '-এর' : '' }}</div>
          @else
            <div class="idn">{{ $p->member->member_id ?? '' }}</div>
          @endif
          @if($p->note)<div class="muted">{{ $p->note }}</div>@endif
        </td>
        <td style="text-align: center; white-space: nowrap;">{{ $p->phone ?: '—' }}</td>
        @if($withPay)
          <td style="text-align: right;">{{ $tk($p->fee) }}</td>
          <td style="text-align: right; color: #047857; font-weight: bold;">{{ $tk($p->paid) }}</td>
          <td style="text-align: right; color: {{ $p->due > 0 ? '#b91c1c' : '#64748b' }}; font-weight: bold;">{{ $tk($p->due) }}</td>
          <td style="text-align: center; font-size: 7.5pt;">{{ $statusBn[$p->pay_status] }}</td>
        @else
          <td style="height: 9mm;"></td><td></td>
        @endif
      </tr>
    @empty
      <tr><td colspan="{{ $withPay ? 7 : 5 }}" style="text-align: center; padding: 14px; color: #64748b;">তালিকায় কেউ নেই।</td></tr>
    @endforelse
    @if($withPay && $list->count())
      <tr class="tot">
        <td colspan="3" style="text-align: right;">সর্বমোট</td>
        <td style="text-align: right;">{{ $tk($list->sum(fn ($p) => (float) $p->fee)) }}</td>
        <td style="text-align: right; color: #047857;">{{ $tk($list->sum(fn ($p) => $p->paid)) }}</td>
        <td style="text-align: right; color: #b91c1c;">{{ $tk($list->sum(fn ($p) => $p->due)) }}</td>
        <td></td>
      </tr>
    @endif
  </tbody>
</table>
</body>
</html>
