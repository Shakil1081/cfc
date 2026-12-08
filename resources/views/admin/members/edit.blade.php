@extends('layouts.admin')

@section('title', "তথ্য সম্পাদনা - {$member->name_bn}")

@section('content')
<div style="margin-bottom: 20px;">
    <a href="{{ route('admin.members.show', $member->admin_key) }}" style="color: var(--text-muted); font-size: 13.5px;">← প্রোফাইলে ফিরে যান</a>
    <h1 style="font-size: 24px; color: var(--text-dark); margin-top: 4px;">সদস্য তথ্য সম্পাদনা</h1>
</div>

<div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 32px; box-shadow: var(--shadow-sm); max-width: 960px;">
    
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.members.update', $member->admin_key) }}" method="POST" enctype="multipart/form-data" autocomplete="off">
        @csrf
        @method('PUT')

        <!-- SECTION 1: Personal -->
        <h3 style="font-size: 16px; color: var(--primary-dark); border-bottom: 2px solid var(--primary-light); padding-bottom: 6px; margin-bottom: 16px;">
            ১. ব্যক্তিগত তথ্য
        </h3>

        <div class="form-grid" style="margin-bottom: 24px;">
            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">নাম (বাংলা) <span class="required">*</span></label>
                    <input type="text" name="name_bn" class="input-control" value="{{ old('name_bn', $member->name_bn) }}" required>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">Name (English) <span class="required">*</span></label>
                    <input type="text" name="name_en" class="input-control" value="{{ old('name_en', $member->name_en) }}" required>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">পিতা / স্বামীর নাম</label>
                    <input type="text" name="father_husband_name" class="input-control" value="{{ old('father_husband_name', $member->father_husband_name) }}">
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">মাতার নাম</label>
                    <input type="text" name="mother_name" class="input-control" value="{{ old('mother_name', $member->mother_name) }}">
                </div>
            </div>

            <div class="col-4">
                <div class="input-group">
                    <label class="input-label">জন্ম তারিখ</label>
                    <input type="date" name="dob" class="input-control" value="{{ old('dob', $member->dob ? $member->dob->format('Y-m-d') : '') }}">
                </div>
            </div>

            <div class="col-4">
                <div class="input-group">
                    <label class="input-label">রক্তের গ্রুপ</label>
                    <select name="blood_group" class="input-control">
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
                            <option value="{{ $bg }}" {{ old('blood_group', $member->blood_group) == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-4">
                <div class="input-group">
                    <label class="input-label">লিঙ্গ (Gender)</label>
                    <select name="gender" class="input-control">
                        <option value="">নির্বাচন করুন</option>
                        @foreach(\App\Models\Member::GENDERS as $gKey => $gLabel)
                            <option value="{{ $gKey }}" {{ old('gender', $member->gender) == $gKey ? 'selected' : '' }}>{{ $gLabel }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-4">
                <div class="input-group">
                    <label class="input-label">ধর্ম (Religion)</label>
                    <select name="religion" class="input-control">
                        <option value="">উল্লেখ নেই</option>
                        @foreach(\App\Models\Member::RELIGIONS as $rKey => $rLabel)
                            <option value="{{ $rKey }}" {{ old('religion', $member->religion) == $rKey ? 'selected' : '' }}>{{ $rLabel }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-4">
                <div class="input-group">
                    <label class="input-label">টি-শার্ট সাইজ</label>
                    <select name="tshirt_size" class="input-control">
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'] as $ts)
                            <option value="{{ $ts }}" {{ old('tshirt_size', $member->tshirt_size) == $ts ? 'selected' : '' }}>{{ $ts }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-4">
                <div class="input-group">
                    <label class="input-label">পেশা</label>
                    @php
                        $profList = ['শিক্ষার্থী (Student)', 'চাকরিজীবী (Job)', 'ব্যবসায়ী (Business)', 'ডাক্তার (Doctor)', 'ইঞ্জিনিয়ার (Engineer)', 'শিক্ষক (Teacher)', 'গৃহিণী (Homemaker)', 'অবসরপ্রাপ্ত (Retired)'];
                        $curOcc = old('occupation', $member->occupation);
                    @endphp
                    <input type="text" name="occupation" class="input-control" list="occupationList" value="{{ $curOcc }}" placeholder="তালিকা থেকে বাছুন বা লিখুন">
                    <datalist id="occupationList">
                        @foreach($profList as $p)
                            <option value="{{ $p }}">
                        @endforeach
                    </datalist>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">NID / পাসপোর্ট নম্বর</label>
                    <input type="text" name="nid_passport" class="input-control" value="{{ old('nid_passport', $member->nid_passport) }}">
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">নতুন ছবি পরিবর্তন (ঐচ্ছিক)</label>
                    <input type="file" name="photo" class="input-control" accept="image/*">
                </div>
            </div>
        </div>

        <!-- SECTION 2: Contact -->
        <h3 style="font-size: 16px; color: var(--primary-dark); border-bottom: 2px solid var(--primary-light); padding-bottom: 6px; margin-bottom: 16px;">
            ২. যোগাযোগের তথ্য
        </h3>

        <div class="form-grid" style="margin-bottom: 24px;">
            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">মোবাইল নম্বর <span class="required">*</span></label>
                    <input type="tel" name="phone" class="input-control" value="{{ old('phone', $member->phone) }}" required>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">ই-মেইল</label>
                    <input type="email" name="email" class="input-control" value="{{ old('email', $member->email) }}" autocomplete="off" placeholder="সদস্যের ই-মেইল (ঐচ্ছিক)">
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">বর্তমান ঠিকানা <span class="required">*</span></label>
                    <textarea name="present_address" rows="2" class="input-control" required>{{ old('present_address', $member->present_address) }}</textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">স্থায়ী ঠিকানা</label>
                    <textarea name="permanent_address" rows="2" class="input-control">{{ old('permanent_address', $member->permanent_address) }}</textarea>
                </div>
            </div>

            <div class="col-4">
                <div class="input-group">
                    <label class="input-label">জরুরী যোগাযোগ (ব্যক্তি)</label>
                    <input type="text" name="emergency_contact_person" class="input-control" value="{{ old('emergency_contact_person', $member->emergency_contact_person) }}">
                </div>
            </div>

            <div class="col-4">
                <div class="input-group">
                    <label class="input-label">সম্পর্ক</label>
                    <input type="text" name="emergency_contact_relation" class="input-control" list="relationList" value="{{ old('emergency_contact_relation', $member->emergency_contact_relation) }}" placeholder="তালিকা থেকে বাছুন বা লিখুন">
                    <datalist id="relationList">
                        @foreach(['পিতা', 'মাতা', 'স্বামী', 'স্ত্রী', 'পুত্র', 'কন্যা', 'সন্তান', 'ছেলে', 'মেয়ে', 'ভাই', 'বোন', 'বন্ধু', 'আত্মীয়'] as $r)
                            <option value="{{ $r }}">
                        @endforeach
                    </datalist>
                </div>
            </div>

            <div class="col-4">
                <div class="input-group">
                    <label class="input-label">জরুরী ফোন নম্বর</label>
                    <input type="tel" name="emergency_contact_phone" class="input-control" value="{{ old('emergency_contact_phone', $member->emergency_contact_phone) }}">
                </div>
            </div>
        </div>

        <!-- SECTION 3: Shift & Admin Verification -->
        <h3 style="font-size: 16px; color: var(--primary-dark); border-bottom: 2px solid var(--primary-light); padding-bottom: 6px; margin-bottom: 16px;">
            ৩. শিফট ও অফিস যাচাইকরণ
        </h3>

        <div class="form-grid" style="margin-bottom: 24px;">
            <div class="col-4">
                <div class="input-group">
                    <label class="input-label">শিফট (Shift) <span class="required">*</span></label>
                    <select name="shift" class="input-control" required>
                        @foreach(\App\Models\Member::SHIFTS as $sk => $sl)
                            <option value="{{ $sk }}" {{ old('shift', $member->shift) == $sk ? 'selected' : '' }}>{{ $sl }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-12">
                <div class="input-group">
                    <label class="input-label">কার্যক্রম (Activities)</label>
                    <div style="display: flex; gap: 14px; flex-wrap: wrap;">
                        @foreach(\App\Models\Member::ACTIVITIES as $ak => $al)
                            <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 14px; cursor: pointer;">
                                <input type="checkbox" name="activities[]" value="{{ $ak }}" {{ in_array($ak, old('activities', $member->activities ?? [])) ? 'checked' : '' }} style="width: 17px; height: 17px; accent-color: var(--primary);">
                                {{ $al }}
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-4">
                <div class="input-group">
                    <label class="input-label">আবেদনের স্ট্যাটাস <span class="required">*</span></label>
                    <select name="status" class="input-control" required>
                        <option value="pending" {{ old('status', $member->status) == 'pending' ? 'selected' : '' }}>⏳ অপেক্ষমাণ (Pending)</option>
                        <option value="verified" {{ old('status', $member->status) == 'verified' ? 'selected' : '' }}>✓ যাচাইকৃত (Verified)</option>
                        <option value="id_card_issued" {{ old('status', $member->status) == 'id_card_issued' ? 'selected' : '' }}>💳 কার্ড ইস্যু সম্পন্ন (ID Issued)</option>
                        <option value="rejected" {{ old('status', $member->status) == 'rejected' ? 'selected' : '' }}>✕ বাতিলকৃত (Rejected)</option>
                    </select>
                    <input type="hidden" name="show_in_directory" value="0">
                    <label style="display: inline-flex; align-items: center; gap: 6px; margin-top: 8px; cursor: pointer; font-size: 13px;">
                        <input type="checkbox" name="show_in_directory" value="1" {{ old('show_in_directory', $member->show_in_directory ?? true) ? 'checked' : '' }}>
                        পাবলিক সদস্য তালিকায় দেখাবে
                    </label>
                </div>
            </div>

            <div class="col-4">
                <div class="input-group">
                    <label class="input-label">মেম্বার আইডি (Member ID)</label>
                    <input type="text" name="member_id" class="input-control" value="{{ old('member_id', $member->member_id) }}" placeholder="e.g. CFC-PERM-1001">
                    <span class="input-help">পরিবর্তন করা যাবে; একই আইডি দুইজনের হতে পারবে না। আইডি কার্ডও নতুন আইডিতে হবে।</span>
                    @error('member_id')<span style="color:#dc2626;font-size:12.5px;">{{ $message === 'The member id has already been taken.' ? 'এই মেম্বার আইডি অন্য সদস্যের আছে।' : $message }}</span>@enderror
                </div>
            </div>

            <div class="col-4">
                <div class="input-group">
                    <label class="input-label">প্রদানকৃত অর্থ (৳)</label>
                    <input type="number" name="paid_amount" class="input-control" value="{{ old('paid_amount', $member->paid_amount) }}">
                </div>
            </div>

            <div class="col-4">
                <div class="input-group">
                    <label class="input-label">রশিদ নম্বর (Receipt No)</label>
                    <input type="text" name="receipt_no" class="input-control" value="{{ old('receipt_no', $member->receipt_no) }}" placeholder="REC-2026-XXXX">
                </div>
            </div>

            <div class="col-4">
                <div class="input-group">
                    <label class="input-label">অনুমোদনকারী (Approved By)</label>
                    <input type="text" name="approved_by" class="input-control" value="{{ old('approved_by', $member->approved_by) }}">
                </div>
            </div>

            <div class="col-12">
                <div class="input-group">
                    <label class="input-label">সদস্য লগইন পাসওয়ার্ড সেট/রিসেট (ঐচ্ছিক)</label>
                    <input type="password" name="password" class="input-control" placeholder="নতুন পাসওয়ার্ড লিখুন (পরিবর্তন না করতে চাইলে খালি রাখুন)" autocomplete="new-password" minlength="6">
                    <span class="input-help">খালি রাখলে আগের পাসওয়ার্ড বা ডিফল্ট পাসওয়ার্ড বহাল থাকবে</span>
                </div>
            </div>

            <!-- Member Photo Upload & Preview -->
            <div class="col-12">
                <div class="input-group" style="background: #f8fafc; border: 1.5px dashed var(--border-color); border-radius: var(--radius-md); padding: 18px;">
                    <label class="input-label" style="font-weight: 700;">সদস্যের ছবি (Member Photo)</label>
                    <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap; margin-top: 8px;">
                        <div style="width: 80px; height: 95px; border-radius: 8px; border: 2px solid var(--border-color); overflow: hidden; background: #e2e8f0; display: flex; align-items: center; justify-content: center;">
                            <img id="memberPhotoPreview" src="{{ $member->photo_url }}" alt="{{ $member->name_bn }}" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div style="flex: 1; min-width: 240px;">
                            <input type="file" name="photo" id="adminPhotoInput" class="input-control" accept="image/jpeg,image/png,image/jpg,image/webp" onchange="previewAdminPhoto(this)">
                            <span class="input-help" style="margin-top: 4px; display: block;">নতুন পাসপোর্ট সাইজ রঙিন ছবি নির্বাচন করুন (JPG, PNG, WebP - সর্বোচ্চ 3MB)। নির্বাচন করলে পূর্বের ছবি প্রতিস্থাপিত হবে।</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="input-group">
                    <label class="input-label">অ্যাডমিন নোটস (অভ্যন্তরীণ মন্তব্য)</label>
                    <textarea name="admin_notes" rows="2" class="input-control">{{ old('admin_notes', $member->admin_notes) }}</textarea>
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px;">
            <a href="{{ route('admin.members.show', $member->admin_key) }}" class="btn btn-secondary">বাতিল</a>
            <button type="submit" class="btn btn-primary">
                💾 পরিবর্তন সংরক্ষণ করুন (Save Changes)
            </button>
        </div>

    </form>
</div>
@endsection

@section('scripts')
<script>
function previewAdminPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('memberPhotoPreview').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
