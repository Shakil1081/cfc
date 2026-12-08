<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;

/**
 * Generic HTTP SMS gateway. Works with most Bangladeshi bulk SMS providers
 * (BulkSMSBD, sms.net.bd / Alpha SMS, and others) by configuring the URL
 * and parameter names in Admin → SMS.
 */
class SmsService
{
    public const PRESETS = [
        'bulksmsbd' => [
            'label' => 'BulkSMSBD (bulksmsbd.net)',
            'sms_api_url' => 'http://bulksmsbd.net/api/smsapi',
            'sms_method' => 'POST',
            'sms_param_key' => 'api_key',
            'sms_param_sender' => 'senderid',
            'sms_param_number' => 'number',
            'sms_param_message' => 'message',
            'sms_extra_params' => 'type=text',
            'sms_success_text' => '202',
        ],
        'smsnetbd' => [
            'label' => 'Alpha SMS / sms.net.bd',
            'sms_api_url' => 'https://api.sms.net.bd/sendsms',
            'sms_method' => 'POST',
            'sms_param_key' => 'api_key',
            'sms_param_sender' => 'sender_id',
            'sms_param_number' => 'to',
            'sms_param_message' => 'msg',
            'sms_extra_params' => '',
            'sms_success_text' => '"error":0',
        ],
    ];

    public const FIELDS = [
        'sms_enabled', 'sms_provider', 'sms_api_url', 'sms_method', 'sms_sender_id',
        'sms_param_key', 'sms_param_sender', 'sms_param_number', 'sms_param_message',
        'sms_extra_params', 'sms_success_text', 'sms_batch_size',
    ];

    public function isConfigured(): bool
    {
        return setting('sms_enabled') === '1' && setting('sms_api_url') && $this->apiKey();
    }

    public function apiKey(): ?string
    {
        $enc = setting('sms_api_key');
        if (!$enc) {
            return null;
        }
        try {
            return Crypt::decryptString($enc);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function storeApiKey(string $key): void
    {
        Setting::set('sms_api_key', Crypt::encryptString($key), 'sms');
    }

    /**
     * Clean and de-duplicate Bangladeshi mobile numbers to 8801XXXXXXXXX.
     */
    public static function normalizeNumbers(iterable $numbers): array
    {
        $out = [];
        foreach ($numbers as $n) {
            $d = preg_replace('/\D+/', '', (string) $n);
            if (str_starts_with($d, '880')) {
                $d = substr($d, 2);
            }
            if (preg_match('/^01[3-9]\d{8}$/', $d)) {
                $out['88' . $d] = true;
            }
        }

        return array_keys($out);
    }

    /**
     * Send one message to many numbers in batches.
     *
     * @return array{sent:int, failed:int, response:string}
     */
    public function send(array $numbers, string $message): array
    {
        $numbers = self::normalizeNumbers($numbers);
        $batchSize = max(1, min(500, (int) (setting('sms_batch_size') ?: 100)));
        $sent = 0;
        $failed = 0;
        $last = '';

        if (!$this->isConfigured()) {
            return ['sent' => 0, 'failed' => count($numbers), 'response' => 'SMS gateway is not configured or is turned off.'];
        }

        parse_str((string) setting('sms_extra_params', ''), $extra);
        // BulkSMSBD rejects requests without type=text (error 1003)
        if (str_contains((string) setting('sms_api_url'), 'bulksmsbd') && !isset($extra['type'])) {
            $extra['type'] = 'text';
        }
        $successText = (string) setting('sms_success_text', '');

        foreach (array_chunk($numbers, $batchSize) as $batch) {
            $params = array_merge($extra, [
                setting('sms_param_key', 'api_key') => $this->apiKey(),
                setting('sms_param_number', 'number') => implode(',', $batch),
                setting('sms_param_message', 'message') => $message,
            ]);
            if (setting('sms_sender_id') && setting('sms_param_sender')) {
                $params[setting('sms_param_sender')] = setting('sms_sender_id');
            }

            try {
                $http = Http::timeout(30);
                $res = strtoupper((string) setting('sms_method', 'POST')) === 'GET'
                    ? $http->get(setting('sms_api_url'), $params)
                    : $http->asForm()->post(setting('sms_api_url'), $params);

                $last = mb_substr($res->body(), 0, 500);
                $ok = $res->successful() && ($successText === '' || str_contains($res->body(), $successText));
            } catch (\Throwable $e) {
                $last = 'Error: ' . mb_substr($e->getMessage(), 0, 300);
                $ok = false;
            }

            $ok ? $sent += count($batch) : $failed += count($batch);
        }

        // Never keep the API key in logs
        $key = $this->apiKey();
        if ($key) {
            $last = str_replace($key, '***', $last);
        }

        return ['sent' => $sent, 'failed' => $failed, 'response' => $last];
    }

    public const DEFAULT_BIRTHDAY = 'আসসালামু আলাইকুম {নাম}, আল্লাহ তাআলা আপনাকে সুস্থতা, নেক হায়াত ও বরকতময় জীবন দান করুন। - চন্দ্রিমা ফিটনেস ক্লাব পরিবার';
    public const DEFAULT_WELCOME = 'ধন্যবাদ! চন্দ্রিমা ফিটনেস ক্লাবে আপনার নিবন্ধন সম্পন্ন হয়েছে।';

    /**
     * Send the automatic "registration complete" SMS to a new member.
     * Never throws: registration must succeed even if SMS fails.
     */
    public function sendWelcome(\App\Models\Member $member): void
    {
        try {
            if (setting('sms_welcome_enabled', '1') !== '1' || !$this->isConfigured()) {
                return;
            }
            // One welcome SMS per member, ever
            if (\App\Models\SmsLog::where('target', 'Welcome: ' . $member->form_id)->where('sent', '>', 0)->exists()) {
                return;
            }
            $text = self::fillPlaceholders((string) setting('sms_welcome_text', self::DEFAULT_WELCOME), $member);
            $result = $this->send([$member->phone], $text);
            \App\Models\SmsLog::create([
                'target' => 'Welcome: ' . $member->form_id,
                'message' => $text,
                'recipients' => 1,
                'sent' => $result['sent'],
                'failed' => $result['failed'],
                'response' => $result['response'],
                'sent_by' => 'Auto',
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /**
     * Turn a gateway reply into a short Bangla hint for common problems.
     */
    public static function explain(string $response): ?string
    {
        $hints = [
            '1003' => 'সব তথ্য দেওয়া হয়নি — Sender ID খালি আছে কিনা দেখুন (BulkSMSBD-তে Sender ID বাধ্যতামূলক)।',
            '1002' => 'Sender ID ভুল বা অনুমোদিত নয় — প্রোভাইডারের প্যানেলে অনুমোদিত Sender ID দিন।',
            '1001' => 'নম্বরটি সঠিক নয়।',
            '1005' => 'API Key ভুল — প্রোভাইডারের প্যানেল থেকে সঠিক API Key কপি করে দিন।',
            '1007' => 'ব্যালেন্স শেষ — প্রোভাইডারের অ্যাকাউন্টে টাকা রিচার্জ করুন।',
            '1011' => 'আইপি অনুমোদিত নয় — প্রোভাইডারের প্যানেলে সার্ভারের IP হোয়াইটলিস্ট করুন।',
            '1032' => 'আইপি অনুমোদিত নয় — প্রোভাইডারের প্যানেলে সার্ভারের IP হোয়াইটলিস্ট করুন।',
        ];
        if (preg_match('/"response_code"\s*:\s*(\d+)/', $response, $m) && isset($hints[$m[1]])) {
            return $hints[$m[1]];
        }

        return null;
    }

    /** Placeholders usable in messages (Bangla and English spellings). */
    public const PLACEHOLDERS = ['{নাম}', '{name}', '{ফর্ম আইডি}', '{form_id}', '{মেম্বার আইডি}', '{member_id}'];

    public static function hasPlaceholders(string $text): bool
    {
        foreach (self::PLACEHOLDERS as $p) {
            if (str_contains($text, $p)) {
                return true;
            }
        }

        return false;
    }

    public static function fillPlaceholders(string $text, \App\Models\Member $m): string
    {
        $name = $m->name_bn ?: $m->name_en;

        return strtr($text, [
            '{নাম}' => $name, '{name}' => $name,
            '{ফর্ম আইডি}' => $m->form_id, '{form_id}' => $m->form_id,
            '{মেম্বার আইডি}' => $m->member_id ?? $m->form_id, '{member_id}' => $m->member_id ?? $m->form_id,
        ]);
    }

    /** "+880 1703-305309" / "01703 305309" → "01703305309" (unchanged if not a BD mobile). */
    /**
     * Remaining SMS balance from the gateway (BulkSMSBD / sms.net.bd). Null if unknown.
     */
    public function balance(): ?string
    {
        $key = $this->apiKey();
        $url = (string) setting('sms_api_url', '');
        if (!$key || $url === '') {
            return null;
        }
        try {
            if (str_contains($url, 'bulksmsbd')) {
                $j = Http::timeout(8)->get('http://bulksmsbd.net/api/getBalanceApi', ['api_key' => $key])->json();
                $b = $j['balance'] ?? null;
            } elseif (str_contains($url, 'sms.net.bd')) {
                $j = Http::timeout(8)->get('https://api.sms.net.bd/user/balance/', ['api_key' => $key])->json();
                $b = $j['data']['balance'] ?? null;
            } else {
                return null;
            }
            return $b === null ? null : (string) $b;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function localNumber(?string $n): ?string
    {
        if ($n === null || trim($n) === '') {
            return $n;
        }
        $d = preg_replace('/\D+/', '', $n);
        if (str_starts_with($d, '880')) {
            $d = substr($d, 2);
        }
        if (strlen($d) === 10 && str_starts_with($d, '1')) {
            $d = '0' . $d;
        }

        return preg_match('/^01[3-9]\d{8}$/', $d) ? $d : trim($n);
    }
}
