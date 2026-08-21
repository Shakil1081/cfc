<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - অননুমোদিত অ্যাক্সেস | cPanel Setup</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Hind Siliguri', sans-serif; background: #f8fafc; color: #1e293b; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 32px; max-width: 480px; width: 100%; text-align: center; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
        .icon { font-size: 48px; margin-bottom: 12px; }
        h2 { color: #dc2626; margin-bottom: 8px; font-size: 22px; }
        p { color: #64748b; font-size: 14px; line-height: 1.5; margin-bottom: 20px; }
        input { width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; margin-bottom: 12px; }
        button { width: 100%; padding: 10px; background: #059669; color: #fff; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">🔒</div>
        <h2>নিরাপত্তা সতর্কতা: অননুমোদিত অ্যাক্সেস</h2>
        <p>cPanel ডিপ্লয়মেন্ট প্যানেল অ্যাক্সেস করতে সঠিক <code>CPANEL_SETUP_KEY</code> প্রবেশ করুন অথবা সুপার অ্যাডমিন হিসেবে লগইন করুন।</p>
        <form method="GET" action="{{ route('cpanel.dashboard') }}">
            <input type="password" name="key" placeholder="Setup Key লিখুন (ডিফল্ট: cfclub2026)" required>
            <button type="submit">প্যানেলে প্রবেশ করুন</button>
        </form>
    </div>
</body>
</html>
