<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/** New staff role: Event Manager (events, donations, expenses, sponsors only). */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('roles')) {
            \Spatie\Permission\Models\Role::findOrCreate('event_manager', 'web');
            app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('roles')) {
            \Spatie\Permission\Models\Role::where('name', 'event_manager')->where('guard_name', 'web')->delete();
        }
    }
};
