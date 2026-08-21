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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title_bn');
            $table->string('title_en')->nullable();
            $table->string('slug', 191)->unique();
            $table->text('description');
            $table->string('venue');
            $table->date('event_date');
            $table->string('event_time')->nullable();
            $table->decimal('target_fund', 12, 2)->default(0.00);
            $table->decimal('min_donation', 10, 2)->default(100.00);
            $table->string('banner_path')->nullable();
            $table->string('bkash_number')->nullable();
            $table->string('nagad_number')->nullable();
            $table->string('rocket_number')->nullable();
            $table->text('bank_details')->nullable();
            $table->enum('status', ['upcoming', 'active', 'completed', 'cancelled'])->default('upcoming');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('event_donations', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no', 191)->unique();
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
            $table->string('member_id', 191)->nullable()->index();
            $table->string('donor_name');
            $table->string('donor_phone');
            $table->string('donor_email')->nullable();
            $table->decimal('amount', 10, 2);
            $table->enum('payment_method', ['bkash', 'nagad', 'rocket', 'bank', 'cash'])->default('bkash');
            $table->string('transaction_id', 191);
            $table->string('sender_number', 50)->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->text('notes')->nullable();
            $table->string('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_donations');
        Schema::dropIfExists('events');
    }
};
