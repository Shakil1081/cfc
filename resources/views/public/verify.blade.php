@extends('layouts.app')

@section('title', 'সদস্যপদ যাচাই - চন্দ্রিমা ফিটনেস ক্লাব')
@section('meta_description', 'ক্লাব সদস্যপদ ও আইডি কার্ড যাচাই।')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="container" style="max-width: 520px; margin-top: 40px; margin-bottom: 60px;">
    <div class="form-card" style="text-align: center; padding: 32px;">
        @php $valid = in_array($member->status, ['verified', 'id_card_issued']); @endphp
        @if($valid && $member->photo_path)
            {{-- photo, so the person showing the card can be matched by face --}}
            <div style="position: relative; width: 130px; margin: 0 auto 6px;">
                <img src="{{ $member->photo_url }}" alt="{{ $member->name_bn }}"
                     style="width: 130px; height: 150px; object-fit: cover; border-radius: 16px; border: 4px solid #10b981; box-shadow: 0 8px 22px rgba(5,150,105,.25); display: block;">
                <span style="position: absolute; right: -10px; bottom: -10px; width: 40px; height: 40px; border-radius: 50%; background: #059669; color: #fff; font-size: 22px; font-weight: 800; display: flex; align-items: center; justify-content: center; border: 3px solid #fff;">✓</span>
            </div>
        @else
            <div style="font-size: 44px; line-height: 1;">{{ $valid ? '✓' : '✕' }}</div>
        @endif
        <h2 style="margin-top: 10px; color: {{ $valid ? '#059669' : '#b91c1c' }};">
            {{ $valid ? 'বৈধ সদস্য (Valid Member)' : 'সক্রিয় সদস্য নন (Not an active member)' }}
        </h2>
        <div style="margin-top: 16px; font-size: 15px; line-height: 1.9;">
            <div><strong>{{ $member->name_bn }}</strong> ({{ $member->name_en }})</div>
            <div>মেম্বার আইডি: <strong>{{ $member->member_id ?? '—' }}</strong></div>
            <div>স্ট্যাটাস: <strong>{{ $member->status_badge['label_bn'] }}</strong></div>
        </div>
        <p style="margin-top: 18px; font-size: 12.5px; color: var(--text-muted);">
            @if($valid && $member->photo_path)ছবির সাথে কার্ডধারীর চেহারা মিলিয়ে নিন। @endifগোপনীয়তার জন্য সদস্যের অন্য ব্যক্তিগত তথ্য এখানে দেখানো হয় না।
        </p>
    </div>
</div>
@endsection
