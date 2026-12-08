@extends('layouts.admin')

@section('title', 'লগ - চন্দ্রিমা ফিটনেস ক্লাব Admin')

@section('content')
<style>
.lg-tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px}
.lg-tab{padding:9px 16px;border-radius:10px;border:1px solid var(--border-color,#e5e7eb);background:#fff;color:#334155;font-weight:600;text-decoration:none;font-size:14px}
.lg-tab.on{background:var(--primary,#059669);border-color:var(--primary,#059669);color:#fff}
.lg-bar{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:14px}
.lg-chip{font-size:12.5px;padding:5px 11px;border-radius:999px;text-decoration:none;font-weight:600;border:1px solid transparent}
.lv-ERROR,.lv-CRITICAL,.lv-ALERT,.lv-EMERGENCY{background:#fee2e2;color:#b91c1c}
.lv-WARNING{background:#fef3c7;color:#b45309}
.lv-INFO,.lv-NOTICE{background:#dbeafe;color:#1d4ed8}
.lv-DEBUG{background:#f1f5f9;color:#475569}
.lg-chip.on{border-color:currentColor;box-shadow:0 0 0 2px rgba(0,0,0,.06)}
.lg-row{border:1px solid var(--border-color,#e5e7eb);border-radius:12px;background:#fff;margin-bottom:10px;overflow:hidden}
.lg-row summary{list-style:none;cursor:pointer;padding:12px 14px;display:flex;gap:12px;align-items:flex-start}
.lg-row summary::-webkit-details-marker{display:none}
.lg-row summary:hover{background:#f8fafc}
.lg-time{font-size:12.5px;color:#64748b;white-space:nowrap;min-width:140px;font-variant-numeric:tabular-nums}
.lg-msg{flex:1;font-size:14px;color:#0f172a;word-break:break-word}
.lg-detail{margin:0;padding:12px 14px;background:#0f172a;color:#e2e8f0;font-size:12px;line-height:1.55;white-space:pre-wrap;word-break:break-word;max-height:420px;overflow:auto}
@media (max-width:640px){.lg-row summary{flex-wrap:wrap}.lg-time{min-width:0}}
</style>

<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 24px; color: var(--text-dark); margin-bottom: 4px;">📋 সিস্টেম লগ</h1>
        <p style="color: var(--text-muted); font-size: 14px;">সাইটের এরর এবং কেউ ভুল লগইন / নিষিদ্ধ পেজে ঢোকার / বট দিয়ে তথ্য নেওয়ার চেষ্টা করলে তা এখানে দেখা যাবে — নতুনগুলো আগে।</p>
    </div>
</div>

<div class="lg-tabs">
    @foreach($types as $key => $t)
        <a href="{{ route('admin.logs.index', ['type' => $key]) }}" class="lg-tab {{ $type === $key ? 'on' : '' }}">{{ $t['label'] }}</a>
    @endforeach
</div>

<div class="form-card" style="margin-top: 0;">
    <form method="GET" class="lg-bar">
        <input type="hidden" name="type" value="{{ $type }}">
        @if(count($files) > 1)
            <select name="file" class="input-control" style="width: auto;" onchange="this.form.submit()">
                @foreach($files as $f)
                    <option value="{{ $f }}" {{ $f === $file ? 'selected' : '' }}>{{ $f }}</option>
                @endforeach
            </select>
        @endif
        <input type="text" name="q" value="{{ request('q') }}" class="input-control" placeholder="খুঁজুন: IP, মোবাইল, মেসেজ..." style="flex: 1; min-width: 180px;">
        @if(request('level'))<input type="hidden" name="level" value="{{ request('level') }}">@endif
        <button class="btn btn-primary btn-sm">খুঁজুন</button>
        @if(request('q') || request('level'))
            <a href="{{ route('admin.logs.index', ['type' => $type, 'file' => $file]) }}" class="btn btn-secondary btn-sm">রিসেট</a>
        @endif
    </form>

    <div class="lg-bar">
        @foreach($levels as $lv)
            @if(($counts[$lv] ?? 0) > 0 || request('level') === strtolower($lv))
                <a href="{{ route('admin.logs.index', array_filter(['type' => $type, 'file' => $file, 'q' => request('q'), 'level' => request('level') === strtolower($lv) ? null : strtolower($lv)])) }}"
                   class="lg-chip lv-{{ $lv }} {{ request('level') === strtolower($lv) ? 'on' : '' }}">{{ $lv }} ({{ $counts[$lv] ?? 0 }})</a>
            @endif
        @endforeach
        <span style="margin-left: auto; font-size: 12.5px; color: var(--text-muted);">
            @if($file) {{ $file }} • {{ number_format($size / 1024, 1) }} KB @endif
        </span>
        @if($file && $size > 0)
            <form action="{{ route('admin.logs.clear') }}" method="POST" onsubmit="return confirm(@js($file . ' — এই লগ ফাইলটি খালি করবেন? পুরোনো লেখাগুলো আর দেখা যাবে না।'))">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <input type="hidden" name="file" value="{{ $file }}">
                <button class="btn btn-sm" style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;">🗑️ লগ খালি করুন</button>
            </form>
        @endif
    </div>

    @forelse($entries as $e)
        <details class="lg-row">
            <summary>
                <span class="lg-chip lv-{{ $e['level'] }}" style="flex-shrink: 0;">{{ $e['level'] }}</span>
                <span class="lg-time">{{ $e['time'] }}</span>
                <span class="lg-msg">{{ $e['message'] }}</span>
            </summary>
            @if($e['detail'] !== '')
                <pre class="lg-detail">{{ $e['detail'] }}</pre>
            @endif
        </details>
    @empty
        <div style="text-align: center; padding: 40px 10px; color: var(--text-muted);">
            {{ $type === 'security' ? '🛡️ কোনো সন্দেহজনক চেষ্টা পাওয়া যায়নি।' : '✅ কোনো এরর নেই।' }}
        </div>
    @endforelse

    <div style="margin-top: 14px;">{{ $entries->links() }}</div>
</div>
@endsection
