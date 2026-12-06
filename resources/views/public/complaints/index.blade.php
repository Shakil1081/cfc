@extends('layouts.app')

@section('title', 'অভিযোগ ও পরামর্শ বক্স - CF Club (সিএফ ক্লাব)')
@section('meta_description', 'CF Club-এর অভিযোগ ও পরামর্শ বক্স — আপনার মতামত জানান, আমরা ব্যবস্থা নেব।')

@section('content')
<!-- Hero Header -->
<section class="hero-banner" style="padding: 28px 0 34px 0;">
    <div class="container hero-content">
        <div class="hero-badge">সদস্য সেবা ও জবাবদিহিতা</div>
        <h1 class="hero-title" style="font-size: 30px;">অভিযোগ, মতামত ও পরামর্শ বক্স</h1>
        <p class="hero-subtitle">ক্লাবের পরিবেশ, ব্যায়াম সরঞ্জাম, সময়সূচী বা যেকোনো বিষয়ে আপনার মতামত সরাসরি কমিটিকে জানান</p>
    </div>
</section>

<div class="container" style="max-width: 840px; margin-top: 24px; margin-bottom: 60px;">
    
    <!-- Tab navigation -->
    <div style="display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 2px solid var(--border-color); padding-bottom: 8px;">
        <a href="{{ route('complaints.index') }}" class="btn btn-primary btn-sm">
            নতুন অভিযোগ / পরামর্শ জমা দিন
        </a>
        <a href="{{ route('complaints.track') }}" class="btn btn-outline btn-sm">
            অভিযোগের স্ট্যাটাস ট্র্যাক করুন
        </a>
    </div>

    <div class="form-card">
        
        @if ($errors->any())
            <div class="alert alert-danger" style="margin-bottom: 20px;">
                <strong>অনুগ্রহ করে ত্রুটিগুলো সংশোধন করুন:</strong>
                <ul style="margin-top: 6px; padding-left: 20px; font-size: 13px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('complaints.store') }}" method="POST" enctype="multipart/form-data" id="complaintForm">
            @csrf

            <!-- SECTION 1: Member Verification -->
            <div class="form-section-header">
                <div class="section-num">১</div>
                <h3 class="section-title-text">সদস্যপদ তথ্য (মেম্বার আইডি যাচাই)</h3>
            </div>

            <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: var(--radius-md); padding: 18px; margin-bottom: 24px;">
                <label class="input-label">মেম্বার আইডি বা নিবন্ধিত মোবাইল নম্বর (ঐচ্ছিক)</label>
                <div style="display: flex; gap: 10px;">
                    <input type="text" id="memberIdentifierInput" name="member_id" class="input-control" value="{{ old('member_id') }}" placeholder="যেমন: CFC-PERM-1001 বা 01711XXXXXX">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="lookupMemberInfo()" style="white-space: nowrap;">
                        যাচাই করুন
                    </button>
                </div>
                <span class="input-help">মেম্বার আইডি দিলে আপনার নাম ও তথ্য স্বয়ংক্রিয়ভাবে নিচে পূরণ হয়ে যাবে।</span>

                <!-- Dynamic Member Lookup Result Box -->
                <div id="memberLookupSuccess" style="display: none; margin-top: 14px; background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; padding: 12px 14px;">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <strong style="color: #065f46; font-size: 14.5px;" id="dispMemberName">-</strong>
                            <div style="font-size: 12px; color: #047857;" id="dispMemberMeta">-</div>
                        </div>
                        <span class="badge badge-success" style="font-size: 11px;">যাচাইকৃত সদস্য</span>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: Complainant Information -->
            <div class="form-section-header">
                <div class="section-num">২</div>
                <h3 class="section-title-text">অভিযোগকারীর নাম ও যোগাযোগের বিবরণ</h3>
            </div>

            <div class="form-grid">
                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">আপনার নাম <span class="required">*</span></label>
                        <input type="text" name="name" id="inputName" class="input-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="আপনার পূর্ণ নাম লিখুন" required>
                    </div>
                </div>

                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">মোবাইল নম্বর <span class="required">*</span></label>
                        <input type="tel" name="phone" id="inputPhone" class="input-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" required>
                        <span class="input-help">অভিযোগের সমাধান বা আপডেটের জন্য যোগাযোগ করা হবে</span>
                    </div>
                </div>

                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">ই-মেইল এড্রেস (ঐচ্ছিক)</label>
                        <input type="email" name="email" id="inputEmail" class="input-control" value="{{ old('email') }}" placeholder="example@email.com">
                    </div>
                </div>

                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">বিষয় ক্যাটাগরি <span class="required">*</span></label>
                        <select name="category" class="input-control" required>
                            <option value="equipment" {{ old('category') == 'equipment' ? 'selected' : '' }}>ব্যায়াম সরঞ্জাম ও যন্ত্রপাতি</option>
                            <option value="environment" {{ old('category') == 'environment' ? 'selected' : '' }}>মাঠ, পরিবেশ ও পরিচ্ছন্নতা</option>
                            <option value="shift_timing" {{ old('category') == 'shift_timing' ? 'selected' : '' }}>ক্লাব শিফট ও সময়সূচী</option>
                            <option value="conduct" {{ old('category') == 'conduct' ? 'selected' : '' }}>শৃঙ্খলা ও আচরণবিধি</option>
                            <option value="suggestion" {{ old('category') == 'suggestion' ? 'selected' : '' }}>উন্নয়নমূলক পরামর্শ</option>
                            <option value="general" {{ old('category') == 'general' ? 'selected' : '' }}>সাধারণ বিষয়</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: Complaint / Suggestion Message -->
            <div class="form-section-header">
                <div class="section-num">৩</div>
                <h3 class="section-title-text">অভিযোগ বা মতামতের বিস্তারিত বিবরণ</h3>
            </div>

            <div class="input-group">
                <label class="input-label">অভিযোগ বা পরামর্শের বিষয় (Subject) <span class="required">*</span></label>
                <input type="text" name="subject" class="input-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}" placeholder="সংক্ষেপে বিষয়টি লিখুন..." required>
            </div>

            <div class="input-group">
                <label class="input-label">বিস্তারিত বার্তা (Message) <span class="required">*</span></label>
                <textarea name="message" rows="5" class="input-control @error('message') is-invalid @enderror" placeholder="ঘটনা, সময়, স্থান বা পরামর্শের পূর্ণ বিবরণ লিখুন..." required>{{ old('message') }}</textarea>
            </div>

            <div class="input-group">
                <label class="input-label">প্রমাণক বা ছবি সংযুক্ত করুন (ঐচ্ছিক - JPG, PNG, PDF Max 3MB)</label>
                <input type="file" name="attachment" class="input-control" accept="image/*,application/pdf" style="padding: 8px;">
            </div>

            <!-- SECTION 4: reCAPTCHA / Math Security Verification -->
            <div class="form-section-header">
                <div class="section-num">৪</div>
                <h3 class="section-title-text">নিরাপত্তা যাচাইকরণ (Security Captcha)</h3>
            </div>

            @if($googleRecaptchaKey)
                <div style="margin-bottom: 20px;">
                    <div class="g-recaptcha" data-sitekey="{{ $googleRecaptchaKey }}"></div>
                </div>
                <script src="https://www.google.com/recaptcha/api.js" async defer></script>
            @else
                <div style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: var(--radius-md); padding: 16px; margin-bottom: 20px; max-width: 420px;">
                    <label class="input-label" style="margin-bottom: 8px;">
                        রোবট প্রতিরোধে নিচের সহজ যোগফলটি লিখুন: <strong>{{ $num1 }} + {{ $num2 }} = ?</strong> <span class="required">*</span>
                    </label>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <input type="number" name="captcha" class="input-control" placeholder="উত্তর লিখুন" style="width: 140px;" required>
                        <span style="font-size: 13px; color: var(--text-muted);">নিরাপত্তা যাচাই</span>
                    </div>
                </div>
            @endif

            <!-- Submit Bar -->
            <div class="submit-bar-wrap" style="display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 12.5px; color: var(--text-muted);">
                    আপনার অভিযোগটি ক্লাব কার্যনির্বাহী কমিটির মাধ্যমে অত্যন্ত সতর্কতার সাথে সমাধান করা হবে।
                </span>
                <button type="submit" class="btn btn-primary btn-lg">
                    অভিযোগ জমা দিন
                </button>
            </div>

        </form>
    </div>

</div>
@endsection

@section('scripts')
<script>
function lookupMemberInfo() {
    const input = document.getElementById('memberIdentifierInput').value.trim();
    if (!input) {
        alert('অনুগ্রহ করে মেম্বার আইডি বা মোবাইল নম্বর লিখুন।');
        return;
    }

    fetch(`{{ route('complaints.lookup.member') }}?query=${encodeURIComponent(input)}`)
        .then(res => res.json())
        .then(data => {
            const successBox = document.getElementById('memberLookupSuccess');
            if (data.found) {
                document.getElementById('dispMemberName').textContent = `${data.member.name_bn} (${data.member.name_en})`;
                document.getElementById('dispMemberMeta').textContent = `আইডি: ${data.member.member_id} • শিফট: ${data.member.shift} • মোবাইল: ${data.member.phone}`;
                successBox.style.display = 'block';

                // Auto-fill form fields
                if (!document.getElementById('inputName').value) {
                    document.getElementById('inputName').value = data.member.name_bn;
                }
                if (!document.getElementById('inputPhone').value) {
                    document.getElementById('inputPhone').value = data.member.phone;
                }
                if (data.member.email && !document.getElementById('inputEmail').value) {
                    document.getElementById('inputEmail').value = data.member.email;
                }
            } else {
                successBox.style.display = 'none';
                alert('প্রদত্ত মেম্বার আইডি বা নম্বরে কোনো সদস্য পাওয়া যায়নি। তবে আপনি সাধারণ অভিযোগকারী হিসেবে ফর্মটি পূরণ করে জমা দিতে পারবেন।');
            }
        })
        .catch(err => console.error(err));
}

// Auto lookup on blur if input length is valid
document.getElementById('memberIdentifierInput').addEventListener('blur', function() {
    if (this.value.trim().length >= 5) {
        lookupMemberInfo();
    }
});
</script>
@endsection
