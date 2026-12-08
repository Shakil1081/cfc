<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cPanel Deployment & Maintenance Manager - CF Club</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #059669;
            --primary-dark: #047857;
            --bg: #f1f5f9;
            --card-bg: #ffffff;
            --border: #cbd5e1;
            --text-dark: #0f172a;
            --text-muted: #64748b;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Hind Siliguri', sans-serif; background: var(--bg); color: var(--text-dark); padding: 30px 16px; line-height: 1.5; }
        .container { max-width: 860px; margin: 0 auto; }
        .header { background: #064e3b; color: #fff; padding: 24px 30px; border-radius: 12px 12px 0 0; display: flex; justify-content: space-between; align-items: center; }
        .card { background: var(--card-bg); border: 1px solid var(--border); border-top: none; border-radius: 0 0 12px 12px; padding: 30px; box-shadow: 0 4px 16px rgba(0,0,0,0.05); }
        .alert { padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 14.5px; white-space: pre-line; }
        .alert-success { background: #d1fae5; border: 1px solid #6ee7b7; color: #065f46; }
        .alert-danger { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px; }
        .status-box { background: #f8fafc; border: 1px solid var(--border); border-radius: 8px; padding: 16px; font-size: 14px; }
        .status-box strong { display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 4px; text-transform: uppercase; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 700; }
        .badge-green { background: #d1fae5; color: #065f46; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .actions-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-top: 20px; }
        .action-card { border: 1.5px solid var(--border); border-radius: 10px; padding: 18px; background: #fafafa; display: flex; flex-direction: column; justify-content: space-between; }
        .action-card h3 { font-size: 16px; color: var(--text-dark); margin-bottom: 6px; }
        .action-card p { font-size: 12.5px; color: var(--text-muted); margin-bottom: 14px; flex: 1; }
        .btn { display: inline-block; width: 100%; text-align: center; padding: 10px 14px; border-radius: 6px; font-weight: 600; font-size: 14px; border: none; cursor: pointer; text-decoration: none; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-warning { background: #d97706; color: #fff; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-outline { background: #fff; border: 1px solid var(--border); color: var(--text-dark); }
    </style>
  @include('partials.favicon')
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h1 style="font-size: 22px;">🛠️ CF Club cPanel Deployment Manager</h1>
            <p style="font-size: 13px; opacity: 0.85;">ক্লিকের মাধ্যমে ডাটাবেজ সেটআপ, স্টোরেজ লিংক ও ক্যাশ ম্যানেজমেন্ট</p>
        </div>
        <div>
            <a href="{{ route('home') }}" class="btn btn-outline" style="font-size: 12px; padding: 6px 12px; background: rgba(255,255,255,0.2); color: #fff; border: none;">ওয়েবসাইটে যান ↗</a>
        </div>
    </div>

    <div class="card">
        @if (session('success'))
            <div class="alert alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                ⚠️ {{ session('error') }}
            </div>
        @endif

        <!-- Server & Database Health Status -->
        <h2 style="font-size: 16px; color: var(--text-dark); margin-bottom: 12px;">📊 সার্ভার ও সিস্টেম হেলথ স্ট্যাটাস</h2>
        
        <div class="grid-2">
            <div class="status-box">
                <strong>PHP ভার্সন</strong>
                <span>{{ phpversion() }} (PHP 8.2+ রিকমেন্ডেড)</span>
            </div>

            <div class="status-box">
                <strong>ডাটাবেজ সংযোগ (Database Connection)</strong>
                @if($dbConnected)
                    <span class="badge badge-green">✓ সংযুক্ত (Connected: {{ config('database.default') }})</span>
                @else
                    <span class="badge badge-red">✕ সংযোগ বিচ্ছিন্ন (ত্রুটি: {{ $dbError }})</span>
                @endif
            </div>

            <div class="status-box">
                <strong>স্টোরেজ লিংক (Storage Symlink for Photos)</strong>
                @if($storageLinked)
                    <span class="badge badge-green">✓ তৈরি আছে (Linked)</span>
                @else
                    <span class="badge badge-red">✕ তৈরি নেই (Storage Link Missing)</span>
                @endif
            </div>

            <div class="status-box">
                <strong>ফোল্ডার পারমিশন (Storage & Cache Writable)</strong>
                @if($storageWritable && $bootstrapWritable)
                    <span class="badge badge-green">✓ সঠিক আছে (Writable)</span>
                @else
                    <span class="badge badge-red">✕ পারমিশন সমস্যা (chmod 775 / 755 প্রয়োজন)</span>
                @endif
            </div>
        </div>

        <!-- Deployment Actions -->
        <h2 style="font-size: 16px; color: var(--text-dark); margin-bottom: 12px; margin-top: 10px;">⚡ এক-ক্লিক ইনস্টলেশন ও রক্ষণাবেক্ষণ</h2>

        <div class="actions-grid">
            <!-- Action 1: Migration -->
            <div class="action-card">
                <div>
                    <h3>1. ডাটাবেজ মাইগ্রেশন</h3>
                    <p>ডাটাবেজের সকল টেবিল তৈরি করতে এটি চালান (<code>php artisan migrate --force</code>)।</p>
                </div>
                <form method="POST" action="{{ route('cpanel.migrate', ['key' => $key]) }}" onsubmit="return confirm('আপনি কি নিশ্চিত যে ডাটাবেজ মাইগ্রেশন চালাতে চান?')">
                    @csrf
                    <button type="submit" class="btn btn-primary">🚀 মাইগ্রেশন চালান</button>
                </form>
            </div>

            <!-- Action 2: Storage Link -->
            <div class="action-card">
                <div>
                    <h3>2. স্টোরেজ লিংক তৈরি</h3>
                    <p>সদস্যদের প্রোফাইল ছবি ও ডকুমেন্ট ওয়েবসাইটে প্রদর্শনের জন্য স্টোরেজ লিংক তৈরি করুন।</p>
                </div>
                <form method="POST" action="{{ route('cpanel.storage-link', ['key' => $key]) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">📁 স্টোরেজ লিংক করুন</button>
                </form>
            </div>

            <!-- Action 3: Database Seeder -->
            <div class="action-card">
                <div>
                    <h3>3. ডিফল্ট ডাটা ও অ্যাডমিন সিড</h3>
                    <p>সুপার অ্যাডমিন অ্যাকাউন্ট ও প্রাথমিক কমিটি/নমুনা ডাটা লোড করুন।</p>
                </div>
                <form method="POST" action="{{ route('cpanel.seed', ['key' => $key]) }}" onsubmit="return confirm('রোল ও প্রাথমিক তথ্য সেট করতে চান? (বিদ্যমান অ্যাকাউন্ট ও পাসওয়ার্ড পরিবর্তন হবে না)')">
                    @csrf
                    <button type="submit" class="btn btn-warning">🌱 ডাটাবেজ সিড চালান</button>
                </form>
            </div>

            <!-- Action 4: Cache & Optimize -->
            <div class="action-card">
                <div>
                    <h3>4. ক্যাশ পরিষ্কার ও অপটিমাইজ</h3>
                    <p>কনফিগ, রাউট ও ভিউ ক্যাশ ক্লিয়ার করে ওয়েবসাইট দ্রুতগতির করতে অপটিমাইজ করুন।</p>
                </div>
                <form method="POST" action="{{ route('cpanel.optimize', ['key' => $key]) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">⚡ ক্যাশ অপটিমাইজ করুন</button>
                </form>
            </div>
        </div>

        <!-- Pending migrations -->
        <div style="margin-top: 24px; padding: 14px 18px; border-radius: 8px; font-size: 13.5px; {{ count($pendingMigrations) ? 'background:#fee2e2;border:1px solid #fca5a5;color:#991b1b;' : 'background:#d1fae5;border:1px solid #a7f3d0;color:#065f46;' }}">
            @if(count($pendingMigrations))
                <strong>⚠ {{ count($pendingMigrations) }}টি ডাটাবেস আপডেট বাকি আছে — উপরে "মাইগ্রেশন" চালান:</strong>
                <ul style="margin: 6px 0 0 18px;">@foreach($pendingMigrations as $pm)<li><code>{{ $pm }}</code></li>@endforeach</ul>
            @else
                <strong>✓ সব ডাটাবেস আপডেট (migration) সম্পন্ন।</strong>
            @endif
        </div>

        <!-- Last error from the log -->
        <div style="margin-top: 16px; padding: 14px 18px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
            <strong>🐞 সর্বশেষ এরর (Last error)</strong>
            @if($lastError)
                <span style="color: #64748b;"> — {{ $lastError['time'] }} • {{ $lastError['file'] }}</span>
                <pre style="margin-top: 8px; white-space: pre-wrap; word-break: break-word; background: #0f172a; color: #e2e8f0; padding: 12px; border-radius: 6px; font-size: 12px; max-height: 360px; overflow: auto;">{{ $lastError['text'] }}</pre>
                <div style="color: #64748b;">এই লেখাটি কপি করে ডেভেলপারকে পাঠান।</div>
            @else
                <div style="color: #64748b; margin-top: 4px;">কোনো এরর পাওয়া যায়নি।</div>
            @endif
        </div>

        <div style="margin-top: 30px; padding: 14px 18px; background: #fef3c7; border: 1px solid #fde68a; border-radius: 8px; font-size: 13px; color: #92400e;">
            🔒 <strong>নিরাপত্তা টিপস:</strong> ডিপ্লয়মেন্ট ও ইনস্টলেশন সম্পন্ন করার পর <code>.env</code> ফাইলে <code>APP_DEBUG=false</code> করে দিন এবং প্রয়োজনে <code>CPANEL_SETUP_KEY</code> পরিবর্তন বা মুছে নিন।
        </div>
    </div>
</div>

</body>
</html>
