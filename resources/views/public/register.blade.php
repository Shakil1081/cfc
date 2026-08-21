@extends('layouts.app')

@section('title', 'স্থায়ী সদস্যপদ অনলাইন আবেদন ফরম - CF Club (সিএফ ক্লাব)')

@section('content')
<!-- Hero Header -->
<section class="hero-banner" style="padding: 28px 0 36px 0;">
    <div class="container hero-content">
        <div class="hero-badge">স্বাস্থ্যই সম্পদ — সুস্থ থাকুন, প্রাণবন্ত থাকুন</div>
        <div class="hero-quote" style="margin-top: 10px;">
            “সুস্থ শরীর, সুন্দর মন, ঐক্যবদ্ধ সমাজ।” • <em>"Healthy Body, Positive Mind, United Community."</em>
        </div>
    </div>
</section>

<!-- Registration Container -->
<div class="container" style="max-width: 900px; margin-top: 36px; margin-bottom: 60px;">
    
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
                        <label class="input-label">আপনার নিজের নাম লিখুন (বাংলা) <span class="required">*</span></label>
                        <input type="text" name="name_bn" class="input-control @error('name_bn') is-invalid @enderror" value="{{ old('name_bn') }}" placeholder="আপনার নাম বাংলায় লিখুন" required>
                    </div>
                </div>

                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">Your Full Name (English) <span class="required">*</span></label>
                        <input type="text" name="name_en" class="input-control @error('name_en') is-invalid @enderror" value="{{ old('name_en') }}" placeholder="Write Your Full Name in English" required>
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
                        <label class="input-label">জন্ম তারিখ (Date of Birth) <span class="required">*</span></label>
                        <input type="date" name="dob" class="input-control @error('dob') is-invalid @enderror" value="{{ old('dob') }}" required>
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
                                <span id="previewPlaceholder">
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                                </span>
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

            <!-- SECTION 4: Rules, Declaration & Consent -->
            <div class="form-section-header">
                <div class="section-num">৪</div>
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
                        আমি <a href="{{ route('guidelines') }}" target="_blank" style="color: var(--primary); font-weight: 700; text-decoration: underline;">নির্দেশনাগুলো</a> পড়েছি ও বুঝেছি। / <em>I have read and understood the <a href="{{ route('guidelines') }}" target="_blank" style="color: var(--primary); font-weight: 700; text-decoration: underline;">participation guidelines</a>.</em> <span class="required">*</span>
                    </span>
                </label>

                <label class="consent-item" style="margin-bottom: 0;">
                    <input type="checkbox" name="rules_agreed" value="1" {{ old('rules_agreed') ? 'checked' : '' }} required>
                    <span class="consent-text">
                        আমি CF Club-এর সকল নিয়ম ও আচরণবিধি মেনে চলতে সম্মত। / <em>I agree to follow the club rules.</em> <span class="required">*</span>
                    </span>
                </label>
            </div>

            <!-- Security Captcha Verification -->
            <div style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: var(--radius-lg); padding: 16px; margin-bottom: 24px; max-width: 440px;">
                @if(isset($googleRecaptchaKey) && $googleRecaptchaKey)
                    <div class="g-recaptcha" data-sitekey="{{ $googleRecaptchaKey }}"></div>
                    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                @else
                    <label class="input-label" style="margin-bottom: 8px; font-weight: 600;">
                        রোবট প্রতিরোধে নিরাপত্তা যাচাই: <strong>{{ $num1 ?? rand(2,8) }} + {{ $num2 ?? rand(1,7) }} = ?</strong> <span class="required">*</span>
                    </label>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <input type="number" name="captcha" class="input-control" placeholder="যোগফল লিখুন" style="width: 140px;" required>
                        <span style="font-size: 13px; color: var(--text-muted);">নিরাপত্তা প্রশ্ন</span>
                    </div>
                @endif
            </div>

            <!-- Touch-Friendly Submit Bar -->
            <div class="submit-bar-wrap" style="display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 12.5px; color: var(--text-muted);">
                    যাচাই শেষে অফিসিয়াল আইডি কার্ড প্রদান করা হবে।
                </span>
                <button type="submit" class="btn btn-primary btn-lg">
                    <span>আবেদন জমা দিন (Submit)</span>
                </button>
            </div>

        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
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
