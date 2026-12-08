<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('events', 'event_type')) {
            Schema::table('events', function (Blueprint $table) {
                $table->string('event_type', 40)->nullable()->after('title_en'); // running, badminton, morning_exercise, entertainment, other
            });
        }
        if (!Schema::hasColumn('members', 'activities')) {
            Schema::table('members', function (Blueprint $table) {
                $table->json('activities')->nullable()->after('shift'); // ["running","badminton",...]
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('events', 'event_type')) {
            Schema::table('events', fn (Blueprint $t) => $t->dropColumn('event_type'));
        }
        if (Schema::hasColumn('members', 'activities')) {
            Schema::table('members', fn (Blueprint $t) => $t->dropColumn('activities'));
        }
    }
};
