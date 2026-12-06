<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
            $table->string('title');                       // e.g. "Medals", "Banner printing"
            $table->string('category', 50)->default('other');
            $table->decimal('amount', 12, 2);
            $table->date('expense_date');
            $table->string('paid_to')->nullable();         // shop / vendor
            $table->string('voucher_path')->nullable();    // bill or memo photo
            $table->text('notes')->nullable();
            $table->string('added_by')->nullable();
            $table->timestamps();
        });

        Schema::table('events', function (Blueprint $table) {
            if (!Schema::hasColumn('events', 'show_accounts')) {
                $table->boolean('show_accounts')->default(false)->after('is_published');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_expenses');
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('show_accounts');
        });
    }
};
