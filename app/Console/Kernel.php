<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Birthday dua SMS (only if switched on in Admin → SMS); the time is set there too
        $time = (string) (rescue(fn () => setting('sms_birthday_time', '09:00'), '09:00', false) ?: '09:00');
        if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $time)) {
            $time = '09:00';
        }
        $schedule->command('sms:birthdays')->dailyAt($time)->timezone(config('app.timezone'))->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
