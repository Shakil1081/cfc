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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('form_id')->unique(); // e.g. CFC-2026-1001
            $table->string('member_id')->nullable()->unique(); // e.g. CFC-PERM-1001
            
            // 1. Personal Information
            $table->string('name_bn');
            $table->string('name_en');
            $table->string('father_husband_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->date('dob')->nullable();
            $table->string('blood_group', 10)->nullable();
            $table->string('nid_passport')->nullable();
            $table->string('occupation')->nullable();

            // 2. Contact Details
            $table->text('present_address')->nullable();
            $table->text('permanent_address')->nullable();
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('emergency_contact_person')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->string('emergency_contact_relation')->nullable();

            // 3. Health & Fitness Details
            $table->string('height')->nullable();
            $table->string('weight')->nullable();
            $table->string('fitness_experience')->nullable();
            $table->boolean('has_medical_issue')->default(false);
            $table->text('medical_issue_details')->nullable();

            // 4. Membership Type & Shift
            $table->string('membership_type')->default('Permanent Membership');
            $table->string('shift')->default('morning'); // morning, ladies, evening
            $table->decimal('membership_fee', 10, 2)->default(0);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->string('paid_amount_words')->nullable();

            // 5. Office & Verification Details
            $table->string('status')->default('pending'); // pending, verified, id_card_issued, rejected
            $table->string('receipt_no')->nullable();
            $table->string('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->string('photo_path')->nullable();
            $table->boolean('terms_accepted')->default(true);
            $table->boolean('rules_agreed')->default(true);
            $table->text('admin_notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
