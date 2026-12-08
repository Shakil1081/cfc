@extends('layouts.admin')

@section('title', 'এসএমএস গেটওয়ে ও গ্রুপ এসএমএস')

@section('content')
<style>
.sms-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;}
.sms-label{font-size:13px;font-weight:600;margin-bottom:4px;display:block;}
.sms-hint{font-size:12px;color:var(--text-muted);}
.target-chips{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:12px;}
.target-chips label{cursor:pointer;}
.target-chips input{position:absolute;opacity:0;width:1px;height:1px;}
.target-chips span{display:inline-block;padding:8px 12px;border:1.5px solid #cbd5e1;border-radius:20px;font-size:13px;font-weight:600;background:#fff;}
.target-chips input:checked + span{background:var(--primary);border-color:var(--primary);color:#fff;}
</style>

<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <h1 style="font-size: 24px; color: var(--text-dark);">এসএমএস গেটওয়ে ও গ্রুপ এসএমএস</h1>
    <span class="badge {{ $configured ? 'badge-success' : 'badge-warning' }}" style="font-size: 13px; padding: 6px 12px;">
        {{ $configured ? '● গেটওয়ে চালু আছে' : '● গেটওয়ে সেটআপ করা হয়নি / বন্ধ' }}
    </span>
    @if($hasKey)
        <span class="badge badge-info" style="font-size: 13px; padding: 6px 12px;" title="গেটওয়ে অ্যাকাউন্টের অবশিষ্ট ব্যালেন্স">
            💰 অবশিষ্ট ব্যালেন্স: {{ $balance !== null ? '৳ '.$balance : 'জানা যায়নি' }}
        </span>
    @endif
</div>

@if($errors->any())
    <div class="alert alert-danger" style="margin-bottom: 16px;">
        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
    </div>
@endif

@if(!auth()->user()->isSuperAdmin())
    <div class="alert" style="background: #fff7ed; border: 1px solid #fdba74; color: #9a3412; margin-bottom: 20px;">
        🔒 এসএমএস পাঠানো ও গেটওয়ে সেটিংস শুধুমাত্র সুপার অ্যাডমিন করতে পারেন। আপনি নিচে পাঠানো এসএমএসের ইতিহাস দেখতে পারবেন।
    </div>
@else
<!-- ========== 1. SEND GROUP SMS ========== -->
<div class="form-card" style="margin-top: 0; margin-bottom: 24px;">
    <h3 style="margin-bottom: 14px; color: var(--primary-dark);">১. গ্রুপ এসএমএস পাঠান</h3>

    <form action="{{ route('admin.sms.send') }}" method="POST" id="smsSendForm">
        @csrf
        <label class="sms-label">কাকে পাঠাবেন?</label>
        <div class="target-chips">
            @foreach([
                'all' => "সকল সদস্য ({$counts['all']})",
                'verified' => "অনুমোদিত সদস্য ({$counts['verified']})",
                'pending' => "অপেক্ষমাণ আবেদন ({$counts['pending']})",
                'birthday_today' => "🎂 আজ যাদের জন্মদিন ({$counts['birthday']})",
                'shift' => 'শিফট অনুযায়ী',
                'gender' => 'পুরুষ / মহিলা',
                'blood_group' => 'রক্তের গ্রুপ অনুযায়ী',
                'tshirt_size' => 'টি-শার্ট সাইজ অনুযায়ী',
                'event_donors' => 'ইভেন্টের দাতাগণ',
                'custom' => 'নিজে নম্বর লিখুন',
            ] as $val => $text)
                <label>
                    <input type="radio" name="target" value="{{ $val }}" {{ old('target', request('target', 'verified')) == $val ? 'checked' : '' }}>
                    <span>{{ $text }}</span>
                </label>
            @endforeach
        </div>

        <!-- Sub-choices shown depending on the target -->
        <div class="sub-choice" data-for="shift" style="display:none; margin-bottom:12px;">
            <select name="value" class="input-control" style="max-width: 260px;" disabled>
                <option value="morning">সকাল (Morning)</option>
                <option value="ladies">মহিলা (Ladies)</option>
                <option value="evening">বিকাল (Evening)</option>
                <option value="night">রাত্রি (Night)</option>
            </select>
        </div>
        <div class="sub-choice" data-for="gender" style="display:none; margin-bottom:12px;">
            <select name="value" class="input-control" style="max-width: 260px;" disabled>
                @foreach(\App\Models\Member::GENDERS as $gKey => $gLabel)
                    <option value="{{ $gKey }}">{{ $gLabel }}</option>
                @endforeach
            </select>
        </div>
        <div class="sub-choice" data-for="blood_group" style="display:none; margin-bottom:12px;">
            <select name="value" class="input-control" style="max-width: 260px;" disabled>
                @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
                    <option value="{{ $bg }}">{{ $bg }}</option>
                @endforeach
            </select>
        </div>
        <div class="sub-choice" data-for="tshirt_size" style="display:none; margin-bottom:12px;">
            <select name="value" class="input-control" style="max-width: 260px;" disabled>
                @foreach(['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'] as $ts)
                    <option value="{{ $ts }}">{{ $ts }}</option>
                @endforeach
            </select>
        </div>
        <div class="sub-choice" data-for="event_donors" style="display:none; margin-bottom:12px;">
            <select name="value" class="input-control" style="max-width: 360px;" disabled>
                @foreach($events as $ev)
                    <option value="{{ $ev->id }}">{{ $ev->title_bn }}</option>
                @endforeach
            </select>
            <div class="sms-hint">শুধু অনুমোদিত (Verified) অনুদানদাতারা পাবেন।</div>
        </div>
        <div class="sub-choice" data-for="custom" style="display:none; margin-bottom:12px;">
            <textarea name="custom_numbers" rows="3" class="input-control" placeholder="01712345678, 01812345678 ... (কমা বা নতুন লাইনে আলাদা করুন)" disabled>{{ old('custom_numbers') }}</textarea>
        </div>

        <label class="sms-label">মেসেজ</label>
        <textarea name="message" id="smsMessage" rows="4" class="input-control" maxlength="1000" placeholder="যেমন: প্রিয় সদস্য, আগামী শুক্রবার সকাল ৭টায় ক্লাবের বার্ষিক দৌড় প্রতিযোগিতা। - CF Club" required>{{ old('message', request('target') === 'birthday_today' ? 'আসসালামু আলাইকুম {নাম}, আল্লাহ তাআলা আপনাকে সুস্থতা, নেক হায়াত ও বরকতময় জীবন দান করুন। - চন্দ্রিমা ফিটনেস ক্লাব পরিবার' : '') }}</textarea>
        <div class="sms-hint" style="margin-top: 6px; display: flex; gap: 6px; flex-wrap: wrap; align-items: center;">
            প্রত্যেকের নিজের তথ্য বসাতে চাপ দিন:
            @foreach(['{নাম}', '{ফর্ম আইডি}', '{মেম্বার আইডি}'] as $ph)
                <button type="button" class="btn btn-outline btn-sm" style="padding: 2px 8px; font-size: 12px;" onclick="insertPh('{{ $ph }}')">{{ $ph }}</button>
            @endforeach
        </div>
        <div class="sms-hint" style="margin-top: 4px;">
            <span id="smsChars">0</span> অক্ষর • <strong id="smsParts">0</strong> এসএমএস প্রতি জন
            (বাংলা: ৭০ অক্ষর/এসএমএস, ইংরেজি: ১৬০ অক্ষর/এসএমএস)
        </div>

        <div style="display: flex; gap: 12px; align-items: center; margin-top: 16px; flex-wrap: wrap;">
            <button type="submit" class="btn btn-primary" {{ $configured ? '' : 'disabled' }}>এসএমএস পাঠান</button>
            <span id="recipientCount" class="sms-hint" style="font-size: 13.5px;"></span>
        </div>
        @unless($configured)
            <div class="sms-hint" style="color: #b45309; margin-top: 6px;">পাঠানোর আগে নিচে গেটওয়ে সেটআপ করে "চালু" করুন।</div>
        @endunless
    </form>
</div>

<!-- ========== AUTO SMS ON REGISTRATION ========== -->
<div class="form-card" style="margin-top: 0; margin-bottom: 24px;">
    <h3 style="margin-bottom: 6px; color: var(--primary-dark);">🤖 নিবন্ধনের পর স্বয়ংক্রিয় এসএমএস</h3>
    <p class="sms-hint" style="margin-bottom: 12px;">কেউ রেজিস্ট্রেশন সম্পন্ন করলেই তার মোবাইলে এই মেসেজ চলে যাবে। <code>{name}</code> = সদস্যের নাম, <code>{form_id}</code> = ফর্ম আইডি।</p>
    <form action="{{ route('admin.sms.welcome') }}" method="POST">
        @csrf
        <textarea name="sms_welcome_text" id="welcomeText" rows="2" class="input-control" maxlength="300" required>{{ old('sms_welcome_text', setting('sms_welcome_text', \App\Services\SmsService::DEFAULT_WELCOME)) }}</textarea>
        <div class="sms-hint" style="margin-top: 4px;"><span id="welcomeChars">0</span> অক্ষর • <strong id="welcomeParts">0</strong> এসএমএস</div>
        <div style="display: flex; gap: 16px; align-items: center; margin-top: 12px; flex-wrap: wrap;">
            <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                <input type="checkbox" name="sms_welcome_enabled" value="1" {{ setting('sms_welcome_enabled', '1') === '1' ? 'checked' : '' }} style="width: 18px; height: 18px;">
                <strong>চালু রাখুন</strong>
            </label>
            <button type="submit" class="btn btn-primary btn-sm">সংরক্ষণ করুন</button>
            @unless($configured)
                <span class="sms-hint" style="color: #b45309;">গেটওয়ে চালু না থাকলে এসএমএস যাবে না।</span>
            @endunless
        </div>
    </form>
</div>

<!-- ========== AUTO BIRTHDAY SMS ========== -->
<div class="form-card" style="margin-top: 0; margin-bottom: 24px;">
    <h3 style="margin-bottom: 6px; color: #be185d;">🎂 জন্মদিনের স্বয়ংক্রিয় দোয়া এসএমএস</h3>
    <p class="sms-hint" style="margin-bottom: 12px;">চালু থাকলে প্রতিদিন নির্দিষ্ট সময়ে, আজ যাদের জন্মদিন (অনুমোদিত সদস্য) তাদের প্রত্যেকের মোবাইলে নিজের নামসহ এই মেসেজ চলে যাবে — দিনে একবারই। <code>{নাম}</code> = সদস্যের নাম।</p>
    <form action="{{ route('admin.sms.birthday') }}" method="POST">
        @csrf
        <textarea name="sms_birthday_text" rows="3" class="input-control" maxlength="300" required>{{ old('sms_birthday_text', setting('sms_birthday_text', \App\Services\SmsService::DEFAULT_BIRTHDAY)) }}</textarea>
        <div style="display: flex; gap: 16px; align-items: center; margin-top: 12px; flex-wrap: wrap;">
            <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                <input type="checkbox" name="sms_birthday_enabled" value="1" {{ setting('sms_birthday_enabled', '0') === '1' ? 'checked' : '' }} style="width: 18px; height: 18px;">
                <strong>চালু রাখুন</strong>
            </label>
            <label style="display: inline-flex; align-items: center; gap: 8px;">
                পাঠানোর সময়:
                <input type="time" name="sms_birthday_time" class="input-control" style="width: auto; padding: 6px 10px;" value="{{ old('sms_birthday_time', setting('sms_birthday_time', '09:00')) }}" required>
            </label>
            <button type="submit" class="btn btn-primary btn-sm">সংরক্ষণ করুন</button>
            @if(setting('sms_birthday_last_run'))
                <span class="sms-hint">শেষ পাঠানো: {{ setting('sms_birthday_last_run') }}</span>
            @endif
        </div>
    </form>
</div>

<!-- ========== 2. GATEWAY SETTINGS ========== -->
<details class="form-card" style="margin-top: 0; margin-bottom: 24px;" {{ $configured ? '' : 'open' }}>
    <summary style="cursor: pointer; font-weight: 700; font-size: 17px; color: var(--primary-dark);">২. এসএমএস গেটওয়ে সেটআপ (Gateway Configuration)</summary>

    <form action="{{ route('admin.sms.settings') }}" method="POST" style="margin-top: 16px;">
        @csrf
        <div class="sms-grid" style="margin-bottom: 12px;">
            <div>
                <label class="sms-label">প্রোভাইডার</label>
                <select name="sms_provider" id="smsProvider" class="input-control">
                    <option value="custom">অন্য / Custom</option>
                    @foreach($presets as $key => $p)
                        <option value="{{ $key }}" {{ setting('sms_provider') == $key ? 'selected' : '' }}>{{ $p['label'] }}</option>
                    @endforeach
                </select>
                <div class="sms-hint">বেছে নিলে নিচের ঘরগুলো নিজে থেকে পূরণ হবে।</div>
            </div>
            <div>
                <label class="sms-label">API Key</label>
                <input type="password" name="sms_api_key" class="input-control" autocomplete="new-password"
                       placeholder="{{ $hasKey ? '•••••••• (সংরক্ষিত আছে — বদলাতে নতুন লিখুন)' : 'প্রোভাইডারের API Key' }}">
                <div class="sms-hint">এনক্রিপ্ট করে রাখা হয়, কখনো দেখানো হয় না।</div>
            </div>
            <div>
                <label class="sms-label">Sender ID / Masking <span style="color:#dc2626;">*</span></label>
                <input type="text" name="sms_sender_id" class="input-control" value="{{ setting('sms_sender_id') }}" placeholder="যেমন: 8809XXXXXXXXX">
                <div class="sms-hint">প্রোভাইডারের প্যানেলে দেওয়া Sender ID হুবহু লিখুন (BulkSMSBD-তে বাধ্যতামূলক)।</div>
            </div>
        </div>

        <div class="sms-grid" style="margin-bottom: 12px;">
            <div style="grid-column: span 2;">
                <label class="sms-label">API URL</label>
                <input type="url" name="sms_api_url" id="f_sms_api_url" class="input-control" value="{{ setting('sms_api_url') }}" placeholder="https://..." required>
            </div>
            <div>
                <label class="sms-label">Method</label>
                <select name="sms_method" id="f_sms_method" class="input-control">
                    <option value="POST" {{ setting('sms_method', 'POST') == 'POST' ? 'selected' : '' }}>POST</option>
                    <option value="GET" {{ setting('sms_method') == 'GET' ? 'selected' : '' }}>GET</option>
                </select>
            </div>
        </div>

        <details style="margin-bottom: 12px;">
            <summary style="cursor: pointer; font-size: 13px; font-weight: 600; color: var(--text-muted);">অ্যাডভান্সড: প্যারামিটারের নাম (প্রোভাইডারের ডকুমেন্টেশন অনুযায়ী)</summary>
            <div class="sms-grid" style="margin-top: 10px;">
                <div><label class="sms-label">API key param</label><input type="text" name="sms_param_key" id="f_sms_param_key" class="input-control" value="{{ setting('sms_param_key', 'api_key') }}" required></div>
                <div><label class="sms-label">Sender param</label><input type="text" name="sms_param_sender" id="f_sms_param_sender" class="input-control" value="{{ setting('sms_param_sender', 'senderid') }}"></div>
                <div><label class="sms-label">Number param</label><input type="text" name="sms_param_number" id="f_sms_param_number" class="input-control" value="{{ setting('sms_param_number', 'number') }}" required></div>
                <div><label class="sms-label">Message param</label><input type="text" name="sms_param_message" id="f_sms_param_message" class="input-control" value="{{ setting('sms_param_message', 'message') }}" required></div>
                <div><label class="sms-label">Extra params</label><input type="text" name="sms_extra_params" id="f_sms_extra_params" class="input-control" value="{{ setting('sms_extra_params') }}" placeholder="type=text&foo=bar"></div>
                <div><label class="sms-label">সফল হলে উত্তরে থাকে</label><input type="text" name="sms_success_text" id="f_sms_success_text" class="input-control" value="{{ setting('sms_success_text') }}" placeholder="যেমন: 202"></div>
                <div><label class="sms-label">প্রতি রিকোয়েস্টে নম্বর</label><input type="number" name="sms_batch_size" class="input-control" value="{{ setting('sms_batch_size', 100) }}" min="1" max="500"></div>
            </div>
        </details>

        <label style="display: inline-flex; align-items: center; gap: 8px; margin-bottom: 14px; cursor: pointer;">
            <input type="checkbox" name="sms_enabled" value="1" {{ setting('sms_enabled') === '1' ? 'checked' : '' }} style="width: 18px; height: 18px;">
            <strong>এসএমএস গেটওয়ে চালু করুন</strong>
        </label>
        <div><button type="submit" class="btn btn-primary btn-sm">সেটিংস সংরক্ষণ করুন</button></div>
    </form>

    <hr style="margin: 20px 0; border: none; border-top: 1px solid var(--border-color);">

    <form action="{{ route('admin.sms.test') }}" method="POST" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
        @csrf
        <strong style="font-size: 14px;">টেস্ট এসএমএস:</strong>
        <input type="tel" name="test_number" class="input-control" placeholder="01XXXXXXXXX" inputmode="numeric" style="width: 180px;" required>
        <button type="submit" class="btn btn-outline btn-sm">টেস্ট পাঠান</button>
        <span class="sms-hint">সেটিংস সংরক্ষণের পর নিজের নম্বরে টেস্ট করুন।</span>
    </form>
</details>
@endif

<!-- ========== 3. HISTORY ========== -->
<div class="form-card" style="margin-top: 0; padding: 0; overflow: hidden;">
    <h3 style="padding: 16px 20px 0; color: var(--primary-dark);">৩. পাঠানো এসএমএসের ইতিহাস</h3>
    <div style="overflow-x: auto;">
        <table class="table" style="margin: 0; width: 100%; font-size: 13px;">
            <thead>
                <tr><th>তারিখ</th><th>গ্রুপ</th><th>মেসেজ</th><th>সফল / ব্যর্থ</th><th>পাঠিয়েছেন</th></tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td style="white-space: nowrap;">{{ $log->created_at->format('d M Y, h:i A') }}</td>
                        <td>{{ $log->target }}</td>
                        <td style="max-width: 360px;">{{ \Illuminate\Support\Str::limit($log->message, 120) }}</td>
                        <td>
                            <strong style="color: #059669;">{{ $log->sent }}</strong> /
                            <strong style="color: {{ $log->failed ? '#b91c1c' : 'var(--text-muted)' }};">{{ $log->failed }}</strong>
                            @if($log->failed && $log->response)
                                <div class="sms-hint" title="{{ $log->response }}">{{ \Illuminate\Support\Str::limit($log->response, 60) }}</div>
                            @endif
                        </td>
                        <td>{{ $log->sent_by }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align: center; padding: 30px; color: var(--text-muted);">এখনও কোনো এসএমএস পাঠানো হয়নি।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
        <div style="padding: 12px 20px;">{{ $logs->links() }}</div>
    @endif
</div>
@endsection

@section('scripts')
<script>
(function () {
    const form = document.getElementById('smsSendForm');
    if (!form) return; // not a super admin: no send form on the page
    const countEl = document.getElementById('recipientCount');
    const msg = document.getElementById('smsMessage');

    // Show the right sub-choice for the chosen group; only enabled fields are submitted
    function syncTarget() {
        const target = form.querySelector('input[name="target"]:checked').value;
        form.querySelectorAll('.sub-choice').forEach(function (box) {
            const on = box.dataset.for === target;
            box.style.display = on ? 'block' : 'none';
            box.querySelectorAll('select, textarea').forEach(function (el) { el.disabled = !on; });
        });
        updateCount();
    }

    let timer;
    function updateCount() {
        clearTimeout(timer);
        timer = setTimeout(function () {
            const data = new FormData(form);
            data.delete('message');
            fetch(@json(route('admin.sms.count')), { method: 'POST', body: data, headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.json(); })
                .then(function (j) { countEl.textContent = 'প্রাপক: ' + j.count + ' জন'; })
                .catch(function () { countEl.textContent = ''; });
        }, 300);
    }

    // Bangla/Unicode SMS: 70 chars (67 per part if long); English: 160 (153 per part)
    function updateParts() {
        const text = msg.value;
        const unicode = /[^\x00-\x7F]/.test(text);
        const single = unicode ? 70 : 160, multi = unicode ? 67 : 153;
        const len = text.length;
        document.getElementById('smsChars').textContent = len;
        document.getElementById('smsParts').textContent = len === 0 ? 0 : (len <= single ? 1 : Math.ceil(len / multi));
    }

    // Insert a placeholder at the cursor
    window.insertPh = function (ph) {
        const st = msg.selectionStart ?? msg.value.length, en = msg.selectionEnd ?? msg.value.length;
        msg.value = msg.value.slice(0, st) + ph + msg.value.slice(en);
        msg.focus(); msg.selectionStart = msg.selectionEnd = st + ph.length;
        updateParts();
    };

    // Welcome SMS counter
    const wt = document.getElementById('welcomeText');
    function welcomeParts() {
        const t = wt.value, uni = /[^\x00-\x7F]/.test(t), one = uni ? 70 : 160, multi = uni ? 67 : 153;
        document.getElementById('welcomeChars').textContent = t.length;
        document.getElementById('welcomeParts').textContent = t.length === 0 ? 0 : (t.length <= one ? 1 : Math.ceil(t.length / multi));
    }
    wt.addEventListener('input', welcomeParts); welcomeParts();

    form.querySelectorAll('input[name="target"]').forEach(function (r) { r.addEventListener('change', syncTarget); });

    // Ready-made birthday dua: filled in when "আজ যাদের জন্মদিন" is chosen (only if the box is empty or still holds it)
    const BIRTHDAY_TEXT = 'আসসালামু আলাইকুম {নাম}, আল্লাহ তাআলা আপনাকে সুস্থতা, নেক হায়াত ও বরকতময় জীবন দান করুন। - চন্দ্রিমা ফিটনেস ক্লাব পরিবার';
    form.querySelectorAll('input[name="target"]').forEach(function (r) {
        r.addEventListener('change', function () {
            if (r.value === 'birthday_today' && r.checked && msg.value.trim() === '') {
                msg.value = BIRTHDAY_TEXT;
            } else if (r.value !== 'birthday_today' && r.checked && msg.value === BIRTHDAY_TEXT) {
                msg.value = '';
            }
            msg.dispatchEvent(new Event('input'));
        });
    });
    form.querySelectorAll('.sub-choice select, .sub-choice textarea').forEach(function (el) { el.addEventListener('input', updateCount); });
    msg.addEventListener('input', updateParts);

    form.addEventListener('submit', function (e) {
        if (!confirm(countEl.textContent + ' — এসএমএস পাঠাতে চান?')) { e.preventDefault(); }
    });

    syncTarget();
    updateParts();

    // Provider presets fill the connection fields
    const presets = @json($presets);
    document.getElementById('smsProvider').addEventListener('change', function () {
        const p = presets[this.value];
        if (!p) return;
        Object.keys(p).forEach(function (k) {
            const el = document.getElementById('f_' + k);
            if (el) el.value = p[k];
        });
    });
})();
</script>
@endsection
