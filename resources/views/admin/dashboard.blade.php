@extends('layouts.admin')

@section('title', 'ড্যাশবোর্ড - চন্দ্রিমা ফিটনেস ক্লাব Admin')

@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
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
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 28px;">
    
    <!-- Shift Distribution -->
    <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; box-shadow: var(--shadow-sm);">
        <h3 style="font-size: 16px; margin-bottom: 16px; color: var(--text-dark);">🕒 শিফট অনুযায়ী সদস্য বণ্টন</h3>
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; text-align: center;">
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
    <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; box-shadow: var(--shadow-sm);">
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
<div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; box-shadow: var(--shadow-sm);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <h3 style="font-size: 17px; color: var(--text-dark);">📋 সাম্প্রতিক সদস্য আবেদনসমূহ</h3>
        <a href="{{ route('admin.members.index') }}" style="font-size: 13.5px; font-weight: 600;">সবগুলো দেখুন →</a>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ফরম / সদস্য আইডি</th>
                    <th>নাম (বাংলা ও English)</th>
                    <th>মোবাইল নম্বর</th>
                    <th>শিফট</th>
                    <th>রক্তের গ্রুপ</th>
                    <th>স্ট্যাটাস</th>
                    <th>তারিখ</th>
                    <th style="text-align: right;">একশন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentMembers as $m)
                    <tr>
                        <td>
                            <strong>{{ $m->form_id }}</strong>
                            @if($m->member_id)
                                <br><span style="font-size: 11px; color: var(--primary); font-weight: bold;">{{ $m->member_id }}</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $m->name_bn }}</strong>
                            <div style="font-size: 12px; color: var(--text-muted);">{{ $m->name_en }}</div>
                        </td>
                        <td>{{ $m->phone }}</td>
                        <td><span class="badge badge-secondary">{{ $m->shift_label }}</span></td>
                        <td><strong style="color: #b91c1c;">{{ $m->blood_group ?? '-' }}</strong></td>
                        <td>
                            <span class="badge {{ $m->status_badge['class'] }}">
                                {{ $m->status_badge['label_bn'] }}
                            </span>
                        </td>
                        <td style="font-size: 12.5px; color: var(--text-muted);">
                            {{ $m->created_at->format('d/m/Y') }}
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <a href="{{ route('admin.members.show', $m->admin_key) }}" class="btn btn-sm btn-outline">বিস্তারিত</a>
                            <a href="{{ route('print.form', $m->form_id) }}" target="_blank" class="btn btn-sm btn-secondary" title="প্রিন্ট ফরম">🖨️</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 24px; color: var(--text-muted);">কোনো আবেদন পাওয়া যায়নি।</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
