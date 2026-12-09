{{-- Member list for mPDF (server-side PDF, Bangla font). Simple tables + inline styles: what mPDF renders best. --}}
<html>
<head>
<meta charset="UTF-8">
<style>
  body { font-family: hindsiliguri; font-size: 10.5pt; color: #0f172a; }
  .hd td { border: 0; padding: 0; vertical-align: bottom; }
  h1 { font-size: 17pt; color: #065f46; margin: 0; }
  .sub { font-size: 11pt; color: #334155; }
  .meta { font-size: 9pt; color: #475569; text-align: right; }
  .flt { font-size: 9pt; color: #334155; background: #f1f5f9; padding: 4px 8px; margin: 6px 0 8px; }
  table.list { width: 100%; border-collapse: collapse; }
  table.list th { background: #065f46; color: #ffffff; font-weight: bold; font-size: 9.5pt; padding: 5px 4px; border: 0.6px solid #065f46; text-align: left; }
  table.list td { border: 0.6px solid #94a3b8; padding: 4px; vertical-align: middle; font-size: 10pt; }
  tr.even td { background: #f8fafc; }
  .c { text-align: center; }
  .nm { font-weight: bold; font-size: 10.5pt; }
  .idn { color: #047857; font-size: 8.5pt; font-weight: bold; }
  .post { color: #b45309; font-size: 8.5pt; font-weight: bold; }
  .muted { color: #64748b; font-size: 8.5pt; }
  .ini { background: #ecfdf5; color: #059669; font-weight: bold; font-size: 13pt; }
</style>
</head>
<body>
@php
  $siteName = setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব');
  $colCount = count($cols) + count($custom);
  // wider blank columns when there are few of them
  $blankWidth = $landscape ? '28mm' : '22mm';
@endphp

<table class="hd" width="100%" style="border-bottom: 2px solid #059669; margin-bottom: 4px;">
  <tr>
    <td>
      <h1>{{ $siteName }}</h1>
      <div class="sub">{{ $title }}</div>
    </td>
    <td class="meta">মোট: <b>{{ bn_num($members->count()) }}</b> জন<br>তারিখ: {{ bn_num(now('Asia/Dhaka')->format('d/m/Y')) }}</td>
  </tr>
</table>
@if($filterText)
  <div class="flt">ফিল্টার: {{ $filterText }}</div>
@endif

<table class="list" repeat_header="1">
  <thead>
    <tr>
      @foreach($cols as $k)
        <th @if(in_array($k, ['sl', 'ph', 'bl', 'ts'])) class="c" @endif
            @if($k === 'sl') width="8mm" @elseif($k === 'ph') width="14mm" @elseif($columns[$k][1] === 'blank') width="{{ $blankWidth }}" @endif>{{ $columns[$k][0] }}</th>
      @endforeach
      @foreach($custom as $c)
        <th width="{{ $blankWidth }}">{{ $c }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @forelse($members as $i => $m)
      <tr class="{{ $i % 2 ? 'even' : '' }}">
        @foreach($cols as $k)
          @switch($k)
            @case('sl')<td class="c">{{ bn_num($i + 1) }}</td>@break
            @case('ph')
              @php $local = $m->photo_path ? storage_path('app/public/' . $m->photo_path) : null; @endphp
              <td class="c" style="padding: 2px;">
                @if($local && is_file($local))
                  <img src="{{ $local }}" style="width: 11mm; height: 13mm;">
                @else
                  <table width="100%" style="border-collapse: collapse;"><tr><td class="ini c" style="border: 0; height: 13mm; padding: 0;">{{ mb_substr($m->name_bn ?: $m->name_en, 0, 1) }}</td></tr></table>
                @endif
              </td>
            @break
            @case('nm')
              <td>
                <div class="nm">{{ $m->name_bn ?: $m->name_en }}</div>
                <div class="idn">{{ $m->member_id ?: $m->form_id }}</div>
                @if(isset($posts[$m->id]))<div class="post">পদ: {{ $posts[$m->id]['designation'] }}</div>@endif
              </td>
            @break
            @case('mo')<td style="white-space: nowrap;">{{ $m->phone }}</td>@break
            @case('sh')<td style="font-size: 9pt;">{{ \App\Models\Member::SHIFTS_SHORT[$m->shift] ?? $m->shift_label }}</td>@break
            @case('bl')<td class="c" style="color: #b91c1c; font-weight: bold;">{{ $m->blood_group ?? '-' }}</td>@break
            @case('ts')<td class="c" style="font-weight: bold;">{{ $m->tshirt_size ?? '-' }}</td>@break
            @case('gn')<td style="font-size: 9pt;">{{ ['male' => 'পুরুষ', 'female' => 'মহিলা', 'other' => 'অন্যান্য'][$m->gender] ?? '-' }}</td>@break
            @case('dob')<td style="font-size: 9pt;">@if($m->dob){{ bn_num($m->dob->format('d/m/Y')) }}<br><span class="muted">{{ bn_num($m->dob->age) }} বছর</span>@else - @endif</td>@break
            @case('em')<td style="font-size: 9pt;">{{ $m->emergency_contact_phone ?? '-' }}@if($m->emergency_contact_relation)<br><span class="muted">{{ $m->emergency_contact_relation }}</span>@endif</td>@break
            @case('ad')<td style="font-size: 8.5pt;">{{ $m->present_address ?? '-' }}</td>@break
            @case('st')<td style="font-size: 9pt;">{{ $m->status_badge['label_bn'] ?? $m->status }}</td>@break
            @default<td></td>
          @endswitch
        @endforeach
        @foreach($custom as $c)
          <td></td>
        @endforeach
      </tr>
    @empty
      <tr><td colspan="{{ max(1, $colCount) }}" class="c" style="padding: 14px; color: #64748b;">এই ফিল্টারে কোনো সদস্য নেই।</td></tr>
    @endforelse
  </tbody>
</table>
<div class="muted" style="margin-top: 6px;">প্রস্তুতকারী: {{ auth()->user()->name }} • {{ bn_num(now('Asia/Dhaka')->format('d/m/Y h:i')) }} {{ now('Asia/Dhaka')->format('A') === 'AM' ? 'পূর্বাহ্ন' : 'অপরাহ্ন' }}</div>
</body>
</html>
