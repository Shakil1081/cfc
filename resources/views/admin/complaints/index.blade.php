@extends('layouts.admin')

@section('title', 'অভিযোগ ও মতামত ব্যবস্থাপনা - চন্দ্রিমা ফিটনেস ক্লাব Admin')

@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 24px; color: var(--text-dark); margin-bottom: 4px;">অভিযোগ ও পরামর্শ ব্যবস্থাপনা</h1>
        <p style="font-size: 13.5px; color: var(--text-muted);">ক্লাব সদস্য ও সাধারণের প্রেরিত অভিযোগ, সমস্যা ও পরামর্শ পর্যবেক্ষণ ও সমাধান</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-bottom: 24px; width: 100%;">
    <div class="stat-card">
        <div class="stat-icon" style="background: #e0e7ff; color: #4338ca;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </div>
        <div>
            <div class="stat-val">{{ $stats['total'] }}</div>
            <div class="stat-label">মোট অভিযোগ ও মতামত</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #fef3c7; color: #b45309;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
            <div class="stat-val">{{ $stats['pending'] }}</div>
            <div class="stat-label">অপেক্ষমাণ (Pending)</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #dbeafe; color: #1d4ed8;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <div>
            <div class="stat-val">{{ $stats['in_progress'] }}</div>
            <div class="stat-label">তদন্তাধীন (In Progress)</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #d1fae5; color: #065f46;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <div>
            <div class="stat-val">{{ $stats['resolved'] }}</div>
            <div class="stat-label">সমাধান সম্পন্ন (Resolved)</div>
        </div>
    </div>
</div>

<!-- Filters and Search -->
<div class="form-card" style="margin-top: 0; margin-bottom: 24px; padding: 18px 20px;">
    <form action="{{ route('admin.complaints.index') }}" method="GET" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
        
        <input type="text" name="search" class="input-control" placeholder="ট্র্যাকিং আইডি / নাম / ফোন / মেম্বার আইডি..." value="{{ request('search') }}" style="flex: 1; min-width: 220px;">

        <select name="status" class="input-control" style="width: 170px;" onchange="this.form.submit()">
            <option value="">সকল স্ট্যাটাস</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>অপেক্ষমাণ</option>
            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>তদন্তাধীন</option>
            <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>সমাধান সম্পন্ন</option>
            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>বাতিলকৃত</option>
        </select>

        <select name="category" class="input-control" style="width: 200px;" onchange="this.form.submit()">
            <option value="">সকল ক্যাটাগরি</option>
            <option value="equipment" {{ request('category') == 'equipment' ? 'selected' : '' }}>ব্যায়াম সরঞ্জাম ও যন্ত্রপাতি</option>
            <option value="environment" {{ request('category') == 'environment' ? 'selected' : '' }}>মাঠ, পরিবেশ ও পরিচ্ছন্নতা</option>
            <option value="shift_timing" {{ request('category') == 'shift_timing' ? 'selected' : '' }}>ক্লাব শিফট ও সময়সূচী</option>
            <option value="conduct" {{ request('category') == 'conduct' ? 'selected' : '' }}>শৃঙ্খলা ও আচরণবিধি</option>
            <option value="suggestion" {{ request('category') == 'suggestion' ? 'selected' : '' }}>উন্নয়নমূলক পরামর্শ</option>
            <option value="general" {{ request('category') == 'general' ? 'selected' : '' }}>সাধারণ বিষয়</option>
        </select>

        <button type="submit" class="btn btn-primary btn-sm">ফিল্টার</button>
        <a href="{{ route('admin.complaints.index') }}" class="btn btn-outline btn-sm">রিসেট</a>
    </form>
</div>

<!-- Complaints Table -->
<div class="form-card" style="margin-top: 0; margin-bottom: 24px; padding: 0; overflow: hidden;">
    <div style="overflow-x: auto;">
        <table class="table" style="margin: 0; width: 100%; font-size: 13.5px;">
            <thead>
                <tr>
                    <th>ট্র্যাকিং আইডি</th>
                    <th>অভিযোগকারী / সদস্য</th>
                    <th>ক্যাটাগরি</th>
                    <th>বিষয় (Subject)</th>
                    <th>তারিখ</th>
                    <th>স্ট্যাটাস</th>
                    <th style="text-align: right;">অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($complaints as $c)
                    <tr>
                        <td>
                            <strong style="color: var(--primary);">{{ $c->tracking_no }}</strong>
                            @if($c->attachment_path)
                                <span title="সংযুক্ত ফাইল রয়েছে" style="font-size: 11px; background: #e0f2fe; color: #0284c7; padding: 2px 6px; border-radius: 4px; margin-left: 4px;">ফাইল</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $c->name }}</strong>
                            <div style="font-size: 12px; color: var(--text-muted);">
                                {{ $c->phone }}
                                @if($c->member_id)
                                    • <span style="color: var(--primary); font-weight: 600;">ID: {{ $c->member_id }}</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-info" style="font-size: 11.5px;">{{ $c->category_label }}</span>
                        </td>
                        <td>
                            <strong>{{ Str::limit($c->subject, 40) }}</strong>
                            <div style="font-size: 12px; color: var(--text-muted);">{{ Str::limit($c->message, 50) }}</div>
                        </td>
                        <td>
                            {{ $c->created_at->format('d M, Y') }}
                            <div style="font-size: 11px; color: var(--text-muted);">{{ $c->created_at->format('h:i A') }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $c->status_badge['class'] }}" style="font-size: 12px;">
                                {{ $c->status_badge['label_bn'] }}
                            </span>
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <a href="{{ route('admin.complaints.show', $c->id) }}" class="btn btn-sm btn-primary" style="display: inline-flex; align-items: center; gap: 4px;">
                                দেখুন ও সমাধান
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 36px; color: var(--text-muted);">
                            কোনো অভিযোগ বা পরামর্শ পাওয়া যায়নি।
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($complaints->hasPages())
        <div style="padding: 16px; border-top: 1px solid var(--border-color);">
            {{ $complaints->links() }}
        </div>
    @endif
</div>
@endsection
