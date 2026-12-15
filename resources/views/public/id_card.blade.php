<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="robots" content="noindex, nofollow">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ডিজিটাল আইডি কার্ড - {{ $member->member_id ?? $member->form_id }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    /* Print the card exactly as on screen: keep header colours, gradients and the photo border */
    *, *::before, *::after { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; color-adjust: exact !important; }
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Hind Siliguri', 'Outfit', sans-serif;
      background: #f1f5f9;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 30px 16px;
    }

    .cards-wrap {
      display: flex;
      gap: 30px;
      flex-wrap: wrap;
      justify-content: center;
      margin-bottom: 24px;
    }

    /* ID Card Dimensions: Standard CR80 vertical / badge */
    .id-card {
      width: 320px;
      height: 500px;
      background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      position: relative;
      border: 1px solid #e2e8f0;
    }

    /* Front Side */
    .card-header {
      background: linear-gradient(135deg, #064e3b 0%, #047857 100%);
      color: #fff;
      padding: 16px 14px;
      text-align: center;
      border-bottom: 4px solid #f59e0b;
    }

    .card-header h2 {
      font-size: 21px;
      font-weight: 800;
      margin-bottom: 2px;
      letter-spacing: 0.5px;
    }

    .card-header span {
      font-size: 10.5px;
      color: #a7f3d0;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .card-body {
      padding: 16px 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      flex: 1;
      text-align: center;
    }

    .avatar-wrap {
      width: 96px;
      height: 110px;
      border-radius: 8px;
      border: 3px solid #059669;
      box-shadow: 0 4px 10px rgba(5, 150, 105, 0.2);
      overflow: hidden;
      margin-bottom: 12px;
      background: #ecfdf5;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 32px;
    }

    .avatar-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .member-name {
      font-size: 18px;
      font-weight: 700;
      color: #0f172a;
      line-height: 1.2;
    }

    .member-name-en {
      font-size: 12.5px;
      font-weight: 600;
      color: #64748b;
      margin-bottom: 10px;
    }

    .id-pill {
      background: #059669;
      color: #fff;
      font-size: 12px;
      font-weight: 700;
      padding: 3px 14px;
      border-radius: 50px;
      letter-spacing: 0.5px;
      margin-bottom: 14px;
      font-family: 'Outfit', sans-serif;
    }

    .info-list {
      width: 100%;
      text-align: left;
      font-size: 12px;
      display: flex;
      flex-direction: column;
      gap: 5px;
      border-top: 1px dashed #cbd5e1;
      padding-top: 10px;
    }

    .info-row {
      display: flex;
      justify-content: space-between;
    }

    .info-row span {
      color: #64748b;
    }

    .info-row strong {
      color: #1e293b;
    }

    .card-footer {
      background: #f8fafc;
      border-top: 1px solid #e2e8f0;
      padding: 8px;
      text-align: center;
      font-size: 10px;
      color: #64748b;
      font-weight: 600;
    }

    /* Back Side */
    .back-body {
      padding: 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      height: 100%;
    }

    .terms-title {
      font-size: 13px;
      font-weight: 700;
      color: #047857;
      border-bottom: 1px solid #cbd5e1;
      padding-bottom: 4px;
      margin-bottom: 8px;
    }

    .terms-items {
      font-size: 10.5px;
      color: #475569;
      list-style-type: square;
      padding-left: 14px;
      display: flex;
      flex-direction: column;
      gap: 6px;
      text-align: left;
    }

    .qr-mock {
      width: 70px;
      height: 70px;
      background: #0f172a;
      margin: 12px auto 6px auto;
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 8px;
      text-align: center;
      padding: 4px;
    }

    .btn-bar {
      display: flex;
      gap: 12px;
    }

    .btn {
      padding: 10px 20px;
      font-size: 14px;
      font-weight: 600;
      border-radius: 6px;
      border: none;
      cursor: pointer;
      text-decoration: none;
      font-family: inherit;
    }

    .btn-primary {
      background: #059669;
      color: #fff;
    }

    .btn-secondary {
      background: #e2e8f0;
      color: #1e293b;
    }

    @media print {
      body {
        background: none;
        padding: 0;
      }
      .btn-bar {
        display: none !important;
      }
      .id-card {
        box-shadow: none;
        border: 1px solid #ccc;
        page-break-inside: avoid;
        break-inside: avoid;
      }
    }
    @page { margin: 10mm; }
  </style>
  @include('partials.favicon')
</head>
<body>

  <div class="cards-wrap">
    
    <!-- CARD FRONT -->
    <div class="id-card">
      <div class="card-header">
        <h2>{{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }}</h2>
        <span>{{ strtoupper(setting('site_name_en', 'Chandrima Fitness Club')) }}</span>
      </div>

      <div class="card-body">
        <div class="avatar-wrap" style="display: flex; align-items: center; justify-content: center;">
          @if($member->photo_path)
            <img src="{{ $member->photo_url }}" alt="Photo">
          @else
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          @endif
        </div>

        <div class="member-name">{{ $member->name_bn }}</div>
        <div class="member-name-en">{{ $member->name_en }}</div>
        
        <div class="id-pill">{{ $member->member_id ?? $member->form_id }}</div>

        <div class="info-list">
          <div class="info-row">
            <span>শিফট (Shift):</span>
            <strong>{{ $member->shift_label }}</strong>
          </div>
          <div class="info-row">
            <span>রক্তের গ্রুপ (Blood):</span>
            <strong style="color: #dc2626;">{{ $member->blood_group ?? 'N/A' }}</strong>
          </div>
          <div class="info-row">
            <span>জরুরী ফোন:</span>
            <strong>{{ $member->emergency_contact_phone ?? $member->phone }}</strong>
          </div>
          <div class="info-row">
            <span>সদস্যপদ:</span>
            <strong>স্থায়ী সদস্য (Permanent)</strong>
          </div>
        </div>
      </div>

      <div class="card-footer">
        “সুস্থ দেহ প্রশান্ত মন, কর্মব্যস্ত সুখী জীবন”
      </div>
    </div>

    <!-- CARD BACK -->
    <div class="id-card">
      <div class="card-header" style="padding: 10px;">
        <h2 style="font-size: 17px; margin-bottom: 1px;">{{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }}</h2>
        <span>জরুরী নির্দেশনা ও শর্তাবলী</span>
      </div>

      <div class="back-body">
        <div>
          <div class="terms-title">কার্ড ব্যবহারের নিয়মাবলী:</div>
          <ul class="terms-items">
            <li>এই কার্ডটি ক্লাবে প্রবেশের সময় ট্রেইনার বা দায়িত্বপ্রাপ্ত ব্যক্তিকে প্রদর্শন করতে হবে।</li>
            <li>আইডি কার্ড সম্পূর্ণ ব্যক্তিগত এবং অহস্তান্তরযোগ্য।</li>
            <li>কার্ড হারিয়ে গেলে অবিলম্বে কর্তৃপক্ষকে অবগত করতে হবে।</li>
            <li>ক্লাবের শান্তি-শৃঙ্খলা রক্ষা করা প্রত্যেক সদস্যের অবশ্য পালনীয় কর্তব্য।</li>
          </ul>
        </div>

        <div style="text-align: center; margin: 8px 0 6px 0;">
          <div style="display: inline-block; padding: 4px; background: #ffffff; border: 1.5px solid #cbd5e1; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode(route('id.card', $member->member_id ?? $member->form_id)) }}" alt="QR Code" style="width: 72px; height: 72px; display: block;">
          </div>
          <div style="font-size: 10px; font-weight: 700; color: #0f172a; margin-top: 3px; letter-spacing: 0.5px;">
            {{ $member->member_id ?? $member->form_id }}
          </div>
          <div style="font-size: 9px; color: #64748b; text-align: center; margin-top: 2px;">
            অনুমোদনকারী: {{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }} কার্যনির্বাহী পরিষদ<br>
            গ্রীন সিটি, মোহাম্মদপুর, ঢাকা-১২০৭
          </div>
        </div>

        <div style="border-top: 1px solid #cbd5e1; padding-top: 6px; display: flex; justify-content: space-between; align-items: flex-end; font-size: 9px; color: #475569;">
          <span>ইস্যুর তারিখ: {{ $member->approved_at ? $member->approved_at->format('d/m/Y') : date('d/m/Y') }}</span>
          <span style="font-weight: 700; color: #059669;">কর্তৃপক্ষের স্বাক্ষর</span>
        </div>
      </div>
    </div>

  </div>

  <div class="btn-bar">
    <button class="btn btn-primary" onclick="window.print()" style="display: inline-flex; align-items: center; gap: 6px;">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
      প্রিন্ট করুন (Print ID Card)
    </button>
    <button type="button" class="btn" id="cardShareBtn" onclick="shareCard()" style="background: #25D366; color: #fff; display: inline-flex; align-items: center; gap: 6px;">
      📲 ছবি হিসেবে WhatsApp এ পাঠান
    </button>
    <a href="{{ route('home') }}" class="btn btn-secondary">
      মূল পাতায় ফিরে যান
    </a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
  <script>
  // Card → PNG image. Phones: opens the share sheet (pick WhatsApp, then the member).
  // Computers (or if sharing is blocked): downloads the image and opens the member's WhatsApp chat to attach it.
  var cardFileName = @js('CFC-ID-' . ($member->member_id ?? $member->form_id) . '.png');
  var cardWaNum = @js(preg_match('/^01[3-9]\d{8}$/', (string) $member->phone) ? '88' . $member->phone : '');
  var cardText = @js('আসসালামু আলাইকুম ' . ($member->name_bn ?: $member->name_en) . ', আপনার চন্দ্রিমা ফিটনেস ক্লাব আইডি কার্ড।');
  var cardBlobPromise = null;
  function makeCardBlob() {
    // made once, in advance, so the tap goes straight to sharing (phones only allow sharing right after a tap)
    if (!cardBlobPromise) {
      cardBlobPromise = (document.fonts ? document.fonts.ready : Promise.resolve())
        .then(function () { return html2canvas(document.querySelector('.cards-wrap'), { scale: 3, useCORS: true, backgroundColor: '#ffffff' }); })
        .then(function (c) { return new Promise(function (r) { c.toBlob(r, 'image/png'); }); });
      cardBlobPromise.catch(function () { cardBlobPromise = null; });
    }
    return cardBlobPromise;
  }
  window.addEventListener('load', function () { setTimeout(makeCardBlob, 400); });

  function downloadAndOpenChat(blob) {
    var a = document.createElement('a');
    a.href = URL.createObjectURL(blob); a.download = cardFileName; a.click();
    setTimeout(function () { URL.revokeObjectURL(a.href); }, 4000);
    if (cardWaNum) window.open('https://wa.me/' + cardWaNum + '?text=' + encodeURIComponent(cardText), '_blank');
    alert('কার্ডের ছবি ডাউনলোড হয়েছে। WhatsApp চ্যাটে 📎 চেপে ছবিটি যুক্ত করুন।');
  }

  async function shareCard() {
    var btn = document.getElementById('cardShareBtn'), label = btn.innerHTML;
    btn.disabled = true; btn.innerHTML = '⏳ ছবি তৈরি হচ্ছে...';
    var blob;
    try {
      blob = await makeCardBlob();
      var file = new File([blob], cardFileName, { type: 'image/png' });
      if (navigator.canShare && navigator.canShare({ files: [file] })) {
        try {
          await navigator.share({ files: [file], text: cardText });
        } catch (e) {
          if (e && e.name === 'NotAllowedError') downloadAndOpenChat(blob); // sharing blocked: fall back
          else if (!e || e.name !== 'AbortError') throw e;
        }
      } else {
        downloadAndOpenChat(blob);
      }
    } catch (e) {
      alert('ছবি তৈরি করা যায়নি। আবার চেষ্টা করুন।');
    }
    btn.disabled = false; btn.innerHTML = label;
  }
  </script>

</body>
</html>
