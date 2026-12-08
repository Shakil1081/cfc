@extends('layouts.admin')

@section('title', 'সাইট সেটিংস ও এসইও মেটা - চন্দ্রিমা ফিটনেস ক্লাব Admin')

@section('content')
<div style="margin-bottom: 24px;">
    <h1 style="font-size: 24px; color: var(--text-dark); margin-bottom: 4px;">ওয়েবসাইট সেটিংস ও এসইও কনফিগারেশন</h1>
    <p style="font-size: 13.5px; color: var(--text-muted);">লোগো, ক্লাবের নাম, স্লোগান, এসইও মেটা ট্যাগ, সোশ্যাল ইমেজ ও যোগাযোগের তথ্য পরিবর্তন করুন</p>
</div>

<div class="form-card" style="max-width: 900px; padding: 32px;">
    
    @if ($errors->any())
        <div class="alert alert-danger" style="margin-bottom: 24px;">
            <ul style="padding-left: 18px; margin: 0; font-size: 13.5px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- SECTION 1: Branding & Identity -->
        <div class="form-section-header">
            <div class="section-num">১</div>
            <h3 class="section-title-text">ব্র্যান্ডিং, লোগো ও ক্লাবের নাম</h3>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; background: #f8fafc; padding: 18px; border-radius: var(--radius-md); border: 1px solid var(--border-color); margin-bottom: 20px;">
            <div>
                <label class="input-label">ক্লাব লোগো (Header & ID Card Logo)</label>
                <div style="display: flex; align-items: center; gap: 14px; margin-top: 6px;">
                    <div style="width: 60px; height: 60px; border-radius: 8px; border: 1.5px dashed #cbd5e1; display: flex; align-items: center; justify-content: center; background: #fff; overflow: hidden;">
                        @if(setting('site_logo'))
                            <img src="{{ storage_asset(setting('site_logo')) }}" alt="Logo" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                        @else
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2"><path d="M6 5v14M18 5v14M2 9h4M18 9h4M2 15h4M18 15h4M6 12h12"/></svg>
                        @endif
                    </div>
                    <input type="file" name="site_logo" class="input-control" accept="image/*" style="padding: 6px; font-size: 12px;">
                </div>
                <span class="input-help">PNG বা SVG ফরম্যাট সুপারিশকৃত (Max 2MB)</span>
            </div>

            <div>
                <label class="input-label">ব্রাউজার ফেভিকন (Favicon)</label>
                <div style="display: flex; align-items: center; gap: 14px; margin-top: 6px;">
                    <div style="width: 44px; height: 44px; border-radius: 8px; border: 1.5px dashed #cbd5e1; display: flex; align-items: center; justify-content: center; background: #fff; overflow: hidden;">
                        @if(setting('site_favicon'))
                            <img src="{{ storage_asset(setting('site_favicon')) }}" alt="Favicon" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                        @else
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2"><path d="M6 5v14M18 5v14M2 9h4M18 9h4M2 15h4M18 15h4M6 12h12"/></svg>
                        @endif
                    </div>
                    <input type="file" name="site_favicon" class="input-control" accept="image/*" style="padding: 6px; font-size: 12px;">
                </div>
                <span class="input-help">ব্রাউজার ট্যাবে প্রদর্শিত ছোট আইকন (ICO, PNG)</span>
            </div>
        </div>

        <div class="form-grid">
            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">ক্লাবের নাম (বাংলা) <span class="required">*</span></label>
                    <input type="text" name="site_name_bn" class="input-control" value="{{ old('site_name_bn', setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব')) }}" required>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">Club Name (English) <span class="required">*</span></label>
                    <input type="text" name="site_name_en" class="input-control" value="{{ old('site_name_en', setting('site_name_en', 'CF Club (Community Fitness Club)')) }}" required>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">স্লোগান / মটো (বাংলা)</label>
                    <input type="text" name="tagline_bn" class="input-control" value="{{ old('tagline_bn', setting('tagline_bn', 'সুস্থ দেহ প্রশান্ত মন, কর্মব্যস্ত সুখী জীবন')) }}">
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">Tagline / Motto (English)</label>
                    <input type="text" name="tagline_en" class="input-control" value="{{ old('tagline_en', setting('tagline_en', 'Healthy Body, Peaceful Mind, Busy & Happy Life')) }}">
                </div>
            </div>
        </div>

        <div class="input-group" style="margin-top: 14px;">
            <label class="input-label">ক্লাবের সংক্ষিপ্ত পরিচিতি (About Short Summary)</label>
            <textarea name="about_short" rows="2" class="input-control">{{ old('about_short', setting('about_short', 'একটি সম্পূর্ণ স্বেচ্ছাসেবী ও কমিউনিটি ভিত্তিক সকালের ফিটনেস ক্লাব। নিয়মিত ব্যায়াম, সুস্থ জীবনযাপন এবং সামাজিক সম্প্রীতি গড়ে তোলাই আমাদের লক্ষ্য।')) }}</textarea>
        </div>


        <!-- SECTION 2: SEO Meta Information -->
        <div class="form-section-header" style="margin-top: 30px;">
            <div class="section-num">২</div>
            <h3 class="section-title-text">এসইও মেটা ট্যাগ ও সোশ্যাল শেয়ারিং (SEO & Social Sharing)</h3>
        </div>

        <div class="input-group">
            <label class="input-label">ডিফল্ট মেটা টাইটেল (SEO Meta Title)</label>
            <input type="text" name="meta_title" class="input-control" value="{{ old('meta_title', setting('meta_title', 'CF Club (সিএফ ক্লাব) - চন্দ্রিমা ফিটনেস ক্লাব | সুস্থ দেহ প্রশান্ত মন, কর্মব্যস্ত সুখী জীবন')) }}">
            <span class="input-help">গুগল সার্চ ও ব্রাউজার ট্যাবে প্রদর্শিত মূল শিরোনাম</span>
        </div>

        <div class="input-group" style="margin-top: 14px;">
            <label class="input-label">মেটা বিবরণ (SEO Meta Description)</label>
            <textarea name="meta_description" rows="3" class="input-control">{{ old('meta_description', setting('meta_description', 'চন্দ্রিমা ফিটনেস ক্লাব (CF Club) এভিনিউ-০১, গ্রীন সিটি, মোহাম্মদপুর, ঢাকা। অনলাইন স্থায়ী সদস্যপদ আবেদন ফরম, পরিচালনা কমিটি, ইভেন্ট ও স্বাস্থ্য নির্দেশিকা।')) }}</textarea>
            <span class="input-help">গুগল সার্চ রেজাল্ট এবং সোশ্যাল মিডিয়া কার্ডে প্রদর্শিত বিবরণ (১৬০ অক্ষরের মধ্যে রাখা ভালো)</span>
        </div>

        <div class="input-group" style="margin-top: 14px;">
            <label class="input-label">মেটা কীওয়ার্ডস (SEO Keywords - কমা দিয়ে আলাদা করুন)</label>
            <input type="text" name="meta_keywords" class="input-control" value="{{ old('meta_keywords', setting('meta_keywords', 'CF Club, চন্দ্রিমা ফিটনেস ক্লাব, ফিটনেস ক্লাব ঢাকা, মোহাম্মদপুর ফিটনেস, রানিং ক্লাব, সকালের ব্যায়াম, গ্রীন সিটি ক্লাব')) }}">
        </div>

        <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; margin-top: 16px;">
            <label class="input-label">সোশ্যাল শেয়ারিং কভার ইমেজ (Open Graph / OG Image)</label>
            <div style="display: flex; align-items: center; gap: 16px; margin-top: 6px;">
                <div style="width: 100px; height: 55px; border-radius: 6px; border: 1px dashed #cbd5e1; display: flex; align-items: center; justify-content: center; background: #fff; overflow: hidden;">
                    @if(setting('og_image'))
                        <img src="{{ storage_asset(setting('og_image')) }}" alt="OG Image" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <span style="font-size: 11px; color: #94a3b8;">1200x630</span>
                    @endif
                </div>
                <input type="file" name="og_image" class="input-control" accept="image/*" style="padding: 6px; font-size: 12px;">
            </div>
            <span class="input-help">ফেসবুক, টুইটার বা হোয়াটসঅ্যাপে ওয়েবসাইটের লিংক শেয়ার করলে এই ছবিটি প্রিভিউ হিসেবে ভেসে উঠবে (১২০০×৬৩০ পিক্সেল)</span>
        </div>


        <!-- SECTION 3: Contact Details & Shift Schedule -->
        <div class="form-section-header" style="margin-top: 30px;">
            <div class="section-num">৩</div>
            <h3 class="section-title-text">অফিস ঠিকানা, যোগাযোগ ও ক্লাব শিফট</h3>
        </div>

        <div class="form-grid">
            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">ক্লাব অফিস ঠিকানা (বাংলা)</label>
                    <input type="text" name="address_bn" class="input-control" value="{{ old('address_bn', setting('address_bn', 'এভিনিউ-০১, গ্রীন সিটি, মোহাম্মদপুর, ঢাকা-১২০৭')) }}">
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">হেল্পলাইন / যোগাযোগ ফোন নম্বর</label>
                    <input type="text" name="contact_phone" class="input-control" value="{{ old('contact_phone', setting('contact_phone', '01854-444071')) }}">
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">অফিসিয়াল ইমেইল এড্রেস</label>
                    <input type="email" name="contact_email" class="input-control" value="{{ old('contact_email', setting('contact_email', 'info@cfclub.org')) }}">
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">ফেসবুক পেজ লিংক</label>
                    <input type="url" name="facebook_url" class="input-control" value="{{ old('facebook_url', setting('facebook_url', 'https://www.facebook.com/ChandrimaFitnessClub')) }}" placeholder="https://www.facebook.com/...">
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">হোয়াটসঅ্যাপ নম্বর</label>
                    <input type="tel" name="whatsapp_number" class="input-control" value="{{ old('whatsapp_number', setting('whatsapp_number')) }}" placeholder="01XXXXXXXXX" inputmode="numeric">
                    <span class="input-help">দিলে ওয়েবসাইটের কোণে সবুজ হোয়াটসঅ্যাপ বাটন দেখাবে। খালি রাখলে বাটন লুকানো থাকবে।</span>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">স্থায়ী সদস্যপদ নির্ধারিত এককালীন ফি (টাকা)</label>
                    <input type="number" name="membership_fee" class="input-control" value="{{ old('membership_fee', setting('membership_fee', 0)) }}">
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">সকালের শিফট সময়সূচী</label>
                    <input type="text" name="shift_morning" class="input-control" value="{{ old('shift_morning', setting('shift_morning', 'সকাল ৬:০০ - ১০:০০')) }}">
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">দুপুরের (লেডিস) শিফট সময়সূচী</label>
                    <input type="text" name="shift_ladies" class="input-control" value="{{ old('shift_ladies', setting('shift_ladies', 'দুপুর ১২:০০ - ৪:০০')) }}">
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">বিকাল / সন্ধ্যার শিফট সময়সূচী</label>
                    <input type="text" name="shift_evening" class="input-control" value="{{ old('shift_evening', setting('shift_evening', 'বিকাল ৫:০০ - ১০:০০')) }}">
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">রাত্রি শিফট সময়সূচী</label>
                    <input type="text" name="shift_night" class="input-control" value="{{ old('shift_night', setting('shift_night', 'রাত ১০:০০ - ১২:০০')) }}">
                </div>
            </div>
        </div>

        <!-- SECTION 4: Registration & Participation Guidelines (/guidelines page) -->
        <div class="form-section-header" style="margin-top: 30px;">
            <div class="section-num">৪</div>
            <h3 class="section-title-text">নিবন্ধন ও ক্লাবের নিয়ম নির্দেশিকা পেজ সেটিংস (/guidelines)</h3>
        </div>

        <div class="form-grid">
            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">১. ক্লাবের উদ্দেশ্য (বাংলা)</label>
                    <textarea name="guidelines_purpose_bn" rows="4" class="input-control">{{ old('guidelines_purpose_bn', setting('guidelines_purpose_bn', 'CF Club একটি সম্পূর্ণ স্বেচ্ছাসেবী ও বিনামূল্যের সকালের ফিটনেস ক্লাব। আমাদের লক্ষ্য হলো নিয়মিত ব্যায়াম, সুস্থ জীবনযাপন, শৃঙ্খলা, পারস্পরিক সম্মান এবং সামাজিক সম্প্রীতি গড়ে তোলা। এই ক্লাবে সকল ধর্ম, বয়স ও পেশার মানুষ সমানভাবে অংশগ্রহণ করতে পারবেন।')) }}</textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">1. Club Purpose (English)</label>
                    <textarea name="guidelines_purpose_en" rows="4" class="input-control">{{ old('guidelines_purpose_en', setting('guidelines_purpose_en', 'CF Club is a voluntary and free morning fitness club that promotes regular exercise, a healthy lifestyle, discipline, mutual respect, and community harmony. People of all ages, religions, and backgrounds are welcome.')) }}</textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">২. নিবন্ধন প্রক্রিয়া (প্রতি লাইনে একটি পয়েন্ট লিখুন)</label>
                    <textarea name="guidelines_reg_process" rows="4" class="input-control">{{ old('guidelines_reg_process', setting('guidelines_reg_process', "সঠিক তথ্য দিয়ে নিবন্ধন করতে হবে।\nনিবন্ধনের পর তথ্য যাচাই করা হবে।\nযাচাই সম্পন্ন হলে সদস্যপদ অনুমোদিত হবে।\nঅনুমোদিত সদস্যকে অফিসিয়াল CF Club ID Card প্রদান করা হবে।")) }}</textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">৩. সদস্যের দায়িত্ব (প্রতি লাইনে একটি পয়েন্ট লিখুন)</label>
                    <textarea name="guidelines_member_duties" rows="4" class="input-control">{{ old('guidelines_member_duties', setting('guidelines_member_duties', "সময়মতো উপস্থিত থাকতে হবে।\nপ্রশিক্ষকের নির্দেশনা অনুসরণ করতে হবে।\nনিজের শারীরিক সক্ষমতা অনুযায়ী ব্যায়াম করতে হবে।\nঅন্য সদস্যদের প্রতি সম্মানজনক আচরণ করতে হবে।\nক্লাবের পরিবেশ পরিষ্কার-পরিচ্ছন্ন রাখতে সহযোগিতা করতে হবে।")) }}</textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">৪. ব্যায়ামের নিরাপত্তা নির্দেশাবলী (বাংলা - প্রতি লাইনে একটি)</label>
                    <textarea name="guidelines_safety_bn" rows="5" class="input-control">{{ old('guidelines_safety_bn', setting('guidelines_safety_bn', "ব্যায়াম শুরুর আগে ওয়ার্ম-আপ করুন।\nআরামদায়ক পোশাক ও জুতা পরিধান করুন।\nপর্যাপ্ত পানি পান করুন।\nশরীরের সক্ষমতার বাইরে কোনো ব্যায়াম করবেন না।\nমাথা ঘোরা, বুকে ব্যথা, শ্বাসকষ্ট বা তীব্র ব্যথা অনুভব করলে সঙ্গে সঙ্গে ব্যায়াম বন্ধ করে প্রশিক্ষককে জানান।\nঅনুমতি ছাড়া কোনো ব্যায়াম সরঞ্জাম ব্যবহার করবেন না।")) }}</textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">4. Exercise Safety Instructions (English - One per line)</label>
                    <textarea name="guidelines_safety_en" rows="5" class="input-control">{{ old('guidelines_safety_en', setting('guidelines_safety_en', "Warm up before exercising.\nWear comfortable clothing and suitable shoes.\nStay hydrated.\nExercise according to your fitness level.\nStop immediately if you experience chest pain, dizziness, severe pain, or unusual shortness of breath.\nUse equipment only with proper guidance.")) }}</textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">৫. স্বাস্থ্য ঘোষণা (বাংলা)</label>
                    <textarea name="guidelines_health_decl_bn" rows="3" class="input-control">{{ old('guidelines_health_decl_bn', setting('guidelines_health_decl_bn', 'যদি আপনার কোনো শারীরিক সমস্যা, আঘাত বা এমন কোনো অবস্থা থাকে যা ব্যায়ামে প্রভাব ফেলতে পারে, তাহলে অনুগ্রহ করে ক্লাব কর্তৃপক্ষকে জানান।')) }}</textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">5. Health Declaration (English)</label>
                    <textarea name="guidelines_health_decl_en" rows="3" class="input-control">{{ old('guidelines_health_decl_en', setting('guidelines_health_decl_en', 'Please inform the club authority if you have any physical condition, injury, or limitation that may affect your participation.')) }}</textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">৬. আচরণবিধি ও নিষিদ্ধ কার্যকলাপ (প্রতি লাইনে একটি)</label>
                    <textarea name="guidelines_conduct_rules" rows="4" class="input-control">{{ old('guidelines_conduct_rules', setting('guidelines_conduct_rules', "ধর্ম, বয়স বা লিঙ্গের ভিত্তিতে বৈষম্য।\nঅশালীন ভাষা বা অপমানজনক আচরণ।\nমারামারি বা হুমকি।\nক্লাবের সম্পত্তি নষ্ট করা।\nঅন্যের নিরাপত্তা বিঘ্নিত করে এমন আচরণ।")) }}</textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">৭. আইডি কার্ড নীতিমালা (প্রতি লাইনে একটি)</label>
                    <textarea name="guidelines_id_policy" rows="4" class="input-control">{{ old('guidelines_id_policy', setting('guidelines_id_policy', "শুধুমাত্র যাচাইকৃত সদস্য আইডি কার্ড পাবেন।\nআইডি কার্ড অন্য কাউকে ব্যবহার করতে দেওয়া যাবে না।\nহারিয়ে গেলে দ্রুত ক্লাব কর্তৃপক্ষকে জানাতে হবে।\nনিয়ম ভঙ্গ করলে সদস্যপদ স্থগিত বা বাতিল হতে পারে।")) }}</textarea>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg" style="margin-top: 30px; width: 100%; justify-content: center;">
            সকল সেটিংস ও নির্দেশিকা সংরক্ষণ করুন
        </button>

    </form>
</div>
@endsection
