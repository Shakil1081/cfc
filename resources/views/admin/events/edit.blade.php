@extends('layouts.admin')

@section('title', "ইভেন্ট সম্পাদনা - {$event->title_bn}")

@section('content')
<div style="margin-bottom: 20px;">
    <a href="{{ route('admin.events.index') }}" style="color: var(--text-muted); font-size: 13.5px;">← ইভেন্ট তালিকায় ফিরে যান</a>
    <h1 style="font-size: 24px; color: var(--text-dark); margin-top: 4px;">ইভেন্ট তথ্য সম্পাদনা</h1>
</div>

<div class="form-card" style="max-width: 860px; padding: 28px;">
    
    @if ($errors->any())
        <div class="alert alert-danger" style="margin-bottom: 20px;">
            <ul style="padding-left: 18px; margin: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">ইভেন্টের নাম (বাংলা) <span class="required">*</span></label>
                    <input type="text" name="title_bn" class="input-control" value="{{ old('title_bn', $event->title_bn) }}" required>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">Event Title (English)</label>
                    <input type="text" name="title_en" class="input-control" value="{{ old('title_en', $event->title_en) }}">
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">ইভেন্টের ধরন (Event Type)</label>
                    <select name="event_type" class="input-control">
                        <option value="">— ধরন বাছাই করুন —</option>
                        @foreach(\App\Models\Event::TYPES as $tk => $tl)
                            <option value="{{ $tk }}" {{ old('event_type', $event->event_type) == $tk ? 'selected' : '' }}>{{ $tl }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-12">
                <label style="display: inline-flex; align-items: center; gap: 10px; cursor: pointer; background: #ecfdf5; border: 1.5px solid #6ee7b7; padding: 12px 16px; border-radius: 10px; font-weight: 700; color: #065f46;">
                    <input type="checkbox" name="is_free" value="1" id="isFreeEvent" {{ old('is_free', $event->is_free) ? 'checked' : '' }} style="width: 20px; height: 20px; accent-color: var(--primary);">
                    🆓 সদস্যদের জন্য ফ্রি ইভেন্ট — কোনো চাঁদা / তহবিল সংগ্রহ নেই (যেমন: সকালের ব্যায়াম)
                </label>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">ইভেন্টের স্থান (Venue) <span class="required">*</span></label>
                    <input type="text" name="venue" class="input-control" value="{{ old('venue', $event->venue) }}" required>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">ইভেন্টের তারিখ <span class="required">*</span></label>
                    <input type="date" name="event_date" class="input-control" value="{{ old('event_date', $event->event_date->format('Y-m-d')) }}" required>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">শেষের তারিখ (End Date)</label>
                    <input type="date" name="end_date" class="input-control" value="{{ old('end_date', optional($event->end_date)->format('Y-m-d')) }}">
                    <span class="input-help">এই তারিখের পর ইভেন্টটি ওয়েবসাইটে আর দেখাবে না। খালি রাখলে ইভেন্ট চলতে থাকবে (যেমন: প্রতিদিনের সকালের ব্যায়াম)।</span>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">ইভেন্টের সময়সূচী</label>
                    <input type="text" name="event_time" class="input-control" value="{{ old('event_time', $event->event_time) }}">
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">টার্গেট তহবিল / বাজেট (টাকা) <span class="required">*</span></label>
                    <input type="number" name="target_fund" class="input-control" value="{{ old('target_fund', $event->target_fund) }}" min="0" step="500" required>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">👤 সদস্য ফি (প্রতি জন, টাকা)</label>
                    <input type="number" name="member_fee" class="input-control" value="{{ old('member_fee', (int) $event->member_fee) }}" min="0" step="1">
                    <small style="color: var(--text-muted);">অংশগ্রহণকারী তালিকায় সদস্য যোগ করলে এই ফি ধরা হবে। ০ = ফ্রি।</small>
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">🧑‍🤝‍🧑 অতিথি ফি (প্রতি জন, টাকা)</label>
                    <input type="number" name="guest_fee" class="input-control" value="{{ old('guest_fee', (int) $event->guest_fee) }}" min="0" step="1">
                    <small style="color: var(--text-muted);">অতিথি (সদস্য নন) যোগ করলে এই ফি ধরা হবে।</small>
                </div>
            </div>
        </div>

        <div class="input-group" style="margin-top: 14px;">
            <label class="input-label">ইভেন্টের পূর্ণ বিবরণ ও কার্যসূচী <span class="required">*</span></label>
            <textarea name="description" rows="5" class="input-control" required>{{ old('description', $event->description) }}</textarea>
        </div>

        <div class="input-group" style="margin-top: 14px;">
            <label class="input-label">ইভেন্ট ব্যানার পরিবর্তন (ঐচ্ছিক)</label>
            @if($event->banner_path)
                <div style="margin-bottom: 8px;">
                    <img src="{{ storage_asset($event->banner_path) }}" alt="Banner" style="height: 90px; border-radius: 6px;">
                </div>
            @endif
            <input type="file" name="banner" class="input-control" accept="image/*">
        </div>

        <div class="form-section-header" style="margin-top: 24px;">
            <div class="section-num">৳</div>
            <h3 class="section-title-text">অনলাইন পেমেন্ট রিসিভিং নম্বরসমূহ</h3>
        </div>

        <div class="form-grid">
            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">বিকাশ নম্বর (bKash)</label>
                    <input type="text" name="bkash_number" class="input-control" value="{{ old('bkash_number', $event->bkash_number) }}">
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">নগদ নম্বর (Nagad)</label>
                    <input type="text" name="nagad_number" class="input-control" value="{{ old('nagad_number', $event->nagad_number) }}">
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">রকেট নম্বর (Rocket)</label>
                    <input type="text" name="rocket_number" class="input-control" value="{{ old('rocket_number', $event->rocket_number) }}">
                </div>
            </div>

            <div class="col-6">
                <div class="input-group">
                    <label class="input-label">ইভেন্ট স্ট্যাটাস</label>
                    <select name="status" class="input-control">
                        <option value="upcoming" {{ old('status', $event->status) == 'upcoming' ? 'selected' : '' }}>আসন্ন ইভেন্ট (Upcoming)</option>
                        <option value="active" {{ old('status', $event->status) == 'active' ? 'selected' : '' }}>চলমান ও তহবিল সংগ্রহ চলছে (Active)</option>
                        <option value="completed" {{ old('status', $event->status) == 'completed' ? 'selected' : '' }}>সম্পন্ন (Completed)</option>
                        <option value="cancelled" {{ old('status', $event->status) == 'cancelled' ? 'selected' : '' }}>স্থগিত / বাতিল (Cancelled)</option>
                    </select>
                </div>
            </div>
        </div>

        <div style="margin: 20px 0;">
            <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $event->is_published) ? 'checked' : '' }}>
                <span style="font-weight: 600; font-size: 14px;">পাবলিক ওয়েবসাইটে প্রকাশ থাকবে (Published)</span>
            </label>
            <br>
            <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; margin-top: 8px;">
                <input type="checkbox" name="show_accounts" value="1" {{ old('show_accounts', $event->show_accounts) ? 'checked' : '' }}>
                <span style="font-weight: 600; font-size: 14px;">আয়-ব্যয়ের হিসাব পাবলিক পেজে দেখাবে (Show collection &amp; cost publicly)</span>
            </label>
        </div>

        <button type="submit" class="btn btn-primary btn-lg">
            পরিবর্তন সংরক্ষণ করুন
        </button>
    </form>
</div>
<script>
(function () {
    var cb = document.getElementById('isFreeEvent');
    if (!cb) return;
    var names = ['target_fund', 'min_donation', 'bkash_number', 'nagad_number', 'rocket_number', 'bank_details'];
    function sync() {
        names.forEach(function (n) {
            var el = document.querySelector('[name="' + n + '"]');
            if (!el) return;
            var box = el.closest('.col-6, .col-4, .col-12, .col-3') || el.parentNode;
            box.style.display = cb.checked ? 'none' : '';
            if (n === 'target_fund') el.required = !cb.checked;
        });
    }
    cb.addEventListener('change', sync); sync();
})();
</script>
@endsection
