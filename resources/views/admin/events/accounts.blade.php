@extends('layouts.admin')

@section('title', "আয়-ব্যয়ের হিসাব - {$event->title_bn}")

@section('content')
@php
    $collection = $event->raised_fund;
    $cost = $expenses->sum('amount');
    $balance = $collection - $cost;
    $canDelete = auth()->user()->isAdmin() || auth()->user()->isSuperAdmin();
@endphp

<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div>
        <a href="{{ route('admin.events.index') }}" style="color: var(--text-muted); font-size: 13.5px;">← ইভেন্ট তালিকায় ফিরে যান</a>
        <h1 style="font-size: 24px; color: var(--text-dark); margin-top: 4px;">{{ $event->title_bn }} — আয়-ব্যয়ের হিসাব</h1>
        <div style="font-size: 13px; color: var(--text-muted);">{{ $event->event_date->format('d M, Y') }} • {{ $event->venue }}</div>
    </div>
    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <a href="{{ route('admin.events.donations', $event->id) }}" class="btn btn-outline btn-sm">দাতা তালিকা</a>
        <a href="{{ route('admin.events.participants', $event->id) }}" class="btn btn-outline btn-sm">অংশগ্রহণকারী</a>
        <a href="{{ route('admin.events.sponsors', $event->id) }}" class="btn btn-outline btn-sm">স্পন্সর</a>
        <a href="{{ route('admin.events.report', $event->id) }}" class="btn btn-primary btn-sm">📑 রিপোর্ট PDF</a>
        <a href="{{ route('admin.events.accounts.export', $event->id) }}" class="btn btn-outline btn-sm">⬇ হিসাব Excel (CSV)</a>
        <button type="button" class="btn btn-outline btn-sm" onclick="window.print()">🖨 প্রিন্ট</button>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger" style="margin-bottom: 16px;">
        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
    </div>
@endif

<!-- Summary -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="stat-card">
        <div class="stat-icon" style="background: #e0e7ff; color: #4338ca;">🎯</div>
        <div><div class="stat-val">৳ {{ number_format($event->target_fund, 0) }}</div><div class="stat-label">টার্গেট বাজেট</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #d1fae5; color: #065f46;">↓</div>
        <div><div class="stat-val" style="color: #059669;">৳ {{ number_format($collection, 0) }}</div><div class="stat-label">মোট আয় (অনুদান + স্পন্সর)</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #fee2e2; color: #b91c1c;">↑</div>
        <div><div class="stat-val" style="color: #b91c1c;">৳ {{ number_format($cost, 0) }}</div><div class="stat-label">মোট ব্যয় ({{ $expenses->count() }}টি খরচ)</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: {{ $balance >= 0 ? '#dbeafe' : '#fee2e2' }}; color: {{ $balance >= 0 ? '#1d4ed8' : '#b91c1c' }};">=</div>
        <div>
            <div class="stat-val" style="color: {{ $balance >= 0 ? '#1d4ed8' : '#b91c1c' }};">৳ {{ number_format(abs($balance), 0) }}</div>
            <div class="stat-label">{{ $balance >= 0 ? 'অবশিষ্ট (Balance)' : 'ঘাটতি (Deficit)' }}</div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 24px;">
    <!-- Collection by method -->
    <div class="form-card" style="margin: 0; padding: 18px 20px;">
        <h3 style="font-size: 16px; margin-bottom: 10px; color: var(--primary-dark);">আয়ের উৎস</h3>
        <div style="display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px dashed var(--border-color); font-size: 14px;">
            <span><a href="{{ route('admin.events.sponsors', $event->id) }}" style="color: var(--primary);">স্পন্সরশিপ (প্রাপ্ত)</a></span>
            <strong>৳ {{ number_format($event->sponsor_fund, 0) }}</strong>
        </div>
        @if($event->sponsor_promised > 0)
            <div style="font-size: 12.5px; color: #d97706; padding: 2px 0 6px;">+ ৳ {{ number_format($event->sponsor_promised, 0) }} স্পন্সরশিপ প্রতিশ্রুত, এখনও পাওয়া যায়নি (হিসাবে ধরা হয়নি)</div>
        @endif
        <div style="font-size: 12.5px; color: var(--text-muted); margin-top: 8px;">অনুদান — পেমেন্ট মাধ্যম অনুযায়ী:</div>
        @forelse($byMethod as $m)
            <div style="display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px dashed var(--border-color); font-size: 14px;">
                <span>{{ strtoupper($m->payment_method) }} <span style="color: var(--text-muted); font-size: 12px;">({{ $m->cnt }} জন)</span></span>
                <strong>৳ {{ number_format($m->total, 0) }}</strong>
            </div>
        @empty
            <div style="color: var(--text-muted); font-size: 13.5px;">এখনও কোনো অনুমোদিত সংগ্রহ নেই।</div>
        @endforelse
        @if($event->pending_fund > 0)
            <div style="font-size: 12.5px; color: #d97706; margin-top: 8px;">+ ৳ {{ number_format($event->pending_fund, 0) }} যাচাই অপেক্ষমাণ (হিসাবে ধরা হয়নি)</div>
        @endif
    </div>

    <!-- Cost by category -->
    <div class="form-card" style="margin: 0; padding: 18px 20px;">
        <h3 style="font-size: 16px; margin-bottom: 10px; color: var(--primary-dark);">ব্যয়: খাত অনুযায়ী</h3>
        @forelse($byCategory as $cat => $sum)
            @php $pct = $cost > 0 ? round($sum / $cost * 100) : 0; @endphp
            <div style="padding: 5px 0; font-size: 14px;">
                <div style="display: flex; justify-content: space-between;">
                    <span>{{ \App\Models\EventExpense::CATEGORIES[$cat] ?? $cat }}</span>
                    <strong>৳ {{ number_format($sum, 0) }} <span style="color: var(--text-muted); font-size: 12px; font-weight: 400;">({{ $pct }}%)</span></strong>
                </div>
                <div style="background: #e2e8f0; border-radius: 6px; height: 6px; overflow: hidden; margin-top: 3px;">
                    <div style="background: #ef4444; height: 100%; width: {{ $pct }}%;"></div>
                </div>
            </div>
        @empty
            <div style="color: var(--text-muted); font-size: 13.5px;">এখনও কোনো খরচ যোগ করা হয়নি।</div>
        @endforelse
    </div>
</div>

<!-- Add expense -->
<div class="form-card" style="margin-top: 0; margin-bottom: 24px; padding: 18px 20px;">
    <h3 style="font-size: 16px; margin-bottom: 12px; color: var(--primary-dark);">+ নতুন খরচ যোগ করুন</h3>
    <form action="{{ route('admin.events.expenses.store', $event->id) }}" method="POST" enctype="multipart/form-data"
          style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; align-items: end;">
        @csrf
        <input type="text" name="title" class="input-control" placeholder="খরচের বিবরণ * (যেমন: মেডেল ৫০টি)" value="{{ old('title') }}" required>
        <select name="category" class="input-control" required>
            @foreach(\App\Models\EventExpense::CATEGORIES as $key => $label)
                <option value="{{ $key }}" {{ old('category') == $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <input type="number" name="amount" class="input-control" placeholder="টাকা ৳ *" min="1" step="1" value="{{ old('amount') }}" required>
        <input type="date" name="expense_date" class="input-control" value="{{ old('expense_date', date('Y-m-d')) }}" required>
        <input type="text" name="paid_to" class="input-control" placeholder="কাকে দেওয়া হয়েছে (দোকান)" value="{{ old('paid_to') }}">
        <input type="text" name="notes" class="input-control" placeholder="নোট (ঐচ্ছিক)" value="{{ old('notes') }}">
        <div>
            <label style="font-size: 12px; color: var(--text-muted);">বিল / মেমোর ছবি (ঐচ্ছিক)</label>
            <input type="file" name="voucher" class="input-control" accept="image/*,application/pdf" style="padding: 6px;">
        </div>
        <button type="submit" class="btn btn-primary btn-sm">খরচ সংরক্ষণ করুন</button>
    </form>
</div>

<!-- Expense list -->
<div class="form-card" style="margin-top: 0; padding: 0; overflow: hidden;">
    <div style="overflow-x: auto;">
        <table class="table" style="margin: 0; width: 100%; font-size: 13.5px;">
            <thead>
                <tr>
                    <th>তারিখ</th><th>বিবরণ</th><th>খাত</th><th>কাকে</th>
                    <th style="text-align: right;">টাকা</th><th>বিল</th><th>যোগ করেছেন</th><th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $e)
                    <tr>
                        <td style="white-space: nowrap;">{{ $e->expense_date->format('d M, Y') }}</td>
                        <td>
                            <strong>{{ $e->title }}</strong>
                            @if($e->notes)<div style="font-size: 12px; color: var(--text-muted);">{{ $e->notes }}</div>@endif
                        </td>
                        <td>{{ $e->category_label }}</td>
                        <td>{{ $e->paid_to ?? '-' }}</td>
                        <td style="text-align: right; font-weight: 700; color: #b91c1c;">৳ {{ number_format($e->amount, 0) }}</td>
                        <td>
                            @if($e->voucher_path)
                                <a href="{{ storage_asset($e->voucher_path) }}" target="_blank" style="color: var(--primary);">দেখুন ↗</a>
                            @else - @endif
                        </td>
                        <td style="font-size: 12px;">{{ $e->added_by }}</td>
                        <td style="text-align: right;">
                            @if($canDelete)
                                @if(auth()->user()->isSuperAdmin())
                                <form action="{{ route('admin.events.expenses.destroy', $e->id) }}" method="POST" onsubmit="return confirm('এই খরচটি মুছে ফেলতে চান?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline" style="color: #b91c1c; font-size: 12px;">মুছুন</button>
                                </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align: center; padding: 30px; color: var(--text-muted);">এখনও কোনো খরচ যোগ করা হয়নি।</td></tr>
                @endforelse
            </tbody>
            @if($expenses->isNotEmpty())
                <tfoot>
                    <tr style="background: #f8fafc;">
                        <td colspan="4" style="text-align: right; font-weight: 700;">মোট ব্যয়</td>
                        <td style="text-align: right; font-weight: 800; color: #b91c1c;">৳ {{ number_format($cost, 0) }}</td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
