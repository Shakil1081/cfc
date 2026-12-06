<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_sponsors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
            $table->string('name');                          // company / person
            $table->string('tier', 30)->default('supporter'); // title, gold, silver, bronze, supporter, in_kind
            $table->decimal('amount', 12, 2)->default(0);     // cash value promised
            $table->string('in_kind')->nullable();            // e.g. "200 water bottles"
            $table->enum('payment_status', ['promised', 'received'])->default('promised');
            $table->date('received_date')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('contact_phone', 30)->nullable();
            $table->string('website')->nullable();
            $table->string('logo_path')->nullable();
            $table->boolean('show_public')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->text('notes')->nullable();
            $table->string('added_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_sponsors');
    }
};
