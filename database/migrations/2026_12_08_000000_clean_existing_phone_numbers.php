<?php

use App\Models\Member;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** One-time cleanup: store every saved phone number as digits only (01XXXXXXXXX for mobiles). */
return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'members' => ['phone', 'emergency_contact_phone'],
            'users' => ['phone'],
            'complaints' => ['phone'],
            'committee_applications' => ['phone'],
            'event_donations' => ['donor_phone', 'sender_number'],
            'event_sponsors' => ['contact_phone'],
            'partners' => ['phone'],
        ];

        foreach ($columns as $table => $cols) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            foreach ($cols as $col) {
                if (!Schema::hasColumn($table, $col)) {
                    continue;
                }
                DB::table($table)->select('id', $col)->whereNotNull($col)->orderBy('id')
                    ->chunkById(500, function ($rows) use ($table, $col) {
                        foreach ($rows as $row) {
                            $clean = Member::cleanPhone($row->{$col});
                            if ($clean !== $row->{$col}) {
                                try {
                                    DB::table($table)->where('id', $row->id)->update([$col => $clean]);
                                } catch (\Throwable $e) {
                                    // e.g. would duplicate a unique number: leave this row as it was
                                }
                            }
                        }
                    });
            }
        }
    }

    public function down(): void
    {
        // Nothing to undo: only formatting was removed.
    }
};
