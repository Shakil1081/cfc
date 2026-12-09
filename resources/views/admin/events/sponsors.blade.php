@extends('layouts.admin')

@section('title', "স্পন্সর - {$event->title_bn}")

@section('content')
@php
    $tiers = \App\Models\EventSponsor::TIERS;
    $received = $sponsors->where('payment_status', 'received')->sum('amount');
    $promised = $sponsors->where('payment_status', 'promised')->sum('amount');
    $canDelete = auth()->user()->isAdmin() || auth()->user()->isSuperAdmin();
    $f = $editing; // sponsor being edited, or null for a new one
@endphp

<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div>
        <a href="{{ route('admin.events.index') }}" style="color: var(--text-muted); font-size: 13.5px;">← ইভেন্ট তালিকায় ফিরে যান</a>
        <h1 style="font-size: 24px; color: var(--text-dark); margin-top: 4px;">{{ $event->title_bn }} — স্পন্সর</h1>
    </div>
    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <a href="{{ route('admin.events.participants', $event->id) }}" class="btn btn-outline btn-sm">অংশগ্রহণকারী</a>
        <a href="{{ route('admin.events.accounts', $event->id) }}" class="btn btn-outline btn-sm">আয়-ব্যয়ের হিসাব</a>
        <a href="{{ route('events.show', $event->slug) }}" target="_blank" class="btn btn-outline btn-sm">পাবলিক পেজ ↗</a>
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
        <div class="stat-icon" style="background: #ede9fe; color: #7c3aed;">★</div>
        <div><div class="stat-val">{{ $sponsors->count() }}</div><div class="stat-label">মোট স্পন্সর</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #d1fae5; color: #065f46;">✓</div>
        <div><div class="stat-val" style="color: #059669;">৳ {{ number_format($received, 0) }}</div><div class="stat-label">প্রাপ্ত স্পন্সরশিপ (আয়ে যোগ হয়েছে)</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #fef3c7; color: #b45309;">⏳</div>
        <div><div class="stat-val" style="color: #d97706;">৳ {{ number_format($promised, 0) }}</div><div class="stat-label">প্রতিশ্রুত, এখনও পাওয়া যায়নি</div></div>
    </div>
</div>

<!-- Add / Edit form -->
<div class="form-card" style="margin-top: 0; margin-bottom: 24px; padding: 18px 20px;" id="sponsorForm">
    <h3 style="font-size: 16px; margin-bottom: 12px; color: var(--primary-dark);">
        {{ $f ? "স্পন্সর সম্পাদনা: {$f->name}" : '+ নতুন স্পন্সর যোগ করুন' }}
    </h3>
    <form action="{{ $f ? route('admin.events.sponsors.update', $f->id) : route('admin.events.sponsors.store', $event->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($f) @method('PUT') @endif

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 12px; align-items: end;">
            <div>
                <label class="input-label">স্পন্সরের নাম *</label>
                <input type="text" name="name" class="input-control" value="{{ old('name', $f->name ?? '') }}" placeholder="প্রতিষ্ঠান বা ব্যক্তির নাম" required>
            </div>
            <div>
                <label class="input-label">স্পন্সর লেভেল *</label>
                <select name="tier" class="input-control">
                    @foreach($tiers as $key => [$label])
                        <option value="{{ $key }}" {{ old('tier', $f->tier ?? 'supporter') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="input-label">টাকার পরিমাণ ৳</label>
                <input type="number" name="amount" class="input-control" min="0" step="1" value="{{ old('amount', isset($f) ? (int) $f->amount : '') }}" placeholder="0">
            </div>
            <div>
                <label class="input-label">পণ্য/সেবা সহায়তা</label>
                <input type="text" name="in_kind" class="input-control" value="{{ old('in_kind', $f->in_kind ?? '') }}" placeholder="যেমন: ২০০ বোতল পানি">
            </div>
            <div>
                <label class="input-label">টাকা পাওয়া গেছে?</label>
                <select name="payment_status" class="input-control">
                    <option value="promised" {{ old('payment_status', $f->payment_status ?? 'promised') == 'promised' ? 'selected' : '' }}>⏳ প্রতিশ্রুত (Promised)</option>
                    <option value="received" {{ old('payment_status', $f->payment_status ?? '') == 'received' ? 'selected' : '' }}>✓ পাওয়া গেছে (Received)</option>
                </select>
            </div>
            <div>
                <label class="input-label">প্রাপ্তির তারিখ</label>
                <input type="date" name="received_date" class="input-control" value="{{ old('received_date', optional($f->received_date ?? null)->format('Y-m-d')) }}">
            </div>
            <div>
                <label class="input-label">যোগাযোগকারী ব্যক্তি</label>
                <input type="text" name="contact_person" class="input-control" value="{{ old('contact_person', $f->contact_person ?? '') }}">
            </div>
            <div>
                <label class="input-label">যোগাযোগ নম্বর</label>
                <input type="tel" name="contact_phone" class="input-control" value="{{ old('contact_phone', $f->contact_phone ?? '') }}" placeholder="01XXXXXXXXX">
            </div>
            <div>
                <label class="input-label">ওয়েবসাইট / ফেসবুক পেজ</label>
                <input type="url" name="website" class="input-control" value="{{ old('website', $f->website ?? '') }}" placeholder="https://...">
            </div>
            <div>
                <label class="input-label">লোগো {{ $f && $f->logo_path ? '(বদলাতে নতুন দিন)' : '' }}</label>
                <input type="file" name="logo" class="input-control" accept="image/*" style="padding: 6px;">
            </div>
            <div>
                <label class="input-label">ক্রম (ছোট সংখ্যা আগে)</label>
                <input type="number" name="sort_order" class="input-control" min="0" max="999" value="{{ old('sort_order', $f->sort_order ?? 0) }}">
            </div>
            <div>
                <label class="input-label">নোট</label>
                <input type="text" name="notes" class="input-control" value="{{ old('notes', $f->notes ?? '') }}" placeholder="যেমন: ব্যানারে লোগো দিতে হবে">
            </div>
        </div>

        <div style="display: flex; gap: 16px; align-items: center; margin-top: 14px; flex-wrap: wrap;">
            <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                <input type="checkbox" name="show_public" value="1" {{ old('show_public', $f->show_public ?? true) ? 'checked' : '' }} style="width: 18px; height: 18px;">
                <span style="font-weight: 600; font-size: 14px;">পাবলিক ইভেন্ট পেজে লোগো ও নাম দেখাবে</span>
            </label>
            <button type="submit" class="btn btn-primary btn-sm">{{ $f ? 'আপডেট করুন' : 'স্পন্সর যোগ করুন' }}</button>
            @if($f)
                <a href="{{ route('admin.events.sponsors', $event->id) }}" class="btn btn-outline btn-sm">বাতিল</a>
            @endif
        </div>
        <div style="font-size: 12px; color: var(--text-muted); margin-top: 8px;">
            শুধু "পাওয়া গেছে" চিহ্নিত স্পন্সরশিপের টাকা ইভেন্টের আয় ও ব্যালেন্সে যোগ হয়।
        </div>
    </form>
</div>

<!-- Sponsor list -->
<div class="form-card" style="margin-top: 0; padding: 0; overflow: hidden;">
    <div style="overflow-x: auto;">
        <table class="table" style="margin: 0; width: 100%; font-size: 13.5px;">
            <thead>
                <tr><th>লোগো</th><th>স্পন্সর</th><th>লেভেল</th><th style="text-align: right;">টাকা</th><th>স্ট্যাটাস</th><th>যোগাযোগ</th><th>পাবলিক</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($sponsors as $sp)
                    <tr>
                        <td style="width: 70px;">
                            @if($sp->logo_path)
                                <img src="{{ storage_asset($sp->logo_path) }}" alt="" style="max-width: 60px; max-height: 40px; object-fit: contain;">
                            @else <span style="color: var(--text-muted);">-</span> @endif
                        </td>
                        <td>
                            <strong>{{ $sp->name }}</strong>
                            @if($sp->in_kind)<div style="font-size: 12px; color: var(--text-muted);">{{ $sp->in_kind }}</div>@endif
                            @if($sp->notes)<div style="font-size: 11.5px; color: var(--text-muted); font-style: italic;">{{ $sp->notes }}</div>@endif
                        </td>
                        <td><span style="color: {{ $sp->tier_color }}; font-weight: 700; font-size: 12.5px;">{{ $sp->tier_label }}</span></td>
                        <td style="text-align: right; font-weight: 700;">৳ {{ number_format($sp->amount, 0) }}</td>
                        <td>
                            @if($sp->payment_status === 'received')
                                <span class="badge badge-success" style="font-size: 11px;">✓ পাওয়া গেছে</span>
                                @if($sp->received_date)<div style="font-size: 11px; color: var(--text-muted);">{{ $sp->received_date->format('d/m/Y') }}</div>@endif
                            @else
                                <span class="badge badge-warning" style="font-size: 11px;">⏳ প্রতিশ্রুত</span>
                            @endif
                        </td>
                        <td style="font-size: 12.5px;">
                            {{ $sp->contact_person ?? '' }}
                            @if($sp->contact_phone)<div>{{ $sp->contact_phone }}</div>@endif
                        </td>
                        <td>{{ $sp->show_public ? '✓' : '—' }}</td>
                        <td style="text-align: right; white-space: nowrap;">
                            <a href="{{ route('admin.events.sponsors', [$event->id, 'edit' => $sp->id]) }}#sponsorForm" class="btn btn-sm btn-outline" style="font-size: 12px;">সম্পাদনা</a>
                            @if($canDelete)
                                @if(auth()->user()->isSuperAdmin())
                                <form action="{{ route('admin.events.sponsors.destroy', $sp->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('এই স্পন্সর মুছে ফেলতে চান?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline" style="color: #b91c1c; font-size: 12px;">মুছুন</button>
                                </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align: center; padding: 30px; color: var(--text-muted);">এখনও কোনো স্পন্সর যোগ করা হয়নি।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
