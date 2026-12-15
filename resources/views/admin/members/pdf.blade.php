<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>সদস্য তালিকা - {{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
  @include('partials.favicon')
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    body { font-family: 'Hind Siliguri', sans-serif; background: #f1f5f9; color: #0f172a; padding: 20px 10px; }
    .bar { max-width: 760px; margin: 0 auto 14px; display: flex; gap: 8px; justify-content: flex-end; flex-wrap: wrap; }
    .bar button, .bar a { font-family: inherit; font-weight: 700; font-size: 14px; padding: 9px 16px; border-radius: 10px; border: 0; cursor: pointer; text-decoration: none; }
    .b-pdf { background: #dc2626; color: #fff; } .b-print { background: #059669; color: #fff; } .b-back { background: #e2e8f0; color: #1e293b; }
    #sheet { width: 760px; max-width: 100%; margin: 0 auto; background: #fff; padding: 26px 28px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.08); }
    .hd { display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 3px solid #059669; padding-bottom: 10px; margin-bottom: 12px; gap: 10px; }
    .hd h1 { font-size: 22px; color: #065f46; line-height: 1.2; }
    .hd .sub { font-size: 13px; color: #475569; }
    .hd .meta { text-align: right; font-size: 12px; color: #475569; white-space: nowrap; }
    .flt { font-size: 12.5px; color: #334155; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 5px 10px; margin-bottom: 10px; }
    table { width: 100%; border-collapse: collapse; font-size: 13px; }
    thead th, thead th.sl, thead th.id { background: #065f46; color: #fff !important; font-weight: 600; padding: 7px 6px; text-align: left; border: 1.5px solid #000; }
    td { border: 1.5px solid #000; padding: 5px 6px; vertical-align: middle; }
    tr { break-inside: avoid; page-break-inside: avoid; }
    tbody tr:nth-child(even) td { background: #f8fafc; }
    .sl { width: 34px; text-align: center; color: #475569; }
    .ph { width: 50px; text-align: center; }
    .ph img, .ph .no { width: 38px; height: 44px; border-radius: 4px; object-fit: cover; display: block; margin: 0 auto; border: 1px solid #cbd5e1; }
    .ph .no { background: #ecfdf5; color: #059669; font-weight: 700; display: flex; align-items: center; justify-content: center; font-size: 16px; }
    .id { width: 118px; font-weight: 700; color: #065f46; font-size: 12.5px; }
    .id small { display: block; color: #64748b; font-weight: 500; font-size: 11px; }
    .nm { min-width: 130px; }
    .nm b { display: block; font-size: 13.5px; }
    .nm .idn { display: block; color: #047857; font-weight: 700; font-size: 11.5px; }
    .nm .post { display: block; color: #b45309; font-weight: 700; font-size: 11.5px; } .nm span { font-size: 11.5px; color: #64748b; }
    .mo { width: 104px; white-space: nowrap; }
    .rm { width: 150px; }
    .ft { margin-top: 12px; font-size: 11.5px; color: #64748b; display: flex; justify-content: space-between; }
    .empty { text-align: center; padding: 30px; color: #64748b; }
    .pick { max-width: 760px; margin: 0 auto 14px; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; }
    .pick h3 { font-size: 15px; margin-bottom: 8px; color: #065f46; }
    .pick .grp { font-size: 12px; color: #64748b; font-weight: 700; margin: 10px 0 6px; }
    .pick .chips { display: flex; flex-wrap: wrap; gap: 6px; }
    .pick label.c { display: inline-flex; align-items: center; gap: 6px; padding: 6px 11px; border: 1px solid #cbd5e1; border-radius: 20px; font-size: 13px; cursor: pointer; user-select: none; background: #fff; }
    .pick label.c:has(input:checked) { background: #ecfdf5; border-color: #10b981; color: #065f46; font-weight: 700; }
    .pick label.c input { accent-color: #059669; width: 15px; height: 15px; }
    .pick .row { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin-top: 8px; }
    .pick input[type=text] { font-family: inherit; font-size: 13.5px; padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 8px; min-width: 0; flex: 1 1 200px; }
    .pick button { font-family: inherit; font-weight: 700; font-size: 13px; padding: 7px 12px; border-radius: 8px; border: 0; cursor: pointer; background: #059669; color: #fff; }
    .pick .x { background: #fee2e2; color: #b91c1c; padding: 0 6px; margin-left: 2px; border-radius: 10px; font-size: 12px; }
    td.blank { min-width: 70px; }
    /* leave out / bring back a person (screen only) */
    .rx { float: right; border: 0; background: #fee2e2; color: #b91c1c; font-weight: 700; border-radius: 6px; padding: 1px 7px; cursor: pointer; font-size: 12px; font-family: inherit; }
    tr.off td { opacity: .35; text-decoration: line-through; }
    tr.off .rx { opacity: 1; background: #dcfce7; color: #15803d; text-decoration: none; }
    tr.off { display: table-row; }
    #sheet.hide-off tr.off { display: none; }
    tr.extra td { background: #fffbeb !important; }
    .gst { display: block; color: #b45309; font-weight: 700; font-size: 11.5px; }
    /* drag a person up or down (screen only) */
    .mv { float: right; margin-left: 5px; border: 0; background: #e2e8f0; color: #334155; font-weight: 700; border-radius: 6px; padding: 1px 9px; cursor: grab; font-size: 13px; font-family: inherit; touch-action: none; user-select: none; -webkit-user-select: none; }
    tr.lift td { opacity: .4; }
    tr.drop-t td { box-shadow: inset 0 5px 0 #f59e0b; } tr.drop-b td { box-shadow: inset 0 -5px 0 #f59e0b; }
    #ghost { position: fixed; z-index: 50; pointer-events: none; background: #065f46; color: #fff; font-size: 13px; font-weight: 700; padding: 6px 12px; border-radius: 8px; box-shadow: 0 4px 14px rgba(0,0,0,.25); white-space: nowrap; }
    @media print { .mv, #ghost { display: none !important; } }
    @media print { .rx { display: none !important; } tr.off { display: none !important; } }
    thead th { white-space: nowrap; }
    /* name and ID: two ticks, one column (added guests have no ID, so their name always stays) */
    #sheet.no-id .nm .idn, #sheet.no-name tr:not(.extra) .nm b, #sheet.no-name .nm .post { display: none; }
    #sheet.no-name .nm .idn { font-size: 13px; }
    /* drag to change the column order */
    .ord { display: flex; flex-wrap: wrap; gap: 6px; }
    .ord .o { display: inline-flex; align-items: center; gap: 6px; padding: 7px 12px; border-radius: 8px; background: #065f46; color: #fff; font-size: 13px; font-weight: 600; cursor: grab; user-select: none; -webkit-user-select: none; touch-action: none; }
    .ord .o i { font-style: normal; opacity: .6; letter-spacing: -2px; }
    .ord .o:focus-visible { outline: 3px solid #fbbf24; outline-offset: 1px; }
    #sheet thead th { cursor: grab; user-select: none; -webkit-user-select: none; touch-action: none; }
    .dragging { opacity: .55; position: relative; z-index: 5; pointer-events: none; }
    .drop-l { box-shadow: -4px 0 0 #f59e0b; } .drop-r { box-shadow: 4px 0 0 #f59e0b; }
    #sheet thead th.drop-l { box-shadow: inset 5px 0 0 #f59e0b; } #sheet thead th.drop-r { box-shadow: inset -5px 0 0 #f59e0b; }
    .pick button.lite { background: #e2e8f0; color: #1e293b; }
    #sheet.land { width: 1060px; }
    @media print {
      body { background: #fff; padding: 0; }
      .bar, .pick { display: none !important; }
      #sheet { box-shadow: none; border-radius: 0; padding: 0; width: 100%; }
      thead { display: table-header-group; }
      @page { size: A4; margin: 10mm; }
    }
  </style>
  <style id="pageStyle"></style>
</head>
<body>
  <div class="bar">
    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('admin.members.index') }}" class="b-back">← ফিরে যান</a>
    <button type="button" class="b-print" onclick="printSheet()">🖨️ প্রিন্ট</button>
    <button type="button" class="b-pdf" id="pdfBtn" onclick="downloadPdf()">⬇ পিডিএফ ডাউনলোড</button>
  </div>

  @php
    // Member details that can be shown (key => label, on by default?)
    $dataCols = [
      'sl' => ['ক্রমিক', true], 'ph' => ['ছবি', true], 'nm' => ['নাম', true], 'id' => ['আইডি', true], 'mo' => ['মোবাইল', true],
      'sh' => ['শিফট', false], 'bl' => ['রক্তের গ্রুপ', false], 'ts' => ['টি-শার্ট সাইজ', false], 'gn' => ['লিঙ্গ', false],
      'dob' => ['জন্ম তারিখ / বয়স', false], 'em' => ['জরুরী নম্বর', false], 'ad' => ['ঠিকানা', false], 'st' => ['স্ট্যাটাস', false],
    ];
    // Empty columns to fill in by hand after printing
    $blankCols = [
      'food' => 'খাবার', 'att' => 'উপস্থিতি', 'pay' => 'জমার পরিমাণ', 'tsg' => 'টি-শার্ট গ্রহণ', 'sig' => 'স্বাক্ষর', 'rm' => 'মন্তব্য',
    ];
  @endphp
  <div class="pick" id="purposeBox">
    <h3>📝 কী উদ্দেশ্যে তালিকাটি নিচ্ছেন? <span style="color: #dc2626;">*</span></h3>
    <div class="row" style="margin-top: 0;">
      <input type="text" id="purpose" maxlength="100" autocomplete="off" placeholder="উদ্দেশ্য লিখুন, যেমন: ১১ ডিসেম্বরের ইভেন্টের খাবার বিতরণ">
    </div>
    <div class="chips" style="margin-top: 8px;">
      @foreach(['ইভেন্টের উপস্থিতি', 'খাবার বিতরণ', 'টি-শার্ট বিতরণ', 'ফি সংগ্রহ', 'কমিটির মিটিং', 'অফিস রেকর্ড'] as $q)
        <label class="c" onclick="setPurpose(this.textContent.trim())">{{ $q }}</label>
      @endforeach
    </div>
    <div id="purposeErr" role="alert" style="{{ session('error') ? '' : 'display: none; ' }}margin-top: 8px; font-size: 13px; font-weight: 700; color: #b91c1c;">{{ session('error') ?: 'আগে উদ্দেশ্য লিখুন, তারপর ডাউনলোড বা প্রিন্ট করুন।' }}</div>
    <div style="margin-top: 8px; font-size: 12px; color: #64748b;">উদ্দেশ্যটি পিডিএফ-এ ছাপা হবে। কে, কখন, কী উদ্দেশ্যে ডাউনলোড করেছেন তা সিস্টেম লগে থাকবে।</div>
  </div>

  <div class="pick">
    <h3>⚙️ পিডিএফ-এ কোন কলাম থাকবে? (টিক দিন)</h3>
    <div class="grp">সদস্যের তথ্য</div>
    <div class="chips">
      @foreach($dataCols as $k => [$label, $on])
        <label class="c"><input type="checkbox" data-pick="{{ $k }}" {{ $on ? 'checked' : '' }}> {{ $label }}</label>
      @endforeach
    </div>
    <div class="grp">খালি কলাম (প্রিন্টের পর হাতে লেখার জন্য)</div>
    <div class="chips" id="blankChips">
      @foreach($blankCols as $k => $label)
        <label class="c"><input type="checkbox" data-pick="{{ $k }}" {{ $k === 'rm' ? 'checked' : '' }}> {{ $label }}</label>
      @endforeach
    </div>
    <div class="row">
      <input type="text" id="newCol" maxlength="30" placeholder="নিজের কলাম যোগ করুন, যেমন: গাড়ির সিট, রুম নম্বর">
      <button type="button" onclick="addCustomCol()">+ কলাম যোগ</button>
    </div>
    <div class="grp">কলামের ক্রম — টেনে আগে-পরে সরান (নিচের তালিকার শিরোনাম ধরেও টানা যায়)</div>
    <div class="ord" id="ordStrip"></div>
    <div class="row"><button type="button" class="lite" onclick="resetOrder()">↺ আগের ক্রমে ফেরান</button></div>
    <div class="grp">তালিকায় কে থাকবে</div>
    <div style="font-size: 12.5px; color: #475569; margin-bottom: 6px;">
      কাউকে বাদ দিতে নিচের তালিকায় নামের পাশে <b style="color: #b91c1c;">✕</b> চাপুন (আবার চাপলে ফিরে আসবে)। বাদ দেওয়া: <b id="offCount">০</b> জন
      <label class="c" style="margin-left: 6px; padding: 3px 9px;"><input type="checkbox" id="hideOff"> বাদ দেওয়াদের লুকান</label>
    </div>
    <div style="font-size: 12.5px; color: #475569; margin-bottom: 6px;">
      কাউকে আগে-পরে নিতে নামের পাশে <b>☰</b> ধরে টেনে সরান। অনেক দূরে নিতে <b>☰</b> চেপে নম্বর লিখুন।
      <button type="button" class="lite" id="rowReset" style="display: none; margin-left: 6px; padding: 4px 10px;" onclick="resetRows()">↺ সদস্যদের আগের ক্রম</button>
    </div>
    <div class="row">
      <input type="text" id="exName" maxlength="60" placeholder="নতুন নাম যোগ করুন (যেমন: অতিথি / পরিবারের সদস্য)" style="flex: 2 1 200px;">
      <input type="text" id="exPhone" maxlength="20" inputmode="tel" placeholder="মোবাইল (ঐচ্ছিক)" style="flex: 1 1 120px;">
      <input type="text" id="exNote" maxlength="30" placeholder="পরিচয় (ঐচ্ছিক), যেমন: অতিথি" style="flex: 1 1 120px;">
      <button type="button" onclick="addExtra()">+ নাম যোগ</button>
    </div>
    <div class="grp">শিরোনাম ও পেজ</div>
    <div class="row">
      <input type="text" id="sheetTitle" maxlength="80" value="সদস্য তালিকা ও আবেদনসমূহ" placeholder="তালিকার শিরোনাম, যেমন: শীতকালীন পিকনিক — খাবার তালিকা">
      <label class="c"><input type="checkbox" id="landscape"> আড়াআড়ি পেজ (চওড়া)</label>
    </div>
  </div>

  <div id="sheet">
    <div class="hd">
      <div>
        <h1>{{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }}</h1>
        <div class="sub" id="subTitle">সদস্য তালিকা ও আবেদনসমূহ</div>
      </div>
      <div class="meta">
        মোট: <b id="totalCount">{{ bn_num($members->count()) }}</b> জন<br>
        তারিখ: {{ bn_num(now('Asia/Dhaka')->format('d/m/Y')) }}
      </div>
    </div>
    @if($filterText)
      <div class="flt">ফিল্টার: {{ $filterText }}</div>
    @endif
    <div class="flt" id="purposeLine" style="display: none;"><b>উদ্দেশ্য:</b> <span></span></div>

    <table>
      <thead>
        <tr>
          <th class="sl" data-col="sl">ক্রম</th>
          <th class="ph" data-col="ph">ছবি</th>
          <th data-col="nm">নাম ও আইডি</th>
          <th class="mo" data-col="mo">মোবাইল</th>
          <th data-col="sh">শিফট</th>
          <th data-col="bl">রক্ত</th>
          <th data-col="ts">টি-শার্ট</th>
          <th data-col="gn">লিঙ্গ</th>
          <th data-col="dob">জন্ম তারিখ</th>
          <th data-col="em">জরুরী নম্বর</th>
          <th data-col="ad">ঠিকানা</th>
          <th data-col="st">স্ট্যাটাস</th>
          @foreach($blankCols as $k => $label)
            <th class="{{ $k === 'rm' ? 'rm' : '' }}" data-col="{{ $k }}">{{ $label }}</th>
          @endforeach
        </tr>
      </thead>
      <tbody>
        @forelse($members as $i => $m)
          <tr data-mid="{{ $m->id }}">
            <td class="sl" data-col="sl">{{ bn_num($i + 1) }}</td>
            <td class="ph" data-col="ph">
              @if($m->photo_path)
                <img src="{{ $m->photo_url }}" alt="">
              @else
                <div class="no">{{ mb_substr($m->name_bn ?: $m->name_en, 0, 1) }}</div>
              @endif
            </td>
            <td class="nm" data-col="nm">
              <button type="button" class="mv" title="টেনে উপরে-নিচে সরান, অথবা চাপ দিয়ে নম্বর লিখুন" aria-label="সরান">☰</button>
              <button type="button" class="rx" title="তালিকা থেকে বাদ দিন / ফিরিয়ে আনুন" onclick="toggleOff(this)">✕</button>
              <b>{{ $m->name_bn ?: $m->name_en }}</b>
              <span class="idn">{{ $m->member_id ?: $m->form_id }}</span>
              @if(isset($posts[$m->id]))<span class="post">পদ: {{ $posts[$m->id]['designation'] }}</span>@endif
            </td>
            <td class="mo" data-col="mo">{{ $m->phone }}</td>
            <td data-col="sh" style="font-size: 12px; white-space: nowrap;">{{ \App\Models\Member::SHIFTS_SHORT[$m->shift] ?? $m->shift_label }}</td>
            <td data-col="bl" style="font-weight: 700; color: #b91c1c; text-align: center;">{{ $m->blood_group ?? '-' }}</td>
            <td data-col="ts" style="text-align: center; font-weight: 700;">{{ $m->tshirt_size ?? '-' }}</td>
            <td data-col="gn" style="font-size: 12px;">{{ ['male' => 'পুরুষ', 'female' => 'মহিলা', 'other' => 'অন্যান্য'][$m->gender] ?? '-' }}</td>
            <td data-col="dob" style="font-size: 12px; white-space: nowrap;">@if($m->dob){{ bn_num($m->dob->format('d/m/Y')) }}<br><span style="color: #64748b;">{{ bn_num($m->dob->age) }} বছর</span>@else - @endif</td>
            <td data-col="em" style="font-size: 12px; white-space: nowrap;">{{ $m->emergency_contact_phone ?? '-' }}@if($m->emergency_contact_relation)<br><span style="color: #64748b;">{{ $m->emergency_contact_relation }}</span>@endif</td>
            <td data-col="ad" style="font-size: 11.5px; max-width: 170px;">{{ $m->present_address ?? '-' }}</td>
            <td data-col="st" style="font-size: 12px;">{{ $m->status_badge['label_bn'] ?? $m->status }}</td>
            @foreach($blankCols as $k => $label)
              <td class="blank {{ $k === 'rm' ? 'rm' : '' }}" data-col="{{ $k }}"></td>
            @endforeach
          </tr>
        @empty
          <tr><td colspan="30" class="empty">এই ফিল্টারে কোনো সদস্য নেই।</td></tr>
        @endforelse
      </tbody>
    </table>

    <div class="ft">
      <span>{{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }} • গোপনীয় — শুধুমাত্র ক্লাবের অভ্যন্তরীণ ব্যবহারের জন্য</span>
      <span>প্রস্তুতকারী: {{ auth()->user()->display_name_bn }}</span>
    </div>
  </div>

  <script>
  var PREF_KEY = 'cfc_list_pdf_cols';
  function cells(key) { return document.querySelectorAll('#sheet [data-col="' + key + '"]'); }
  function picked(key) { return document.querySelector('input[data-pick="' + key + '"]').checked; }
  function applyCol(key, on) {
    if (key === 'nm' || key === 'id') {
      var n = picked('nm'), d = picked('id'), sheet = document.getElementById('sheet');
      sheet.classList.toggle('no-name', !n); sheet.classList.toggle('no-id', !d);
      document.querySelector('#sheet thead [data-col="nm"]').textContent = n && d ? 'নাম ও আইডি' : (d ? 'আইডি' : 'নাম');
      key = 'nm'; on = n || d;
    }
    cells(key).forEach(function (c) { c.style.display = on ? '' : 'none'; });
    drawOrder();
  }

  // ---- column order: the order of the table headings is the one that counts
  function heads() { return Array.prototype.slice.call(document.querySelectorAll('#sheet thead th')); }
  var DEFAULT_ORDER = heads().map(function (th) { return th.dataset.col; });
  function orderName(th) { return th.dataset.custom ? '+' + th.textContent : th.dataset.col; } // own columns get a new key each time, so they are saved by name
  function setOrder(keys) {
    document.querySelectorAll('#sheet table tr').forEach(function (tr) {
      var by = {};
      Array.prototype.forEach.call(tr.children, function (c) { if (c.dataset.col) by[c.dataset.col] = c; });
      keys.forEach(function (k) { if (by[k]) tr.appendChild(by[k]); });
    });
    drawOrder();
  }
  function moveCol(key, target, after) {
    if (key === target) return;
    var keys = heads().map(function (th) { return th.dataset.col; }).filter(function (k) { return k !== key; });
    keys.splice(keys.indexOf(target) + (after ? 1 : 0), 0, key);
    setOrder(keys); savePrefs();
  }
  function resetOrder() {
    var own = heads().map(function (th) { return th.dataset.col; }).filter(function (k) { return DEFAULT_ORDER.indexOf(k) < 0; });
    setOrder(DEFAULT_ORDER.concat(own)); savePrefs();
  }
  function drawOrder() {
    var strip = document.getElementById('ordStrip'); strip.textContent = '';
    heads().forEach(function (th) {
      if (th.style.display === 'none') return;
      var o = document.createElement('span'); o.className = 'o'; o.dataset.ord = th.dataset.col; o.tabIndex = 0;
      o.title = 'টেনে সরান (কিবোর্ডে ← →)';
      o.innerHTML = '<i>⋮⋮</i><span></span>'; o.lastChild.textContent = th.textContent;
      strip.appendChild(o);
    });
  }
  function dragKey(el) { return el.dataset.ord || el.dataset.col; }
  function dragItem(node) { return node && node.closest ? node.closest('#ordStrip .o, #sheet thead th') : null; }
  // Pointer events: the same code for mouse and finger
  document.addEventListener('pointerdown', function (e) {
    var el = dragItem(e.target);
    if (!el || e.button > 0 || !e.isPrimary) return;
    var sx = e.clientX, sy = e.clientY, moved = false, over = null, after = false;
    function clear() { if (over) over.classList.remove('drop-l', 'drop-r'); over = null; }
    function move(ev) {
      if (ev.pointerId !== e.pointerId) return;
      if (!moved && Math.abs(ev.clientX - sx) + Math.abs(ev.clientY - sy) < 6) return;
      moved = true; el.classList.add('dragging');
      if (el.dataset.ord) el.style.transform = 'translate(' + (ev.clientX - sx) + 'px,' + (ev.clientY - sy) + 'px)';
      clear();
      var t = dragItem(document.elementFromPoint(ev.clientX, ev.clientY));
      if (!t || dragKey(t) === dragKey(el)) return;
      var r = t.getBoundingClientRect();
      after = ev.clientX > r.left + r.width / 2; over = t;
      t.classList.add(after ? 'drop-r' : 'drop-l');
    }
    function end(ev) {
      if (ev.pointerId !== e.pointerId) return;
      document.removeEventListener('pointermove', move);
      document.removeEventListener('pointerup', end);
      document.removeEventListener('pointercancel', end);
      el.classList.remove('dragging'); el.style.transform = '';
      var target = over && dragKey(over); clear();
      if (moved && target && ev.type === 'pointerup') moveCol(dragKey(el), target, after);
    }
    document.addEventListener('pointermove', move);
    document.addEventListener('pointerup', end);
    document.addEventListener('pointercancel', end);
  });
  document.getElementById('ordStrip').addEventListener('keydown', function (e) {
    var el = dragItem(e.target); if (!el || (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight')) return;
    var next = e.key === 'ArrowRight', sib = next ? el.nextElementSibling : el.previousElementSibling, key = dragKey(el);
    e.preventDefault(); if (!sib) return;
    moveCol(key, dragKey(sib), next);
    document.querySelector('#ordStrip [data-ord="' + key + '"]').focus();
  });
  function savePrefs() {
    var on = {}; document.querySelectorAll('input[data-pick]').forEach(function (i) { on[i.dataset.pick] = i.checked; });
    var custom = []; document.querySelectorAll('#sheet thead th[data-custom]').forEach(function (th) { custom.push(th.textContent); });
    try { localStorage.setItem(PREF_KEY, JSON.stringify({ on: on, custom: custom, order: heads().map(orderName), land: document.getElementById('landscape').checked })); } catch (e) {}
  }
  function addCustomCol(name, skipSave) {
    var inp = document.getElementById('newCol');
    name = (name || inp.value || '').trim();
    if (!name) { inp.focus(); return; }
    var key = 'c' + Math.random().toString(36).slice(2, 8);
    var th = document.createElement('th'); th.textContent = name; th.dataset.col = key; th.dataset.custom = '1';
    document.querySelector('#sheet thead tr').appendChild(th);
    document.querySelectorAll('#sheet tbody tr').forEach(function (tr) {
      if (tr.querySelector('.empty')) return;
      var td = document.createElement('td'); td.className = 'blank'; td.dataset.col = key; tr.appendChild(td);
    });
    var lab = document.createElement('label'); lab.className = 'c';
    lab.innerHTML = '<input type="checkbox" checked data-pick="' + key + '"> <span></span> <span class="x" title="মুছুন">✕</span>';
    lab.querySelector('span').textContent = name;
    lab.querySelector('input').addEventListener('change', function () { applyCol(key, this.checked); savePrefs(); });
    lab.querySelector('.x').addEventListener('click', function (e) { e.preventDefault(); cells(key).forEach(function (c) { c.remove(); }); lab.remove(); drawOrder(); savePrefs(); });
    document.getElementById('blankChips').appendChild(lab);
    inp.value = '';
    drawOrder();
    if (!skipSave) savePrefs();
  }
  (function init() {
    var prefs = {};
    try { prefs = JSON.parse(localStorage.getItem(PREF_KEY) || '{}'); } catch (e) {}
    if (prefs.on && prefs.on.nm === false && !('id' in prefs.on)) prefs.on.id = false; // saved before name and ID had separate ticks
    (prefs.custom || []).forEach(function (n) { addCustomCol(n, true); });
    if (Array.isArray(prefs.order)) {
      var rest = heads(), keys = [];
      prefs.order.forEach(function (n) {
        var i = rest.findIndex(function (th) { return orderName(th) === n; });
        if (i >= 0) keys.push(rest.splice(i, 1)[0].dataset.col);
      });
      setOrder(keys.concat(rest.map(function (th) { return th.dataset.col; })));
    }
    document.querySelectorAll('input[data-pick]').forEach(function (i) {
      if (prefs.on && i.dataset.pick in prefs.on) i.checked = prefs.on[i.dataset.pick];
      applyCol(i.dataset.pick, i.checked);
      i.addEventListener('change', function () { applyCol(i.dataset.pick, i.checked); savePrefs(); });
    });
    var land = document.getElementById('landscape');
    land.checked = !!prefs.land;
    document.getElementById('sheet').classList.toggle('land', land.checked);
    function pageSize() { document.getElementById('pageStyle').textContent = land.checked ? '@page { size: A4 landscape; margin: 10mm; }' : ''; }
    pageSize();
    land.addEventListener('change', function () { document.getElementById('sheet').classList.toggle('land', land.checked); pageSize(); savePrefs(); });
    var t = document.getElementById('sheetTitle'), sub = document.getElementById('subTitle');
    t.addEventListener('input', function () { sub.textContent = t.value.trim() || 'সদস্য তালিকা ও আবেদনসমূহ'; });
    document.getElementById('newCol').addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); addCustomCol(); } });
  })();

  // The PDF is made on the server (mPDF, Bangla font) with the ticked columns, title and page direction
  // ---- leave people out / add people who are not in the list
  function bn(n) { return String(n).replace(/[0-9]/g, function (d) { return '০১২৩৪৫৬৭৮৯'[d]; }); }
  function renumber() {
    var n = 0, off = 0;
    document.querySelectorAll('#sheet tbody tr').forEach(function (tr) {
      if (tr.querySelector('.empty')) return;
      if (tr.classList.contains('off')) { off++; return; }
      n++; var sl = tr.querySelector('td[data-col="sl"]'); if (sl) sl.textContent = bn(n);
    });
    document.getElementById('totalCount').textContent = bn(n);
    document.getElementById('offCount').textContent = bn(off);
  }
  function toggleOff(btn) {
    var tr = btn.closest('tr'); tr.classList.toggle('off');
    btn.textContent = tr.classList.contains('off') ? '↺' : '✕';
    renumber();
  }
  document.getElementById('hideOff').addEventListener('change', function () { document.getElementById('sheet').classList.toggle('hide-off', this.checked); });

  // ---- drag people up and down; the PDF follows this order
  var rowBody = document.querySelector('#sheet tbody'), rowSeq = 0;
  function rows() { return Array.prototype.filter.call(rowBody.children, function (tr) { return !tr.querySelector('.empty'); }); }
  rows().forEach(function (tr) { tr.dataset.n = rowSeq++; }); // usual place; people added by hand come after
  function rowsMoved() { return rows().some(function (tr, i, a) { return i && +a[i - 1].dataset.n > +tr.dataset.n; }); }
  function rowsChanged() { renumber(); document.getElementById('rowReset').style.display = rowsMoved() ? '' : 'none'; }
  function resetRows() {
    rows().sort(function (a, b) { return a.dataset.n - b.dataset.n; }).forEach(function (tr) { rowBody.appendChild(tr); });
    rowsChanged();
  }
  function placeRow(tr, target, after) {
    if (tr === target) return;
    rowBody.insertBefore(tr, after ? target.nextSibling : target);
    rowsChanged();
  }
  var justDragged = false;
  rowBody.addEventListener('pointerdown', function (e) {
    var h = e.target.closest('.mv');
    if (!h || e.button > 0 || !e.isPrimary) return;
    var tr = h.closest('tr'), sx = e.clientX, sy = e.clientY, x = sx, y = sy, ghost = null, over = null, after = false, timer = null;
    justDragged = false;
    function clear() { if (over) over.classList.remove('drop-t', 'drop-b'); over = null; }
    function mark() {
      ghost.style.left = (x + 14) + 'px'; ghost.style.top = (y - 14) + 'px';
      clear();
      var el = document.elementFromPoint(x, y), t = el && el.closest('#sheet tbody tr');
      if (!t || t === tr || t.querySelector('.empty')) return;
      var r = t.getBoundingClientRect();
      after = y > r.top + r.height / 2; over = t; t.classList.add(after ? 'drop-b' : 'drop-t');
    }
    function move(ev) {
      if (ev.pointerId !== e.pointerId) return;
      x = ev.clientX; y = ev.clientY;
      if (!ghost) {
        if (Math.abs(x - sx) + Math.abs(y - sy) < 6) return;
        justDragged = true;
        ghost = document.createElement('div'); ghost.id = 'ghost'; ghost.textContent = tr.querySelector('.nm b').textContent;
        document.body.appendChild(ghost); tr.classList.add('lift');
        // long list: scroll while held near the top or bottom of the screen
        timer = setInterval(function () {
          var d = y < 70 ? y - 70 : (y > innerHeight - 70 ? y - innerHeight + 70 : 0);
          if (d) { scrollBy(0, Math.max(-28, Math.min(28, d / 2))); mark(); }
        }, 16);
      }
      mark();
    }
    function end(ev) {
      if (ev.pointerId !== e.pointerId) return;
      document.removeEventListener('pointermove', move);
      document.removeEventListener('pointerup', end);
      document.removeEventListener('pointercancel', end);
      clearInterval(timer); tr.classList.remove('lift'); if (ghost) ghost.remove();
      var t = over; clear();
      if (t && ev.type === 'pointerup') placeRow(tr, t, after);
      setTimeout(function () { justDragged = false; }, 50);
    }
    document.addEventListener('pointermove', move);
    document.addEventListener('pointerup', end);
    document.addEventListener('pointercancel', end);
  });
  // A plain tap on the handle: type the new number
  rowBody.addEventListener('click', function (e) {
    var h = e.target.closest('.mv'); if (!h || justDragged) return;
    var tr = h.closest('tr'), others = rows().filter(function (r) { return r !== tr && !r.classList.contains('off'); });
    var v = prompt(tr.querySelector('.nm b').textContent + ' — কত নম্বরে নিতে চান? (১ - ' + bn(others.length + 1) + ')');
    if (!v) return;
    var n = parseInt(v.replace(/[০-৯]/g, function (d) { return '০১২৩৪৫৬৭৮৯'.indexOf(d); }), 10);
    if (!n || n < 1 || !others.length) return;
    if (n > others.length) placeRow(tr, others[others.length - 1], true); else placeRow(tr, others[n - 1], false);
    tr.scrollIntoView({ block: 'center' });
  });
  rowBody.addEventListener('keydown', function (e) {
    var h = e.target.closest('.mv'); if (!h || (e.key !== 'ArrowUp' && e.key !== 'ArrowDown')) return;
    var down = e.key === 'ArrowDown', tr = h.closest('tr'), sib = down ? tr.nextElementSibling : tr.previousElementSibling;
    e.preventDefault(); if (sib) { placeRow(tr, sib, down); h.focus(); }
  });
  // Only what is needed: the tail that is still in its usual order is left out, so the link stays short
  function rowOrder() {
    if (!rowsMoved()) return '';
    var list = rows().filter(function (tr) { return !tr.classList.contains('off'); }), x = 0;
    var keys = list.map(function (tr) { return tr.dataset.extra ? 'x' + x++ : tr.dataset.mid; }), cut = list.length - 1;
    while (cut > 0 && +list[cut - 1].dataset.n < +list[cut].dataset.n) cut--;
    return keys.slice(0, cut).join('.');
  }

  function addExtra() {
    var nameEl = document.getElementById('exName'), name = nameEl.value.trim();
    if (!name) { nameEl.focus(); return; }
    var phone = document.getElementById('exPhone').value.replace(/[^0-9+]/g, '');
    var note = document.getElementById('exNote').value.trim();
    var head = document.querySelectorAll('#sheet thead th');
    var tr = document.createElement('tr'); tr.className = 'extra';
    tr.dataset.extra = JSON.stringify({ name: name, phone: phone, note: note });
    head.forEach(function (th) {
      var td = document.createElement('td'); td.dataset.col = th.dataset.col;
      if (th.dataset.custom) td.className = 'blank';
      var k = th.dataset.col;
      if (k === 'ph') { td.className = 'ph'; td.innerHTML = '<div class="no"></div>'; td.firstChild.textContent = name.charAt(0); }
      else if (k === 'nm') {
        td.className = 'nm';
        td.innerHTML = '<button type="button" class="mv" title="টেনে উপরে-নিচে সরান, অথবা চাপ দিয়ে নম্বর লিখুন" aria-label="সরান">☰</button> <button type="button" class="rx" title="মুছুন">✕</button><b></b><span class="gst"></span>';
        td.querySelector('b').textContent = name;
        td.querySelector('.gst').textContent = note || 'অতিথি';
        td.querySelector('.rx').addEventListener('click', function () { tr.remove(); rowsChanged(); });
      }
      else if (k === 'mo') { td.className = 'mo'; td.textContent = phone; }
      else if (k === 'sl') { td.className = 'sl'; }
      td.style.display = th.style.display;
      tr.appendChild(td);
    });
    var body = document.querySelector('#sheet tbody'), empty = body.querySelector('.empty');
    if (empty) empty.closest('tr').remove();
    tr.dataset.n = rowSeq++;
    body.appendChild(tr);
    ['exName', 'exPhone', 'exNote'].forEach(function (id) { document.getElementById(id).value = ''; });
    nameEl.focus();
    renumber();
  }
  ['exName', 'exPhone', 'exNote'].forEach(function (id) {
    document.getElementById(id).addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); addExtra(); } });
  });

  // ---- purpose: needed before a download or print, shown on the sheet
  var purposeEl = document.getElementById('purpose');
  function showPurpose() {
    var v = purposeEl.value.trim(), line = document.getElementById('purposeLine');
    line.style.display = v ? '' : 'none';
    line.querySelector('span').textContent = v;
    if (v) { document.getElementById('purposeErr').style.display = 'none'; purposeEl.style.borderColor = ''; }
  }
  function setPurpose(v) { purposeEl.value = v; showPurpose(); purposeEl.focus(); }
  function hasPurpose() {
    showPurpose();
    if (purposeEl.value.trim()) return true;
    document.getElementById('purposeErr').style.display = '';
    purposeEl.style.borderColor = '#dc2626';
    document.getElementById('purposeBox').scrollIntoView({ block: 'center' });
    purposeEl.focus();
    return false;
  }
  purposeEl.addEventListener('input', showPurpose);
  showPurpose();
  function printSheet() { if (hasPurpose()) window.print(); }

  function downloadPdf() {
    if (!hasPurpose()) return;
    var p = new URLSearchParams({!! json_encode((object) request()->only(['search', 'shift', 'activity', 'status', 'blood_group', 'birthday', 'joined']), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!});
    var own = 0;
    heads().forEach(function (th) { // left to right, as on the page
      if (th.style.display === 'none') return;
      if (th.dataset.custom) { p.append('custom[]', th.textContent); p.append('cols[]', 'custom' + own++); }
      else p.append('cols[]', th.dataset.col);
    });
    if (picked('nm') !== picked('id')) p.set('nm_show', picked('nm') ? 'name' : 'id');
    p.set('purpose', purposeEl.value.trim());
    p.set('title', document.getElementById('sheetTitle').value.trim());
    document.querySelectorAll('#sheet tbody tr.off[data-mid]').forEach(function (tr) { p.append('exclude[]', tr.dataset.mid); });
    document.querySelectorAll('#sheet tbody tr.extra').forEach(function (tr) {
      var x = JSON.parse(tr.dataset.extra); p.append('extra[]', [x.name, x.phone, x.note].join('|'));
    });
    var order = rowOrder(); if (order) p.set('order', order);
    if (document.getElementById('landscape').checked) p.set('land', '1');
    var btn = document.getElementById('pdfBtn'), label = btn.textContent;
    btn.disabled = true; btn.textContent = '⏳ তৈরি হচ্ছে...';
    setTimeout(function () { btn.disabled = false; btn.textContent = label; }, 4000);
    window.location.href = @json(route('admin.members.pdf.download')) + '?' + p.toString();
  }
  </script>
</body>
</html>
