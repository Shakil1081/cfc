<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Free events (e.g. morning exercise): no fund collection, no donation form. */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('events', 'is_free')) {
            Schema::table('events', function (Blueprint $table) {
                $table->boolean('is_free')->default(false)->after('event_type');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('events', 'is_free')) {
            Schema::table('events', fn (Blueprint $t) => $t->dropColumn('is_free'));
        }
    }
};
