<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** English club name: "Community Fitness Club" was wrong; the club is Chandrima Fitness Club. */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('settings')) {
            return;
        }
        DB::table('settings')->where('key', 'site_name_en')
            ->where(fn ($q) => $q->where('value', 'like', '%Community Fitness Club%')->orWhere('value', 'CF Club (Chandrima Fitness Club)'))
            ->update(['value' => 'Chandrima Fitness Club', 'updated_at' => now()]);
        \App\Models\Setting::clearCache();
    }

    public function down(): void
    {
    }
};
