@extends('layouts.admin')

@section('title', "তহবিল ও দাতা তালিকা - {$event->title_bn}")

@section('content')
<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div>
        <a href="{{ route('admin.events.index') }}" style="color: var(--text-muted); font-size: 13.5px;">← ইভেন্ট তালিকায় ফিরে যান</a>
        <h1 style="font-size: 24px; color: var(--text-dark); margin-top: 4px;">{{ $event->title_bn }} — তহবিল ও দাতা তালিকা</h1>
    </div>

    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('cashBox').toggleAttribute('open')">
            + নগদ অনুদান যোগ করুন
        </button>
        <a href="{{ route('admin.events.participants', $event->id) }}" class="btn btn-outline btn-sm">অংশগ্রহণকারী</a>
        <a href="{{ route('admin.events.accounts', $event->id) }}" class="btn btn-outline btn-sm">
            আয়-ব্যয়ের হিসাব
        </a>
        <a href="{{ route('admin.events.donations.export', $event->id) }}" class="btn btn-outline btn-sm">
            ⬇ Excel (CSV) ডাউনলোড
        </a>
        <a href="{{ route('events.show', $event->slug) }}" target="_blank" class="btn btn-outline btn-sm">
            পাবলিক ইভেন্ট পেজ দেখুন ↗
        </a>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger" style="margin-bottom: 16px;">
        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
    </div>
@endif

<!-- Cash Donation Entry -->
<details id="cashBox" class="form-card" style="margin-top: 0; margin-bottom: 20px; padding: 16px 20px;" {{ $errors->any() ? 'open' : '' }}>
    <summary style="cursor: pointer; font-weight: 700; color: var(--primary-dark);">নগদ / হাতে সংগ্রহ করা অনুদান যোগ করুন (Cash Entry)</summary>
    <form action="{{ route('admin.events.donations.cash', $event->id) }}" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; margin-top: 14px; align-items: end;">
        @csrf
        <input type="text" name="donor_name" class="input-control" placeholder="দাতার নাম *" value="{{ old('donor_name') }}" required>
        <input type="tel" name="donor_phone" class="input-control" placeholder="মোবাইল নম্বর *" value="{{ old('donor_phone') }}" inputmode="numeric" required>
        <input type="text" name="member_id" class="input-control" placeholder="সদস্য আইডি (ঐচ্ছিক)" value="{{ old('member_id') }}">
        <input type="number" name="amount" class="input-control" placeholder="পরিমাণ ৳ *" value="{{ old('amount') }}" min="1" step="1" required>
        <input type="text" name="notes" class="input-control" placeholder="নোট (ঐচ্ছিক)" value="{{ old('notes') }}">
        <button type="submit" class="btn btn-primary btn-sm">সংরক্ষণ করুন</button>
    </form>
    <div style="font-size: 12px; color: var(--text-muted); margin-top: 8px;">নগদ অনুদান সরাসরি অনুমোদিত (Verified) হিসেবে সংরক্ষিত হবে এবং মানি রিসিট তৈরি হবে।</div>
</details>

<!-- Event Financial Summary Card -->
<div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 24px; width: 100%;">
    <div class="stat-card">
        <div class="stat-icon" style="background: #e0e7ff; color: #4338ca;">৳</div>
        <div>
            <div class="stat-val">৳ {{ number_format($event->target_fund, 0) }}</div>
            <div class="stat-label">টার্গেট বাজেট</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #d1fae5; color: #065f46;">✓</div>
        <div>
            <div class="stat-val" style="color: #059669;">৳ {{ number_format($event->donation_fund, 0) }}</div>
            <div class="stat-label">অনুমোদিত সংগৃহীত তহবিল ({{ $event->progress_percentage }}%)</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #fef3c7; color: #b45309;">⏳</div>
        <div>
            <div class="stat-val" style="color: #d97706;">৳ {{ number_format($event->pending_fund, 0) }}</div>
            <div class="stat-label">যাচাই অপেক্ষমাণ অর্থ</div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="form-card" style="margin-top: 0; margin-bottom: 20px; padding: 16px 20px;">
    <form action="{{ route('admin.events.donations', $event->id) }}" method="GET" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
        
        <input type="text" name="search" class="input-control" placeholder="রিসিট নং / দাতার নাম / মোবাইল / TrxID..." value="{{ request('search') }}" style="flex: 1; min-width: 220px;">

        <select name="status" class="input-control" style="width: 170px;" onchange="this.form.submit()">
            <option value="">সকল স্ট্যাটাস</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ অপেক্ষমাণ</option>
            <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>✓ অনুমোদিত (Verified)</option>
            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>✕ বাতিলকৃত</option>
        </select>

        <button type="submit" class="btn btn-primary btn-sm">ফিল্টার</button>
        <a href="{{ route('admin.events.donations', $event->id) }}" class="btn btn-outline btn-sm">রিসেট</a>
    </form>
</div>

<!-- Donations Table -->
<div class="form-card" style="margin-top: 0; margin-bottom: 24px; padding: 0; overflow: hidden;">
    <div style="overflow-x: auto;">
        <table class="table" style="margin: 0; width: 100%; font-size: 13.5px;">
            <thead>
                <tr>
                    <th>রিসিট নং</th>
                    <th>দাতার নাম ও মোবাইল</th>
                    <th>পরিমাণ</th>
                    <th>পেমেন্ট মেথড ও TrxID</th>
                    <th>তারিখ</th>
                    <th>স্ট্যাটাস অনুমোদন</th>
                    <th style="text-align: right;">রিসিট</th>
                </tr>
            </thead>
            <tbody>
                @forelse($donations as $d)
                    <tr>
                        <td>
                            <strong style="color: var(--primary);">{{ $d->receipt_no }}</strong>
                        </td>
                        <td>
                            <strong>{{ $d->donor_name }}</strong>
                            <div style="font-size: 12px; color: var(--text-muted);">
                                {{ $d->donor_phone }}
                                @if($d->member_id)
                                    • <span style="color: var(--primary); font-weight: 600;">ID: {{ $d->member_id }}</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <strong style="font-size: 15px; color: #065f46;">৳ {{ number_format($d->amount, 0) }}</strong>
                        </td>
                        <td>
                            <span style="background: {{ $d->method_badge['bg'] }}; color: {{ $d->method_badge['color'] }}; padding: 2px 6px; border-radius: 4px; font-size: 11px; font-weight: 700;">
                                {{ $d->method_badge['label'] }}
                            </span>
                            <div style="font-family: monospace; font-weight: 700; color: #1e293b; margin-top: 3px; font-size: 12.5px;">
                                {{ $d->transaction_id }}
                            </div>
                            @if($d->sender_number)
                                <div style="font-size: 11px; color: var(--text-muted);">Sender: {{ $d->sender_number }}</div>
                            @endif
                        </td>
                        <td>
                            {{ $d->created_at->format('d M, Y') }}
                            <div style="font-size: 11px; color: var(--text-muted);">{{ $d->created_at->format('h:i A') }}</div>
                        </td>
                        <td>
                            <form action="{{ route('admin.donations.status', $d->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <select name="status" onchange="this.form.submit()" style="padding: 4px 8px; border-radius: 20px; font-size: 12px; font-weight: 600; cursor: pointer; border: 1px solid var(--border-color); background: {{ $d->status_badge['bg'] }}; color: {{ $d->status_badge['color'] }};">
                                    <option value="pending" {{ $d->status == 'pending' ? 'selected' : '' }}>⏳ অপেক্ষমাণ</option>
                                    <option value="verified" {{ $d->status == 'verified' ? 'selected' : '' }}>✓ অনুমোদিত (Verified)</option>
                                    <option value="rejected" {{ $d->status == 'rejected' ? 'selected' : '' }}>✕ বাতিল</option>
                                </select>
                            </form>
                            @if($d->verified_by)
                                <div style="font-size: 10.5px; color: #059669; margin-top: 2px;">{{ $d->verified_by }}</div>
                            @endif
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <a href="{{ route('events.receipt', $d->receipt_no) }}" target="_blank" class="btn btn-sm btn-outline" style="font-size: 12px;">
                                মানি রিসিট ↗
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 36px; color: var(--text-muted);">
                            এই ইভেন্টে এখনও কোনো তহবিল বা অনুদান জমা পড়েনি।
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($donations->hasPages())
        <div style="padding: 16px; border-top: 1px solid var(--border-color);">
            {{ $donations->links() }}
        </div>
    @endif
</div>
@endsection
