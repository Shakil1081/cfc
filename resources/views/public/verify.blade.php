@extends('layouts.app')

@section('title', 'সদস্যপদ যাচাই - চন্দ্রিমা ফিটনেস ক্লাব')
@section('meta_description', 'ক্লাব সদস্যপদ ও আইডি কার্ড যাচাই।')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="container" style="max-width: 520px; margin-top: 40px; margin-bottom: 60px;">
    <div class="form-card" style="text-align: center; padding: 32px;">
        @php $valid = in_array($member->status, ['verified', 'id_card_issued']); @endphp
        <div style="font-size: 44px; line-height: 1;">{{ $valid ? '✓' : '✕' }}</div>
        <h2 style="margin-top: 10px; color: {{ $valid ? '#059669' : '#b91c1c' }};">
            {{ $valid ? 'বৈধ সদস্য (Valid Member)' : 'সক্রিয় সদস্য নন (Not an active member)' }}
        </h2>
        <div style="margin-top: 16px; font-size: 15px; line-height: 1.9;">
            <div><strong>{{ $member->name_bn }}</strong> ({{ $member->name_en }})</div>
            <div>মেম্বার আইডি: <strong>{{ $member->member_id ?? '—' }}</strong></div>
            <div>স্ট্যাটাস: <strong>{{ $member->status_badge['label_bn'] }}</strong></div>
        </div>
        <p style="margin-top: 18px; font-size: 12.5px; color: var(--text-muted);">
            গোপনীয়তার জন্য সদস্যের ব্যক্তিগত তথ্য এখানে দেখানো হয় না।
        </p>
    </div>
</div>
@endsection
