<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="robots" content="noindex, nofollow">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>মানি রিসিট - {{ $donation->receipt_no }} ({{ $donation->donor_name }})</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #059669;
      --primary-dark: #064e3b;
      --border: #cbd5e1;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Hind Siliguri', 'Outfit', sans-serif;
      background-color: #f1f5f9;
      color: #1e293b;
      padding: 30px 16px;
      line-height: 1.5;
    }

    .receipt-container {
      max-width: 680px;
      margin: 0 auto;
      background: #ffffff;
      padding: 36px 40px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      border: 2px solid #059669;
      position: relative;
    }

    .btn-bar {
      max-width: 680px;
      margin: 0 auto 16px auto;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
    }

    .btn {
      padding: 9px 18px;
      font-size: 13.5px;
      font-weight: 600;
      border-radius: 6px;
      border: none;
      cursor: pointer;
      text-decoration: none;
      font-family: inherit;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .btn-primary {
      background: #059669;
      color: #fff;
    }

    .btn-secondary {
      background: #e2e8f0;
      color: #334155;
    }

    .receipt-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid #059669;
      padding-bottom: 16px;
      margin-bottom: 18px;
    }

    .receipt-title-badge {
      background: #059669;
      color: #fff;
      text-align: center;
      padding: 6px;
      font-size: 16px;
      font-weight: 700;
      border-radius: 6px;
      margin-bottom: 18px;
      letter-spacing: 0.5px;
    }

    .table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 18px;
      font-size: 13.5px;
    }

    .table td, .table th {
      padding: 8px 12px;
      border: 1px solid #e2e8f0;
    }

    .table th {
      background: #f8fafc;
      text-align: left;
      font-weight: 600;
      color: #475569;
      width: 32%;
    }

    .amount-highlight {
      background: #ecfdf5;
      border: 1.5px solid #a7f3d0;
      border-radius: 8px;
      padding: 14px 18px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 22px;
    }

    @media print {
      body {
        background: none;
        padding: 0;
      }
      .btn-bar {
        display: none !important;
      }
      .receipt-container {
        box-shadow: none;
        border: 2px solid #059669;
      }
    }
  </style>
  @include('partials.favicon')
</head>
<body>

  <div class="btn-bar">
    <a href="{{ route('events.show', $donation->event->slug) }}" class="btn btn-secondary">← ইভেন্টে ফিরুন</a>
    <button class="btn btn-primary" onclick="window.print()">🖨️ মানি রিসিট প্রিন্ট করুন</button>
  </div>

  <div class="receipt-container">
    
    <!-- Receipt Header -->
    <div class="receipt-header">
      <div>
        <h1 style="font-size: 22px; color: #064e3b; margin-bottom: 2px;">চন্দ্রিমা ফিটনেস ক্লাব</h1>
        <h2 style="font-size: 13px; color: #059669; font-weight: 700; letter-spacing: 0.5px;">{{ strtoupper(setting('site_name_en', 'Chandrima Fitness Club')) }}</h2>
        <div style="font-size: 11.5px; color: #64748b;">এভিনিউ-০১, গ্রীন সিটি, মোহাম্মদপুর, ঢাকা-১২০৭</div>
      </div>

      <!-- QR Code for instant verify -->
      <div style="text-align: center;">
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode(route('events.receipt', $donation->receipt_no)) }}" alt="QR Code" style="width: 70px; height: 70px; display: block; border: 1px solid #cbd5e1; padding: 2px; border-radius: 4px;">
        <span style="font-size: 8.5px; color: #64748b; font-weight: 600; display: block; margin-top: 2px;">অনলাইন ভেরিফিকেশন</span>
      </div>
    </div>

    <!-- Title Badge -->
    <div class="receipt-title-badge">
      অফিসিয়াল মানি রিসিট / ইভেন্ট অনুদান প্রমাণক
    </div>

    <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 14px; padding: 0 4px;">
      <div>রিসিট নম্বর: <strong style="color: #064e3b;">{{ $donation->receipt_no }}</strong></div>
      <div>তারিখ: <strong>{{ $donation->created_at->format('d/m/Y (h:i A)') }}</strong></div>
    </div>

    <!-- Details Table -->
    <table class="table">
      <tr>
        <th>ইভেন্টের নাম:</th>
        <td><strong>{{ $donation->event->title_bn }}</strong></td>
      </tr>
      <tr>
        <th>অনুদানকারী / সদস্য:</th>
        <td>
          <strong>{{ $donation->donor_name }}</strong>
          @if($donation->member_id)
            <span style="color: #059669; font-weight: 600; margin-left: 6px;">(আইডি: {{ $donation->member_id }})</span>
          @endif
        </td>
      </tr>
      <tr>
        <th>মোবাইল নম্বর:</th>
        <td>{{ $canSeeFull ? $donation->donor_phone : substr($donation->donor_phone, 0, 3) . '*****' . substr($donation->donor_phone, -3) }}</td>
      </tr>
      <tr>
        <th>পেমেন্ট মেথড:</th>
        <td>
          <span style="background: {{ $donation->method_badge['bg'] }}; color: {{ $donation->method_badge['color'] }}; padding: 2px 8px; border-radius: 4px; font-size: 11.5px; font-weight: 700;">
            {{ $donation->method_badge['label'] }}
          </span>
        </td>
      </tr>
      <tr>
        <th>ট্রানজেকশন আইডি (TrxID):</th>
        <td><strong style="font-family: monospace; font-size: 14.5px; color: #0f172a; letter-spacing: 0.5px;">{{ $donation->transaction_id }}</strong></td>
      </tr>
      @if($donation->sender_number)
        <tr>
          <th>প্রেরক নম্বর (Sender):</th>
          <td>{{ $canSeeFull ? $donation->sender_number : substr($donation->sender_number, 0, 3) . '*****' . substr($donation->sender_number, -3) }}</td>
        </tr>
      @endif
      <tr>
        <th>ভেরিফিকেশন স্ট্যাটাস:</th>
        <td>
          @if($donation->status === 'verified')
            <strong style="color: #059669;">✓ অনুমোদিত ও তহবিল জমা হয়েছে</strong>
          @elseif($donation->status === 'pending')
            <strong style="color: #b45309;">⏳ অপেক্ষমাণ (অ্যাডমিন ভেরিফিকেশন সাপেক্ষ)</strong>
          @else
            <strong style="color: #dc2626;">✕ বাতিলকৃত</strong>
          @endif
        </td>
      </tr>
    </table>

    <!-- Amount Block -->
    <div class="amount-highlight">
      <div>
        <div style="font-size: 12px; color: #047857;">প্রাপ্ত অনুদানের পরিমাণ:</div>
        <div style="font-size: 24px; font-weight: 800; color: #064e3b;">৳ {{ number_format($donation->amount, 2) }}</div>
      </div>
      <div style="text-align: right; font-size: 13px; color: #047857;">
        ইভেন্ট ও ক্লাব তহবিলে আপনার অবদানের জন্য ধন্যবাদ!
      </div>
    </div>

    <!-- Signatures and Footer -->
    <div style="margin-top: 36px; display: flex; justify-content: space-between; align-items: flex-end; font-size: 11.5px; color: #64748b; border-top: 1px solid #e2e8f0; padding-top: 14px;">
      <div>
        প্রিন্ট সময়: {{ date('d/m/Y h:i A') }}<br>
        সিএফ ক্লাব কার্যনির্বাহী পরিষদ
      </div>
      <div style="text-align: center;">
        <div style="font-weight: 700; color: #064e3b; margin-top: 6px;">অনুমোদিত স্বাক্ষর (Seal & Signature)</div>
      </div>
    </div>

  </div>

</body>
</html>
