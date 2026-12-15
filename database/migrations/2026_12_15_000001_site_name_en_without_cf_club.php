<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** English club name is only "Chandrima Fitness Club", without "CF Club (...)" around it. */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('settings')) {
            return;
        }
        $row = DB::table('settings')->where('key', 'site_name_en')->first();
        if ($row && preg_match('/^\s*CF\s*Club\s*\(\s*(Chandrima|Community)\s+Fitness\s+Club\s*\)\s*$/i', (string) $row->value)) {
            DB::table('settings')->where('key', 'site_name_en')->update(['value' => 'Chandrima Fitness Club', 'updated_at' => now()]);
        }
        \App\Models\Setting::clearCache();
    }

    public function down(): void
    {
    }
};
