<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Bangla name of an admin / staff account (printed on documents, e.g. "প্রস্তুতকারী" in PDFs). */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'name_bn')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('name_bn')->nullable()->after('name');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'name_bn')) {
            Schema::table('users', fn (Blueprint $t) => $t->dropColumn('name_bn'));
        }
    }
};
