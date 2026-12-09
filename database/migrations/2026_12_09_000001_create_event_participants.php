<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Event participants (members and guests) with separate member / guest fees. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (!Schema::hasColumn('events', 'member_fee')) {
                $table->decimal('member_fee', 10, 2)->default(0)->after('min_donation');
            }
            if (!Schema::hasColumn('events', 'guest_fee')) {
                $table->decimal('guest_fee', 10, 2)->default(0)->after('member_fee');
            }
        });

        if (!Schema::hasTable('event_participants')) {
            Schema::create('event_participants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('event_id')->constrained()->cascadeOnDelete();
                $table->string('type', 10)->default('member'); // member | guest
                $table->foreignId('member_id')->nullable()->constrained('members')->nullOnDelete();
                $table->string('guest_name', 191)->nullable();
                $table->string('guest_phone', 20)->nullable();
                $table->foreignId('brought_by')->nullable()->constrained('members')->nullOnDelete();
                $table->decimal('fee', 10, 2)->default(0);
                $table->string('note', 255)->nullable();
                $table->string('added_by', 191)->nullable();
                $table->timestamps();
                $table->unique(['event_id', 'member_id']);
            });
        }

        if (!Schema::hasColumn('event_donations', 'participant_id')) {
            Schema::table('event_donations', function (Blueprint $table) {
                $table->unsignedBigInteger('participant_id')->nullable()->index()->after('member_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('event_donations', 'participant_id')) {
            Schema::table('event_donations', fn (Blueprint $t) => $t->dropColumn('participant_id'));
        }
        Schema::dropIfExists('event_participants');
        Schema::table('events', function (Blueprint $t) {
            foreach (['member_fee', 'guest_fee'] as $c) {
                if (Schema::hasColumn('events', $c)) $t->dropColumn($c);
            }
        });
    }
};
