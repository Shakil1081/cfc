@extends('layouts.app')

@section('title', 'কমিটি সদস্যপদ আবেদন - চন্দ্রিমা ফিটনেস ক্লাব (শুধুমাত্র নিবন্ধিত সদস্যদের জন্য)')
@section('meta_description', 'নিবন্ধিত সদস্যরা ক্লাবের কমিটিতে যুক্ত হতে অনলাইনে আবেদন করুন।')

@section('content')
<!-- Hero Header -->
<section class="hero-banner" style="padding: 28px 0 34px 0;">
    <div class="container hero-content">
        <div class="hero-badge">ক্লাবের নিবন্ধিত সদস্যদের জন্য কমিটি আবেদন</div>
        <h1 class="hero-title" style="font-size: 30px;">CF Club কমিটি সদস্যপদ আবেদন পোর্টাল</h1>
        <p class="hero-subtitle">শুধুমাত্র ক্লাবের নিবন্ধিত ও সক্রিয় সদস্যদের মধ্য থেকে কমিটি ও উপ-কমিটির দায়িত্ব বণ্টন করা হবে</p>
    </div>
</section>

<div class="container" style="max-width: 760px; margin-top: 36px; margin-bottom: 60px;">
    <div class="form-card">

        <!-- Top Header & Policy Notice -->
        <div style="background: #eff6ff; border: 1.5px solid #bfdbfe; border-radius: var(--radius-md); padding: 16px; margin-bottom: 24px;">
            <div style="display: flex; gap: 12px; align-items: flex-start;">
                <div style="font-size: 13.5px; color: #1e40af; line-height: 1.5;">
                    <strong>নীতিমালা:</strong> সিএফ ক্লাবের যেকোনো কমিটি বা পরিষদে যুক্ত হতে হলে <strong>অবশ্যই ক্লাবের নিবন্ধিত সদস্য</strong> হতে হবে। আপনার নিবন্ধিত মোবাইল নম্বর বা মেম্বার আইডি দিয়ে নিচে তথ্য যাচাই করুন।
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <div>
                    <strong>ত্রুটি:</strong>
                    <ul style="margin-top: 6px; padding-left: 20px; font-size: 13px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('committee.apply.store') }}" method="POST" id="committeeApplyForm">
            @csrf

            <!-- STEP 1: Verify Existing Membership -->
            <div class="form-section-header">
                <div class="section-num">১</div>
                <h3 class="section-title-text">নিবন্ধিত সদস্য যাচাই (Member Verification)</h3>
            </div>

            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">আপনার নিবন্ধিত মোবাইল নম্বর অথবা মেম্বার আইডি <span class="required">*</span></label>
                <div style="display: flex; gap: 8px;">
                    <input type="text" name="member_identifier" id="memberIdentifierInput" class="input-control" value="{{ old('member_identifier', $prefilledMember->member_id ?? $prefilledMember->phone ?? '') }}" placeholder="যেমন: 017XXXXXXXX অথবা CFC-PERM-1001" required>
                    <button type="button" class="btn btn-secondary" onclick="checkMemberRegistration()" style="white-space: nowrap; padding: 0 16px;">
                        🔍 যাচাই করুন
                    </button>
                </div>
                <span class="input-help">আপনার রেজিস্ট্রেশনের মোবাইল নম্বর বা আইডি লিখে 'যাচাই করুন' বাটনে চাপুন</span>
            </div>

            <!-- Member Verified Live Preview Box -->
            <div id="memberStatusBox" style="display: {{ $prefilledMember ? 'block' : 'none' }}; margin-bottom: 20px;">
                @if($prefilledMember)
                    <div style="background: #ecfdf5; border: 1.5px solid #a7f3d0; border-radius: var(--radius-md); padding: 14px; display: flex; align-items: center; gap: 14px;">
                        <span style="font-size: 28px;">✅</span>
                        <div>
                            <strong style="color: #065f46; font-size: 15px;">{{ $prefilledMember->name_bn }} ({{ $prefilledMember->name_en }})</strong>
                            <div style="font-size: 12.5px; color: #047857;">
                                আইডি: <strong>{{ $prefilledMember->member_id ?? $prefilledMember->form_id }}</strong> • মোবাইল: {{ $prefilledMember->phone }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Warning Box when not registered -->
            <div id="unregisteredWarning" style="display: none; background: #fff1f2; border: 1.5px solid #fecdd3; border-radius: var(--radius-md); padding: 16px; margin-bottom: 20px; text-align: center;">
                <div style="font-size: 24px; margin-bottom: 6px;">⚠️</div>
                <h4 style="color: #9f1239; margin-bottom: 4px; font-size: 15px;">আপনি ক্লাবের নিবন্ধিত সদস্য নন!</h4>
                <p style="font-size: 13px; color: #881337; margin-bottom: 12px;">কমিটিতে আবেদন করার পূর্বে সাধারণ সদস্যপদ রেজিস্ট্রেশন সম্পন্ন করুন।</p>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">📝 সাধারণ সদস্যপদ ফরম পূরণ করুন →</a>
            </div>

            <!-- STEP 2: Committee & Desired Role -->
            <div class="form-section-header">
                <div class="section-num">২</div>
                <h3 class="section-title-text">কমিটি ও পদবী নির্বাচন (Committee & Role)</h3>
            </div>

            <div class="form-grid">
                <div class="col-12">
                    <div class="input-group">
                        <label class="input-label">কোন কমিটিতে যুক্ত হতে চান? <span class="required">*</span></label>
                        <select name="committee_id" class="input-control" required>
                            <option value="">কমিটি নির্বাচন করুন</option>
                            @foreach($committees as $c)
                                <option value="{{ $c->id }}" {{ old('committee_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->name_bn }} (মেয়াদ: {{ $c->session_year }}) — {{ $c->type_label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group">
                        <label class="input-label">কাঙ্খিত পদবী / দায়িত্ব <span class="required">*</span></label>
                        <input type="text" name="preferred_designation" class="input-control" list="designationList" value="{{ old('preferred_designation') }}" placeholder="যেমন: ক্রীড়া ও ফিটনেস সম্পাদক / সহ-সভাপতি / কার্যকরী সদস্য" required>
                        <datalist id="designationList">
                            <option value="সহ-সভাপতি (Vice President)">
                            <option value="যুগ্ম-সাধারণ সম্পাদক (Joint Secretary)">
                            <option value="কোষাধ্যক্ষ (Treasurer)">
                            <option value="সাংগঠনিক সম্পাদক (Organizing Secretary)">
                            <option value="ক্রীড়া ও ফিটনেস সম্পাদক (Sports & Fitness Secretary)">
                            <option value="দপ্তর ও প্রচার সম্পাদক (Office & Media Secretary)">
                            <option value="মাঠ ও সরঞ্জাম রক্ষণাবেক্ষণ সম্পাদক (Equipment & Ground Secretary)">
                            <option value="কার্যকরী সদস্য (Executive Member)">
                            <option value="উপদেষ্টা (Advisor)">
                            <option value="প্রধান প্রশিক্ষক / ওস্তাদ (Head Trainer)">
                            <option value="প্রশিক্ষক / ওস্তাদ (Trainer)">
                            <option value="মহিলা প্রশিক্ষক (Lady Trainer)">
                        </datalist>
                        <span class="input-help">তালিকা থেকে সিলেক্ট করুন অথবা সরাসরি পদবীর নাম লিখুন</span>
                    </div>
                </div>
            </div>

            <!-- STEP 3: Plan & Contribution -->
            <div class="form-section-header">
                <div class="section-num">৩</div>
                <h3 class="section-title-text">অভিজ্ঞতা ও পরিকল্পনা (Experience & Commitment)</h3>
            </div>

            <div class="form-grid" style="margin-bottom: 24px;">
                <div class="col-12">
                    <div class="input-group">
                        <label class="input-label">ক্লাব পরিচালনায় আপনার ভূমিকা ও পরিকল্পনা <span class="required">*</span></label>
                        <textarea name="experience_plan" rows="3" class="input-control" placeholder="এই পদে থেকে ক্লাবের উন্নয়ন ও সকালের ফিটনেস কার্যক্রমকে গতিশীল করতে আপনার পরিকল্পনা কী?" required>{{ old('experience_plan') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="submit-bar-wrap" style="display: flex; justify-content: space-between; align-items: center;">
                <a href="{{ route('committees.index') }}" style="color: var(--text-muted); font-size: 13.5px;">← কমিটি তালিকা দেখুন</a>
                <button type="submit" class="btn btn-primary btn-lg" id="submitAppBtn">
                    <span>কমিটি আবেদন জমা দিন</span>
                </button>
            </div>

        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function checkMemberRegistration() {
    const input = document.getElementById('memberIdentifierInput').value.trim();
    const statusBox = document.getElementById('memberStatusBox');
    const warnBox = document.getElementById('unregisteredWarning');

    if (!input) {
        alert('অনুগ্রহ করে মোবাইল নম্বর বা মেম্বার আইডি লিখুন।');
        return;
    }

    fetch(`{{ route('committee.lookup.member') }}?query=${encodeURIComponent(input)}`)
        .then(res => res.json())
        .then(data => {
            if (data.found) {
                const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
                ['name_bn','name_en','member_id','phone'].forEach(k => data.member[k] = esc(data.member[k]));
                warnBox.style.display = 'none';
                statusBox.innerHTML = `
                    <div style="background: #ecfdf5; border: 1.5px solid #a7f3d0; border-radius: var(--radius-md); padding: 14px; display: flex; align-items: center; gap: 14px;">
                        <div>
                            <strong style="color: #065f46; font-size: 15px;">${data.member.name_bn} (${data.member.name_en})</strong>
                            <div style="font-size: 12.5px; color: #047857;">
                                আইডি: <strong>${data.member.member_id}</strong> • মোবাইল: ${data.member.phone}
                            </div>
                        </div>
                    </div>
                `;
                statusBox.style.display = 'block';
            } else {
                statusBox.style.display = 'none';
                warnBox.style.display = 'block';
            }
        })
        .catch(err => {
            console.error(err);
        });
}

// Auto-lookup on change if user finishes typing
document.getElementById('memberIdentifierInput').addEventListener('blur', function() {
    if (this.value.trim().length >= 10) {
        checkMemberRegistration();
    }
});
</script>
@endsection
