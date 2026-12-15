<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="robots" content="noindex, nofollow">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>আবেদন ফরম - {{ $member->form_id }} ({{ $member->name_bn }})</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-color: #0b704c;
      --primary-dark: #074e34;
      --primary-light: #e8f5ee;
      --border-color: #c2d9cc;
      --text-main: #1f2937;
      --text-muted: #4b5563;
      --bg-card: #ffffff;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Hind Siliguri', 'Inter', sans-serif;
      background-color: #f3f6f4;
      color: var(--text-main);
      padding: 24px 16px;
      line-height: 1.5;
    }

    .form-container {
      max-width: 860px;
      margin: 0 auto;
      background: var(--bg-card);
      padding: 36px 44px;
      border-radius: 8px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      border: 1px solid var(--border-color);
    }

    /* Header */
    .header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      border-bottom: 2px solid var(--primary-color);
      padding-bottom: 18px;
      margin-bottom: 18px;
    }

    .club-info h1 {
      color: var(--primary-color);
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 4px;
    }

    .club-info h2 {
      font-size: 15px;
      font-weight: 600;
      color: var(--primary-dark);
      letter-spacing: 0.5px;
      margin-bottom: 4px;
    }

    .tagline {
      font-size: 13px;
      font-weight: 600;
      color: #047857;
      margin-bottom: 4px;
    }

    .address {
      font-size: 12px;
      color: var(--text-muted);
    }

    .photo-box {
      width: 110px;
      height: 130px;
      border: 1.5px dashed var(--primary-color);
      border-radius: 4px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      font-size: 11px;
      color: var(--primary-dark);
      overflow: hidden;
      background: var(--primary-light);
    }

    .photo-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* Form Title Banner */
    .form-title-banner {
      background: var(--primary-color);
      color: #ffffff;
      text-align: center;
      padding: 8px;
      font-size: 18px;
      font-weight: 700;
      border-radius: 4px;
      margin-bottom: 14px;
      letter-spacing: 0.5px;
    }

    .meta-row {
      display: flex;
      justify-content: space-between;
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 14px;
      padding: 0 4px;
    }

    /* Section Styles */
    .section-title {
      background: var(--primary-light);
      color: var(--primary-dark);
      font-size: 14px;
      font-weight: 700;
      padding: 5px 10px;
      border-left: 4px solid var(--primary-color);
      margin: 14px 0 10px 0;
      border-radius: 0 4px 4px 0;
    }

    .grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px 18px;
    }

    .grid-3 {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 10px 18px;
    }

    .form-group {
      display: flex;
      align-items: baseline;
      font-size: 13px;
      margin-bottom: 6px;
    }

    .form-group label {
      font-weight: 600;
      color: #374151;
      white-space: nowrap;
      margin-right: 8px;
      min-width: fit-content;
    }

    .value-fill {
      flex: 1;
      border-bottom: 1px dotted #9ca3af;
      padding: 0 6px 2px 6px;
      font-weight: 600;
      color: #111827;
      min-height: 20px;
    }

    .full-width {
      grid-column: 1 / -1;
    }

    .checkbox-group {
      display: flex;
      align-items: center;
      gap: 14px;
      font-size: 13px;
      flex-wrap: wrap;
    }

    .checkbox-item {
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .checkbox-box {
      width: 14px;
      height: 14px;
      border: 1.5px solid var(--primary-color);
      border-radius: 2px;
      display: inline-block;
      text-align: center;
      line-height: 12px;
      font-size: 11px;
      font-weight: bold;
    }

    .checkbox-box.checked {
      background: var(--primary-color);
      color: #fff;
    }

    /* Guidelines / Rules List */
    .rules-list {
      list-style-type: decimal;
      padding-left: 18px;
      font-size: 12px;
      color: #374151;
      margin: 8px 0;
    }

    .rules-list li {
      margin-bottom: 4px;
      line-height: 1.4;
    }

    .consent-box {
      background: #fbfbfb;
      border: 1px solid #e5e7eb;
      padding: 10px 14px;
      border-radius: 6px;
      margin: 10px 0;
      font-size: 12.5px;
    }

    .signatures {
      display: flex;
      justify-content: space-between;
      margin-top: 36px;
      padding: 0 16px;
    }

    .sig-line {
      width: 200px;
      text-align: center;
      border-top: 1px solid #4b5563;
      padding-top: 5px;
      font-size: 12px;
      font-weight: 600;
    }

    /* Office Box */
    .office-box {
      margin-top: 20px;
      border: 1.5px dashed #9ca3af;
      padding: 12px 16px;
      border-radius: 6px;
      background: #f9fafb;
    }

    .office-title {
      font-size: 12px;
      font-weight: 700;
      color: #4b5563;
      text-align: center;
      margin-bottom: 8px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .footer-quote {
      text-align: center;
      font-size: 12px;
      color: var(--primary-dark);
      font-weight: 600;
      margin-top: 16px;
      padding-top: 10px;
      border-top: 1px solid #e5e7eb;
    }

    /* A4 paper with a safe white margin on every side, whatever the browser's margin setting */
    @page {
      size: A4 portrait;
      margin: 14mm 14mm 14mm 14mm;
    }

    @media print {
      html, body {
        background: #fff;
        padding: 0;
        margin: 0;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
      .form-container {
        border: none;
        border-radius: 0;
        box-shadow: none;
        padding: 0;
        margin: 0;
        max-width: 100%;
        width: 100%;
      }
      /* keep blocks from being cut across two pages */
      .section-title, .form-group, .grid-2, .grid-3, table, tr, img, li, p { break-inside: avoid; page-break-inside: avoid; }
      .section-title { break-after: avoid; page-break-after: avoid; }
      .no-print {
        display: none !important;
      }
    }

    .print-btn-bar {
      max-width: 860px;
      margin: 0 auto 16px auto;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
    }

    .btn {
      background: var(--primary-color);
      color: white;
      border: none;
      padding: 8px 18px;
      border-radius: 4px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      text-decoration: none;
    }
  </style>
  @include('partials.favicon')
</head>
<body>

  <div class="print-btn-bar no-print">
    <a href="{{ route('home') }}" class="btn" style="background: #6b7280;">🏠 ফিরে যান</a>
    <button class="btn" onclick="window.print()">🖨️ প্রিন্ট করুন</button>
    <button class="btn" id="pdfBtn" onclick="downloadPdf()" style="background: #b91c1c;">⬇ PDF ডাউনলোড</button>
  </div>

  <div class="form-container" id="printArea">
    <!-- Header -->
    <div class="header">
      <div class="club-info">
        <h1>চন্দ্রিমা ফিটনেস ক্লাব</h1>
        <h2>{{ strtoupper(setting('site_name_en', 'Chandrima Fitness Club')) }}</h2>
        <div class="tagline">স্বাস্থ্যই সম্পদ — সুস্থ থাকুন, প্রাণবন্ত থাকুন</div>
        <div class="address">এভিনিউ-০১, গ্রীন সিটি, মোহাম্মদপুর, ঢাকা-১২০৭</div>
      </div>
      <div style="display: flex; gap: 12px; align-items: center;">
        <div style="text-align: center;">
          <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode(route('id.card', $member->member_id ?? $member->form_id)) }}" alt="QR Code" style="width: 82px; height: 82px; display: block; border: 1px solid #c2d9cc; padding: 2px; border-radius: 4px; background: #fff;">
          <span style="font-size: 9px; color: var(--text-muted); font-weight: 600; display: block; margin-top: 2px;">অনলাইন যাচাই</span>
        </div>
        <div class="photo-box">
          @if($member->photo_path)
            <img src="{{ $member->photo_url }}" alt="Photo">
          @else
            পাসপোর্ট সাইজের<br>ছবি এখানে<br>সংযুক্ত করুন
          @endif
        </div>
      </div>
    </div>

    <!-- Title Banner -->
    <div class="form-title-banner">
      স্থায়ী সদস্যপদ আবেদন ফরম
    </div>

    <div class="meta-row">
      <div>ফরম / সদস্য আইডি: <strong>{{ $member->form_id }}</strong></div>
      <div>তারিখ: <strong>{{ $member->created_at->format('d / m / Y') }}</strong> ইং</div>
    </div>

    <!-- Section 1 -->
    <div class="section-title">১. ব্যক্তিগত তথ্য (Personal Information)</div>
    <div class="form-group">
      <label>আবেদনকারীর নাম (বাংলা):</label>
      <div class="value-fill">{{ $member->name_bn }}</div>
    </div>
    <div class="form-group">
      <label>Name (English):</label>
      <div class="value-fill">{{ $member->name_en }}</div>
    </div>
    <div class="grid-2">
      <div class="form-group">
        <label>পিতা / স্বামীর নাম:</label>
        <div class="value-fill">{{ $member->father_husband_name ?? '-' }}</div>
      </div>
      <div class="form-group">
        <label>মাতার নাম:</label>
        <div class="value-fill">{{ $member->mother_name ?? '-' }}</div>
      </div>
      <div class="form-group">
        <label>জন্ম তারিখ:</label>
        <div class="value-fill">{{ $member->dob ? $member->dob->format('d/m/Y') : '-' }}</div>
      </div>
      <div class="form-group">
        <label>রক্তের গ্রুপ:</label>
        <div class="value-fill">{{ $member->blood_group ?? '-' }}</div>
      </div>
      <div class="form-group">
        <label>NID / পাসপোর্ট নং:</label>
        <div class="value-fill">{{ $member->nid_passport ?? '-' }}</div>
      </div>
      <div class="form-group">
        <label>পেশা:</label>
        <div class="value-fill">{{ $member->occupation ?? '-' }}</div>
      </div>
    </div>

    <!-- Section 2 -->
    <div class="section-title">২. যোগাযোগের ঠিকানা (Contact Details)</div>
    <div class="form-group">
      <label>বর্তমান ঠিকানা:</label>
      <div class="value-fill">{{ $member->present_address }}</div>
    </div>
    <div class="form-group">
      <label>স্থায়ী ঠিকানা:</label>
      <div class="value-fill">{{ $member->permanent_address ?? '-' }}</div>
    </div>
    <div class="grid-2">
      <div class="form-group">
        <label>মোবাইল নম্বর:</label>
        <div class="value-fill">{{ $member->phone }}</div>
      </div>
      <div class="form-group">
        <label>ই-মেইল:</label>
        <div class="value-fill">{{ $member->email ?? '-' }}</div>
      </div>
      <div class="form-group">
        <label>জরুরী যোগাযোগ (ব্যক্তি):</label>
        <div class="value-fill">{{ $member->emergency_contact_person ?? '-' }}</div>
      </div>
      <div class="form-group">
        <label>সম্পর্ক ও ফোন:</label>
        <div class="value-fill">{{ $member->emergency_contact_relation ? "({$member->emergency_contact_relation}) " : '' }}{{ $member->emergency_contact_phone ?? '-' }}</div>
      </div>
    </div>

    <!-- Section 3 -->
    <div class="section-title">৩. স্বাস্থ্য সংক্রান্ত তথ্য (Health & Fitness Details)</div>
    <div class="grid-3">
      <div class="form-group">
        <label>উচ্চতা:</label>
        <div class="value-fill">{{ $member->height ?? '-' }}</div>
      </div>
      <div class="form-group">
        <label>ওজন:</label>
        <div class="value-fill">{{ $member->weight ?? '-' }}</div>
      </div>
      <div class="form-group">
        <label>পূর্ব অভিজ্ঞতা:</label>
        <div class="value-fill">{{ $member->fitness_experience ?? '-' }}</div>
      </div>
    </div>
    <div class="form-group" style="margin-top: 4px;">
      <label>দীর্ঘমেয়াদী কোনো শারীরিক সমস্যা:</label>
      <div class="checkbox-group" style="margin-left: 6px;">
        <span class="checkbox-item"><span class="checkbox-box {{ !$member->has_medical_issue ? 'checked' : '' }}">{{ !$member->has_medical_issue ? '✓' : '' }}</span> না</span>
        <span class="checkbox-item"><span class="checkbox-box {{ $member->has_medical_issue ? 'checked' : '' }}">{{ $member->has_medical_issue ? '✓' : '' }}</span> হ্যাঁ (বিবরণ):</span>
      </div>
      <div class="value-fill" style="margin-left: 8px;">{{ $member->medical_issue_details ?? 'নাই' }}</div>
    </div>

    <!-- Section 4 -->
    <div class="section-title">৪. সদস্যপদের ধরন ও শিফট (Membership Type & Shift)</div>
    <div style="font-size: 13px; margin-bottom: 8px;">
      <strong>সদস্যপদের ধরন:</strong> 
      <span class="checkbox-item" style="margin-left: 8px;">
        <span class="checkbox-box checked">✓</span> <strong>স্থায়ী সদস্যপদ (Permanent Membership)</strong>
      </span>
    </div>
    <div style="font-size: 13px; margin-bottom: 8px;">
      <strong>পছন্দের সময় (শিফট):</strong>
      <span class="checkbox-group" style="display: inline-flex; margin-left: 8px;">
        <span class="checkbox-item"><span class="checkbox-box {{ $member->shift == 'morning' ? 'checked' : '' }}">{{ $member->shift == 'morning' ? '✓' : '' }}</span> সকাল (৬:০০ - ১০:০০)</span>
        <span class="checkbox-item"><span class="checkbox-box {{ $member->shift == 'ladies' ? 'checked' : '' }}">{{ $member->shift == 'ladies' ? '✓' : '' }}</span> দুপুর (লেডিস) (১২:০০ - ৪:০০)</span>
        <span class="checkbox-item"><span class="checkbox-box {{ $member->shift == 'evening' ? 'checked' : '' }}">{{ $member->shift == 'evening' ? '✓' : '' }}</span> বিকেল/সন্ধ্যা (৫:০০ - ১০:০০)</span>
        <span class="checkbox-item"><span class="checkbox-box {{ $member->shift == 'night' ? 'checked' : '' }}">{{ $member->shift == 'night' ? '✓' : '' }}</span> রাত্রি (১০:০০ - ১২:০০)</span>
      </span>
    </div>
    @if(!empty($member->activities))
    <div style="font-size: 13px; margin-bottom: 8px;">
      <strong>কার্যক্রম:</strong>
      <span class="checkbox-group" style="display: inline-flex; margin-left: 8px; flex-wrap: wrap;">
        @foreach(\App\Models\Member::ACTIVITIES as $ak => $al)
          <span class="checkbox-item"><span class="checkbox-box {{ in_array($ak, $member->activities ?? []) ? 'checked' : '' }}">{{ in_array($ak, $member->activities ?? []) ? '✓' : '' }}</span> {{ trim(preg_replace('/^\S+\s/u', '', $al)) }}</span>
        @endforeach
      </span>
    </div>
    @endif
    <div class="grid-2">
      <div class="form-group">
        <label>এককালীন সদস্যপদ ফি: ৳</label>
        <div class="value-fill">{{ $member->membership_fee > 0 ? number_format($member->membership_fee, 2) : 'বিনামূল্যে (Free)' }}</div>
      </div>
      <div class="form-group">
        <label>মোট প্রদানকৃত অর্থ: ৳</label>
        <div class="value-fill">{{ number_format($member->paid_amount, 2) }}</div>
      </div>
      <div class="form-group full-width">
        <label>(কথায়):</label>
        <div class="value-fill">{{ $member->paid_amount_words ?? 'এক হাজার টাকা মাত্র' }}</div>
      </div>
    </div>

    <!-- Section 5 -->
    <div class="section-title">৫. অঙ্গীকারনামা ও শর্তাবলী (Rules & Declaration)</div>
    <ol class="rules-list">
      <li>আমি অঙ্গীকার করিতেছি যে, ক্লাবের সমস্ত নিয়ম-কানুন ও শৃঙ্খলা সম্পূর্ণভাবে মেনে চলব।</li>
      <li>ব্যায়াম চলাকালীন নিজের অসাবধানতা বা শারীরিক অসুস্থতাজনিত কারণে কোনো দুর্ঘটনা ঘটলে ক্লাব কর্তৃপক্ষ দায়ী থাকবে না।</li>
      @if($member->membership_fee > 0)
      <li>স্থায়ী সদস্যপদের নিয়ম অনুযায়ী নির্ধারিত এককালীন ফি এবং নিয়মমাফিক রক্ষণাবেক্ষণ চার্জ (যদি থাকে) পরিশোধ করতে হবে।</li>
      @else
      <li>স্থায়ী সদস্যপদ বিনামূল্যে প্রদান করা হয়েছে; নিয়মমাফিক রক্ষণাবেক্ষণ চার্জ (যদি থাকে) ক্লাবের সিদ্ধান্ত অনুযায়ী প্রযোজ্য হবে।</li>
      @endif
      <li>ক্লাবের সরঞ্জাম ব্যবহারের পর যথাস্থানে গুছিয়ে রাখতে হবে এবং কোনো ক্ষতি সাধন করলে তার ক্ষতিপূরণ দিতে বাধ্য থাকিব।</li>
      <li>ক্লাবে শৃঙ্খলা বজায় রাখা এবং কোনো প্রকার অশালীন ও বৈষম্যমূলক আচরণ থেকে বিরত থাকা বাধ্যতামূলক।</li>
    </ol>

    <div class="consent-box">
      <div class="checkbox-group" style="flex-direction: column; gap: 4px;">
        <span class="checkbox-item"><span class="checkbox-box checked">✓</span> আমি নির্দেশনাগুলো পড়েছি ও বুঝেছি। / <em>I have read and understood the guidelines.</em></span>
        <span class="checkbox-item"><span class="checkbox-box checked">✓</span> আমি CF Club-এর সকল নিয়ম মেনে চলতে সম্মত। / <em>I agree to follow the club rules.</em></span>
      </div>
    </div>

    <!-- Signatures -->
    <div class="signatures">
      <div class="sig-line">
        <div style="font-weight: 700; color: #111827;">{{ $member->name_bn }}</div>
        আবেদনকারীর স্বাক্ষর ও তারিখ
      </div>
      <div class="sig-line">
        <div style="font-weight: 700; color: #059669;">{{ $member->approved_by ?? 'সিএফ ক্লাব কর্তৃপক্ষ' }}</div>
        কর্তৃপক্ষের স্বাক্ষর ও সিল
      </div>
    </div>

    <!-- Office Box -->
    <div class="office-box">
      <div class="office-title">শুধুমাত্র অফিস ব্যবহারের জন্য (For Office Use Only)</div>
      <div class="grid-3" style="font-size: 12px; margin-bottom: 6px;">
        <div><strong>সদস্য আইডি:</strong> {{ $member->member_id ?? 'CFC-PERM-___________' }}</div>
        <div><strong>ভর্তির তারিখ:</strong> {{ $member->approved_at ? $member->approved_at->format('d / m / Y') : '..... / ..... / ২০২...' }}</div>
        <div><strong>রশিদ নং:</strong> {{ $member->receipt_no ?? '_________________' }}</div>
      </div>
      <div class="grid-2" style="font-size: 12px;">
        <div><strong>অনুমোদনকারী:</strong> {{ $member->approved_by ?? '___________________________' }}</div>
        <div>
          <strong>স্ট্যাটাস:</strong> 
          [ <span style="font-weight:bold; color: #059669;">{{ in_array($member->status, ['verified', 'id_card_issued']) ? '✓' : ' ' }}</span> ] অনুমোদিত &nbsp;&nbsp;&nbsp; 
          [ <span style="font-weight:bold;">{{ $member->status == 'pending' ? '✓' : ' ' }}</span> ] অপেক্ষমাণ
        </div>
      </div>
    </div>

    <div class="footer-quote">
      “সুস্থ দেহ প্রশান্ত মন, কর্মব্যস্ত সুখী জীবন।” | ধন্যবাদান্তে — চন্দ্রিমা ফিটনেস ক্লাব (CF Club)
    </div>
  </div>

  <!-- PDF download: renders the form exactly as shown (Bangla text included) onto A4 pages -->
  <script src="https://cdn.jsdelivr.net/npm/html2pdf.js@0.10.1/dist/html2pdf.bundle.min.js"></script>
  <style>
    /* html2canvas draws letter-spaced text glyph by glyph, which breaks Bangla conjuncts (যুক্তাক্ষর) */
    .pdf-mode, .pdf-mode * { letter-spacing: normal !important; word-spacing: normal !important; font-variant-ligatures: normal !important; }
  </style>
  <script>
  function downloadPdf() {
    const btn = document.getElementById('pdfBtn');
    if (typeof html2pdf === 'undefined') { window.print(); return; } // library blocked: fall back to print → Save as PDF
    const original = btn.textContent;
    btn.disabled = true; btn.textContent = '⏳ তৈরি হচ্ছে...';
    const area = document.getElementById('printArea');
    area.classList.add('pdf-mode');
    html2pdf().set({
      margin: [12, 12, 12, 12],               // mm, all sides
      filename: @json('CF-Club-Application-' . $member->form_id . '.pdf'),
      image: { type: 'jpeg', quality: 0.95 },
      html2canvas: { scale: 2, useCORS: true, backgroundColor: '#ffffff' },
      jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
      pagebreak: { mode: ['css', 'legacy'], avoid: ['.section-title', '.form-group', '.grid-2', '.grid-3', 'tr', 'img', 'li', 'p', 'h3', 'h4'] }  // never cut a line of text across pages
    }).from(area).save().then(function () {
      area.classList.remove('pdf-mode');
      btn.disabled = false; btn.textContent = original;
    }).catch(function () {
      area.classList.remove('pdf-mode');
      btn.disabled = false; btn.textContent = original;
      window.print();
    });
  }
  </script>
  <style>
    /* While building the PDF: flat white page, no card shadow/border (margins come from the PDF) */
    .pdf-mode { box-shadow: none !important; border: none !important; border-radius: 0 !important; padding: 0 !important; width: 700px !important; max-width: 700px !important; box-sizing: border-box !important; }
    .pdf-mode img { max-width: 100%; }
  </style>
</body>
</html>
