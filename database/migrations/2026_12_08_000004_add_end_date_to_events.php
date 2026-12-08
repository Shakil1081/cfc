<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Last day of an event. After it, the event no longer shows on the public events page. */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('events', 'end_date')) {
            Schema::table('events', function (Blueprint $table) {
                $table->date('end_date')->nullable()->after('event_date');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('events', 'end_date')) {
            Schema::table('events', fn (Blueprint $t) => $t->dropColumn('end_date'));
        }
    }
};
