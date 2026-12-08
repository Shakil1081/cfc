<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventDonation;
use App\Models\Member;
use App\Models\Setting;
use App\Models\SmsLog;
use App\Services\SmsService;
use Illuminate\Http\Request;

class AdminSmsController extends Controller
{
    /** Only admins and the super admin may configure or send SMS (not verifiers). */
    protected function authorizeAdmin(): void
    {
        $u = auth()->user();
        abort_unless($u && ($u->isAdmin() || $u->isSuperAdmin()), 403);
    }

    public function index(SmsService $sms)
    {
        $this->authorizeAdmin();

        return view('admin.sms.index', [
            'configured' => $sms->isConfigured(),
            'hasKey' => (bool) $sms->apiKey(),
            'balance' => $sms->balance(),
            'presets' => SmsService::PRESETS,
            'events' => Event::latest('event_date')->get(['id', 'title_bn']),
            'logs' => SmsLog::latest()->paginate(15),
            'counts' => [
                'all' => Member::count(),
                'verified' => Member::whereIn('status', ['verified', 'id_card_issued'])->count(),
                'pending' => Member::where('status', 'pending')->count(),
                'birthday' => Member::whereNotNull('dob')->whereMonth('dob', now('Asia/Dhaka')->month)->whereDay('dob', now('Asia/Dhaka')->day)->count(),
            ],
        ]);
    }

    public function saveSettings(Request $request)
    {
        $this->authorizeAdmin();
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'শুধুমাত্র সুপার অ্যাডমিন এসএমএস পাঠাতে পারেন।');

        $validated = $request->validate([
            'sms_provider' => 'nullable|string|max:50',
            'sms_api_url' => 'required|url|max:255',
            'sms_method' => 'required|in:GET,POST',
            'sms_api_key' => 'nullable|string|max:255',
            'sms_sender_id' => 'nullable|string|max:50',
            'sms_param_key' => 'required|string|max:50',
            'sms_param_sender' => 'nullable|string|max:50',
            'sms_param_number' => 'required|string|max:50',
            'sms_param_message' => 'required|string|max:50',
            'sms_extra_params' => 'nullable|string|max:255',
            'sms_success_text' => 'nullable|string|max:100',
            'sms_batch_size' => 'nullable|integer|min:1|max:500',
        ]);

        foreach (SmsService::FIELDS as $field) {
            if ($field === 'sms_enabled') {
                continue;
            }
            Setting::set($field, $validated[$field] ?? '', 'sms');
        }
        Setting::set('sms_enabled', $request->has('sms_enabled') ? '1' : '0', 'sms');

        // Only replace the key when a new one is typed (it is never shown back)
        if (filled($validated['sms_api_key'] ?? null)) {
            SmsService::storeApiKey($validated['sms_api_key']);
        }

        return back()->with('success', 'এসএমএস গেটওয়ে সেটিংস সংরক্ষিত হয়েছে।');
    }

    public function test(Request $request, SmsService $sms)
    {
        $this->authorizeAdmin();
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'শুধুমাত্র সুপার অ্যাডমিন এসএমএস পাঠাতে পারেন।');
        $request->merge(['test_number' => SmsService::localNumber($request->input('test_number'))]);
        $request->validate(['test_number' => ['required', 'regex:/^01[3-9]\d{8}$/']], [
            'test_number.regex' => 'সঠিক মোবাইল নম্বর দিন।',
        ]);

        if (!setting('sms_sender_id') && str_contains((string) setting('sms_api_url'), 'bulksmsbd')) {
            return back()->with('error', 'Sender ID খালি আছে। BulkSMSBD-তে Sender ID বাধ্যতামূলক — "গেটওয়ে সেটআপ"-এ Sender ID দিয়ে সংরক্ষণ করুন, তারপর আবার টেস্ট করুন।');
        }

        $message = 'চন্দ্রিমা ফিটনেস ক্লাব: এসএমএস গেটওয়ে সঠিকভাবে কাজ করছে।';
        $result = $sms->send([$request->input('test_number')], $message);
        $this->log('Test', $message, 1, $result);

        $hint = SmsService::explain($result['response']);

        return back()->with($result['sent'] ? 'success' : 'error',
            $result['sent'] ? 'টেস্ট এসএমএস পাঠানো হয়েছে।'
                : 'টেস্ট এসএমএস পাঠানো যায়নি। ' . ($hint ? "কারণ: {$hint} " : '') . '(গেটওয়ের উত্তর: ' . $result['response'] . ')');
    }

    /** Count recipients for the chosen group (used by the page before sending). */
    public function count(Request $request)
    {
        $this->authorizeAdmin();
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'শুধুমাত্র সুপার অ্যাডমিন এসএমএস পাঠাতে পারেন।');
        [$numbers] = $this->recipients($request);

        return response()->json(['count' => count($numbers)]);
    }

    public function send(Request $request, SmsService $sms)
    {
        $this->authorizeAdmin();
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'শুধুমাত্র সুপার অ্যাডমিন এসএমএস পাঠাতে পারেন।');
        $request->validate([
            'target' => 'required|in:all,verified,pending,birthday_today,shift,gender,blood_group,tshirt_size,event_donors,custom',
            'message' => 'required|string|max:1000',
        ], ['message.required' => 'মেসেজ লিখুন।']);

        if (!$sms->isConfigured()) {
            return back()->withInput()->with('error', 'প্রথমে এসএমএস গেটওয়ে সেটআপ করে চালু করুন।');
        }

        [$numbers, $label] = $this->recipients($request);
        if (empty($numbers)) {
            return back()->withInput()->with('error', 'এই গ্রুপে কোনো সঠিক মোবাইল নম্বর পাওয়া যায়নি।');
        }

        @set_time_limit(600);
        $message = $request->input('message');
        $memberQuery = $this->recipients($request)[2] ?? null;

        if (SmsService::hasPlaceholders($message)) {
            if (!$memberQuery) {
                return back()->withInput()->with('error', '{নাম} / {ফর্ম আইডি} শুধু সদস্য গ্রুপে কাজ করে (ইভেন্ট দাতা বা নিজে লেখা নম্বরে নয়)।');
            }
            // Personalised: one SMS per member with their own name / form ID
            $result = ['sent' => 0, 'failed' => 0, 'response' => ''];
            $seen = [];
            foreach ($memberQuery->orderBy('id')->cursor() as $m) {
                $num = SmsService::normalizeNumbers([$m->phone])[0] ?? null;
                if (!$num || isset($seen[$num])) {
                    continue;
                }
                $seen[$num] = true;
                $r = $sms->send([$num], SmsService::fillPlaceholders($message, $m));
                $result['sent'] += $r['sent'];
                $result['failed'] += $r['failed'];
                if ($r['failed']) {
                    $result['response'] = $r['response'];
                }
            }
            $this->log($label . ' (personalised)', $message, count($seen), $result);
        } else {
            $result = $sms->send($numbers, $message);
            $this->log($label, $message, count($numbers), $result);
        }

        return back()->with($result['failed'] ? 'error' : 'success',
            "মোট {$result['sent']} জনকে এসএমএস পাঠানো হয়েছে" . ($result['failed'] ? ", {$result['failed']}টি ব্যর্থ। " . (SmsService::explain($result['response']) ? 'কারণ: ' . SmsService::explain($result['response']) . ' ' : '') . "(গেটওয়ের উত্তর: {$result['response']})" : '।'));
    }

    /** @return array{0: string[], 1: string} normalized numbers and a readable label */
    protected function recipients(Request $request): array
    {
        $target = $request->input('target');
        $value = $request->input('value');
        $members = Member::query();

        switch ($target) {
            case 'all':
                $label = 'All members';
                break;
            case 'verified':
                $members->whereIn('status', ['verified', 'id_card_issued']);
                $label = 'Verified members';
                break;
            case 'pending':
                $members->where('status', 'pending');
                $label = 'Pending applicants';
                break;
            case 'birthday_today':
                $members->whereNotNull('dob')->whereMonth('dob', now('Asia/Dhaka')->month)->whereDay('dob', now('Asia/Dhaka')->day);
                $label = 'Birthday today';
                break;
            case 'shift':
                $members->where('shift', $value);
                $label = "Shift: {$value}";
                break;
            case 'gender':
                $members->where('gender', $value);
                $label = "Gender: {$value}";
                break;
            case 'blood_group':
                $members->where('blood_group', $value);
                $label = "Blood group: {$value}";
                break;
            case 'tshirt_size':
                $members->where('tshirt_size', $value);
                $label = "T-shirt: {$value}";
                break;
            case 'event_donors':
                $event = Event::find($value);
                $phones = EventDonation::where('event_id', $value)->where('status', 'verified')->pluck('donor_phone');

                return [SmsService::normalizeNumbers($phones), 'Donors: ' . ($event->title_bn ?? $value)];
            case 'custom':
                $list = preg_split('/[\s,;]+/', (string) $request->input('custom_numbers'), -1, PREG_SPLIT_NO_EMPTY);

                return [SmsService::normalizeNumbers($list), 'Custom numbers'];
            default:
                return [[], ''];
        }

        return [SmsService::normalizeNumbers((clone $members)->pluck('phone')), $label, $members];
    }

    protected function log(string $target, string $message, int $recipients, array $result): void
    {
        SmsLog::create([
            'target' => mb_substr($target, 0, 191),
            'message' => $message,
            'recipients' => $recipients,
            'sent' => $result['sent'],
            'failed' => $result['failed'],
            'response' => $result['response'],
            'sent_by' => auth()->user()->name ?? null,
        ]);
    }

    public function saveWelcome(Request $request)
    {
        $this->authorizeAdmin();
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'শুধুমাত্র সুপার অ্যাডমিন এসএমএস পাঠাতে পারেন।');
        $v = $request->validate([
            'sms_welcome_text' => 'required|string|max:300',
        ], ['sms_welcome_text.required' => 'মেসেজ লিখুন।']);

        Setting::set('sms_welcome_text', trim($v['sms_welcome_text']), 'sms');
        Setting::set('sms_welcome_enabled', $request->has('sms_welcome_enabled') ? '1' : '0', 'sms');

        return back()->with('success', 'নিবন্ধনের স্বয়ংক্রিয় এসএমএস সংরক্ষিত হয়েছে।');
    }

    /** Automatic birthday dua SMS (sent by the scheduler once a day). */
    public function saveBirthday(Request $request)
    {
        $this->authorizeAdmin();
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'শুধুমাত্র সুপার অ্যাডমিন এসএমএস পাঠাতে পারেন।');
        $v = $request->validate([
            'sms_birthday_text' => 'required|string|max:300',
            'sms_birthday_time' => ['required', 'regex:/^([01]\d|2[0-3]):[0-5]\d$/'],
        ], ['sms_birthday_text.required' => 'মেসেজ লিখুন।', 'sms_birthday_time.regex' => 'সঠিক সময় দিন।']);

        Setting::set('sms_birthday_text', trim($v['sms_birthday_text']), 'sms');
        Setting::set('sms_birthday_time', $v['sms_birthday_time'], 'sms');
        Setting::set('sms_birthday_enabled', $request->has('sms_birthday_enabled') ? '1' : '0', 'sms');

        return back()->with('success', 'জন্মদিনের স্বয়ংক্রিয় এসএমএস সংরক্ষিত হয়েছে।');
    }
}
