@extends('layouts.app')

@section('title', 'চন্দ্রিমা ফিটনেস ক্লাব – নিবন্ধন ও অংশগ্রহণ নির্দেশিকা | Registration Guidelines')
@section('meta_description', 'CF Club-এ নিবন্ধন ও অংশগ্রহণের নির্দেশিকা: সদস্যপদ প্রক্রিয়া, নিরাপত্তা, স্বাস্থ্য ঘোষণা ও আচরণবিধি।')

@section('content')
<section class="hero-banner" style="padding: 28px 0 32px 0;">
    <div class="container hero-content">
        <h1 class="hero-title" style="font-size: 30px;">{{ setting('site_name_en', 'Chandrima Fitness Club') }} — Registration & Participation Guidelines</h1>
        <p class="hero-subtitle">{{ setting('site_name_bn', 'সিএফ ক্লাব') }} – নিবন্ধন ও অংশগ্রহণ নির্দেশিকা (বাংলা ও ইংরেজি)</p>
        <div class="hero-quote" style="margin-top: 10px;">
            “{{ setting('tagline_bn', 'সুস্থ দেহ প্রশান্ত মন, কর্মব্যস্ত সুখী জীবন।') }}” • <em>"{{ setting('tagline_en', 'Healthy Body, Peaceful Mind, Busy & Happy Life.') }}"</em>
        </div>
    </div>
</section>

<div class="container" style="max-width: 900px; margin-top: 36px; margin-bottom: 60px;">
    <div class="form-card" style="padding: 40px;">
        
        <!-- SECTION 1 -->
        <div class="form-section-header">
            <div class="section-num">১</div>
            <h3 class="section-title-text">ক্লাবের উদ্দেশ্য | Club Purpose</h3>
        </div>
        <div style="background: #f8fafc; padding: 18px; border-radius: var(--radius-md); border-left: 4px solid var(--primary); margin-bottom: 24px;">
            <p style="margin-bottom: 10px; font-size: 14.5px;">
                <strong>বাংলা:</strong> {{ setting('guidelines_purpose_bn', 'CF Club একটি সম্পূর্ণ স্বেচ্ছাসেবী ও বিনামূল্যের সকালের ফিটনেস ক্লাব। আমাদের লক্ষ্য হলো নিয়মিত ব্যায়াম, সুস্থ জীবনযাপন, শৃঙ্খলা, পারস্পরিক সম্মান এবং সামাজিক সম্প্রীতি গড়ে তোলা। এই ক্লাবে সকল ধর্ম, বয়স ও পেশার মানুষ সমানভাবে অংশগ্রহণ করতে পারবেন।') }}
            </p>
            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 0;">
                <strong>English:</strong> {{ setting('guidelines_purpose_en', 'CF Club is a voluntary and free morning fitness club that promotes regular exercise, a healthy lifestyle, discipline, mutual respect, and community harmony. People of all ages, religions, and backgrounds are welcome.') }}
            </p>
        </div>

        <!-- SECTION 2 -->
        <div class="form-section-header">
            <div class="section-num">২</div>
            <h3 class="section-title-text">নিবন্ধন প্রক্রিয়া | Registration Process</h3>
        </div>
        @php
            $regLines = array_filter(array_map('trim', explode("\n", setting('guidelines_reg_process', "সঠিক তথ্য দিয়ে নিবন্ধন করতে হবে。\nনিবন্ধনের পর তথ্য যাচাই করা হবে。\nযাচাই সম্পন্ন হলে সদস্যপদ অনুমোদিত হবে。\nঅনুমোদিত সদস্যকে অফিসিয়াল CF Club ID Card প্রদান করা হবে。"))));
        @endphp
        <ul class="guidelines-list" style="margin-bottom: 14px;">
            @foreach($regLines as $line)
                <li>{{ $line }}</li>
            @endforeach
        </ul>
        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; padding: 12px 18px; border-radius: var(--radius-md); font-size: 14px; color: #065f46; font-weight: 600; margin-bottom: 24px;">
            Registration Status Flow: Pending (আবেদন) → Verified (যাচাই) → ID Card Issued (কার্ড প্রদান)
        </div>

        <!-- SECTION 3 -->
        <div class="form-section-header">
            <div class="section-num">৩</div>
            <h3 class="section-title-text">সদস্যের দায়িত্ব | Member Responsibilities</h3>
        </div>
        @php
            $dutyLines = array_filter(array_map('trim', explode("\n", setting('guidelines_member_duties', "সময়মতো উপস্থিত থাকতে হবে。\nপ্রশিক্ষকের নির্দেশনা অনুসরণ করতে হবে。\nনিজের শারীরিক সক্ষমতা অনুযায়ী ব্যায়াম করতে হবে。\nঅন্য সদস্যদের প্রতি সম্মানজনক আচরণ করতে হবে。\nক্লাবের পরিবেশ পরিষ্কার-পরিচ্ছন্ন রাখতে সহযোগিতা করতে হবে।"))));
        @endphp
        <ul class="guidelines-list" style="margin-bottom: 24px;">
            @foreach($dutyLines as $line)
                <li>{{ $line }}</li>
            @endforeach
        </ul>

        <!-- SECTION 4 -->
        <div class="form-section-header">
            <div class="section-num">৪</div>
            <h3 class="section-title-text">ব্যায়ামের নিরাপত্তা নির্দেশনা | Exercise Safety Instructions</h3>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; margin-bottom: 24px;">
            <div style="background: #f8fafc; border: 1px solid var(--border-color); padding: 16px; border-radius: var(--radius-md);">
                <h4 style="color: var(--primary-dark); font-size: 15px; margin-bottom: 10px;">🇧🇩 বাংলা</h4>
                @php
                    $safetyBnLines = array_filter(array_map('trim', explode("\n", setting('guidelines_safety_bn', "ব্যায়াম শুরুর আগে ওয়ার্ম-আপ করুন。\nআরামদায়ক পোশাক ও জুতা পরিধান করুন。\nপর্যাপ্ত পানি পান করুন。\nশরীরের সক্ষমতার বাইরে কোনো ব্যায়াম করবেন না。\nমাথা ঘোরা, বুকে ব্যথা, শ্বাসকষ্ট বা তীব্র ব্যথা অনুভব করলে সঙ্গে সঙ্গে ব্যায়াম বন্ধ করে প্রশিক্ষককে জানান。\nঅনুমতি ছাড়া কোনো ব্যায়াম সরঞ্জাম ব্যবহার করবেন না।"))));
                @endphp
                <ul class="guidelines-list" style="padding-left: 16px; font-size: 13.5px;">
                    @foreach($safetyBnLines as $line)
                        <li>{{ $line }}</li>
                    @endforeach
                </ul>
            </div>

            <div style="background: #f8fafc; border: 1px solid var(--border-color); padding: 16px; border-radius: var(--radius-md);">
                <h4 style="color: var(--primary-dark); font-size: 15px; margin-bottom: 10px;">🌐 English</h4>
                @php
                    $safetyEnLines = array_filter(array_map('trim', explode("\n", setting('guidelines_safety_en', "Warm up before exercising.\nWear comfortable clothing and suitable shoes.\nStay hydrated.\nExercise according to your fitness level.\nStop immediately if you experience chest pain, dizziness, severe pain, or unusual shortness of breath.\nUse equipment only with proper guidance."))));
                @endphp
                <ul class="guidelines-list" style="padding-left: 16px; font-size: 13.5px;">
                    @foreach($safetyEnLines as $line)
                        <li>{{ $line }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- SECTION 5 -->
        <div class="form-section-header">
            <div class="section-num">৫</div>
            <h3 class="section-title-text">স্বাস্থ্য ঘোষণা | Health Declaration</h3>
        </div>
        <div style="background: #fffbeb; border: 1px solid #fde68a; padding: 16px; border-radius: var(--radius-md); margin-bottom: 24px; font-size: 14px;">
            <p style="margin-bottom: 8px;"><strong>বাংলা:</strong> {{ setting('guidelines_health_decl_bn', 'যদি আপনার কোনো শারীরিক সমস্যা, আঘাত বা এমন কোনো অবস্থা থাকে যা ব্যায়ামে প্রভাব ফেলতে পারে, তাহলে অনুগ্রহ করে ক্লাব কর্তৃপক্ষকে জানান।') }}</p>
            <p style="margin-bottom: 0; color: #92400e;"><strong>English:</strong> {{ setting('guidelines_health_decl_en', 'Please inform the club authority if you have any physical condition, injury, or limitation that may affect your participation.') }}</p>
        </div>

        <!-- SECTION 6 -->
        <div class="form-section-header">
            <div class="section-num">৬</div>
            <h3 class="section-title-text">আচরণবিধি | Code of Conduct</h3>
        </div>
        <p style="font-weight: 600; margin-bottom: 8px; color: var(--danger);">নিম্নলিখিত আচরণ গ্রহণযোগ্য নয়—</p>
        @php
            $conductLines = array_filter(array_map('trim', explode("\n", setting('guidelines_conduct_rules', "ধর্ম, বয়স বা লিঙ্গের ভিত্তিতে বৈষম্য。\nঅশালীন ভাষা বা অপমানজনক আচরণ。\nমারামারি বা হুমকি。\nক্লাবের সম্পত্তি নষ্ট করা。\nঅন্যের নিরাপত্তা বিঘ্নিত করে এমন আচরণ।"))));
        @endphp
        <ul class="guidelines-list" style="margin-bottom: 24px;">
            @foreach($conductLines as $line)
                <li>🚫 {{ $line }}</li>
            @endforeach
        </ul>

        <!-- SECTION 7 -->
        <div class="form-section-header">
            <div class="section-num">৭</div>
            <h3 class="section-title-text">আইডি কার্ড নীতিমালা | ID Card Policy</h3>
        </div>
        @php
            $idPolicyLines = array_filter(array_map('trim', explode("\n", setting('guidelines_id_policy', "শুধুমাত্র যাচাইকৃত সদস্য আইডি কার্ড পাবেন。\nআইডি কার্ড অন্য কাউকে ব্যবহার করতে দেওয়া যাবে না。\nহারিয়ে গেলে দ্রুত ক্লাব কর্তৃপক্ষকে জানাতে হবে。\nনিয়ম ভঙ্গ করলে সদস্যপদ স্থগিত বা বাতিল হতে পারে।"))));
        @endphp
        <ul class="guidelines-list" style="margin-bottom: 30px;">
            @foreach($idPolicyLines as $line)
                <li>{{ $line }}</li>
            @endforeach
        </ul>

        <div style="text-align: center; border-top: 1px solid var(--border-color); padding-top: 24px;">
            <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                📝 এখনই সদস্যপদের আবেদন করুন (Apply Now)
            </a>
        </div>

    </div>
</div>
@endsection
