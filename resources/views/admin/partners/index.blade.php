@extends('layouts.admin')

@section('title', 'সদস্য ছাড় ও পার্টনার')

@section('content')
@php
    $f = $editing;
    $canDelete = auth()->user()->isAdmin() || auth()->user()->isSuperAdmin();
@endphp

<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <h1 style="font-size: 24px; color: var(--text-dark);">🎁 সদস্য ছাড় ও পার্টনার প্রতিষ্ঠান</h1>
    <a href="{{ route('benefits') }}" target="_blank" class="btn btn-outline btn-sm">পাবলিক পেজ দেখুন ↗</a>
</div>

@if($errors->any())
    <div class="alert alert-danger" style="margin-bottom: 16px;">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
@endif

<div class="form-card" style="margin-top: 0; margin-bottom: 24px; padding: 18px 20px;" id="partnerForm">
    <h3 style="font-size: 16px; margin-bottom: 12px; color: var(--primary-dark);">{{ $f ? "সম্পাদনা: {$f->name}" : '+ নতুন প্রতিষ্ঠান যোগ করুন' }}</h3>
    <form action="{{ $f ? route('admin.partners.update', $f->id) : route('admin.partners.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($f) @method('PUT') @endif
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; align-items: end;">
            <div>
                <label class="input-label">প্রতিষ্ঠানের নাম *</label>
                <input type="text" name="name" class="input-control" value="{{ old('name', $f->name ?? '') }}" placeholder="যেমন: পপুলার ডায়াগনস্টিক সেন্টার" required>
            </div>
            <div>
                <label class="input-label">ধরন *</label>
                <select name="category" class="input-control">
                    @foreach(\App\Models\Partner::CATEGORIES as $key => [$icon, $label])
                        <option value="{{ $key }}" {{ old('category', $f->category ?? 'hospital') == $key ? 'selected' : '' }}>{{ $icon }} {{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="input-label">ছাড় (%)</label>
                <input type="number" name="discount_percent" class="input-control" min="0" max="100" step="0.5" value="{{ old('discount_percent', isset($f) && $f->discount_percent !== null ? (float) $f->discount_percent : '') }}" placeholder="যেমন: 20">
            </div>
            <div>
                <label class="input-label">কিসে ছাড়</label>
                <input type="text" name="discount_text" class="input-control" value="{{ old('discount_text', $f->discount_text ?? '') }}" placeholder="যেমন: সকল প্যাথলজি টেস্টে">
            </div>
            <div>
                <label class="input-label">ঠিকানা</label>
                <input type="text" name="address" class="input-control" value="{{ old('address', $f->address ?? '') }}">
            </div>
            <div>
                <label class="input-label">ফোন</label>
                <input type="text" name="phone" data-plain-phone class="input-control" value="{{ old('phone', $f->phone ?? '') }}" placeholder="01XXXXXXXXX">
            </div>
            <div>
                <label class="input-label">ওয়েবসাইট / ফেসবুক</label>
                <input type="url" name="website" class="input-control" value="{{ old('website', $f->website ?? '') }}" placeholder="https://...">
            </div>
            <div>
                <label class="input-label">মেয়াদ শেষ (ঐচ্ছিক)</label>
                <input type="date" name="valid_until" class="input-control" value="{{ old('valid_until', optional($f->valid_until ?? null)->format('Y-m-d')) }}">
            </div>
            <div>
                <label class="input-label">লোগো {{ $f && $f->logo_path ? '(বদলাতে নতুন দিন)' : '' }}</label>
                <input type="file" name="logo" class="input-control" accept="image/*" style="padding: 6px;">
            </div>
            <div>
                <label class="input-label">ক্রম (ছোট সংখ্যা আগে)</label>
                <input type="number" name="sort_order" class="input-control" min="0" max="999" value="{{ old('sort_order', $f->sort_order ?? 0) }}">
            </div>
        </div>
        <div style="margin-top: 12px;">
            <label class="input-label">শর্ত / কীভাবে ছাড় পাবেন</label>
            <textarea name="details" rows="2" class="input-control" placeholder="যেমন: রিসেপশনে সদস্য আইডি কার্ড দেখাতে হবে। ডাক্তারের ফি-তে প্রযোজ্য নয়।">{{ old('details', $f->details ?? '') }}</textarea>
        </div>
        <div style="display: flex; gap: 16px; align-items: center; margin-top: 12px; flex-wrap: wrap;">
            <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $f->is_active ?? true) ? 'checked' : '' }} style="width: 18px; height: 18px;">
                <strong>ওয়েবসাইটে দেখাবে</strong>
            </label>
            <button type="submit" class="btn btn-primary btn-sm">{{ $f ? 'আপডেট করুন' : 'যোগ করুন' }}</button>
            @if($f)<a href="{{ route('admin.partners.index') }}" class="btn btn-outline btn-sm">বাতিল</a>@endif
        </div>
    </form>
</div>

<div class="form-card" style="margin-top: 0; padding: 0; overflow: hidden;">
    <div style="overflow-x: auto;">
        <table class="table" style="margin: 0; width: 100%; font-size: 13.5px;">
            <thead><tr><th>প্রতিষ্ঠান</th><th>ধরন</th><th>ছাড়</th><th>ফোন</th><th>মেয়াদ</th><th>অবস্থা</th><th></th></tr></thead>
            <tbody>
                @forelse($partners as $p)
                    @php $expired = $p->valid_until && $p->valid_until->isPast() && !$p->valid_until->isToday(); @endphp
                    <tr>
                        <td><strong>{{ $p->name }}</strong>@if($p->address)<div style="font-size: 12px; color: var(--text-muted);">{{ $p->address }}</div>@endif</td>
                        <td>{{ $p->category_icon }} {{ $p->category_label }}</td>
                        <td><strong style="color: #b91c1c;">{{ $p->percent_label ?? '-' }}</strong>@if($p->discount_text)<div style="font-size: 12px;">{{ $p->discount_text }}</div>@endif</td>
                        <td>{{ $p->phone ?? '-' }}</td>
                        <td>{{ $p->valid_until ? $p->valid_until->format('d/m/Y') : 'চলমান' }}</td>
                        <td>
                            @if(!$p->is_active)<span class="badge badge-warning" style="font-size: 11px;">লুকানো</span>
                            @elseif($expired)<span class="badge badge-warning" style="font-size: 11px;">মেয়াদ শেষ</span>
                            @else<span class="badge badge-success" style="font-size: 11px;">দেখানো হচ্ছে</span>@endif
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <a href="{{ route('admin.partners.index', ['edit' => $p->id]) }}#partnerForm" class="btn btn-sm btn-outline" style="font-size: 12px;">সম্পাদনা</a>
                            @if($canDelete)
                                @if(auth()->user()->isSuperAdmin())
                                <form action="{{ route('admin.partners.destroy', $p->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('মুছে ফেলতে চান?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline" style="color: #b91c1c; font-size: 12px;">মুছুন</button>
                                </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align: center; padding: 30px; color: var(--text-muted);">এখনও কোনো প্রতিষ্ঠান যোগ করা হয়নি।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
