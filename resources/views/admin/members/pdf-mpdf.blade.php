{{-- Member list for mPDF (server-side PDF, Bangla font). Simple tables + inline styles: what mPDF renders best. --}}
@php
  $siteName = setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব');
  $siteNameEn = setting('site_name_en', 'Chandrima Fitness Club');
  $address = setting('address_bn', 'এভিনিউ-০৬, গ্রীন সিটি, মোহাম্মদপুর, ঢাকা-১২০৭');
  $phone = setting('contact_phone');

  // Logo: uploaded site logo, else the built-in icon
  $logo = null;
  $up = setting('site_logo');
  if ($up && is_file(storage_path('app/public/' . ltrim($up, '/')))) $logo = storage_path('app/public/' . ltrim($up, '/'));
  elseif ($up && is_file(public_path(ltrim($up, '/')))) $logo = public_path(ltrim($up, '/'));
  elseif (is_file(public_path('images/icon-192.png'))) $logo = public_path('images/icon-192.png');

  $months = ['জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর'];
  $now = now('Asia/Dhaka');
  $dateBn = bn_num($now->day) . ' ' . $months[$now->month - 1] . ' ' . bn_num($now->year);
  $timeBn = bn_num($now->format('h:i')) . ' ' . ($now->format('A') === 'AM' ? 'পূর্বাহ্ন' : 'অপরাহ্ন');

  // Column widths (mm) and alignment; blank columns share what is left
  $pageW = $landscape ? 277 : 190;
  $fixed = ['sl' => 8, 'ph' => 11, 'mo' => 23, 'sh' => 22, 'bl' => 13, 'ts' => 14, 'gn' => 14, 'dob' => 22, 'em' => 27, 'st' => 22];
  $align = ['sl' => 'center', 'ph' => 'center', 'mo' => 'center', 'bl' => 'center', 'ts' => 'center', 'gn' => 'center', 'dob' => 'center', 'st' => 'center', 'sh' => 'center', 'em' => 'center'];
  $blankKeys = array_merge(array_values(array_filter($cols, fn ($k) => $columns[$k][1] === 'blank')), array_map(fn ($i) => 'custom' . $i, array_keys($custom)));
  $used = 0;
  foreach ($cols as $k) { $used += $fixed[$k] ?? 0; }
  $flexData = array_values(array_filter($cols, fn ($k) => $columns[$k][1] === 'data' && !isset($fixed[$k]))); // name, address
  $left = max(30, $pageW - $used);
  // name / address get at least 55mm / 45mm; blank columns split the rest (at least 18mm each)
  $flexNeed = 0; foreach ($flexData as $k) { $flexNeed += $k === 'nm' ? 55 : 45; }
  $blankEach = $blankKeys ? max(18, ($left - $flexNeed) / count($blankKeys)) : 0;
  $width = function ($k) use ($fixed, $blankEach, $columns) {
      if (isset($fixed[$k])) return $fixed[$k];
      if (str_starts_with($k, 'custom') || (($columns[$k][1] ?? '') === 'blank')) return round($blankEach, 1);
      return null; // name / address take the remaining space
  };
@endphp
<html>
<head>
<meta charset="UTF-8">
<style>
  @page {
    margin-top: 32mm; margin-bottom: 16mm; margin-left: 10mm; margin-right: 10mm;
    margin-header: 8mm; margin-footer: 6mm;
    header: html_lh; footer: html_ft;
  }
  body { font-family: hindsiliguri; font-size: 8.5pt; color: #0f172a; }
  .club { font-size: 15pt; font-weight: bold; color: #065f46; }
  .club-en { font-size: 7pt; color: #047857; font-weight: bold; }
  .addr { font-size: 7.5pt; color: #475569; }
  .doc { font-size: 7.5pt; color: #475569; text-align: right; }
  .title { font-size: 10.5pt; font-weight: bold; color: #ffffff; background: #065f46; padding: 5px 8px; }
  .flt { font-size: 7.5pt; color: #d1fae5; background: #065f46; padding: 5px 8px; text-align: right; }

  table.list { width: 100%; border-collapse: collapse; border: 1.4px solid #000000; }
  table.list th { background: #ecfdf5; color: #064e3b; font-weight: bold; font-size: 8pt; padding: 4px 3px;
                  border: 1px solid #000000; }
  table.list td { border: 1px solid #000000; padding: 2.5px 4px; vertical-align: middle; font-size: 8.5pt; }
  tr.even td { background: #f8fafc; }
  .nm { font-weight: bold; font-size: 9pt; color: #0f172a; }
  .idn { color: #047857; font-size: 7pt; font-weight: bold; }
  .post { color: #b45309; font-size: 7pt; font-weight: bold; }
  .muted { color: #64748b; font-size: 7pt; }
  .ini { background: #ecfdf5; color: #059669; font-weight: bold; font-size: 10pt; }
  .ft td { font-size: 6.5pt; color: #64748b; border-top: 0.6px solid #94a3b8; padding-top: 3px; }
</style>
</head>
<body>

{{-- Letterhead on every page --}}
<htmlpageheader name="lh">
  <table width="100%" style="border-collapse: collapse;">
    <tr>
      @if($logo)
        <td width="17mm" style="vertical-align: middle;"><img src="{{ $logo }}" style="width: 12mm; height: 12mm;"></td>
      @endif
      <td style="vertical-align: middle;">
        <div class="club">{{ $siteName }}</div>
        <div class="club-en">{{ strtoupper($siteNameEn) }}</div>
        <div class="addr">{{ $address }}@if($phone) • মোবাইল: {{ $phone }}@endif</div>
      </td>
      <td width="55mm" class="doc" style="vertical-align: middle;">
        তারিখ: <b>{{ $dateBn }}</b><br>
        মোট সদস্য: <b>{{ bn_num($members->count()) }} জন</b>
      </td>
    </tr>
  </table>
  <table width="100%" style="border-collapse: collapse; margin-top: 2.5mm;">
    <tr>
      <td class="title">{{ $title }}</td>
      @if($filterText)<td class="flt">{{ $filterText }}</td>@endif
    </tr>
  </table>
</htmlpageheader>

{{-- Footer on every page --}}
<htmlpagefooter name="ft">
  <table class="ft" width="100%" style="border-collapse: collapse;">
    <tr>
      <td width="38%">গোপনীয় — শুধুমাত্র ক্লাবের অভ্যন্তরীণ ব্যবহারের জন্য</td>
      <td width="40%" style="text-align: center;">প্রস্তুতকারী: {{ auth()->user()->display_name_bn }} • {{ bn_num($now->format('d/m/Y')) }}, {{ $timeBn }}</td>
      <td width="22%" style="text-align: right; font-weight: bold; color: #065f46;">পৃষ্ঠা {PAGENO} / {nbpg}</td>
    </tr>
  </table>
</htmlpagefooter>

<div style="font-size: 9pt; margin-bottom: 2mm;"><b style="color: #065f46;">উদ্দেশ্য:</b> {{ $purpose }}</div>

<table class="list" repeat_header="1" autosize="1">
  <thead>
    <tr>
      @foreach($order as $k)
        @php
          $w = $width($k);
          $label = str_starts_with($k, 'custom') ? $custom[(int) substr($k, 6)] : $columns[$k][0];
          $blank = str_starts_with($k, 'custom') || $columns[$k][1] === 'blank';
        @endphp
        <th style="text-align: {{ $align[$k] ?? ($blank ? 'center' : 'left') }};@if($w) width: {{ $w }}mm;@endif">{{ $label }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @forelse($members as $i => $m)
      <tr class="{{ $i % 2 ? 'even' : '' }}">
        @foreach($order as $k)
          @php $al = $align[$k] ?? 'left'; @endphp
          @if($m->is_extra && in_array($k, ['sh', 'bl', 'ts', 'gn', 'dob', 'em', 'ad', 'st'], true))
            <td></td>
          @else
          @switch($k)
            @case('sl')<td style="text-align: {{ $al }}; color: #475569;">{{ bn_num($i + 1) }}</td>@break
            @case('ph')
              @php $local = $m->photo_path ? storage_path('app/public/' . $m->photo_path) : null; @endphp
              <td style="text-align: center; padding: 2px;">
                @if($local && is_file($local))
                  <img src="{{ $local }}" style="width: 8mm; height: 9.5mm; border: 0.5px solid #cbd5e1;">
                @else
                  <table width="100%" style="border-collapse: collapse;"><tr><td class="ini" style="text-align: center; height: 9.5mm; padding: 0; border: 0;">{{ mb_substr($m->name_bn ?: $m->name_en, 0, 1) }}</td></tr></table>
                @endif
              </td>
            @break
            @case('nm')
              <td>
                @if($nameShow !== 'id' || $m->is_extra)<div class="nm">{{ $m->name_bn ?: $m->name_en }}</div>@endif
                @if($m->is_extra)
                  <div class="post">{{ $m->extra_note }}</div>
                @elseif($nameShow !== 'name')
                  <div class="idn"@if($nameShow === 'id') style="font-size: 9pt;"@endif>{{ $m->member_id ?: $m->form_id }}</div>
                @endif
                @if($nameShow !== 'id' && isset($posts[$m->id]))<div class="post">পদ: {{ $posts[$m->id]['designation'] }}</div>@endif
              </td>
            @break
            @case('mo')<td style="text-align: {{ $al }}; white-space: nowrap;">{{ $m->phone }}</td>@break
            @case('sh')<td style="text-align: {{ $al }}; font-size: 7.5pt;">{{ \App\Models\Member::SHIFTS_SHORT[$m->shift] ?? $m->shift_label }}</td>@break
            @case('bl')<td style="text-align: {{ $al }}; color: #b91c1c; font-weight: bold;">{{ $m->blood_group ?? '—' }}</td>@break
            @case('ts')<td style="text-align: {{ $al }}; font-weight: bold;">{{ $m->tshirt_size ?? '—' }}</td>@break
            @case('gn')<td style="text-align: {{ $al }}; font-size: 7.5pt;">{{ ['male' => 'পুরুষ', 'female' => 'মহিলা', 'other' => 'অন্যান্য'][$m->gender] ?? '—' }}</td>@break
            @case('dob')<td style="text-align: {{ $al }}; font-size: 8.5pt;">@if($m->dob){{ bn_num($m->dob->format('d/m/Y')) }}<br><span class="muted">{{ bn_num($m->dob->age) }} বছর</span>@else — @endif</td>@break
            @case('em')<td style="text-align: {{ $al }}; font-size: 7.5pt;">{{ $m->emergency_contact_phone ?? '—' }}@if($m->emergency_contact_relation)<br><span class="muted">{{ $m->emergency_contact_relation }}</span>@endif</td>@break
            @case('ad')<td style="font-size: 7pt;">{{ $m->present_address ?? '—' }}</td>@break
            @case('st')<td style="text-align: {{ $al }}; font-size: 7.5pt;">{{ $m->is_extra ? '—' : ($m->status_badge['label_bn'] ?? $m->status) }}</td>@break
            @default<td style="height: 10mm;"></td>
          @endswitch
          @endif
        @endforeach
      </tr>
    @empty
      <tr><td colspan="{{ max(1, count($cols) + count($custom)) }}" style="text-align: center; padding: 14px; color: #64748b;">এই ফিল্টারে কোনো সদস্য নেই।</td></tr>
    @endforelse
  </tbody>
</table>

</body>
</html>
