<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Club's real helpline / WhatsApp number (from the Facebook page).
 * Only fills settings that are empty or still hold the old placeholder,
 * so a number an admin already changed is kept.
 */
return new class extends Migration
{
    private const NUMBER = '01854-444071';
    private const PLACEHOLDER = '01711002233';

    public function up(): void
    {
        foreach (['contact_phone', 'whatsapp_number'] as $key) {
            $current = DB::table('settings')->where('key', $key)->value('value');
            if ($current === null || trim($current) === '' || $current === self::PLACEHOLDER) {
                DB::table('settings')->updateOrInsert(
                    ['key' => $key],
                    ['value' => self::NUMBER, 'group' => 'contact', 'updated_at' => now(), 'created_at' => now()]
                );
            }
        }
        Cache::forget('site_settings_all');
    }

    public function down(): void
    {
        // Leave the numbers in place.
    }
};
