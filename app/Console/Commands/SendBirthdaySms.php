<?php

namespace App\Console\Commands;

use App\Models\Member;
use App\Models\Setting;
use App\Models\SmsLog;
use App\Services\SmsService;
use Illuminate\Console\Command;

/**
 * Sends the birthday dua SMS to members whose birthday is today.
 * Runs from the scheduler (cron) only when the super admin has switched it on,
 * and never twice on the same day.
 */
class SendBirthdaySms extends Command
{
    protected $signature = 'sms:birthdays {--force : Send even if switched off or already sent today}';

    protected $description = "Send the birthday dua SMS to today's birthday members";

    public function handle(SmsService $sms): int
    {
        $bd = now('Asia/Dhaka'); // Bangladesh date, whatever the server clock is
        $today = $bd->toDateString();

        if (!$this->option('force')) {
            if (setting('sms_birthday_enabled', '0') !== '1') {
                $this->info('Birthday SMS is switched off.');
                return self::SUCCESS;
            }
            if (setting('sms_birthday_last_run') === $today) {
                $this->info('Already sent today.');
                return self::SUCCESS;
            }
        }
        if (!$sms->isConfigured()) {
            $this->warn('SMS gateway is not configured.');
            return self::SUCCESS;
        }

        // Mark first, so an overlapping run can't send twice
        Setting::set('sms_birthday_last_run', $today, 'sms');

        $text = (string) setting('sms_birthday_text', SmsService::DEFAULT_BIRTHDAY);
        $members = Member::whereNotNull('dob')
            ->whereMonth('dob', $bd->month)->whereDay('dob', $bd->day)
            ->whereIn('status', ['verified', 'id_card_issued'])
            ->orderBy('id')->get();

        $sent = $failed = 0;
        $seen = [];
        $response = '';
        foreach ($members as $m) {
            $num = SmsService::normalizeNumbers([$m->phone])[0] ?? null;
            if (!$num || isset($seen[$num])) {
                continue;
            }
            $seen[$num] = true;
            $r = $sms->send([$num], SmsService::fillPlaceholders($text, $m));
            $sent += $r['sent'];
            $failed += $r['failed'];
            if ($r['failed']) {
                $response = $r['response'];
            }
        }

        if ($seen) {
            SmsLog::create([
                'target' => 'Birthday today (auto)',
                'message' => $text,
                'recipients' => count($seen),
                'sent' => $sent,
                'failed' => $failed,
                'response' => $response,
                'sent_by' => 'Auto',
            ]);
        }

        $this->info("Birthday SMS: {$sent} sent, {$failed} failed, " . count($seen) . ' members.');
        return self::SUCCESS;
    }
}
