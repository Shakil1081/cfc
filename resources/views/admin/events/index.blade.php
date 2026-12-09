@extends('layouts.admin')

@section('title', 'ইভেন্ট ও তহবিল ব্যবস্থাপনা - চন্দ্রিমা ফিটনেস ক্লাব Admin')

@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 24px; color: var(--text-dark); margin-bottom: 4px;">ক্লাব ইভেন্ট ও তহবিল ব্যবস্থাপনা</h1>
        <p style="font-size: 13.5px; color: var(--text-muted);">ইভেন্ট তৈরি, তারিখ ও বাজেট নির্ধারণ এবং প্রাপ্ত তহবিল ও ট্রানজেকশন অনুমোদন</p>
    </div>
    
    <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        নতুন ইভেন্ট তৈরি করুন
    </a>
</div>

<!-- Stats Grid -->
<div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 24px; width: 100%;">
    <div class="stat-card">
        <div class="stat-icon" style="background: #e0e7ff; color: #4338ca;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <div>
            <div class="stat-val">{{ $stats['total_events'] }}</div>
            <div class="stat-label">মোট ইভেন্ট</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #d1fae5; color: #065f46;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <div>
            <div class="stat-val">৳ {{ number_format($stats['total_raised'], 0) }}</div>
            <div class="stat-label">মোট সংগৃহীত তহবিল (অনুমোদিত)</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #fef3c7; color: #b45309;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
            <div class="stat-val">{{ $stats['pending_verifications'] }}</div>
            <div class="stat-label">পেমেন্ট ভেরিফিকেশন অপেক্ষমাণ</div>
        </div>
    </div>
</div>

<!-- Events Table -->
<div class="form-card" style="margin-top: 0; margin-bottom: 24px; padding: 0; overflow: hidden;">
    <div style="overflow-x: auto;">
        <table class="table" style="margin: 0; width: 100%; font-size: 13.5px;">
            <thead>
                <tr>
                    <th>ইভেন্টের নাম</th>
                    <th>তারিখ ও স্থান</th>
                    <th>টার্গেট বাজেট</th>
                    <th>সংগৃহীত তহবিল</th>
                    <th>অগ্রগতি</th>
                    <th>স্ট্যাটাস</th>
                    <th style="text-align: right;">অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $ev)
                    <tr>
                        <td>
                            <strong>{{ $ev->title_bn }}</strong>
                            <div style="font-size: 11.5px; color: var(--text-muted);">
                                {{ $ev->title_en }} • <a href="{{ route('events.show', $ev->slug) }}" target="_blank" style="color: var(--primary);">পাবলিক পেজ ↗</a>
                            </div>
                        </td>
                        <td>
                            <strong>{{ $ev->event_date->format('d M, Y') }}</strong>
                            <div style="font-size: 12px; color: var(--text-muted);">{{ $ev->venue }}</div>
                        </td>
                        <td style="font-weight: 600;">৳ {{ number_format($ev->target_fund, 0) }}</td>
                        <td>
                            <strong style="color: #059669;">৳ {{ number_format($ev->raised_fund, 0) }}</strong>
                            @if($ev->pending_fund > 0)
                                <div style="font-size: 11px; color: #d97706;">+ ৳ {{ number_format($ev->pending_fund, 0) }} অপেক্ষমাণ</div>
                            @endif
                        </td>
                        <td style="min-width: 120px;">
                            <div style="font-size: 12px; font-weight: 700; margin-bottom: 4px;">{{ $ev->progress_percentage }}%</div>
                            <div style="background: #e2e8f0; border-radius: 6px; height: 6px; overflow: hidden;">
                                <div style="background: #059669; height: 100%; width: {{ $ev->progress_percentage }}%;"></div>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $ev->status_badge['class'] }}" style="font-size: 11.5px;">
                                {{ $ev->status_badge['label_bn'] }}
                            </span>
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <a href="{{ route('admin.events.donations', $ev->id) }}" class="btn btn-sm btn-primary" title="তহবিল ও দাতা তালিকা">
                                তহবিল ({{ $ev->donations_count }})
                            </a>
                            <a href="{{ route('admin.events.participants', $ev->id) }}" class="btn btn-sm btn-outline" title="অংশগ্রহণকারী (সদস্য ও অতিথি)">
                                অংশগ্রহণকারী ({{ $ev->participants_count ?? 0 }})
                            </a>
                            <a href="{{ route('admin.events.accounts', $ev->id) }}" class="btn btn-sm btn-outline" title="আয়-ব্যয়ের হিসাব">
                                আয়-ব্যয়
                            </a>
                            <a href="{{ route('admin.events.sponsors', $ev->id) }}" class="btn btn-sm btn-outline" title="স্পন্সর">
                                স্পন্সর
                            </a>
                            <a href="{{ route('admin.events.edit', $ev->id) }}" class="btn btn-sm btn-secondary" title="সম্পাদনা">
                                এডিট
                            </a>
                            @if(auth()->user()->isSuperAdmin())
                            <form action="{{ route('admin.events.destroy', $ev->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই ইভেন্টটি মুছে ফেলতে চান?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline" style="border-color: #f87171; color: #dc2626;">মুছুন</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 36px; color: var(--text-muted);">
                            কোনো ইভেন্ট পাওয়া যায়নি। উপরে 'নতুন ইভেন্ট তৈরি করুন' বাটনে ক্লিক করে ইভেন্ট যোগ করুন।
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($events->hasPages())
        <div style="padding: 16px; border-top: 1px solid var(--border-color);">
            {{ $events->links() }}
        </div>
    @endif
</div>
@endsection
