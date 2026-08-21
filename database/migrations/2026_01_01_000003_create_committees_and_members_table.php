<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('committees', function (Blueprint $table) {
            $table->id();
            $table->string('name_bn'); // e.g. কার্যনির্বাহী কমিটি ২০২৬-২০২৭
            $table->string('name_en'); // e.g. Executive Committee 2026-2027
            $table->string('committee_type')->default('executive'); // executive, sub_committee, advisory, organizing
            $table->string('session_year')->nullable(); // 2026-2027
            $table->date('term_start')->nullable();
            $table->date('term_end')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('committee_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('committee_id')->constrained('committees')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->string('designation_bn'); // সভাপতি, সাধারণ সম্পাদক, কোষাধ্যক্ষ, ইত্যাদি
            $table->string('designation_en')->nullable(); // President, General Secretary, etc.
            $table->integer('rank_order')->default(10); // for hierarchy sorting
            $table->string('status')->default('active'); // active, former
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('committee_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_no')->unique(); // CFC-COMM-2026-XXXX
            $table->foreignId('committee_id')->nullable()->constrained('committees')->nullOnDelete();
            $table->foreignId('member_id')->nullable()->constrained('members')->nullOnDelete();
            $table->string('name_bn');
            $table->string('name_en');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('member_id_input')->nullable(); // If existing member
            $table->string('preferred_designation');
            $table->text('experience_plan')->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('committee_applications');
        Schema::dropIfExists('committee_members');
        Schema::dropIfExists('committees');
    }
};
