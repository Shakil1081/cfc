@extends('layouts.app')

@section('title', "সদস্য ড্যাশবোর্ড - {$member->name_bn} | চন্দ্রিমা ফিটনেস ক্লাব")
@section('meta_description', 'সদস্য ড্যাশবোর্ড')
@section('robots', 'noindex, nofollow')

@section('content')
<!-- Member Hero Banner -->
<section class="hero-banner" style="padding: 30px 0 34px 0;">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="width: 80px; height: 90px; border-radius: 12px; border: 3px solid #fff; overflow: hidden; background: #ecfdf5; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                    @if($member->photo_path)
                        <img src="{{ $member->photo_url }}" alt="Photo" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    @endif
                </div>
                <div>
                    <div class="hero-badge" style="margin-bottom: 6px;">সদস্য প্রোফাইল</div>
                    <h1 style="color: #fff; font-size: 26px; margin-bottom: 2px;">{{ $member->name_bn }}</h1>
                    <div style="color: #a7f3d0; font-size: 14px;">{{ $member->name_en }} • মোবাইল: {{ $member->phone }}</div>
                </div>
            </div>

            <div style="text-align: right;">
                <div style="color: #a7f3d0; font-size: 13px; margin-bottom: 4px;">বর্তমান অবস্থা</div>
                <span class="badge {{ $member->status_badge['class'] }}" style="font-size: 14px; padding: 6px 16px;">
                    ● {{ $member->status_badge['label_bn'] }} ({{ $member->status_badge['label_en'] }})
                </span>
            </div>
        </div>
    </div>
</section>

<div class="container" style="margin-top: 24px; margin-bottom: 60px;">
    
    <!-- Member discounts -->
    @php $myPartners = \App\Models\Partner::forDisplay(); @endphp
    @if($myPartners->isNotEmpty())
        <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 20px; margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 12px;">
                <h3 style="font-size: 17px; color: var(--primary-dark); margin: 0;">🎁 আপনার সদস্য সুবিধা ও ছাড়</h3>
                <span style="font-size: 12.5px; color: var(--text-muted);">প্রতিষ্ঠানে আপনার আইডি কার্ড দেখান</span>
            </div>
            @include('partials.partner-cards', ['partners' => $myPartners])
        </div>
    @endif

    <!-- Quick Action Banner -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 14px; margin-bottom: 24px;">
        
        <!-- Action 1: Digital ID Card -->
        <div style="background: #fff; border: 1.5px solid var(--primary); border-radius: var(--radius-lg); padding: 20px; box-shadow: var(--shadow-md); display: flex; justify-content: space-between; align-items: center;">
            <div>
                <span style="font-size: 12px; color: var(--primary); font-weight: 700; text-transform: uppercase;">ডিজিটাল পরিচয়পত্র</span>
                <h3 style="font-size: 18px; color: var(--text-dark); margin: 4px 0;">মেম্বার আইডি কার্ড</h3>
                <div style="font-size: 13px; color: var(--text-muted);">
                    @if($member->member_id)
                        আইডি: <strong>{{ $member->member_id }}</strong>
                    @else
                        যাচাই সম্পন্ন হলে প্রস্তুত হবে
                    @endif
                </div>
            </div>
            @if($member->member_id)
                <a href="{{ route('id.card', $member->member_id) }}" target="_blank" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="18" rx="2"/><circle cx="8" cy="10" r="2"/><line x1="15" y1="9" x2="19" y2="9"/><line x1="15" y1="13" x2="19" y2="13"/><line x1="6" y1="17" x2="18" y2="17"/></svg>
                    দেখুন / প্রিন্ট
                </a>
            @else
                <button class="btn btn-secondary btn-sm" disabled title="অনুমোদনের অপেক্ষায়">অপেক্ষমাণ</button>
            @endif
        </div>

        <!-- Action 2: Printable Form Copy -->
        <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 20px; box-shadow: var(--shadow-sm); display: flex; justify-content: space-between; align-items: center;">
            <div>
                <span style="font-size: 12px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">অফিসিয়াল কপি</span>
                <h3 style="font-size: 18px; color: var(--text-dark); margin: 4px 0;">আবেদন ফরম</h3>
                <div style="font-size: 13px; color: var(--text-muted);">আইডি: <strong>{{ $member->form_id }}</strong></div>
            </div>
            <a href="{{ route('print.form', $member->form_id) }}" target="_blank" class="btn btn-outline btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                ডাউনলোড
            </a>
        </div>

        <!-- Action 3: Edit Profile -->
        <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 20px; box-shadow: var(--shadow-sm); display: flex; justify-content: space-between; align-items: center;">
            <div>
                <span style="font-size: 12px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">প্রোফাইল সেটিংস</span>
                <h3 style="font-size: 18px; color: var(--text-dark); margin: 4px 0;">তথ্য আপডেট</h3>
                <div style="font-size: 13px; color: var(--text-muted);">ঠিকানা, ছবি ও পাসওয়ার্ড</div>
            </div>
            <a href="{{ route('member.profile') }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                সম্পাদনা
            </a>
        </div>

    </div>

    <!-- Verification Steps Progress Tracker -->
    <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; margin-bottom: 24px; box-shadow: var(--shadow-sm);">
        <h4 style="font-size: 15px; color: var(--text-dark); margin-bottom: 16px;">সদস্যপদ অনুমোদন ও কার্ড প্রদানের অগ্রগতি</h4>
        
        <div style="display: flex; justify-content: space-between; text-align: center;">
            <!-- Step 1 -->
            <div style="flex: 1;">
                <div style="width: 36px; height: 36px; border-radius: 50%; background: #059669; color: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-size: 15px; font-weight: bold;">✓</div>
                <strong style="font-size: 13.5px; color: #059669;">আবেদন জমা</strong>
                <div style="font-size: 11.5px; color: var(--text-muted);">{{ $member->created_at->format('d/m/Y') }}</div>
            </div>

            <!-- Step 2 -->
            <div style="flex: 1;">
                @if(in_array($member->status, ['verified', 'id_card_issued']))
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #2563eb; color: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-size: 15px; font-weight: bold;">✓</div>
                    <strong style="font-size: 13.5px; color: #2563eb;">তথ্য ও ফি যাচাই</strong>
                    <div style="font-size: 11.5px; color: var(--text-muted);">অনুমোদিত ({{ $member->approved_at ? $member->approved_at->format('d/m/Y') : '' }})</div>
                @else
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #fef3c7; color: #b45309; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-size: 15px; font-weight: bold;">⏳</div>
                    <strong style="font-size: 13.5px; color: #b45309;">অফিস কর্তৃক যাচাই</strong>
                    <div style="font-size: 11.5px; color: var(--text-muted);">প্রক্রিয়াধীন</div>
                @endif
            </div>

            <!-- Step 3 -->
            <div style="flex: 1;">
                @if($member->status == 'id_card_issued')
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #059669; color: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-size: 15px; font-weight: bold;">✓</div>
                    <strong style="font-size: 13.5px; color: #059669;">আইডি কার্ড ইস্যু</strong>
                    <div style="font-size: 11.5px; color: var(--text-muted);">কার্ড প্রস্তুত</div>
                @else
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #f1f5f9; color: #94a3b8; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px auto; font-size: 15px; font-weight: bold;">3</div>
                    <strong style="font-size: 13.5px; color: #94a3b8;">আইডি কার্ড প্রদান</strong>
                    <div style="font-size: 11.5px; color: var(--text-muted);">যাচাই শেষে</div>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Content Details Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
        
        <!-- Left: Full Membership Information -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            
            <!-- Personal & Shift Details -->
            <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 24px; box-shadow: var(--shadow-sm);">
                <h3 style="font-size: 16px; color: var(--primary-dark); border-bottom: 2px solid var(--primary-light); padding-bottom: 8px; margin-bottom: 16px;">
                    ব্যক্তিগত ও ক্লাব শিফট বিবরণী
                </h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; font-size: 14px;">
                    <div><span style="color: var(--text-muted);">পছন্দের শিফট:</span> <strong>{{ $member->shift_label }}</strong></div>
                    <div><span style="color: var(--text-muted);">সদস্যপদ ধরন:</span> <strong>{{ $member->membership_type }}</strong></div>
                    <div><span style="color: var(--text-muted);">রক্তের গ্রুপ:</span> <strong style="color: #b91c1c;">{{ $member->blood_group ?? 'উল্লেখ নেই' }}</strong></div>
                    <div><span style="color: var(--text-muted);">জন্ম তারিখ:</span> <strong>{{ $member->dob ? $member->dob->format('d F, Y') : '-' }}</strong></div>
                    <div><span style="color: var(--text-muted);">পেশা:</span> <strong>{{ $member->occupation ?? '-' }}</strong></div>
                    <div><span style="color: var(--text-muted);">NID / পাসপোর্ট:</span> <strong>{{ $member->nid_passport ?? '-' }}</strong></div>
                    <div style="grid-column: span 2;"><span style="color: var(--text-muted);">বর্তমান ঠিকানা:</span> <strong>{{ $member->present_address }}</strong></div>
                </div>
            </div>

            <!-- Health & Emergency Contact -->
            <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 24px; box-shadow: var(--shadow-sm);">
                <h3 style="font-size: 16px; color: var(--primary-dark); border-bottom: 2px solid var(--primary-light); padding-bottom: 8px; margin-bottom: 16px;">
                    স্বাস্থ্য ও জরুরী যোগাযোগ
                </h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; font-size: 14px; margin-bottom: 14px;">
                    <div><span style="color: var(--text-muted);">উচ্চতা:</span> <strong>{{ $member->height ?? '-' }}</strong></div>
                    <div><span style="color: var(--text-muted);">ওজন:</span> <strong>{{ $member->weight ?? '-' }}</strong></div>
                    <div><span style="color: var(--text-muted);">জরুরী যোগাযোগ (ব্যক্তি):</span> <strong>{{ $member->emergency_contact_person ?? '-' }}</strong></div>
                    <div><span style="color: var(--text-muted);">জরুরী ফোন ও সম্পর্ক:</span> <strong>{{ $member->emergency_contact_phone ?? '-' }} ({{ $member->emergency_contact_relation ?? '-' }})</strong></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: 8px; padding: 10px 14px; font-size: 13px;">
                    <strong>শারীরিক সীমাবদ্ধতা:</strong> {{ $member->has_medical_issue ? $member->medical_issue_details : 'কোনো দীর্ঘমেয়াদী সমস্যা নেই' }}
                </div>
            </div>

        </div>

        <!-- Right: Fee Status & Club Notices -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            
            <!-- Fee & Receipt Box -->
            <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; box-shadow: var(--shadow-sm);">
                <h3 style="font-size: 16px; color: var(--text-dark); margin-bottom: 14px;">সদস্যপদ ফি স্ট্যাটাস</h3>
                
                <div style="background: #f8fafc; border: 1px dashed var(--border-color); border-radius: var(--radius-md); padding: 16px; text-align: center; margin-bottom: 16px;">
                    <div style="font-size: 13px; color: var(--text-muted);">এককালীন স্থায়ী সদস্যপদ ফি</div>
                    <div style="font-size: 26px; font-weight: 800; color: var(--primary); margin: 4px 0;">{{ $member->membership_fee > 0 ? '৳ ' . number_format($member->membership_fee, 2) : 'বিনামূল্যে (Free)' }}</div>
                    
                    @if($member->membership_fee <= 0)
                        <span class="badge badge-success">✓ কোনো ফি প্রযোজ্য নয়</span>
                    @elseif($member->paid_amount > 0)
                        <span class="badge badge-success">✓ পরিশোধিত (৳ {{ number_format($member->paid_amount, 2) }})</span>
                    @else
                        <span class="badge badge-warning">যাচাই ও পেমেন্ট অপেক্ষমাণ</span>
                    @endif
                </div>

                @if($member->receipt_no)
                    <div style="font-size: 13px; color: var(--text-muted);">
                        <div><strong>রশিদ নম্বর:</strong> {{ $member->receipt_no }}</div>
                        <div><strong>অনুমোদনকারী:</strong> {{ $member->approved_by }}</div>
                    </div>
                @endif
            </div>

            <!-- Club Rules Reminder -->
            <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: var(--radius-lg); padding: 20px;">
                <h4 style="color: var(--primary-dark); font-size: 15px; margin-bottom: 10px;">ক্লাবের গুরুত্বপূর্ণ নিয়ম</h4>
                <ul style="padding-left: 18px; font-size: 13px; color: #064e3b; display: flex; flex-direction: column; gap: 6px;">
                    <li>ক্লাবে নির্ধারিত সময়ে উপস্থিত থাকুন।</li>
                    <li>আরামদায়ক স্পোর্টস ড্রেস ও কেডস পরিধান করুন।</li>
                    <li>ব্যায়ামের আগে সঠিক ওয়ার্ম-আপ করুন।</li>
                    <li>পরিচয়পত্র সর্বদা সাথে রাখুন।</li>
                </ul>
            </div>

        </div>

    </div>

</div>
@endsection
