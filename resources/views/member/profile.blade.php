@extends('layouts.app')

@section('title', 'প্রোফাইল সেটিংস - চন্দ্রিমা ফিটনেস ক্লাব')
@section('meta_description', 'প্রোফাইল সেটিংস')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="container" style="max-width: 900px; margin: 40px auto 60px auto;">
    
    <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <a href="{{ route('member.dashboard') }}" style="color: var(--text-muted); font-size: 13.5px;">← ড্যাশবোর্ডে ফিরে যান</a>
            <h1 style="font-size: 24px; color: var(--text-dark); margin-top: 4px;">সদস্য প্রোফাইল ও সেটিংস</h1>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
        
        <!-- Left: Edit Personal Details -->
        <div class="form-card" style="padding: 30px; margin-top: 0;">
            <h3 style="font-size: 17px; color: var(--primary-dark); border-bottom: 2px solid var(--primary-light); padding-bottom: 8px; margin-bottom: 20px;">
                ✏️ ব্যক্তিগত ও যোগাযোগের তথ্য আপডেট
            </h3>

            <form action="{{ route('member.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-grid">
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

                    <div class="col-6">
                        <div class="input-group">
                            <label class="input-label">মোবাইল নম্বর <span class="required">*</span></label>
                            <input type="tel" name="phone" class="input-control" value="{{ old('phone', $member->phone) }}" required>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="input-group">
                            <label class="input-label">ই-মেইল</label>
                            <input type="email" name="email" class="input-control" value="{{ old('email', $member->email) }}">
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

                    <div class="col-6">
                        <div class="input-group">
                            <label class="input-label">জরুরী যোগাযোগ (ব্যক্তি)</label>
                            <input type="text" name="emergency_contact_person" class="input-control" value="{{ old('emergency_contact_person', $member->emergency_contact_person) }}">
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="input-group">
                            <label class="input-label">জরুরী ফোন নম্বর</label>
                            <input type="tel" name="emergency_contact_phone" class="input-control" value="{{ old('emergency_contact_phone', $member->emergency_contact_phone) }}">
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="input-group">
                            <label class="input-label">উচ্চতা</label>
                            <input type="text" name="height" class="input-control" value="{{ old('height', $member->height) }}">
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="input-group">
                            <label class="input-label">ওজন</label>
                            <input type="text" name="weight" class="input-control" value="{{ old('weight', $member->weight) }}">
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="input-group">
                            <label class="input-label">ছবি পরিবর্তন করুন (ঐচ্ছিক)</label>
                            <input type="file" name="photo" class="input-control" accept="image/*">
                        </div>
                    </div>
                </div>

                <div style="margin-top: 20px; text-align: right;">
                    <button type="submit" class="btn btn-primary">
                        💾 প্রোফাইল সংরক্ষণ করুন
                    </button>
                </div>
            </form>
        </div>

        <!-- Right: Change Password -->
        <div class="form-card" style="padding: 30px; margin-top: 0; height: fit-content;">
            <h3 style="font-size: 17px; color: var(--text-dark); border-bottom: 2px solid var(--border-color); padding-bottom: 8px; margin-bottom: 18px;">
                🔒 পাসওয়ার্ড পরিবর্তন
            </h3>

            <form action="{{ route('member.password.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="input-group" style="margin-bottom: 14px;">
                    <label class="input-label">বর্তমান পাসওয়ার্ড <span class="required">*</span></label>
                    <input type="password" name="current_password" class="input-control" required placeholder="••••••••">
                </div>

                <div class="input-group" style="margin-bottom: 14px;">
                    <label class="input-label">নতুন পাসওয়ার্ড <span class="required">*</span></label>
                    <input type="password" name="password" class="input-control" required placeholder="কমপক্ষে ৬ অক্ষর">
                </div>

                <div class="input-group" style="margin-bottom: 20px;">
                    <label class="input-label">পাসওয়ার্ড নিশ্চিত করুন <span class="required">*</span></label>
                    <input type="password" name="password_confirmation" class="input-control" required placeholder="পুনরায় লিখুন">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    🔑 পাসওয়ার্ড পরিবর্তন করুন
                </button>
            </form>
        </div>

    </div>

</div>
@endsection
