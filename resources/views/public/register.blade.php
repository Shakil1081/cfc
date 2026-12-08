@extends('layouts.app')

@section('title', 'স্থায়ী সদস্যপদ অনলাইন আবেদন ফরম - চন্দ্রিমা ফিটনেস ক্লাব')
@section('meta_description', 'চন্দ্রিমা ফিটনেস ক্লাব (CF Club)-এর স্থায়ী সদস্য হতে মাত্র ২ মিনিটে অনলাইনে আবেদন করুন। সকাল, বিকাল ও মহিলা শিফট — গ্রীন সিটি, মোহাম্মদপুর, ঢাকা।')

@section('content')
<style>
.chip-group{display:flex;flex-wrap:wrap;gap:8px;}
.chip-group.is-invalid{outline:2px solid #ef4444;border-radius:10px;padding:4px;}
.chip{position:relative;cursor:pointer;}
.chip input{position:absolute;opacity:0;width:1px;height:1px;}
.chip span{display:inline-block;min-width:54px;text-align:center;padding:10px 14px;border:1.5px solid #cbd5e1;border-radius:10px;font-weight:700;background:#fff;transition:all .15s;}
.chip input:checked + span{background:var(--primary);border-color:var(--primary);color:#fff;}
.chip input:focus-visible + span{box-shadow:0 0 0 3px rgba(16,185,129,.35);}
.optional-box{border:1.5px dashed #cbd5e1;border-radius:var(--radius-lg);padding:12px 16px;margin:8px 0 24px;background:#fcfdfe;}
.optional-box summary{display:flex;align-items:center;gap:10px;cursor:pointer;font-weight:700;color:var(--primary-dark);list-style:none;}
.optional-box summary::-webkit-details-marker{display:none;}
.optional-box .optional-arrow{margin-left:auto;transition:transform .2s;}
.optional-box[open] .optional-arrow{transform:rotate(180deg);}
.voice-wrap{position:relative;display:block;}
.voice-wrap .input-control{padding-right:46px;}
.voice-btn{position:absolute;right:6px;top:6px;width:36px;height:36px;border:none;border-radius:50%;background:#ecfdf5;color:var(--primary);font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center;}
.voice-btn.listening{background:#ef4444;color:#fff;animation:voicePulse 1s infinite;}
@keyframes voicePulse{0%{box-shadow:0 0 0 0 rgba(239,68,68,.5);}70%{box-shadow:0 0 0 10px rgba(239,68,68,0);}100%{box-shadow:0 0 0 0 rgba(239,68,68,0);}}
.reg-hero{padding:34px 0 44px !important;text-align:center;}
.reg-hero::before{content:"";position:absolute;left:-80px;bottom:-120px;width:280px;height:280px;border-radius:50%;background:rgba(255,255,255,.06);pointer-events:none;}
.reg-hero-slogan{font-size:34px;line-height:1.35;font-weight:800;margin:0 0 6px;color:#fff;letter-spacing:.2px;text-shadow:0 2px 12px rgba(0,0,0,.25);}
.reg-hero-club{display:inline-block;font-size:20px;font-weight:800;color:#064e3b;background:#fff;padding:6px 20px;border-radius:50px;margin-bottom:14px;box-shadow:0 4px 14px rgba(0,0,0,.18);letter-spacing:.3px;}
.reg-hero-en{font-size:15px;font-style:italic;color:#a7f3d0;margin:0;letter-spacing:.3px;}
.reg-hero-divider{width:64px;height:3px;border-radius:3px;background:var(--accent);margin:16px auto;}
.reg-hero-sub{font-size:16px;font-weight:600;color:#ecfdf5;margin:0;}
.reg-hero-points{display:flex;gap:8px;justify-content:center;flex-wrap:wrap;}
.reg-hero-points span{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.22);padding:6px 12px;border-radius:50px;font-size:13px;font-weight:600;color:#fff;}
.reg-br{display:none;}
@media (max-width:600px){
  .reg-hero{padding:26px 0 34px !important;}
  .reg-hero-slogan{font-size:25px;}
  .reg-hero-club{font-size:17px;padding:5px 16px;margin-bottom:12px;}
  .reg-br{display:inline;}
  .reg-hero-en{font-size:13px;}
  .reg-hero-sub{font-size:14.5px;}
  .reg-hero-points span{font-size:12px;padding:5px 10px;}
}
.reg-hero-free{display:inline-block;margin-top:12px;background:var(--accent);color:#064e3b;font-weight:800;font-size:15px;padding:6px 16px;border-radius:50px;}
</style>
<!-- Hero Header -->
<section class="hero-banner reg-hero">
    <div class="container hero-content">
        <div class="reg-hero-club">{{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }}</div>
        <h1 class="reg-hero-slogan">সুস্থ দেহ প্রশান্ত মন,<br class="reg-br"> কর্মব্যস্ত সুখী জীবন</h1>

        <div class="reg-hero-divider"></div>

        <p class="reg-hero-sub">স্থায়ী সদস্যপদের জন্য অনলাইনে আবেদন করুন</p>
        @if((float) setting('membership_fee', 0) <= 0)
            <div class="reg-hero-free">🎉 নিবন্ধন সম্পূর্ণ বিনামূল্যে</div>
        @endif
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
            <!-- Anti-bot honeypot (hidden from people) -->
            <div style="position:absolute;left:-9999px;" aria-hidden="true">
                <input type="text" name="cfc_hp_note" value="" tabindex="-1" autocomplete="off" readonly onfocus="this.removeAttribute('readonly')">
            </div>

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

            <!-- SECTION 1: Essential Information -->
            <div class="form-section-header">
                <div class="section-num">১</div>
                <h3 class="section-title-text">প্রয়োজনীয় তথ্য (Required Information)</h3>
            </div>

            <div class="form-grid">
                <!-- Photo Upload with Live Preview -->
                <div class="col-12">
                    <div class="input-group">
                        <label class="input-label">পাসপোর্ট সাইজের ছবি (Photo) <span class="required">*</span></label>
                        <div class="photo-uploader-wrap">
                            <div class="photo-preview-box" id="previewContainer" role="button" tabindex="0" title="সেলফি তুলুন" onclick="openSelfie()" style="cursor: pointer;">
                                <span id="previewPlaceholder" @if(old('photo_temp')) style="display: none;" @endif>
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                                </span>
                                <img id="imagePreview" alt="Preview" @if(old('photo_temp')) src="{{ storage_asset(old('photo_temp')) }}" @else style="display: none;" @endif>
                            </div>
                            <div style="flex: 1;">
                                <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 6px;">
                                    <button type="button" class="btn btn-primary btn-sm" onclick="openSelfie()">📷 সেলফি তুলুন</button>
                                    <button type="button" class="btn btn-outline btn-sm" onclick="document.getElementById('photoInput').click()">🖼 গ্যালারি থেকে</button>
                                </div>
                                <!-- Real upload field (hidden; filled by the buttons above) -->
                                <!-- Photo kept by the server after a form error (so it isn't lost) -->
                                <input type="hidden" name="photo_temp" id="photoTemp" value="{{ old('photo_temp') }}">
                                <input type="file" name="photo" id="photoInput" accept="image/*" onchange="previewMobilePhoto(this)" style="display: none;">
                                <!-- Fallback for phones without live camera access: opens the front camera app -->
                                <input type="file" id="selfieFallback" accept="image/*" capture="user" style="display: none;" onchange="useFileForPhoto(this.files[0])">
                                <span class="input-help">সেলফি তুলুন অথবা গ্যালারি থেকে ছবি দিন — বড় ছবি নিজে থেকেই ছোট হয়ে যাবে</span>
                                <div id="photoRequiredMsg" style="display: none; color: #dc2626; font-size: 13px; font-weight: 700; margin-top: 4px;">⚠️ ছবি দেওয়া বাধ্যতামূলক — সেলফি তুলুন অথবা গ্যালারি থেকে ছবি দিন।</div>
                                @error('photo')<div style="color: #dc2626; font-size: 13px; font-weight: 700; margin-top: 4px;">⚠️ ছবি দেওয়া বাধ্যতামূলক — সেলফি তুলুন অথবা গ্যালারি থেকে ছবি দিন।</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">আপনার নিজের নাম লিখুন (বাংলা) <span class="required">*</span></label>
                        <input data-voice="bn-BD" type="text" name="name_bn" class="input-control @error('name_bn') is-invalid @enderror" value="{{ old('name_bn') }}" placeholder="আপনার নাম বাংলায় লিখুন" autocomplete="name" required>
                    </div>
                </div>

                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">Your Full Name (English) <span class="required">*</span></label>
                        <input data-voice="en-US" type="text" name="name_en" class="input-control @error('name_en') is-invalid @enderror" value="{{ old('name_en') }}" placeholder="Write Your Full Name in English" autocomplete="name" required>
                    </div>
                </div>

                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">মোবাইল নম্বর <span class="required">*</span></label>
                        <input type="tel" name="phone" inputmode="numeric" maxlength="20" class="input-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" autocomplete="tel" title="১১ ডিজিটের মোবাইল নম্বর (01XXXXXXXXX)" required>
                        <span class="input-help">লগইন আইডি ও এসএমএস নোটিফিকেশনের জন্য ব্যবহৃত হবে</span>
                    </div>
                </div>

                <div class="col-6">
                    <div class="input-group">
                        <label class="input-label">জন্ম তারিখ (Date of Birth) <span class="required">*</span></label>
                        <input type="date" name="dob" class="input-control @error('dob') is-invalid @enderror" value="{{ old('dob') }}" max="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group">
                        <label class="input-label">লিঙ্গ (Gender) <span class="required">*</span></label>
                        <div class="chip-group @error('gender') is-invalid @enderror">
                            @foreach(\App\Models\Member::GENDERS as $gKey => $gLabel)
                                <label class="chip">
                                    <input type="radio" name="gender" value="{{ $gKey }}" {{ old('gender') == $gKey ? 'checked' : '' }} required>
                                    <span>{{ $gLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group">
                        <label class="input-label">বর্তমান ঠিকানা <span class="required">*</span></label>
                        <textarea data-voice="bn-BD" name="present_address" rows="2" class="input-control @error('present_address') is-invalid @enderror" placeholder="বাসা/হোল্ডিং, রোড, এলাকা" required>{{ old('present_address') }}</textarea>
                    </div>
                </div>

                <!-- Profession (tap to choose) -->
                @php
                    $professions = ['শিক্ষার্থী (Student)', 'চাকরিজীবী (Job)', 'ব্যবসায়ী (Business)', 'ডাক্তার (Doctor)', 'ইঞ্জিনিয়ার (Engineer)', 'শিক্ষক (Teacher)', 'গৃহিণী (Homemaker)', 'অবসরপ্রাপ্ত (Retired)', 'অন্যান্য (Other)'];
                    $oldOcc = old('occupation_choice');
                @endphp
                <div class="col-12">
                    <div class="input-group">
                        <label class="input-label">পেশা (Profession)</label>
                        <div class="chip-group">
                            @foreach($professions as $p)
                                <label class="chip">
                                    <input type="radio" name="occupation_choice" value="{{ $p }}" {{ $oldOcc == $p ? 'checked' : '' }}
                                           onchange="document.getElementById('occOtherWrap').style.display = this.value === 'অন্যান্য (Other)' ? 'block' : 'none'">
                                    <span>{{ $p }}</span>
                                </label>
                            @endforeach
                        </div>
                        <div id="occOtherWrap" style="margin-top: 8px; display: {{ $oldOcc == 'অন্যান্য (Other)' ? 'block' : 'none' }};">
                            <input data-voice="bn-BD" type="text" name="occupation_other" class="input-control" value="{{ old('occupation_other') }}" placeholder="আপনার পেশা লিখুন">
                        </div>
                    </div>
                </div>

                <!-- Emergency contact (required) -->
                <div class="col-12">
                    <div style="background: #fff7ed; border: 1.5px solid #fed7aa; border-radius: var(--radius-md); padding: 14px 16px;">
                        <label class="input-label" style="display: block; margin-bottom: 4px;">🚑 জরুরী যোগাযোগ (Emergency Contact) <span class="required">*</span></label>
                        <span class="input-help" style="display: block; margin-bottom: 10px;">ব্যায়ামের সময় কোনো দুর্ঘটনা ঘটলে আমরা এই ব্যক্তিকে ফোন করব।</span>
                        <div class="form-grid" style="margin: 0;">
                            <div class="col-4">
                                <div class="input-group" style="margin-bottom: 0;">
                                    <label class="input-label">নাম <span class="required">*</span></label>
                                    <input data-voice="bn-BD" type="text" name="emergency_contact_person" class="input-control @error('emergency_contact_person') is-invalid @enderror" value="{{ old('emergency_contact_person') }}" placeholder="জরুরী ব্যক্তির নাম" required>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="input-group" style="margin-bottom: 0;">
                                    <label class="input-label">সম্পর্ক <span class="required">*</span></label>
                                    <input data-voice="bn-BD" type="text" name="emergency_contact_relation" list="relationList" class="input-control @error('emergency_contact_relation') is-invalid @enderror" value="{{ old('emergency_contact_relation') }}" placeholder="পিতা / ভাই / স্ত্রী / বন্ধু" required>
                                    <datalist id="relationList">
                                        @foreach(['পিতা', 'মাতা', 'স্বামী', 'স্ত্রী', 'পুত্র', 'কন্যা', 'সন্তান', 'ছেলে', 'মেয়ে', 'ভাই', 'বোন', 'বন্ধু', 'আত্মীয়'] as $r)
                                            <option value="{{ $r }}">
                                        @endforeach
                                    </datalist>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="input-group" style="margin-bottom: 0;">
                                    <label class="input-label">মোবাইল নম্বর <span class="required">*</span></label>
                                    <input type="tel" name="emergency_contact_phone" inputmode="numeric" maxlength="20" class="input-control @error('emergency_contact_phone') is-invalid @enderror" value="{{ old('emergency_contact_phone') }}" placeholder="01XXXXXXXXX" title="১১ ডিজিটের মোবাইল নম্বর" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- T-Shirt Size (tap to choose) -->
                <div class="col-12">
                    <div class="input-group">
                        <label class="input-label">টি-শার্ট সাইজ (T-Shirt Size) <span class="required">*</span></label>
                        <div class="chip-group @error('tshirt_size') is-invalid @enderror">
                            @foreach(['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'] as $ts)
                                <label class="chip">
                                    <input type="radio" name="tshirt_size" value="{{ $ts }}" {{ old('tshirt_size') == $ts ? 'checked' : '' }} required>
                                    <span>{{ $ts }}</span>
                                </label>
                            @endforeach
                        </div>
                        <span class="input-help">ক্লাবের অফিসিয়াল জার্সির জন্য আপনার সাইজ বেছে নিন</span>
                    </div>
                </div>

                <!-- Shift (tap to choose) -->
                <div class="col-12">
                    <div class="input-group">
                        <label class="input-label">কোন শিফটে আসবেন? (Shift)</label>
                        <div class="chip-group">
                            @foreach(\App\Models\Member::SHIFTS as $sk => $sl)
                                <label class="chip">
                                    <input type="radio" name="shift" value="{{ $sk }}" {{ old('shift', 'morning') == $sk ? 'checked' : '' }}>
                                    <span>{{ $sl }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Activities (tick any) -->
                <div class="col-12">
                    <div class="input-group">
                        <label class="input-label">কোন কার্যক্রমে অংশ নেবেন? (একাধিক বাছাই করা যাবে)</label>
                        <div class="chip-group">
                            @foreach(\App\Models\Member::ACTIVITIES as $ak => $al)
                                <label class="chip">
                                    <input type="checkbox" name="activities[]" value="{{ $ak }}" {{ in_array($ak, old('activities', [])) ? 'checked' : '' }}>
                                    <span>{{ $al }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Blood group (tap to choose) -->
                <div class="col-12">
                    <div class="input-group">
                        <label class="input-label">রক্তের গ্রুপ (Blood Group)</label>
                        <div class="chip-group">
                            @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
                                <label class="chip">
                                    <input type="radio" name="blood_group" value="{{ $bg }}" {{ old('blood_group') == $bg ? 'checked' : '' }}>
                                    <span>{{ $bg }}</span>
                                </label>
                            @endforeach
                        </div>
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
                            <textarea data-voice="bn-BD" name="medical_issue_details" rows="2" class="input-control" placeholder="যেমন: হাঁপানি, উচ্চ রক্তচাপ, হৃদরোগ বা পুরাতন ইনজুরি">{{ old('medical_issue_details') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: Optional details (collapsed by default) -->
            <details class="optional-box" {{ $errors->hasAny(['religion','email','father_husband_name','mother_name','nid_passport','permanent_address','height','weight','fitness_experience']) ? 'open' : '' }}>
                <summary>
                    <span class="section-num">২</span>
                    <span>আরও তথ্য দিন (ঐচ্ছিক) — <em>More details (optional)</em></span>
                    <span class="optional-arrow">▾</span>
                </summary>

                <div class="form-grid" style="margin-top: 16px;">
                    <div class="col-6">
                        <div class="input-group">
                            <label class="input-label">ই-মেইল এড্রেস</label>
                            <input type="email" name="email" class="input-control" value="{{ old('email') }}" placeholder="example@email.com" autocomplete="email">
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="input-group">
                            <label class="input-label">ধর্ম (Religion)</label>
                            <div class="chip-group">
                                @foreach(\App\Models\Member::RELIGIONS as $rKey => $rLabel)
                                    <label class="chip">
                                        <input type="radio" name="religion" value="{{ $rKey }}" {{ old('religion') == $rKey ? 'checked' : '' }}>
                                        <span>{{ $rLabel }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="input-group">
                            <label class="input-label">পিতা / স্বামীর নাম</label>
                            <input data-voice="bn-BD" type="text" name="father_husband_name" class="input-control" value="{{ old('father_husband_name') }}" placeholder="পিতা অথবা স্বামীর নাম">
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="input-group">
                            <label class="input-label">মাতার নাম</label>
                            <input data-voice="bn-BD" type="text" name="mother_name" class="input-control" value="{{ old('mother_name') }}" placeholder="মাতার নাম">
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="input-group">
                            <label class="input-label">NID / পাসপোর্ট নম্বর</label>
                            <input type="text" name="nid_passport" inputmode="numeric" class="input-control" value="{{ old('nid_passport') }}" placeholder="জাতীয় পরিচয়পত্র বা পাসপোর্ট নং">
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="input-group">
                            <label class="input-label">স্থায়ী ঠিকানা</label>
                            <input data-voice="bn-BD" type="text" name="permanent_address" class="input-control" value="{{ old('permanent_address') }}" placeholder="গ্রাম/মহল্লা, ডাকঘর, থানা, জেলা">
                        </div>
                    </div>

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
                            <input data-voice="bn-BD" type="text" name="fitness_experience" class="input-control" value="{{ old('fitness_experience') }}" placeholder="রানিং / জিম / নতুন">
                        </div>
                    </div>
                </div>
            </details>

            <!-- SECTION 4: Rules, Declaration & Consent -->
            <div class="form-section-header">
                <div class="section-num">৩</div>
                <h3 class="section-title-text">অঙ্গীকারনামা ও সম্মতি (Rules & Consent)</h3>
            </div>

            <div class="guidelines-box">
                <h4>সিএফ ক্লাব – সাধারণ নীতিমালা ও নিরাপত্তা নির্দেশিকা:</h4>
                <ol class="guidelines-list">
                    <li>আমি অঙ্গীকার করিতেছি যে, ক্লাবের সমস্ত নিয়ম-কানুন ও শৃঙ্খলা সম্পূর্ণভাবে মেনে চলব।</li>
                    <li>ব্যায়াম চলাকালীন নিজের অসাবধানতা বা শারীরিক অসুস্থতাজনিত কারণে কোনো দুর্ঘটনা ঘটলে ক্লাব কর্তৃপক্ষ দায়ী থাকবে না।</li>
@if((float) setting('membership_fee', 0) > 0)
                    <li>স্থায়ী সদস্যপদের নিয়ম অনুযায়ী নির্ধারিত এককালীন ফি (৳ {{ number_format((float) setting('membership_fee'), 0) }}) পরিশোধ করতে হবে।</li>
                    @else
                    <li>স্থায়ী সদস্যপদ সম্পূর্ণ বিনামূল্যে — কোনো নিবন্ধন ফি নেই।</li>
                    @endif
                    <li>ক্লাবের সরঞ্জাম ব্যবহারের পর যথাস্থানে গুছিয়ে রাখতে হবে এবং অন্যের নিরাপত্তায় বিঘ্ন সৃষ্টি করা যাবে না।</li>
                </ol>
            </div>

            <div style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: var(--radius-lg); padding: 14px 16px; margin-bottom: 24px;">
                <label class="consent-item" style="margin-bottom: 0;">
                    <input type="checkbox" name="terms_accepted" value="1" {{ old('terms_accepted') ? 'checked' : '' }} required>
                    <span class="consent-text">
                        আমি <a href="{{ route('guidelines') }}" target="_blank" style="color: var(--primary); font-weight: 700; text-decoration: underline;">নির্দেশনাগুলো</a> পড়েছি ও বুঝেছি এবং CF Club-এর সকল নিয়ম ও আচরণবিধি মেনে চলতে সম্মত। / <em>I have read the <a href="{{ route('guidelines') }}" target="_blank" style="color: var(--primary); font-weight: 700; text-decoration: underline;">participation guidelines</a> and agree to follow the club rules.</em> <span class="required">*</span>
                    </span>
                </label>
            </div>

            <!-- Security Captcha Verification -->
            <div style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: var(--radius-lg); padding: 16px; margin-bottom: 24px;">
                @if(isset($googleRecaptchaKey) && $googleRecaptchaKey)
                    <div class="g-recaptcha" data-sitekey="{{ $googleRecaptchaKey }}"></div>
                    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                @else
                    <label class="input-label" style="margin-bottom: 10px; font-weight: 800; font-size: 15px; color: var(--text-dark); display: block;">
                        🛡 রোবট প্রতিরোধে নিরাপত্তা যাচাই <span class="required">*</span>
                    </label>
                    <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                        <span style="font-size: 26px; font-weight: 900; color: var(--primary-dark); background: #ecfdf5; border: 2px solid var(--primary); border-radius: 10px; padding: 4px 16px; letter-spacing: 1px; white-space: nowrap;">
                            {{ $num1 ?? rand(2,8) }} + {{ $num2 ?? rand(1,7) }} = ?
                        </span>
                        <input type="number" name="captcha" inputmode="numeric" class="input-control" placeholder="উত্তর" style="flex: 1; min-width: 120px; font-size: 20px; font-weight: 800; text-align: center;" required>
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

    <!-- Selfie camera modal -->
    <div id="selfieModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,.85); z-index: 9999; align-items: center; justify-content: center; padding: 16px;">
        <div style="background: #fff; border-radius: 16px; padding: 16px; width: 100%; max-width: 420px; text-align: center;">
            <h3 style="margin-bottom: 4px; color: var(--primary-dark);">📷 সেলফি তুলুন</h3>
            <p style="font-size: 12.5px; color: var(--text-muted); margin-bottom: 10px;">মুখ ফ্রেমের মাঝে রাখুন, আলোর দিকে মুখ করুন।</p>
            <div style="position: relative; width: 100%; aspect-ratio: 3 / 4; background: #000; border-radius: 12px; overflow: hidden;">
                <video id="selfieVideo" autoplay playsinline muted style="width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1);"></video>
                <canvas id="selfieCanvas" style="display: none; width: 100%; height: 100%; object-fit: cover;"></canvas>
                <!-- face guide -->
                <div style="position: absolute; left: 20%; top: 12%; width: 60%; height: 62%; border: 3px dashed rgba(255,255,255,.75); border-radius: 50%; pointer-events: none;"></div>
            </div>
            <div style="display: flex; gap: 8px; justify-content: center; margin-top: 12px; flex-wrap: wrap;">
                <button type="button" class="btn btn-primary" id="selfieSnap" onclick="snapSelfie()">● ছবি তুলুন</button>
                <button type="button" class="btn btn-primary" id="selfieUse" onclick="useSelfie()" style="display: none;">✓ এই ছবি ব্যবহার করুন</button>
                <button type="button" class="btn btn-outline" id="selfieRetake" onclick="retakeSelfie()" style="display: none;">↺ আবার তুলুন</button>
                <button type="button" class="btn btn-outline" onclick="closeSelfie()">বাতিল</button>
            </div>
        </div>
    </div>

    <!-- Member discounts preview -->
    @php $topPartners = \App\Models\Partner::forDisplay(4); @endphp
    @if($topPartners->isNotEmpty())
        <div class="form-card" style="margin-top: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 14px;">
                <h3 style="color: var(--primary-dark); font-size: 18px; margin: 0;">🎁 সদস্য হলে যেসব ছাড় পাবেন</h3>
                <a href="{{ route('benefits') }}" class="btn btn-outline btn-sm">সব দেখুন →</a>
            </div>
            @include('partials.partner-cards', ['partners' => $topPartners])
        </div>
    @endif

    <!-- QR code: scan to open this registration page -->
    @php
        $regUrl = route('register');
        $qrSmall = 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&margin=8&data=' . urlencode($regUrl);
        $qrLarge = 'https://api.qrserver.com/v1/create-qr-code/?size=1000x1000&margin=20&format=png&data=' . urlencode($regUrl);
    @endphp
    <div class="form-card" style="margin-top: 24px; display: flex; gap: 20px; align-items: center; flex-wrap: wrap; justify-content: center; text-align: left;">
        <img src="{{ $qrSmall }}" width="180" height="180" alt="রেজিস্ট্রেশন পেজের QR কোড" loading="lazy"
             style="border: 1.5px solid var(--border-color); border-radius: 12px; background: #fff;">
        <div style="flex: 1; min-width: 220px;">
            <h3 style="color: var(--primary-dark); font-size: 18px; margin-bottom: 6px;">QR স্ক্যান করে আবেদন করুন</h3>
            <p style="font-size: 13.5px; color: var(--text-muted); margin-bottom: 12px;">
                মোবাইল ক্যামেরা দিয়ে এই QR কোড স্ক্যান করলেই রেজিস্ট্রেশন পেজ খুলে যাবে। বন্ধু ও পরিবারের সাথে শেয়ার করুন।
                <br><em>Scan with your phone camera to open the registration form.</em>
            </p>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <a href="{{ $qrLarge }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm">⬇ বড় QR (প্রিন্টের জন্য)</a>
                <button type="button" class="btn btn-outline btn-sm" onclick="copyRegLink(this)" data-url="{{ $regUrl }}">🔗 লিংক কপি করুন</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Voice typing (Bangla / English) using the browser's speech recognition
(function () {
    const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (!SR) return; // not supported (e.g. Firefox): no mic buttons shown

    let active = null; // { rec, btn }

    function stop() {
        if (active) { active.rec.stop(); }
    }

    document.querySelectorAll('[data-voice]').forEach(function (field) {
        const wrap = document.createElement('span');
        wrap.className = 'voice-wrap';
        field.parentNode.insertBefore(wrap, field);
        wrap.appendChild(field);

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'voice-btn';
        btn.title = field.dataset.voice === 'bn-BD' ? 'বাংলায় বলুন' : 'Speak in English';
        btn.setAttribute('aria-label', btn.title);
        btn.textContent = '🎤';
        wrap.appendChild(btn);

        btn.addEventListener('click', function () {
            if (active && active.btn === btn) { stop(); return; }
            stop();

            const rec = new SR();
            rec.lang = field.dataset.voice;
            rec.interimResults = true;
            rec.continuous = field.tagName === 'TEXTAREA';
            const before = field.value ? field.value.replace(/\s*$/, ' ') : '';
            let finalText = '';

            rec.onresult = function (e) {
                let interim = '';
                for (let i = e.resultIndex; i < e.results.length; i++) {
                    const t = e.results[i][0].transcript;
                    if (e.results[i].isFinal) { finalText += t + ' '; } else { interim += t; }
                }
                field.value = (before + finalText + interim).replace(/\s+/g, ' ').trimStart();
            };
            rec.onerror = function (e) {
                if (e.error === 'not-allowed' || e.error === 'service-not-allowed') {
                    alert('মাইক্রোফোন ব্যবহারের অনুমতি দিন (ব্রাউজারের সেটিংস থেকে)।');
                }
            };
            rec.onend = function () {
                btn.classList.remove('listening');
                btn.textContent = '🎤';
                field.value = field.value.trim();
                field.dispatchEvent(new Event('input', { bubbles: true }));
                if (active && active.rec === rec) active = null;
            };

            btn.classList.add('listening');
            btn.textContent = '■';
            active = { rec: rec, btn: btn };
            field.focus();
            rec.start();
        });
    });
})();

// ===== Selfie camera =====
let selfieStream = null;

function useFileForPhoto(file) {
    if (!file) return;
    const input = document.getElementById('photoInput');
    const dt = new DataTransfer();
    dt.items.add(file);
    input.files = dt.files;
    previewMobilePhoto(input); // compress + preview
}

function openSelfie() {
    // No live camera API (old browser / not https): use the phone's camera app instead
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia || typeof DataTransfer === 'undefined') {
        document.getElementById('selfieFallback').click();
        return;
    }
    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: { ideal: 1280 }, height: { ideal: 1280 } }, audio: false })
        .then(function (stream) {
            selfieStream = stream;
            const video = document.getElementById('selfieVideo');
            video.srcObject = stream;
            retakeSelfie();
            document.getElementById('selfieModal').style.display = 'flex';
        })
        .catch(function () {
            // Permission denied or no camera: fall back to the camera app / file picker
            document.getElementById('selfieFallback').click();
        });
}

function snapSelfie() {
    const video = document.getElementById('selfieVideo');
    const canvas = document.getElementById('selfieCanvas');
    // Crop to a 3:4 portrait from the centre of the video
    const vw = video.videoWidth, vh = video.videoHeight;
    let cw = vw, ch = Math.round(vw * 4 / 3);
    if (ch > vh) { ch = vh; cw = Math.round(vh * 3 / 4); }
    canvas.width = cw; canvas.height = ch;
    const ctx = canvas.getContext('2d');
    ctx.translate(cw, 0); ctx.scale(-1, 1); // un-mirror so the saved photo matches the preview
    ctx.drawImage(video, (vw - cw) / 2, (vh - ch) / 2, cw, ch, 0, 0, cw, ch);
    video.style.display = 'none';
    canvas.style.display = 'block';
    document.getElementById('selfieSnap').style.display = 'none';
    document.getElementById('selfieUse').style.display = '';
    document.getElementById('selfieRetake').style.display = '';
}

function retakeSelfie() {
    document.getElementById('selfieVideo').style.display = 'block';
    document.getElementById('selfieCanvas').style.display = 'none';
    document.getElementById('selfieSnap').style.display = '';
    document.getElementById('selfieUse').style.display = 'none';
    document.getElementById('selfieRetake').style.display = 'none';
}

function useSelfie() {
    document.getElementById('selfieCanvas').toBlob(function (blob) {
        useFileForPhoto(new File([blob], 'selfie.jpg', { type: 'image/jpeg' }));
        closeSelfie();
    }, 'image/jpeg', 0.9);
}

function closeSelfie() {
    if (selfieStream) { selfieStream.getTracks().forEach(function (t) { t.stop(); }); selfieStream = null; }
    document.getElementById('selfieModal').style.display = 'none';
}

document.getElementById('previewContainer').addEventListener('keydown', function (e) {
    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openSelfie(); }
});

// Phone boxes: allow "01703 305309", "01892-604444", "+8801..." — keep digits only
document.querySelectorAll('input[type="tel"]').forEach(function (el) {
    function clean() {
        let d = el.value.replace(/[^0-9]/g, '');
        if (d.startsWith('880')) d = d.slice(2);      // +880 1703... → 01703...
        if (d.length === 10 && d.startsWith('1')) d = '0' + d; // 1703305309 → 01703305309
        el.value = d;
    }
    el.addEventListener('blur', clean);
    el.addEventListener('paste', function () { setTimeout(clean, 0); });
    if (el.form) el.form.addEventListener('submit', clean);
});

// Photo is required: the file input is hidden, so check it ourselves on submit
(function () {
    const input = document.getElementById('photoInput');
    if (!input || !input.form) return;
    input.form.addEventListener('submit', function (e) {
        if (input.files && input.files.length) return;
        if (document.getElementById('photoTemp').value) return; // photo kept from the previous attempt
        e.preventDefault(); e.stopImmediatePropagation();
        const msg = document.getElementById('photoRequiredMsg');
        msg.style.display = 'block';
        document.getElementById('previewContainer').style.outline = '3px solid #dc2626';
        document.getElementById('previewContainer').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }, true);
    input.addEventListener('change', function () {
        if (input.files && input.files.length) {
            document.getElementById('photoRequiredMsg').style.display = 'none';
            document.getElementById('previewContainer').style.outline = '';
        }
    });
})();

// Copy registration link
function copyRegLink(btn) {
    const url = btn.dataset.url;
    const done = function () { btn.textContent = '✓ কপি হয়েছে'; setTimeout(function () { btn.textContent = '🔗 লিংক কপি করুন'; }, 2000); };
    if (navigator.clipboard) { navigator.clipboard.writeText(url).then(done); }
    else { const t = document.createElement('textarea'); t.value = url; document.body.appendChild(t); t.select(); document.execCommand('copy'); t.remove(); done(); }
}

// Live photo preview + automatic compression of big photos (max 1000px, JPEG)
const PHOTO_MAX_SIDE = 1000, PHOTO_QUALITY = 0.82, PHOTO_SKIP_BELOW = 300 * 1024;

function showPhotoPreview(file) {
    const _m = document.getElementById('photoRequiredMsg'); if (_m) { _m.style.display = 'none'; document.getElementById('previewContainer').style.outline = ''; }
    const preview = document.getElementById('imagePreview');
    preview.src = URL.createObjectURL(file);
    preview.style.display = 'block';
    document.getElementById('previewPlaceholder').style.display = 'none';
}

function previewMobilePhoto(input) {
    const file = input.files && input.files[0];
    if (!file) return;
    const help = input.parentNode.querySelector('.input-help');

    if (!file.type.startsWith('image/') || typeof DataTransfer === 'undefined') {
        showPhotoPreview(file);
        return;
    }

    const img = new Image();
    img.onload = function () {
        const longest = Math.max(img.naturalWidth, img.naturalHeight);
        if (file.size <= PHOTO_SKIP_BELOW && longest <= PHOTO_MAX_SIDE) {
            showPhotoPreview(file);
            return;
        }
        const scale = Math.min(1, PHOTO_MAX_SIDE / longest);
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(img.naturalWidth * scale);
        canvas.height = Math.round(img.naturalHeight * scale);
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#fff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

        canvas.toBlob(function (blob) {
            if (!blob || blob.size >= file.size) { showPhotoPreview(file); return; }
            const name = file.name.replace(/\.[^.]+$/, '') + '.jpg';
            const small = new File([blob], name, { type: 'image/jpeg' });
            const dt = new DataTransfer();
            dt.items.add(small);
            input.files = dt.files;
            showPhotoPreview(small);
            if (help) {
                help.textContent = 'ছবি ছোট করা হয়েছে: ' + (file.size / 1048576).toFixed(1) + ' MB → ' + Math.round(small.size / 1024) + ' KB ✓';
            }
        }, 'image/jpeg', PHOTO_QUALITY);
    };
    img.onerror = function () { showPhotoPreview(file); };
    img.src = URL.createObjectURL(file);
}
</script>
@include('partials.register-live-validation')
@endsection
