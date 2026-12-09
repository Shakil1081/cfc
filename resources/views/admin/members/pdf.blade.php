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
    thead th, thead th.sl, thead th.id { background: #065f46; color: #fff !important; font-weight: 600; padding: 7px 6px; text-align: left; border: 1px solid #065f46; }
    td { border: 1px solid #cbd5e1; padding: 5px 6px; vertical-align: middle; }
    tr { break-inside: avoid; page-break-inside: avoid; }
    tbody tr:nth-child(even) td { background: #f8fafc; }
    .sl { width: 34px; text-align: center; color: #475569; }
    .ph { width: 50px; text-align: center; }
    .ph img, .ph .no { width: 38px; height: 44px; border-radius: 4px; object-fit: cover; display: block; margin: 0 auto; border: 1px solid #cbd5e1; }
    .ph .no { background: #ecfdf5; color: #059669; font-weight: 700; display: flex; align-items: center; justify-content: center; font-size: 16px; }
    .id { width: 118px; font-weight: 700; color: #065f46; font-size: 12.5px; }
    .id small { display: block; color: #64748b; font-weight: 500; font-size: 11px; }
    .nm b { display: block; font-size: 13.5px; } .nm span { font-size: 11.5px; color: #64748b; }
    .mo { width: 104px; white-space: nowrap; }
    .rm { width: 150px; }
    .ft { margin-top: 12px; font-size: 11.5px; color: #64748b; display: flex; justify-content: space-between; }
    .empty { text-align: center; padding: 30px; color: #64748b; }
    @media print {
      body { background: #fff; padding: 0; }
      .bar { display: none !important; }
      #sheet { box-shadow: none; border-radius: 0; padding: 0; width: 100%; }
      thead { display: table-header-group; }
      @page { size: A4; margin: 10mm; }
    }
  </style>
</head>
<body>
  <div class="bar">
    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('admin.members.index') }}" class="b-back">← ফিরে যান</a>
    <button type="button" class="b-print" onclick="window.print()">🖨️ প্রিন্ট</button>
    <button type="button" class="b-pdf" id="pdfBtn" onclick="downloadPdf()">⬇ PDF ডাউনলোড</button>
  </div>

  <div id="sheet">
    <div class="hd">
      <div>
        <h1>{{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }}</h1>
        <div class="sub">সদস্য তালিকা ও আবেদনসমূহ</div>
      </div>
      <div class="meta">
        মোট: <b>{{ $members->count() }}</b> জন<br>
        তারিখ: {{ now('Asia/Dhaka')->format('d/m/Y') }}
      </div>
    </div>
    @if($filterText)
      <div class="flt">ফিল্টার: {{ $filterText }}</div>
    @endif

    <table>
      <thead>
        <tr>
          <th class="sl">ক্র.</th>
          <th class="ph">ছবি</th>
          <th class="id">আইডি নম্বর</th>
          <th>নাম</th>
          <th class="mo">মোবাইল</th>
          <th class="rm">মন্তব্য (Remark)</th>
        </tr>
      </thead>
      <tbody>
        @forelse($members as $i => $m)
          <tr>
            <td class="sl">{{ $i + 1 }}</td>
            <td class="ph">
              @if($m->photo_path)
                <img src="{{ $m->photo_url }}" alt="">
              @else
                <div class="no">{{ mb_substr($m->name_bn ?: $m->name_en, 0, 1) }}</div>
              @endif
            </td>
            <td class="id">{{ $m->member_id ?: $m->form_id }}@if($m->member_id)<small>{{ $m->form_id }}</small>@endif</td>
            <td class="nm"><b>{{ $m->name_bn }}</b><span>{{ $m->name_en }}</span></td>
            <td class="mo">{{ $m->phone }}</td>
            <td class="rm"></td>
          </tr>
        @empty
          <tr><td colspan="6" class="empty">এই ফিল্টারে কোনো সদস্য নেই।</td></tr>
        @endforelse
      </tbody>
    </table>

    <div class="ft">
      <span>{{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }} • গোপনীয় — শুধুমাত্র ক্লাবের অভ্যন্তরীণ ব্যবহারের জন্য</span>
      <span>প্রস্তুতকারী: {{ auth()->user()->name }}</span>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/html2pdf.js@0.10.1/dist/html2pdf.bundle.min.js"></script>
  <script>
  function downloadPdf() {
    var btn = document.getElementById('pdfBtn');
    if (typeof html2pdf === 'undefined') { window.print(); return; } // library blocked: print → Save as PDF
    var label = btn.textContent;
    btn.disabled = true; btn.textContent = '⏳ তৈরি হচ্ছে...';
    var sheet = document.getElementById('sheet');
    sheet.style.width = '700px'; sheet.style.padding = '0'; sheet.style.boxShadow = 'none';
    (document.fonts ? document.fonts.ready : Promise.resolve()).then(function () {
      return html2pdf().set({
        margin: [10, 12, 10, 12],
        filename: @json('CFC-Member-List-' . now('Asia/Dhaka')->format('Y-m-d') . '.pdf'),
        image: { type: 'jpeg', quality: 0.95 },
        html2canvas: { scale: 2, useCORS: true, backgroundColor: '#ffffff' },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
        pagebreak: { mode: ['css', 'legacy'], avoid: ['tr'] }
      }).from(sheet).save();
    }).finally(function () {
      sheet.style.width = ''; sheet.style.padding = ''; sheet.style.boxShadow = '';
      btn.disabled = false; btn.textContent = label;
    });
  }
  </script>
</body>
</html>
