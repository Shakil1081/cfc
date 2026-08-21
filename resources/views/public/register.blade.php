@extends('layouts.app')

@section('title', 'স্থায়ী সদস্যপদ অনলাইন আবেদন ফরম - CF Club (সিএফ ক্লাব)')

@section('content')
<!-- Hero Header -->
<section class="hero-banner">
    <div class="container hero-content">
        <div class="hero-badge">🌿 স্বাস্থ্যই সম্পদ — সুস্থ থাকুন, প্রাণবন্ত থাকুন</div>
        <h1 class="hero-title">CF Club (Community Fitness Club)</h1>
        <p class="hero-subtitle">চন্দ্রিমা ফিটনেস ক্লাব — স্থায়ী সদস্যপদ অনলাইন রেজিস্ট্রেশন পোর্টাল</p>
        <div class="hero-quote">
            “সুস্থ শরীর, সুন্দর মন, ঐক্যবদ্ধ সমাজ।” • <em>"Healthy Body, Positive Mind, United Community."</em>
        </div>
    </div>
</section>

<!-- Registration Container -->
<div class="container" style="margin-bottom: 60px;">
    
    <!-- COMMUNITY NOTICE BOARD (কমিউনিটি নোটিশ ও দিকনির্দেশনা) -->
    <div class="community-notice-card">
        <div class="notice-card-header">
            <span style="font-size: 22px;">📢</span>
            <h3 class="notice-card-title">কমিউনিটি নোটিশ ও গুরুত্বপূর্ণ ঘোষণা (Community Notices)</h3>
        </div>
        <ul class="notice-card-list">
            <li>
                <span>🕒</span>
                <span><strong>ক্লাব সময়সূচী:</strong> সকাল শিফট (৬:০০ - ১০:০০) • দুপুর লেডিস শিফট (১২:০০ - ৪:০০) • বিকাল/সন্ধ্যা শিফট (৫:০০ - ১০:০০)।</span>
            </li>
            <li>
                <span>🌿</span>
                <span><strong>উন্মুক্ত অংশগ্রহণ:</strong> CF Club একটি সম্পূর্ণ স্বেচ্ছাসেবী ফিটনেস ক্লাব—এখানে সকল ধর্ম, বর্ণ, পেশা ও বয়সের মানুষ স্বাগত।</span>
            </li>
            <li>
                <span>🪪</span>
                <span><strong>আইডি কার্ড নীতিমালা:</strong> অনলাইনে আবেদন জমা দেওয়ার পর ক্লাবের অফিসে তথ্য যাচাই শেষে অফিসিয়াল <strong>CF Club ID Card</strong> প্রদান করা হবে।</span>
            </li>
            <li>
                <span>💡</span>
                <span><strong>মোবাইল ইউজারদের জন্য:</strong> মোবাইল নম্বরটিই আপনার লগইন আইডি হিসেবে কাজ করবে। নিচের ফরমে একটি সহজ পাসওয়ার্ড সেট করে রাখুন।</span>
            </li>
        </ul>
    </div>

    <!-- MAIN REGISTRATION FORM CARD -->
    <div class="form-card">
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <div>
                    <strong>অনুগ্রহ করে নিচের ত্রুটিগুলো সংশোধন করুন:</strong>
                    <ul style="margin-top: 6px; padding-left: 20px; font-size: 13px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST" enctype="multipart/form-data" id="cfcRegistrationForm">
            @csrf

            <!-- Form Top Title -->
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid var(--primary); padding-bottom: 12px; margin-bottom: 20px;">
                <div>
                    <h2 style="color: var(--primary-dark); font-size: 20px;">স্থায়ী সদস্যপদ আবেদন ফরম</h2>
                    <span style="font-size: 12px; color: var(--text-muted);">স্থান: এভিনিউ-০১, গ্রীন সিটি, মোহাম্মদপুর, ঢাকা-১২০৭</span>
                </div>
                <div>
                    <span class="badge badge-info">২০২৬ ইং</span>
                </div>
            </div>

            <!-- SECTION 1: Personal Information -->
            <div class="form-section-header">
                <div class="section-num">১</div>
                <h3 class="section-title-text">ব্যক্তিগত তথ্য (Personal Information)</h3>
            </div>

            <div class="form-grid">
                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">আবেদনকারীর নাম (বাংলা) <span class="required">*</span></label>
                        <input type="text" name="name_bn" class="input-control @error('name_bn') is-invalid @enderror" value="{{ old('name_bn') }}" placeholder="মোঃ শাকিল হোসেন" required>
                    </div>
                </div>

                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">Name (English) <span class="required">*</span></label>
                        <input type="text" name="name_en" class="input-control @error('name_en') is-invalid @enderror" value="{{ old('name_en') }}" placeholder="Md. Shakil Hossain" required>
                    </div>
                </div>

                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">পিতা / স্বামীর নাম</label>
                        <input type="text" name="father_husband_name" class="input-control" value="{{ old('father_husband_name') }}" placeholder="পিতা অথবা স্বামীর নাম">
                    </div>
                </div>

                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">মাতার নাম</label>
                        <input type="text" name="mother_name" class="input-control" value="{{ old('mother_name') }}" placeholder="মাতার নাম">
                    </div>
                </div>

                <div class="col-4">
                    <div class="input-group">
                        <label class="input-label">জন্ম তারিখ</label>
                        <input type="date" name="dob" class="input-control" value="{{ old('dob') }}">
                    </div>
                </div>

                <div class="col-4">
                    <div class="input-group">
                        <label class="input-label">রক্তের গ্রুপ (Blood Group)</label>
                        <select name="blood_group" class="input-control">
                            <option value="">নির্বাচন করুন</option>
                            <option value="A+" {{ old('blood_group') == 'A+' ? 'selected' : '' }}>A+ (A Positive)</option>
                            <option value="A-" {{ old('blood_group') == 'A-' ? 'selected' : '' }}>A- (A Negative)</option>
                            <option value="B+" {{ old('blood_group') == 'B+' ? 'selected' : '' }}>B+ (B Positive)</option>
                            <option value="B-" {{ old('blood_group') == 'B-' ? 'selected' : '' }}>B- (B Negative)</option>
                            <option value="O+" {{ old('blood_group') == 'O+' ? 'selected' : '' }}>O+ (O Positive)</option>
                            <option value="O-" {{ old('blood_group') == 'O-' ? 'selected' : '' }}>O- (O Negative)</option>
                            <option value="AB+" {{ old('blood_group') == 'AB+' ? 'selected' : '' }}>AB+ (AB Positive)</option>
                            <option value="AB-" {{ old('blood_group') == 'AB-' ? 'selected' : '' }}>AB- (AB Negative)</option>
                        </select>
                    </div>
                </div>

                <div class="col-4">
                    <div class="input-group">
                        <label class="input-label">পেশা (Occupation)</label>
                        <input type="text" name="occupation" class="input-control" value="{{ old('occupation') }}" placeholder="সার্ভিস / ব্যবসা / শিক্ষার্থী">
                    </div>
                </div>

                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">NID / পাসপোর্ট নম্বর</label>
                        <input type="text" name="nid_passport" class="input-control" value="{{ old('nid_passport') }}" placeholder="জাতীয় পরিচয়পত্র বা পাসপোর্ট নং">
                    </div>
                </div>

                <!-- Touch-friendly Photo Upload with Live Mobile Preview -->
                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">পাসপোর্ট সাইজের ছবি (Photo)</label>
                        <div class="photo-uploader-wrap">
                            <div class="photo-preview-box" id="previewContainer">
                                <span id="previewPlaceholder">📸</span>
                                <img id="imagePreview" style="display: none;" alt="Preview">
                            </div>
                            <div style="flex: 1;">
                                <input type="file" name="photo" id="photoInput" class="input-control" accept="image/*" onchange="previewMobilePhoto(this)" style="padding: 8px;">
                                <span class="input-help">মোবাইল ক্যামেরা বা গ্যালারি থেকে ছবি আপলোড করুন (Max 3MB)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: Contact Details -->
            <div class="form-section-header">
                <div class="section-num">২</div>
                <h3 class="section-title-text">যোগাযোগের ঠিকানা (Contact Details)</h3>
            </div>

            <div class="form-grid">
                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">মোবাইল নম্বর <span class="required">*</span></label>
                        <input type="tel" name="phone" class="input-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" required>
                        <span class="input-help">লগইন আইডি ও এসএমএস নোটিফিকেশনের জন্য ব্যবহৃত হবে</span>
                    </div>
                </div>

                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">ই-মেইল এড্রেস (ঐচ্ছিক)</label>
                        <input type="email" name="email" class="input-control" value="{{ old('email') }}" placeholder="example@email.com">
                    </div>
                </div>

                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">বর্তমান ঠিকানা <span class="required">*</span></label>
                        <textarea name="present_address" rows="2" class="input-control" placeholder="বাসা/হোল্ডিং, রোড, এলাকা, থানা, জেলা" required>{{ old('present_address') }}</textarea>
                    </div>
                </div>

                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">স্থায়ী ঠিকানা</label>
                        <textarea name="permanent_address" rows="2" class="input-control" placeholder="গ্রাম/মহল্লা, ডাকঘর, থানা, জেলা">{{ old('permanent_address') }}</textarea>
                    </div>
                </div>

                <div class="col-4">
                    <div class="input-group">
                        <label class="input-label">জরুরী যোগাযোগ (ব্যক্তির নাম)</label>
                        <input type="text" name="emergency_contact_person" class="input-control" value="{{ old('emergency_contact_person') }}" placeholder="জরুরী ব্যক্তির নাম">
                    </div>
                </div>

                <div class="col-4">
                    <div class="input-group">
                        <label class="input-label">সম্পর্ক (Relation)</label>
                        <input type="text" name="emergency_contact_relation" class="input-control" value="{{ old('emergency_contact_relation') }}" placeholder="পিতা / ভাই / স্ত্রী / বন্ধু">
                    </div>
                </div>

                <div class="col-4">
                    <div class="input-group">
                        <label class="input-label">জরুরী ফোন নম্বর</label>
                        <input type="tel" name="emergency_contact_phone" class="input-control" value="{{ old('emergency_contact_phone') }}" placeholder="01XXXXXXXXX">
                    </div>
                </div>
            </div>

            <!-- SECTION 3: Health & Fitness Details -->
            <div class="form-section-header">
                <div class="section-num">৩</div>
                <h3 class="section-title-text">স্বাস্থ্য ও ফিটনেস সংক্রান্ত তথ্য (Health Details)</h3>
            </div>

            <div class="form-grid">
                <div class="col-4">
                    <div class="input-group">
                        <label class="input-label">উচ্চতা (Height)</label>
                        <input type="text" name="height" class="input-control" value="{{ old('height') }}" placeholder="5'8'' বা 172 cm">
                    </div>
                </div>

                <div class="col-4">
                    <div class="input-group">
                        <label class="input-label">ওজন (Weight)</label>
                        <input type="text" name="weight" class="input-control" value="{{ old('weight') }}" placeholder="70 kg">
                    </div>
                </div>

                <div class="col-4">
                    <div class="input-group">
                        <label class="input-label">পূর্ব অভিজ্ঞতা</label>
                        <input type="text" name="fitness_experience" class="input-control" value="{{ old('fitness_experience') }}" placeholder="রানিং / জিম / নতুন">
                    </div>
                </div>

                <div class="col-12">
                    <div style="background: #f8fafc; border: 1.5px solid var(--border-color); border-radius: var(--radius-md); padding: 14px 16px;">
                        <label class="input-label" style="margin-bottom: 8px; display: block;">দীর্ঘমেয়াদী কোনো শারীরিক সমস্যা বা ইনজুরি আছে কি?</label>
                        <div style="display: flex; gap: 24px; align-items: center;">
                            <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer; padding: 4px 0;">
                                <input type="radio" name="has_medical_issue" value="0" style="width: 20px; height: 20px;" {{ old('has_medical_issue', '0') == '0' ? 'checked' : '' }} onchange="document.getElementById('medicalDetailsDiv').style.display='none'">
                                <span style="font-weight: 600;">না (No)</span>
                            </label>
                            <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer; padding: 4px 0;">
                                <input type="radio" name="has_medical_issue" value="1" style="width: 20px; height: 20px;" {{ old('has_medical_issue') == '1' ? 'checked' : '' }} onchange="document.getElementById('medicalDetailsDiv').style.display='block'">
                                <span style="font-weight: 600;">হ্যাঁ (Yes)</span>
                            </label>
                        </div>

                        <div id="medicalDetailsDiv" style="margin-top: 12px; display: {{ old('has_medical_issue') == '1' ? 'block' : 'none' }};">
                            <label class="input-label" style="font-size: 13px;">সমস্যার সংক্ষিপ্ত বিবরণ:</label>
                            <textarea name="medical_issue_details" rows="2" class="input-control" placeholder="যেমন: হাঁপানি, উচ্চ রক্তচাপ, হৃদরোগ বা পুরাতন ইনজুরি">{{ old('medical_issue_details') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 4: Membership Type & Shift (Mobile Touch Friendly) -->
            <div class="form-section-header">
                <div class="section-num">৪</div>
                <h3 class="section-title-text">সদস্যপদের ধরন ও শিফট (Shift Selection)</h3>
            </div>

            <div style="margin-bottom: 16px;">
                <label class="input-label" style="margin-bottom: 8px; display: block;">পছন্দের শিফট স্পর্শ করে নির্বাচন করুন <span class="required">*</span></label>
                <div class="shift-grid">
                    <label class="shift-card {{ old('shift', 'morning') == 'morning' ? 'selected' : '' }}" onclick="selectShift(this)">
                        <input type="radio" name="shift" value="morning" {{ old('shift', 'morning') == 'morning' ? 'checked' : '' }} required>
                        <div class="shift-title">🌅 সকাল (Morning)</div>
                        <div class="shift-time">⏰ সময়: ০৬:০০ - ১০:০০</div>
                    </label>

                    <label class="shift-card {{ old('shift') == 'ladies' ? 'selected' : '' }}" onclick="selectShift(this)">
                        <input type="radio" name="shift" value="ladies" {{ old('shift') == 'ladies' ? 'checked' : '' }}>
                        <div class="shift-title">☀️ দুপুর - লেডিস (Ladies)</div>
                        <div class="shift-time">⏰ সময়: ১২:০০ - ০৪:০০</div>
                    </label>

                    <label class="shift-card {{ old('shift') == 'evening' ? 'selected' : '' }}" onclick="selectShift(this)">
                        <input type="radio" name="shift" value="evening" {{ old('shift') == 'evening' ? 'checked' : '' }}>
                        <div class="shift-title">🌆 বিকেল/সন্ধ্যা (Evening)</div>
                        <div class="shift-time">⏰ সময়: ০৫:০০ - ১০:০০</div>
                    </label>
                </div>
            </div>

            <!-- Membership Fee & Payment Notice -->
            <div style="background: #fef3c7; border: 1.5px solid #fde68a; border-radius: var(--radius-md); padding: 14px 16px; margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <span style="font-size: 13px; color: #92400e; font-weight: 700;">🏆 স্থায়ী সদস্যপদ (Permanent Membership)</span>
                    <strong style="font-size: 16px; color: #b45309;">ফি: ৳ ১,০০০</strong>
                </div>
                <div style="font-size: 12px; color: #78350f; line-height: 1.4;">
                    ℹ️ <strong>পেমেন্ট নির্দেশনা:</strong> অনলাইনে আবেদন জমা দেওয়ার পর ক্লাবের অফিসে তথ্য যাচাইয়ের সময় সদস্যপদ ফি পরিশোধ ও রসিদ প্রদান করা হবে।
                </div>
            </div>

            <!-- SECTION 5: Account Password (for Member Login) -->
            <div class="form-section-header">
                <div class="section-num">৫</div>
                <h3 class="section-title-text">সদস্য একাউন্ট ও পাসওয়ার্ড (Account Password)</h3>
            </div>

            <div class="form-grid" style="margin-bottom: 20px;">
                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">লগইন পাসওয়ার্ড (Password) <span class="required">*</span></label>
                        <input type="password" name="password" class="input-control @error('password') is-invalid @enderror" placeholder="কমপক্ষে ৬ অক্ষর লিখুন">
                        <span class="input-help">পরবর্তীতে আইডি কার্ড ও প্রোফাইল দেখতে এই পাসওয়ার্ড লাগবে</span>
                    </div>
                </div>

                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">পাসওয়ার্ড নিশ্চিত করুন (Confirm Password) <span class="required">*</span></label>
                        <input type="password" name="password_confirmation" class="input-control" placeholder="পুনরায় পাসওয়ার্ড লিখুন">
                    </div>
                </div>
            </div>

            <!-- SECTION 6: Rules, Declaration & Consent -->
            <div class="form-section-header">
                <div class="section-num">৬</div>
                <h3 class="section-title-text">অঙ্গীকারনামা ও সম্মতি (Rules & Consent)</h3>
            </div>

            <div class="guidelines-box">
                <h4>সিএফ ক্লাব – সাধারণ নীতিমালা ও নিরাপত্তা নির্দেশিকা:</h4>
                <ol class="guidelines-list">
                    <li>আমি অঙ্গীকার করিতেছি যে, ক্লাবের সমস্ত নিয়ম-কানুন ও শৃঙ্খলা সম্পূর্ণভাবে মেনে চলব।</li>
                    <li>ব্যায়াম চলাকালীন নিজের অসাবধানতা বা শারীরিক অসুস্থতাজনিত কারণে কোনো দুর্ঘটনা ঘটলে ক্লাব কর্তৃপক্ষ দায়ী থাকবে না।</li>
                    <li>স্থায়ী সদস্যপদের নিয়ম অনুযায়ী নির্ধারিত এককালীন ফি পরিশোধ করতে হবে।</li>
                    <li>ক্লাবের সরঞ্জাম ব্যবহারের পর যথাস্থানে গুছিয়ে রাখতে হবে এবং অন্যের নিরাপত্তায় বিঘ্ন সৃষ্টি করা যাবে না।</li>
                </ol>
            </div>

            <div style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: var(--radius-lg); padding: 14px 16px; margin-bottom: 24px;">
                <label class="consent-item">
                    <input type="checkbox" name="terms_accepted" value="1" {{ old('terms_accepted') ? 'checked' : '' }} required>
                    <span class="consent-text">
                        আমি নির্দেশনাগুলো পড়েছি ও বুঝেছি। / <em>I have read and understood the participation guidelines.</em> <span class="required">*</span>
                    </span>
                </label>

                <label class="consent-item" style="margin-bottom: 0;">
                    <input type="checkbox" name="rules_agreed" value="1" {{ old('rules_agreed') ? 'checked' : '' }} required>
                    <span class="consent-text">
                        আমি CF Club-এর সকল নিয়ম ও আচরণবিধি মেনে চলতে সম্মত। / <em>I agree to follow the club rules.</em> <span class="required">*</span>
                    </span>
                </label>
            </div>

            <!-- Touch-Friendly Submit Bar -->
            <div class="submit-bar-wrap" style="display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 12.5px; color: var(--text-muted);">
                    🔒 যাচাই শেষে অফিসিয়াল আইডি কার্ড প্রদান করা হবে।
                </span>
                <button type="submit" class="btn btn-primary btn-lg">
                    <span>আবেদন জমা দিন (Submit)</span> 🚀
                </button>
            </div>

        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function selectShift(card) {
    document.querySelectorAll('.shift-card').forEach(c => c.classList.remove('selected'));
    card.classList.add('selected');
    const radio = card.querySelector('input[type="radio"]');
    if (radio) radio.checked = true;
}

// Live Mobile Photo Preview
function previewMobilePhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('imagePreview');
            const placeholder = document.getElementById('previewPlaceholder');
            preview.src = e.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
