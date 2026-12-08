@extends('layouts.app')

@section('title', "{$event->title_bn} - চন্দ্রিমা ফিটনেস ক্লাব")
@section('og_type', 'article')
@section('meta_description')
📅 {{ $event->event_date->format('d M Y') }}{{ $event->event_time ? ', ' . $event->event_time : '' }} • 📍 {{ $event->venue }}@if($event->target_fund > 0) • সংগৃহীত ৳{{ number_format($event->raised_fund, 0) }} / ৳{{ number_format($event->target_fund, 0) }}@endif — {{ \Illuminate\Support\Str::limit(strip_tags($event->description), 140) }}
@endsection
@if($event->banner_path)
    @section('og_image', storage_asset($event->banner_path))
@endif
@section('og_extra')
    <meta property="article:published_time" content="{{ $event->created_at->toIso8601String() }}">
    <meta property="article:modified_time" content="{{ $event->updated_at->toIso8601String() }}">
@endsection

@section('content')
<!-- Hero Header -->
<section class="hero-banner" style="padding: 28px 0 34px 0;">
    <div class="container hero-content">
        <div style="margin-bottom: 8px;">
            <a href="{{ route('events.index') }}" style="color: #a7f3d0; font-size: 13.5px; text-decoration: none;">← সকল ইভেন্টে ফিরে যান</a>
        </div>
        <div class="hero-badge">{{ $event->status_badge['label_bn'] }}</div>
        @if($event->type_label)<div class="hero-badge">{{ $event->type_label }}</div>@endif
        @if($event->has_ended)<div class="hero-badge" style="background: rgba(0,0,0,.35);">⏹ এই ইভেন্টটি শেষ হয়েছে</div>@endif
        <h1 class="hero-title" style="font-size: 30px;">{{ $event->title_bn }}</h1>
        <p class="hero-subtitle">তারিখ: {{ $event->event_date->format('d F, Y') }} • স্থান: {{ $event->venue }}</p>
    </div>
</section>

<div class="container" style="max-width: 1040px; margin-top: 36px; margin-bottom: 60px;">

    <div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 28px; align-items: flex-start;">
        
        <!-- LEFT COLUMN: Event Details & Goal -->
        <div>
            
            <!-- Event Cover Banner -->
            @if($event->banner_path)
                <div style="border-radius: var(--radius-lg); overflow: hidden; margin-bottom: 24px; box-shadow: var(--shadow-sm); border: 1px solid var(--border-color);">
                    <img src="{{ storage_asset($event->banner_path) }}" alt="{{ $event->title_bn }}" style="width: 100%; max-height: 380px; object-fit: cover; display: block;">
                </div>
            @endif

            <!-- Main Content Card -->
            <div class="form-card" style="padding: 28px; margin-bottom: 24px;">
                <h2 style="font-size: 20px; color: var(--text-dark); margin-bottom: 14px; border-bottom: 2px solid var(--primary-light); padding-bottom: 8px;">
                    ইভেন্ট বিবরণ ও কার্যসূচি
                </h2>
                
                <div style="font-size: 14.5px; line-height: 1.7; color: var(--text-dark); white-space: pre-line;">
                    {!! nl2br(e($event->description)) !!}
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 24px; background: #f8fafc; padding: 16px; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                    <div>
                        <div style="font-size: 12px; color: var(--text-muted);">তারিখ ও সময়</div>
                        <strong style="font-size: 13.5px; color: var(--text-dark);">{{ $event->event_date->format('d F, Y') }} ({{ $event->event_time ?? 'সময় শীঘ্রই জানানো হবে' }})</strong>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: var(--text-muted);">ইভেন্টের স্থান</div>
                        <strong style="font-size: 13.5px; color: var(--text-dark);">{{ $event->venue }}</strong>
                    </div>
                </div>
            </div>

            <!-- Financial Progress Card -->
            @unless($event->is_free || $event->details_pending)
            <div class="form-card" style="padding: 24px; margin-bottom: 24px;">
                <h3 style="font-size: 17px; color: var(--text-dark); margin-bottom: 12px;">ইভেন্ট তহবিল সংগ্রহ অগ্রগতি</h3>
                
                <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 8px;">
                    <div>
                        <div style="font-size: 12px; color: var(--text-muted);">সংগৃহীত অর্থ</div>
                        <div style="font-size: 24px; font-weight: 800; color: var(--primary);">৳ {{ number_format($event->raised_fund, 0) }}</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 12px; color: var(--text-muted);">টার্গেট বাজেট</div>
                        <div style="font-size: 16px; font-weight: 700; color: var(--text-dark);">৳ {{ number_format($event->target_fund, 0) }}</div>
                    </div>
                </div>

                <div style="background: #e2e8f0; border-radius: 12px; height: 12px; overflow: hidden; margin-bottom: 8px;">
                    <div style="background: linear-gradient(90deg, #059669, #10b981); height: 100%; width: {{ $event->progress_percentage }}%; border-radius: 12px;"></div>
                </div>

                <div style="display: flex; justify-content: space-between; font-size: 12px; color: var(--text-muted);">
                    <span><strong>{{ $event->progress_percentage }}%</strong> লক্ষ্যমাত্রা অর্জিত</span>
                    <span>মোট অনুদান প্রদানকারী: <strong>{{ $event->donations()->where('status', 'verified')->count() }} জন</strong></span>
                </div>
            </div>
            @endunless

            <!-- Sponsors -->
            @if($sponsors->isNotEmpty())
                <div class="form-card" style="padding: 24px; margin-bottom: 24px;">
                    <h3 style="font-size: 17px; color: var(--text-dark); margin-bottom: 14px;">আমাদের স্পন্সর ও সহযোগী প্রতিষ্ঠান</h3>
                    @foreach($sponsors as $tier => $group)
                        @php $big = in_array($tier, ['title', 'gold']); @endphp
                        <div style="font-size: 12.5px; font-weight: 700; color: {{ $group->first()->tier_color }}; margin: 10px 0 8px; text-transform: uppercase;">{{ $group->first()->tier_label }}</div>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax({{ $big ? '180px' : '130px' }}, 1fr)); gap: 12px;">
                            @foreach($group as $sp)
                                @php $tag = $sp->website ? 'a' : 'div'; @endphp
                                <{{ $tag }} @if($sp->website) href="{{ $sp->website }}" target="_blank" rel="noopener nofollow" @endif
                                   style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; text-align: center; background: #fff; border: 1.5px solid {{ $big ? $sp->tier_color : 'var(--border-color)' }}; border-radius: 12px; padding: 12px; min-height: {{ $big ? '110px' : '80px' }}; text-decoration: none; color: var(--text-dark);">
                                    @if($sp->logo_path)
                                        <img src="{{ storage_asset($sp->logo_path) }}" alt="{{ $sp->name }}" style="max-width: 100%; max-height: {{ $big ? '70px' : '44px' }}; object-fit: contain;">
                                    @endif
                                    <span style="font-size: {{ $big ? '14px' : '12.5px' }}; font-weight: 700;">{{ $sp->name }}</span>
                                    @if($sp->in_kind)
                                        <span style="font-size: 11px; color: var(--text-muted);">{{ $sp->in_kind }}</span>
                                    @endif
                                </{{ $tag }}>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Public Accounts (collection & cost) -->
            @if($event->show_accounts)
                @php $pubExpenses = $event->expenses()->orderBy('expense_date')->get(); @endphp
                <div class="form-card" style="padding: 24px; margin-bottom: 24px;">
                    <h3 style="font-size: 17px; color: var(--text-dark); margin-bottom: 12px;">আয়-ব্যয়ের হিসাব (Collection &amp; Cost)</h3>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; text-align: center; margin-bottom: 14px;">
                        <div style="background: #ecfdf5; border-radius: 10px; padding: 10px;"><div style="font-size: 12px; color: var(--text-muted);">মোট আয়</div><strong style="color: #059669;">৳ {{ number_format($event->raised_fund, 0) }}</strong></div>
                        <div style="background: #fef2f2; border-radius: 10px; padding: 10px;"><div style="font-size: 12px; color: var(--text-muted);">মোট ব্যয়</div><strong style="color: #b91c1c;">৳ {{ number_format($event->total_expense, 0) }}</strong></div>
                        <div style="background: #eff6ff; border-radius: 10px; padding: 10px;"><div style="font-size: 12px; color: var(--text-muted);">{{ $event->balance >= 0 ? 'অবশিষ্ট' : 'ঘাটতি' }}</div><strong style="color: {{ $event->balance >= 0 ? '#1d4ed8' : '#b91c1c' }};">৳ {{ number_format(abs($event->balance), 0) }}</strong></div>
                    </div>
                    @if($pubExpenses->isNotEmpty())
                        <table class="table" style="width: 100%; font-size: 13px; margin: 0;">
                            <thead><tr><th>তারিখ</th><th>খরচের খাত</th><th style="text-align: right;">টাকা</th></tr></thead>
                            <tbody>
                                @foreach($pubExpenses as $e)
                                    <tr><td>{{ $e->expense_date->format('d/m/Y') }}</td><td>{{ $e->title }} <span style="color: var(--text-muted); font-size: 11.5px;">• {{ $e->category_label }}</span></td><td style="text-align: right;">৳ {{ number_format($e->amount, 0) }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            @endif

            <!-- Recent Donors / Contributors -->
            @if($recentDonations->isNotEmpty())
                <div class="form-card" style="padding: 24px;">
                    <h3 style="font-size: 16px; color: var(--text-dark); margin-bottom: 14px;">সম্মানিত অংশগ্রহণকারী ও অনুদানকারীগণ</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                        @foreach($recentDonations as $d)
                            <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 10px 12px;">
                                <strong style="font-size: 13px; color: var(--text-dark); display: block;">{{ $d->donor_name }}</strong>
                                <div style="display: flex; justify-content: space-between; font-size: 12px; margin-top: 4px;">
                                    <span style="color: var(--primary); font-weight: 700;">৳ {{ number_format($d->amount, 0) }}</span>
                                    <span style="color: var(--text-muted); font-size: 11px;">{{ $d->created_at->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

        <!-- RIGHT COLUMN: Payment Instructions & Donation Form -->
        <div>
            @if($event->is_free)
            <div class="form-card" style="padding: 26px; text-align: center; background: linear-gradient(135deg, #ecfdf5, #f0fdf4); border: 1.5px solid #6ee7b7;">
                <div style="font-size: 46px;">🆓</div>
                <h3 style="font-size: 20px; color: #065f46; margin: 8px 0 6px;">সদস্যদের জন্য সম্পূর্ণ ফ্রি</h3>
                <p style="font-size: 14px; color: var(--text-body); line-height: 1.6; margin-bottom: 16px;">ক্লাবের সদস্যদের জন্য কোনো ফি বা চাঁদা লাগবে না — নির্ধারিত সময়ে চলে আসুন।<br>চন্দ্রিমা ফিটনেস ক্লাবের সকল সদস্য আমন্ত্রিত 💚</p>
                <div style="background: #fff; border-radius: 12px; padding: 14px; font-size: 14px; text-align: left; line-height: 1.9; margin-bottom: 16px;">
                    <div>📅 <strong>{{ $event->event_date->format('d M Y') }}</strong>{{ $event->event_time ? ' • ' . $event->event_time : '' }}</div>
                    <div>📍 <strong>{{ $event->venue }}</strong></div>
                </div>
                <a href="{{ route('register') }}" class="btn btn-primary" style="width: 100%; justify-content: center;">এখনও সদস্য নন? ফ্রি নিবন্ধন করুন →</a>
            </div>
            @elseif($event->details_pending)
            <div class="form-card" style="padding: 26px; text-align: center; background: linear-gradient(135deg, #fffbeb, #fef3c7); border: 1.5px solid #fcd34d;">
                <div style="font-size: 46px;">📢</div>
                <h3 style="font-size: 20px; color: #92400e; margin: 8px 0 6px;">বিস্তারিত আসছে খুব শিগগিরই!</h3>
                <p style="font-size: 14px; color: var(--text-body); line-height: 1.6; margin-bottom: 16px;">তারিখ, স্থান, ফি ও নিবন্ধনের তথ্য শীঘ্রই এখানে জানানো হবে। চোখ রাখুন 👀</p>
                @if(setting('facebook_url', 'https://www.facebook.com/ChandrimaFitnessClub'))
                    <a href="{{ setting('facebook_url', 'https://www.facebook.com/ChandrimaFitnessClub') }}" target="_blank" rel="noopener" class="btn btn-primary" style="width: 100%; justify-content: center;">ফেসবুক পেজে আপডেট পান →</a>
                @endif
            </div>
            @else
            
            <!-- Payment Instructions Box -->
            <div style="background: #064e3b; color: #fff; border-radius: var(--radius-lg); padding: 22px; margin-bottom: 20px; box-shadow: var(--shadow-sm);">
                <h3 style="font-size: 16px; margin-bottom: 12px; color: #a7f3d0; display: flex; align-items: center; gap: 6px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                    অনলাইন পেমেন্ট নির্দেশিকা (Send Money)
                </h3>
                <p style="font-size: 13px; color: #cbd5e1; line-height: 1.5; margin-bottom: 14px;">
                    নিচের যেকোনো নম্বরে আপনার অনুদানের টাকা <strong>Send Money</strong> করে ট্রানজেকশন আইডি (TrxID) টি নিচের ফর্মে সাবমিট করুন:
                </p>

                <div style="display: flex; flex-direction: column; gap: 8px; font-size: 13.5px;">
                    @if($event->bkash_number)
                        <div style="background: rgba(255,255,255,0.1); padding: 8px 12px; border-radius: 6px; display: flex; justify-content: space-between; align-items: center;">
                            <span><strong>bKash (বিকাশ):</strong> {{ $event->bkash_number }}</span>
                            <span style="font-size: 11px; background: #e11d48; padding: 2px 6px; border-radius: 4px;">Personal</span>
                        </div>
                    @endif

                    @if($event->nagad_number)
                        <div style="background: rgba(255,255,255,0.1); padding: 8px 12px; border-radius: 6px; display: flex; justify-content: space-between; align-items: center;">
                            <span><strong>Nagad (নগদ):</strong> {{ $event->nagad_number }}</span>
                            <span style="font-size: 11px; background: #f97316; padding: 2px 6px; border-radius: 4px;">Personal</span>
                        </div>
                    @endif

                    @if($event->rocket_number)
                        <div style="background: rgba(255,255,255,0.1); padding: 8px 12px; border-radius: 6px; display: flex; justify-content: space-between; align-items: center;">
                            <span><strong>Rocket (রকেট):</strong> {{ $event->rocket_number }}</span>
                            <span style="font-size: 11px; background: #8b5cf6; padding: 2px 6px; border-radius: 4px;">Personal</span>
                        </div>
                    @endif

                    @if($event->bank_details)
                        <div style="background: rgba(255,255,255,0.1); padding: 8px 12px; border-radius: 6px; font-size: 12px;">
                            <strong>ব্যাংক হিসাব:</strong> {{ $event->bank_details }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Donation Submission Form -->
            <div class="form-card" style="padding: 24px;">
                <h3 style="font-size: 18px; color: var(--text-dark); margin-bottom: 6px;">তহবিল অনুদান ফরম</h3>
                <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 18px;">পেমেন্টের ট্রানজেকশন আইডি প্রদান করে তাৎক্ষণিক ডিজিটাল মানি রিসিট পান</p>

                @if ($errors->any())
                    <div class="alert alert-danger" style="margin-bottom: 16px; font-size: 13px;">
                        <ul style="padding-left: 18px; margin: 0;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('events.donate', $event->slug) }}" method="POST">
                    @csrf

                    <!-- Member Lookup Input -->
                    <div class="input-group" style="margin-bottom: 14px;">
                        <label class="input-label">মেম্বার আইডি (যদি ক্লাব সদস্য হন)</label>
                        <div style="display: flex; gap: 8px;">
                            <input type="text" id="memberIdInput" name="member_id" class="input-control" value="{{ old('member_id') }}" placeholder="যেমন: CFC-PERM-1001">
                            <button type="button" class="btn btn-secondary btn-sm" onclick="lookupMemberDonation()" style="white-space: nowrap;">যাচাই</button>
                        </div>
                    </div>

                    <div class="input-group" style="margin-bottom: 14px;">
                        <label class="input-label">আপনার পূর্ণ নাম <span class="required">*</span></label>
                        <input type="text" name="donor_name" id="donorName" class="input-control" value="{{ old('donor_name') }}" placeholder="যেমন: মোঃ কামরুল হাসান" required>
                    </div>

                    <div class="input-group" style="margin-bottom: 14px;">
                        <label class="input-label">মোবাইল নম্বর <span class="required">*</span></label>
                        <input type="tel" name="donor_phone" id="donorPhone" class="input-control" value="{{ old('donor_phone') }}" placeholder="01XXXXXXXXX" required>
                    </div>

                    <div class="input-group" style="margin-bottom: 14px;">
                        <label class="input-label">ই-মেইল এড্রেস (ঐচ্ছিক - রিসিট পাওয়ার জন্য)</label>
                        <input type="email" name="donor_email" id="donorEmail" class="input-control" value="{{ old('donor_email') }}" placeholder="example@gmail.com">
                    </div>

                    <!-- Preset Amount Buttons -->
                    <div class="input-group" style="margin-bottom: 14px;">
                        <label class="input-label">অনুদানের পরিমাণ (টাকা) <span class="required">*</span></label>
                        <input type="number" name="amount" id="donationAmount" class="input-control" value="{{ old('amount', 500) }}" min="{{ $event->min_donation ?? 50 }}" step="50" required style="font-size: 18px; font-weight: 700; color: var(--primary);">
                        
                        <div style="display: flex; gap: 6px; margin-top: 8px; flex-wrap: wrap;">
                            <button type="button" class="btn btn-outline btn-sm" onclick="setAmount(300)" style="padding: 4px 10px; font-size: 12px;">৳ ৩০০</button>
                            <button type="button" class="btn btn-outline btn-sm" onclick="setAmount(500)" style="padding: 4px 10px; font-size: 12px;">৳ ৫০০</button>
                            <button type="button" class="btn btn-outline btn-sm" onclick="setAmount(1000)" style="padding: 4px 10px; font-size: 12px;">৳ ১,০০০</button>
                            <button type="button" class="btn btn-outline btn-sm" onclick="setAmount(2000)" style="padding: 4px 10px; font-size: 12px;">৳ ২,০০০</button>
                            <button type="button" class="btn btn-outline btn-sm" onclick="setAmount(5000)" style="padding: 4px 10px; font-size: 12px;">৳ ৫,০০০</button>
                        </div>
                    </div>

                    <div class="input-group" style="margin-bottom: 14px;">
                        <label class="input-label">পেমেন্ট মেথড <span class="required">*</span></label>
                        <select name="payment_method" class="input-control" required>
                            <option value="bkash" {{ old('payment_method') == 'bkash' ? 'selected' : '' }}>bKash (বিকাশ)</option>
                            <option value="nagad" {{ old('payment_method') == 'nagad' ? 'selected' : '' }}>Nagad (নগদ)</option>
                            <option value="rocket" {{ old('payment_method') == 'rocket' ? 'selected' : '' }}>Rocket (রকেট)</option>
                            <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>Bank Transfer (ব্যাংক)</option>
                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash (ক্যাশ - অফিসে প্রদান)</option>
                        </select>
                    </div>

                    <div class="input-group" style="margin-bottom: 14px;">
                        <label class="input-label">ট্রানজেকশন আইডি (TrxID) <span class="required">*</span></label>
                        <input type="text" name="transaction_id" class="input-control" value="{{ old('transaction_id') }}" placeholder="যেমন: BL789XYZ বা 9J8K2L..." required style="text-transform: uppercase; font-family: monospace; font-size: 15px; font-weight: 700;">
                        <span class="input-help">বিকাশ/নগদ থেকে প্রাপ্ত ট্রানজেকশন আইডি লিখুন।</span>
                    </div>

                    <div class="input-group" style="margin-bottom: 18px;">
                        <label class="input-label">যে নম্বর থেকে টাকা পাঠিয়েছেন (Sender Number)</label>
                        <input type="tel" name="sender_number" class="input-control" value="{{ old('sender_number') }}" placeholder="01XXXXXXXXX">
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; justify-content: center;">
                        অনুদানের তথ্য সাবমিট করুন ➔
                    </button>
                </form>

            </div>
            @endif

        </div>

    </div>

</div>
@endsection

@section('scripts')
<script>
function setAmount(val) {
    document.getElementById('donationAmount').value = val;
}

function lookupMemberDonation() {
    const input = document.getElementById('memberIdInput').value.trim();
    if (!input) return;

    fetch(`{{ route('complaints.lookup.member') }}?query=${encodeURIComponent(input)}`)
        .then(res => res.json())
        .then(data => {
            if (data.found) {
                document.getElementById('donorName').value = data.member.name_bn;
                if (data.member.phone && data.member.phone.indexOf('*') === -1) document.getElementById('donorPhone').value = data.member.phone;
                if (data.member.email) {
                    document.getElementById('donorEmail').value = data.member.email;
                }
            } else {
                alert('মেম্বার আইডি খুঁজে পাওয়া যায়নি। আপনি সাধারণ নাম দিয়ে সাবমিট করতে পারবেন।');
            }
        });
}
</script>
@endsection
