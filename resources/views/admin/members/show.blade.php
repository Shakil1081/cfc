@extends('layouts.admin')

@section('title', "সদস্য প্রোফাইল - {$member->name_bn}")

@section('content')
<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div>
        <a href="{{ route('admin.members.index') }}" style="color: var(--text-muted); font-size: 13.5px;">← সদস্য তালিকায় ফিরে যান</a>
        <h1 style="font-size: 24px; color: var(--text-dark); margin-top: 4px;">সদস্য বিস্তারিত তথ্য ও যাচাইকরণ</h1>
    </div>
    
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="{{ route('print.form', $member->form_id) }}" target="_blank" class="btn btn-outline btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            প্রিন্ট ফরম
        </a>
        @if($member->member_id)
            <a href="{{ route('id.card', $member->member_id) }}" target="_blank" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="18" rx="2"/><circle cx="8" cy="10" r="2"/><line x1="15" y1="9" x2="19" y2="9"/><line x1="15" y1="13" x2="19" y2="13"/><line x1="6" y1="17" x2="18" y2="17"/></svg>
                ডিজিটাল আইডি কার্ড
            </a>
        @endif
        <a href="{{ route('admin.members.edit', $member->admin_key) }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            তথ্য সম্পাদনা
        </a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 24px;">
    
    <!-- Left Column: Photo, Status & Verification Action -->
    <div>
        <!-- Profile Card -->
        <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 24px; text-align: center; box-shadow: var(--shadow-sm); margin-bottom: 20px;">
            <div style="width: 140px; height: 160px; border-radius: 12px; border: 3px solid var(--primary); margin: 0 auto 16px auto; overflow: hidden; background: #ecfdf5; display: flex; align-items: center; justify-content: center;">
                @if($member->photo_path)
                    <img src="{{ $member->photo_url }}" alt="Photo" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                @endif
            </div>

            <h2 style="font-size: 20px; color: var(--text-dark); margin-bottom: 2px;">{{ $member->name_bn }}</h2>
            <div style="font-size: 14px; color: var(--text-muted); margin-bottom: 12px;">{{ $member->name_en }}</div>

            <div style="margin-bottom: 16px;">
                <span class="badge {{ $member->status_badge['class'] }}" style="font-size: 13.5px; padding: 6px 14px;">
                    ● {{ $member->status_badge['label_bn'] }} ({{ $member->status_badge['label_en'] }})
                </span>
            </div>

            <div style="background: #f8fafc; border: 1px dashed var(--border-color); padding: 12px; border-radius: 8px; font-size: 13px; text-align: left; margin-bottom: 16px;">
                <div style="margin-bottom: 6px;"><strong>আবেদন আইডি:</strong> {{ $member->form_id }}</div>
                <div style="margin-bottom: 6px;"><strong>অফিসিয়াল মেম্বার আইডি:</strong> <span style="color: var(--primary); font-weight: bold;">{{ $member->member_id ?? 'অনুমোদনের পর তৈরি হবে' }}</span></div>
                <div style="margin-bottom: 6px;"><strong>নিবন্ধন তারিখ:</strong> {{ $member->created_at->format('d/m/Y h:i A') }}</div>
                @if($member->approved_at)
                    <div><strong>যাচাইয়ের তারিখ:</strong> {{ $member->approved_at->format('d/m/Y h:i A') }}</div>
                @endif
            </div>
        </div>

        <!-- Verification & Payment Approval Card (ADMIN OPTION) -->
        <div style="background: #ffffff; border: 2px solid var(--primary); border-radius: var(--radius-lg); padding: 22px; box-shadow: var(--shadow-md); margin-bottom: 20px;">
            <h3 style="font-size: 16px; color: var(--primary-dark); margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
                <span>✅</span> সদস্যপদ যাচাই ও ফি অনুমোদন
            </h3>

            <form action="{{ route('admin.members.verify', $member->admin_key) }}" method="POST" autocomplete="off">
                @csrf

                @if($errors->any())
                    <div class="alert alert-danger" style="margin-bottom: 12px; font-size: 13px;">
                        <strong>সংরক্ষণ হয়নি:</strong>
                        @foreach($errors->all() as $error)<div>• {{ $error }}</div>@endforeach
                    </div>
                @endif

                <div class="input-group" style="margin-bottom: 12px;">
                    <label class="input-label" style="font-size: 13px;">অনুমোদনের স্ট্যাটাস <span class="required">*</span></label>
                    <select name="status" class="input-control" required>
                        <option value="verified" {{ in_array($member->status, ['verified']) ? 'selected' : '' }}>✓ যাচাই সম্পন্ন (Verified)</option>
                        <option value="id_card_issued" {{ in_array($member->status, ['id_card_issued']) ? 'selected' : '' }}>💳 আইডি কার্ড ইস্যু (ID Card Issued)</option>
                        <option value="pending" {{ $member->status == 'pending' ? 'selected' : '' }}>⏳ অপেক্ষমাণ (Pending)</option>
                        <option value="rejected" {{ $member->status == 'rejected' ? 'selected' : '' }}>✕ আবেদন বাতিল (Rejected)</option>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div class="input-group" style="margin-bottom: 12px;">
                        <label class="input-label" style="font-size: 13px;">সদস্যপদ ফি (৳)</label>
                        <input type="number" name="membership_fee" class="input-control" value="{{ old('membership_fee', (int) $member->membership_fee) }}" min="0" step="1">
                        <span class="input-help">০ = বিনামূল্যে</span>
                    </div>
                    <div class="input-group" style="margin-bottom: 12px;">
                        <label class="input-label" style="font-size: 13px;">মোট প্রদানকৃত অর্থ (৳) <span class="required">*</span></label>
                        <input type="number" name="paid_amount" id="paidAmount" class="input-control" value="{{ old('paid_amount', (int) $member->paid_amount) }}" min="0" step="1" required>
                    </div>
                </div>

                <div class="input-group" style="margin-bottom: 12px;">
                    <label class="input-label" style="font-size: 13px;">অর্থ (কথায়)</label>
                    <input type="text" name="paid_amount_words" id="paidWords" class="input-control" value="{{ old('paid_amount_words', $member->paid_amount_words) }}" placeholder="যেমন: পাঁচশত টাকা মাত্র">
                    <span class="input-help">টাকার পরিমাণ বদলালে এই ঘর খালি হয়ে যাবে — নতুন করে লিখুন</span>
                </div>

                <div class="input-group" style="margin-bottom: 12px;">
                    <label class="input-label" style="font-size: 13px;">মানি রসিদ নম্বর (Receipt No)</label>
                    <input type="text" name="receipt_no" class="input-control" value="{{ old('receipt_no', $member->receipt_no) }}" placeholder="খালি রাখলে টাকা দিলে নিজে থেকে তৈরি হবে">
                </div>

                <div class="input-group" style="margin-bottom: 12px;">
                    <label class="input-label" style="font-size: 13px;">অনুমোদনকারী কর্মকর্তা <span class="required">*</span></label>
                    <input type="text" name="approved_by" class="input-control" value="{{ old('approved_by', $member->approved_by ?? auth()->user()->name) }}" required>
                </div>

                <div class="input-group" style="margin-bottom: 12px;">
                    <label class="input-label" style="font-size: 13px;">সদস্য লগইন পাসওয়ার্ড সেট করুন (ঐচ্ছিক)</label>
                    <input type="password" name="password" class="input-control" placeholder="নতুন পাসওয়ার্ড (ডিফল্ট: মোবাইল নম্বর)" autocomplete="new-password" minlength="6">
                    <span class="input-help">খালি রাখলে মোবাইল নম্বরটিই পাসওয়ার্ড থাকবে</span>
                </div>

                <div class="input-group" style="margin-bottom: 16px;">
                    <label class="input-label" style="font-size: 13px;">অফিসিয়াল মন্তব্য / ভেরিফিকেশন নোট</label>
                    <textarea name="admin_notes" rows="2" class="input-control" placeholder="যেমন: ফি নগদ পরিশোধিত, জাতীয় পরিচয়পত্র যাচাই সম্পন্ন">{{ old('admin_notes', $member->admin_notes) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    💾 যাচাই ও ফি অনুমোদন সম্পন্ন করুন
                </button>
            </form>
        </div>

        @if(in_array($member->status, ['verified', 'id_card_issued']))
        <!-- Share welcome on WhatsApp group (one tap: opens WhatsApp with the message ready) -->
        <div style="background: #f0fdf4; border: 1px solid #86efac; border-radius: var(--radius-lg); padding: 18px; margin-bottom: 16px;">
            <h4 style="font-size: 14px; color: #166534; margin-bottom: 8px;">📢 WhatsApp গ্রুপে স্বাগতম জানান</h4>
            <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 12px;">চাপ দিলে WhatsApp খুলবে — ক্লাবের গ্রুপ বেছে নিয়ে Send চাপুন।</p>
            <a href="https://wa.me/?text={{ rawurlencode($member->whatsappWelcomeText()) }}" target="_blank" rel="noopener"
               class="btn btn-sm" style="background: #25D366; color: #fff; width: 100%; justify-content: center; font-weight: 700;">
                📢 WhatsApp গ্রুপে শেয়ার করুন
            </a>
        </div>
        @endif

        <!-- Danger Zone: Delete (super admin only) -->
        @if(auth()->user()->isSuperAdmin())
        <div style="background: #fff; border: 1px solid #fecaca; border-radius: var(--radius-lg); padding: 18px;">
            <h4 style="font-size: 14px; color: #dc2626; margin-bottom: 8px;">সদস্য মুছে ফেলুন</h4>
            <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 12px;">এই সদস্যের সকল তথ্য ও ছবি স্থায়ীভাবে মুছে যাবে।</p>
            @if(auth()->user()->isSuperAdmin())
            <form action="{{ route('admin.members.destroy', $member->admin_key) }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই সদস্যকে মুছে ফেলতে চান?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-secondary" style="color: #dc2626; border-color: #fca5a5; width: 100%;">
                    🗑️ রেকর্ড মুছুন
                </button>
            </form>
            @endif
        </div>
        @endif
    </div>

    <!-- Right Column: Full Details -->
    <div style="display: flex; flex-direction: column; gap: 20px;">
        
        <!-- Personal Information -->
        <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; box-shadow: var(--shadow-sm);">
            <h3 style="font-size: 16px; color: var(--primary-dark); border-bottom: 2px solid var(--primary-light); padding-bottom: 8px; margin-bottom: 14px;">
                ১. ব্যক্তিগত ও যোগাযোগের তথ্য
            </h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; font-size: 14px;">
                <div><span style="color: var(--text-muted);">পিতা / স্বামীর নাম:</span> <strong>{{ $member->father_husband_name ?? '-' }}</strong></div>
                <div><span style="color: var(--text-muted);">মাতার নাম:</span> <strong>{{ $member->mother_name ?? '-' }}</strong></div>
                <div><span style="color: var(--text-muted);">জন্ম তারিখ:</span> <strong>{{ $member->dob ? $member->dob->format('d F, Y') : '-' }}</strong></div>
                <div><span style="color: var(--text-muted);">রক্তের গ্রুপ:</span> <strong style="color: #b91c1c;">{{ $member->blood_group ?? '-' }}</strong></div>
                <div><span style="color: var(--text-muted);">লিঙ্গ:</span> <strong>{{ $member->gender_label }}</strong></div>
                <div><span style="color: var(--text-muted);">ধর্ম:</span> <strong>{{ $member->religion_label }}</strong></div>
                <div><span style="color: var(--text-muted);">টি-শার্ট সাইজ:</span> <strong>{{ $member->tshirt_size ?? '-' }}</strong></div>
                <div><span style="color: var(--text-muted);">কার্যক্রম:</span> <strong>{{ implode(', ', $member->activity_labels) ?: '-' }}</strong></div>
                <div><span style="color: var(--text-muted);">পেশা:</span> <strong>{{ $member->occupation ?? '-' }}</strong></div>
                <div><span style="color: var(--text-muted);">NID / পাসপোর্ট:</span> <strong>{{ $member->nid_passport ?? '-' }}</strong></div>
                <div><span style="color: var(--text-muted);">মোবাইল নম্বর:</span> <strong>{{ $member->phone }}</strong></div>
                <div><span style="color: var(--text-muted);">ই-মেইল:</span> <strong>{{ $member->email ?? '-' }}</strong></div>
                <div style="grid-column: span 2;"><span style="color: var(--text-muted);">বর্তমান ঠিকানা:</span> <strong>{{ $member->present_address }}</strong></div>
                <div style="grid-column: span 2;"><span style="color: var(--text-muted);">স্থায়ী ঠিকানা:</span> <strong>{{ $member->permanent_address ?? '-' }}</strong></div>
            </div>
        </div>

        <!-- Emergency Contact -->
        <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; box-shadow: var(--shadow-sm);">
            <h3 style="font-size: 16px; color: var(--primary-dark); border-bottom: 2px solid var(--primary-light); padding-bottom: 8px; margin-bottom: 14px;">
                ২. জরুরী যোগাযোগ
            </h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; font-size: 14px;">
                <div><span style="color: var(--text-muted);">ব্যক্তির নাম:</span> <strong>{{ $member->emergency_contact_person ?? '-' }}</strong></div>
                <div><span style="color: var(--text-muted);">সম্পর্ক:</span> <strong>{{ $member->emergency_contact_relation ?? '-' }}</strong></div>
                <div><span style="color: var(--text-muted);">ফোন নম্বর:</span> <strong>{{ $member->emergency_contact_phone ?? '-' }}</strong></div>
            </div>
        </div>

        <!-- Health & Fitness Details -->
        <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; box-shadow: var(--shadow-sm);">
            <h3 style="font-size: 16px; color: var(--primary-dark); border-bottom: 2px solid var(--primary-light); padding-bottom: 8px; margin-bottom: 14px;">
                ৩. স্বাস্থ্য ও ফিটনেস সংক্রান্ত তথ্য
            </h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; font-size: 14px; margin-bottom: 14px;">
                <div><span style="color: var(--text-muted);">উচ্চতা:</span> <strong>{{ $member->height ?? '-' }}</strong></div>
                <div><span style="color: var(--text-muted);">ওজন:</span> <strong>{{ $member->weight ?? '-' }}</strong></div>
                <div><span style="color: var(--text-muted);">পূর্ব অভিজ্ঞতা:</span> <strong>{{ $member->fitness_experience ?? '-' }}</strong></div>
            </div>

            <div style="background: {{ $member->has_medical_issue ? '#fffbeb' : '#f0fdf4' }}; border: 1px solid {{ $member->has_medical_issue ? '#fde68a' : '#bbf7d0' }}; border-radius: 8px; padding: 12px 16px; font-size: 13.5px;">
                <strong>শারীরিক সমস্যা বা সীমাবদ্ধতা:</strong> 
                {{ $member->has_medical_issue ? 'হ্যাঁ — ' . ($member->medical_issue_details ?? 'বিবরণ নেই') : 'কোনো দীর্ঘমেয়াদী সমস্যা নেই' }}
            </div>
        </div>

        <!-- Membership & Fee Details -->
        <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; box-shadow: var(--shadow-sm);">
            <h3 style="font-size: 16px; color: var(--primary-dark); border-bottom: 2px solid var(--primary-light); padding-bottom: 8px; margin-bottom: 14px;">
                ৪. সদস্যপদ, ফি ও রসিদ বিবরণী
            </h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; font-size: 14px;">
                <div><span style="color: var(--text-muted);">শিফট:</span> <strong>{{ $member->shift_label }}</strong></div>
                <div><span style="color: var(--text-muted);">সদস্যপদ ধরন:</span> <strong>{{ $member->membership_type }}</strong></div>
                <div><span style="color: var(--text-muted);">এককালীন ফি:</span> <strong>{{ $member->membership_fee <= 0 ? 'বিনামূল্যে (Free)' : '৳ ' . number_format($member->membership_fee, 2) }}</strong></div>
                <div>
                    <span style="color: var(--text-muted);">মোট প্রদানকৃত অর্থ:</span> 
                    <strong style="color: {{ $member->paid_amount > 0 ? 'var(--primary)' : '#dc2626' }}; font-size: 16px;">
                        ৳ {{ number_format($member->paid_amount, 2) }}
                    </strong>
                    @if($member->paid_amount == 0 && $member->membership_fee <= 0)
                        <span class="badge badge-success" style="font-size: 11px; margin-left: 6px;">ফি প্রযোজ্য নয়</span>
                    @elseif($member->paid_amount == 0)
                        <span class="badge badge-warning" style="font-size: 11px; margin-left: 6px;">বকেয়া / যাচাই অপেক্ষমাণ</span>
                    @else
                        <span class="badge badge-success" style="font-size: 11px; margin-left: 6px;">পরিশোধিত</span>
                    @endif
                </div>
                <div><span style="color: var(--text-muted);">রশিদ নম্বর:</span> <strong>{{ $member->receipt_no ?? 'এখনো দেওয়া হয়নি' }}</strong></div>
                <div><span style="color: var(--text-muted);">অনুমোদনকারী:</span> <strong>{{ $member->approved_by ?? 'প্রক্রিয়াধীন' }}</strong></div>
            </div>
        </div>

    </div>

</div>
@endsection

@section('scripts')
<script>
// Amount in words must match the amount: clear it when the amount is changed
(function () {
    const amt = document.getElementById('paidAmount'), words = document.getElementById('paidWords');
    if (!amt || !words) return;
    const original = amt.value;
    amt.addEventListener('input', function () { if (amt.value !== original) words.value = ''; });
})();
</script>
@endsection
