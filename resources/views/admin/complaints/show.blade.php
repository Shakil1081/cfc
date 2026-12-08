@extends('layouts.admin')

@section('title', "অভিযোগ বিস্তারিত - {$complaint->tracking_no}")

@section('content')
<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div>
        <a href="{{ route('admin.complaints.index') }}" style="color: var(--text-muted); font-size: 13.5px;">← অভিযোগ তালিকায় ফিরে যান</a>
        <h1 style="font-size: 24px; color: var(--text-dark); margin-top: 4px;">অভিযোগ ও পরামর্শ পর্যালোচনা</h1>
    </div>

    @if(auth()->user()->isSuperAdmin())
    <form action="{{ route('admin.complaints.destroy', $complaint->id) }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই অভিযোগ রেকর্ডটি মুছে ফেলতে চান?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline btn-sm" style="border-color: #ef4444; color: #dc2626;">
            রেকর্ড মুছুন
        </button>
    </form>
    @endif
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
    
    <!-- Left Column: Details & Message -->
    <div style="display: flex; flex-direction: column; gap: 20px;">
        
        <!-- Complaint Main Card -->
        <div class="form-card" style="padding: 26px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--border-color); padding-bottom: 16px; margin-bottom: 18px;">
                <div>
                    <span class="badge badge-info" style="font-size: 12px; margin-bottom: 6px;">{{ $complaint->category_label }}</span>
                    <h2 style="font-size: 20px; color: var(--text-dark); margin: 0;">{{ $complaint->subject }}</h2>
                    <div style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">
                        ট্র্যাকিং আইডি: <strong>{{ $complaint->tracking_no }}</strong> • প্রেরণের সময়: {{ $complaint->created_at->format('d F, Y (h:i A)') }}
                    </div>
                </div>

                <span class="badge {{ $complaint->status_badge['class'] }}" style="font-size: 14px; padding: 6px 14px;">
                    ● {{ $complaint->status_badge['label_bn'] }}
                </span>
            </div>

            <!-- Full Message Body -->
            <div style="font-size: 14.5px; line-height: 1.7; color: var(--text-dark); background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; margin-bottom: 20px;">
                <strong>বিস্তারিত বিবরণ:</strong>
                <p style="margin-top: 8px; white-space: pre-line;">{{ $complaint->message }}</p>
            </div>

            <!-- Attachment (if any) -->
            @if($complaint->attachment_path)
                <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: var(--radius-md); padding: 14px; display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <div>
                            <strong style="color: #1e40af; font-size: 13.5px;">প্রমাণক বা ছবি সংযুক্ত রয়েছে</strong>
                            <div style="font-size: 11.5px; color: #3b82f6;">ডাউনলোড বা ফুল সাইজে দেখতে লিংকে ক্লিক করুন</div>
                        </div>
                    </div>
                    <a href="{{ storage_asset($complaint->attachment_path) }}" target="_blank" class="btn btn-primary btn-sm">
                        সংযুক্তি দেখুন ↗
                    </a>
                </div>
            @endif
        </div>

        <!-- Action Resolution Form -->
        <div class="form-card" style="padding: 26px;">
            <h3 style="font-size: 17px; color: var(--text-dark); margin-bottom: 16px; border-bottom: 2px solid var(--primary-light); padding-bottom: 8px;">
                কমিটির অফিশিয়াল সিদ্ধান্ত ও স্ট্যাটাস আপডেট
            </h3>

            <form action="{{ route('admin.complaints.status', $complaint->id) }}" method="POST">
                @csrf

                <div class="input-group" style="margin-bottom: 16px;">
                    <label class="input-label">বর্তমান স্ট্যাটাস (Status) <span class="required">*</span></label>
                    <select name="status" class="input-control" required>
                        <option value="pending" {{ $complaint->status == 'pending' ? 'selected' : '' }}>⏳ অপেক্ষমাণ (Pending)</option>
                        <option value="in_progress" {{ $complaint->status == 'in_progress' ? 'selected' : '' }}>🔍 তদন্ত / পর্যালোচনাধীন (In Progress)</option>
                        <option value="resolved" {{ $complaint->status == 'resolved' ? 'selected' : '' }}>✓ সমাধান সম্পন্ন (Resolved)</option>
                        <option value="rejected" {{ $complaint->status == 'rejected' ? 'selected' : '' }}>✕ বাতিল / অপ্রাসঙ্গিক (Rejected)</option>
                    </select>
                </div>

                <div class="input-group" style="margin-bottom: 20px;">
                    <label class="input-label">কমিটির সিদ্ধান্ত বা গৃহীত পদক্ষেপ (সদস্য ট্র্যাকিং পেজে দেখতে পাবেন):</label>
                    <textarea name="admin_notes" rows="4" class="input-control" placeholder="যেমন: মাঠ সংস্কারের জন্য দায়িত্বপ্রাপ্ত ব্যক্তিকে জানানো হয়েছে এবং আগামী রবিবারের মধ্যে কাজটি সম্পন্ন হবে।">{{ old('admin_notes', $complaint->admin_notes) }}</textarea>
                    <span class="input-help">সদস্য তাদের ট্র্যাকিং আইডি দিয়ে এই সিদ্ধান্ত দেখতে পারবেন।</span>
                </div>

                <button type="submit" class="btn btn-primary">
                    স্ট্যাটাস ও সিদ্ধান্ত সংরক্ষণ করুন
                </button>
            </form>
        </div>

    </div>

    <!-- Right Column: Complainant & Member Profile -->
    <div style="display: flex; flex-direction: column; gap: 20px;">
        
        <!-- Complainant Profile -->
        <div class="form-card" style="padding: 22px;">
            <h3 style="font-size: 16px; color: var(--text-dark); margin-bottom: 14px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                অভিযোগকারীর তথ্য
            </h3>

            <div style="display: flex; flex-direction: column; gap: 10px; font-size: 13.5px;">
                <div><span style="color: var(--text-muted);">নাম:</span> <strong>{{ $complaint->name }}</strong></div>
                <div><span style="color: var(--text-muted);">মোবাইল:</span> <strong>{{ $complaint->phone }}</strong></div>
                <div><span style="color: var(--text-muted);">ইমেইল:</span> <strong>{{ $complaint->email ?? 'উল্লেখ নেই' }}</strong></div>
                <div><span style="color: var(--text-muted);">মেম্বার আইডি:</span> 
                    @if($complaint->member_id)
                        <strong style="color: var(--primary);">{{ $complaint->member_id }}</strong>
                    @else
                        <span style="color: var(--text-muted);">সাধারণ অভিযোগকারী</span>
                    @endif
                </div>
            </div>

            @if($complaint->member)
                <div style="margin-top: 16px; padding-top: 14px; border-top: 1px dashed var(--border-color);">
                    <div style="font-size: 12px; color: var(--primary); font-weight: 700; text-transform: uppercase; margin-bottom: 6px;">লিংকড সদস্য প্রোফাইল</div>
                    <div style="font-size: 13px;">
                        <div><strong>{{ $complaint->member->name_bn }}</strong></div>
                        <div style="color: var(--text-muted); font-size: 12px;">শিফট: {{ $complaint->member->shift_label }} • রক্তের গ্রুপ: {{ $complaint->member->blood_group ?? 'N/A' }}</div>
                    </div>
                    <a href="{{ route('admin.members.show', $complaint->member->admin_key) }}" target="_blank" class="btn btn-outline btn-sm" style="margin-top: 10px; width: 100%; text-align: center;">
                        সদস্য প্রোফাইল দেখুন →
                    </a>
                </div>
            @endif
        </div>

        <!-- Resolution History -->
        @if($complaint->resolved_at)
            <div class="form-card" style="padding: 20px; background: #ecfdf5; border-color: #a7f3d0;">
                <h4 style="color: #065f46; font-size: 14.5px; margin-bottom: 8px;">সমাধানের ইতিহাস</h4>
                <div style="font-size: 13px; color: #047857; line-height: 1.5;">
                    <div><strong>নিষ্পত্তিকারী:</strong> {{ $complaint->resolved_by ?? 'অ্যাডমিন' }}</div>
                    <div><strong>তারিখ:</strong> {{ $complaint->resolved_at->format('d F, Y (h:i A)') }}</div>
                </div>
            </div>
        @endif

    </div>

</div>
@endsection
