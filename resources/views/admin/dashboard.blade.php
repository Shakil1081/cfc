@extends('layouts.admin')

@section('title', 'ড্যাশবোর্ড - চন্দ্রিমা ফিটনেস ক্লাব Admin')

@section('content')
<style>
@media (max-width: 760px) {
  .db-head { flex-wrap: wrap; gap: 10px; margin-bottom: 16px !important; }
  .db-head h1 { font-size: 20px !important; }
  .db-head .btn { padding: 6px 12px !important; font-size: 12.5px !important; border-radius: 20px !important; }
  .stat-grid { gap: 10px !important; margin-bottom: 16px !important; }
  .stat-card { padding: 12px !important; gap: 10px !important; }
  .stat-card .stat-icon { width: 38px !important; height: 38px !important; font-size: 17px !important; flex-shrink: 0; }
  .stat-card .stat-val { font-size: 21px !important; }
  .stat-card .stat-label { font-size: 11.5px !important; line-height: 1.3; }
  .db-row { grid-template-columns: 1fr !important; gap: 14px !important; margin-bottom: 16px !important; }
  .db-box { padding: 14px !important; }
  .db-shifts { grid-template-columns: 1fr 1fr !important; gap: 10px !important; }
  .db-shifts > div { padding: 12px 8px !important; }
  .db-shifts > div > div:nth-child(2) { font-size: 20px !important; white-space: nowrap; }
  /* recent applications: one card per person */
  .db-recent thead { display: none; }
  .db-recent, .db-recent tbody { display: block; min-width: 0 !important; width: 100%; }
  .db-recent tr { display: flex; flex-wrap: wrap; align-items: center; gap: 4px 8px; border: 1px solid var(--border-color); border-radius: 12px; padding: 10px 12px; margin-bottom: 10px; }
  .db-recent td { display: block; padding: 0 !important; border: 0 !important; font-size: 12.5px; }
  .db-recent .r-nm { order: 1; flex: 1 1 0; min-width: 0; font-size: 14px; } .db-recent .r-ac { order: 2; flex-shrink: 0; }
  .db-recent .r-ac summary.btn { padding: 5px 10px !important; font-size: 12px !important; }
  .db-recent .r-id { order: 3; flex-basis: 100%; }
  .db-recent .r-mo { order: 4; } .db-recent .r-bl { order: 6; } .db-recent .r-st { order: 7; }
  .db-recent tr:has(td[colspan]) { display: block; }
}
</style>
<div class="db-head" style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 style="font-size: 24px; color: var(--text-dark); margin-bottom: 4px;">অ্যাডমিন ড্যাশবোর্ড</h1>
        <p style="color: var(--text-muted); font-size: 14px;">চন্দ্রিমা ফিটনেস ক্লাব (CF Club) সদস্য ও রেজিস্ট্রেশন সারসংক্ষেপ</p>
    </div>
    <div style="display: flex; gap: 10px;">
        @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('admin.export.csv') }}" class="btn btn-outline btn-sm">📥 CSV ডাউনলোড</a>
        @endif
        <a href="{{ route('admin.members.index') }}" class="btn btn-primary btn-sm">👥 সকল সদস্য তালিকা</a>
    </div>
</div>

<!-- Statistics Cards -->
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: #ecfdf5; color: #059669;">👥</div>
        <div>
            <div class="stat-val">{{ $stats['total'] }}</div>
            <div class="stat-label">মোট সদস্য আবেদন</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #fef3c7; color: #d97706;">⏳</div>
        <div>
            <div class="stat-val">{{ $stats['pending'] }}</div>
            <div class="stat-label">অপেক্ষমাণ আবেদন (Pending)</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #dbeafe; color: #2563eb;">✓</div>
        <div>
            <div class="stat-val">{{ $stats['verified'] }}</div>
            <div class="stat-label">তথ্য যাচাইকৃত (Verified)</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #d1fae5; color: #065f46;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="18" rx="2"/><circle cx="8" cy="10" r="2"/><line x1="15" y1="9" x2="19" y2="9"/><line x1="15" y1="13" x2="19" y2="13"/><line x1="6" y1="17" x2="18" y2="17"/></svg>
        </div>
        <div>
            <div class="stat-val">{{ $stats['id_issued'] }}</div>
            <div class="stat-label">আইডি কার্ড ইস্যু সম্পন্ন</div>
        </div>
    </div>
</div>

<!-- Shift & Fund Statistics Row -->
<div class="db-row" style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 28px;">
    
    <!-- Shift Distribution -->
    <div class="db-box" style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; box-shadow: var(--shadow-sm);">
        <h3 style="font-size: 16px; margin-bottom: 16px; color: var(--text-dark);">🕒 শিফট অনুযায়ী সদস্য বণ্টন</h3>
        <div class="db-shifts" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; text-align: center;">
            <div style="background: #f8fafc; padding: 16px; border-radius: var(--radius-md); border-top: 3px solid #059669;">
                <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 4px;">🌅 সকালের শিফট</div>
                <div style="font-size: 22px; font-weight: 800; color: #059669;">{{ $stats['morning_count'] }} জন</div>
                <span style="font-size: 11px; color: #64748b;">০৬:০০ - ১০:০০</span>
            </div>

            <div style="background: #f8fafc; padding: 16px; border-radius: var(--radius-md); border-top: 3px solid #db2777;">
                <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 4px;">☀️ দুপুর (লেডিস)</div>
                <div style="font-size: 22px; font-weight: 800; color: #db2777;">{{ $stats['ladies_count'] }} জন</div>
                <span style="font-size: 11px; color: #64748b;">১২:০০ - ০৪:০০</span>
            </div>

            <div style="background: #f8fafc; padding: 16px; border-radius: var(--radius-md); border-top: 3px solid #7c3aed;">
                <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 4px;">🌆 বিকাল/সন্ধ্যা</div>
                <div style="font-size: 22px; font-weight: 800; color: #7c3aed;">{{ $stats['evening_count'] }} জন</div>
                <span style="font-size: 11px; color: #64748b;">০৫:০০ - ১০:০০</span>
            </div>

            <div style="background: #f8fafc; padding: 16px; border-radius: var(--radius-md); border-top: 3px solid #1e3a8a;">
                <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 4px;">🌙 রাত্রি</div>
                <div style="font-size: 22px; font-weight: 800; color: #1e3a8a;">{{ $stats['night_count'] ?? 0 }} জন</div>
                <span style="font-size: 11px; color: #64748b;">{{ setting('shift_night', '১০:০০ - ১২:০০') }}</span>
            </div>
        </div>
    </div>

    <!-- Financial Summary -->
    <div class="db-box" style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; box-shadow: var(--shadow-sm);">
        <h3 style="font-size: 16px; margin-bottom: 14px; color: var(--text-dark);">💰 আদায়কৃত মোট ফি</h3>
        <div style="font-size: 32px; font-weight: 800; color: var(--primary); margin-bottom: 8px;">
            ৳ {{ number_format($stats['total_funds'], 2) }}
        </div>
        <p style="font-size: 13px; color: var(--text-muted);">
            স্থায়ী সদস্যপদ ও ক্লাব রক্ষণাবেক্ষণ তহবিল বাবদ সংগৃহীত মোট অর্থ।
        </p>
    </div>

</div>

<!-- Recent Applications Table -->
<div class="db-box" style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; box-shadow: var(--shadow-sm);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 10px; flex-wrap: wrap;">
        <h3 style="font-size: 17px; color: var(--text-dark);">📋 সাম্প্রতিক সদস্য আবেদনসমূহ</h3>
        <a href="{{ route('admin.members.index') }}" style="font-size: 13.5px; font-weight: 600;">সবগুলো দেখুন →</a>
    </div>

    <div class="table-responsive">
        <table class="data-table db-recent">
            <thead>
                <tr>
                    <th>ফরম / সদস্য আইডি</th>
                    <th>নাম (বাংলা ও English)</th>
                    <th>মোবাইল নম্বর</th>
                    <th>রক্তের গ্রুপ</th>
                    <th>স্ট্যাটাস</th>
                    <th style="text-align: right;">একশন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentMembers as $m)
                    <tr>
                        <td class="r-id">
                            <strong>{{ $m->form_id }}</strong>
                            @if($m->member_id)
                                <br><span style="font-size: 11px; color: var(--primary); font-weight: bold;">{{ $m->member_id }}</span>
                            @endif
                        </td>
                        <td class="r-nm">
                            <strong>{{ $m->name_bn }}</strong>
                            <div style="font-size: 12px; color: var(--text-muted);">{{ $m->name_en }}</div>
                        </td>
                        <td class="r-mo">📞 {{ $m->phone }}</td>
                        <td class="r-bl"><strong style="color: #b91c1c;">{{ $m->blood_group ?? '-' }}</strong></td>
                        <td class="r-st">
                            <span class="badge {{ $m->status_badge['class'] }}">
                                {{ $m->status_badge['label_bn'] }}
                            </span>
                        </td>
                        <td class="r-ac" style="text-align: right; white-space: nowrap;">
                            @php $waNum = preg_match('/^01[3-9]\d{8}$/', (string) $m->phone) ? '88' . $m->phone : null; @endphp
                            <details class="act-dd">
                                <summary class="btn btn-sm btn-outline">অ্যাকশন ▾</summary>
                                <div class="act-menu">
                                    <a href="{{ route('admin.members.show', $m->admin_key) }}">👁️ বিস্তারিত</a>
                                    <a href="{{ route('admin.members.edit', $m->admin_key) }}">✏️ সম্পাদনা</a>
                                    <a href="{{ route('print.form', $m->form_id) }}" target="_blank">🖨️ ফরম প্রিন্ট</a>
                                    @if($m->member_id)
                                        <a href="{{ route('id.card', $m->member_id) }}" target="_blank">🪪 আইডি কার্ড</a>
                                    @endif
                                    <a href="tel:{{ $m->phone }}">📞 কল করুন</a>
                                    @if($waNum)
                                        <a href="https://wa.me/{{ $waNum }}?text={{ rawurlencode('আসসালামু আলাইকুম ' . ($m->name_bn ?: $m->name_en) . ",
") }}" target="_blank" rel="noopener" style="color: #15803d;">💬 WhatsApp মেসেজ</a>
                                    @endif
                                    @if($m->status === 'pending')
                                        <form action="{{ route('admin.members.status', $m->admin_key) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="verified">
                                            <button type="submit" style="color: #047857; font-weight: 700;">✓ যাচাই করে অনুমোদন</button>
                                        </form>
                                    @endif
                                </div>
                            </details>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 24px; color: var(--text-muted);">কোনো আবেদন পাওয়া যায়নি।</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@include('partials.action-dropdown')
@endsection
