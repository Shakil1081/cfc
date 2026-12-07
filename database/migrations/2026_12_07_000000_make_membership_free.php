<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Registration became free (Dec 2026): set the membership fee setting to 0.
 * Admins can change it again any time in Admin → Settings.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('settings')->updateOrInsert(
            ['key' => 'membership_fee'],
            ['value' => '0', 'group' => 'general', 'updated_at' => now(), 'created_at' => now()]
        );
        Cache::forget('site_settings_all');
    }

    public function down(): void
    {
        DB::table('settings')->where('key', 'membership_fee')->update(['value' => '1000']);
        Cache::forget('site_settings_all');
    }
};
