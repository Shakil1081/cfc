<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('members', 'uuid')) {
            Schema::table('members', function (Blueprint $table) {
                $table->uuid('uuid')->nullable()->unique()->after('id');
            });
        }
        DB::table('members')->whereNull('uuid')->orderBy('id')->pluck('id')->each(function ($id) {
            DB::table('members')->where('id', $id)->update(['uuid' => (string) Str::uuid()]);
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('members', 'uuid')) {
            Schema::table('members', function (Blueprint $table) {
                $table->dropUnique(['uuid']);
                $table->dropColumn('uuid');
            });
        }
    }
};
