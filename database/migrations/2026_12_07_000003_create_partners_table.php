<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');                          // e.g. "Popular Diagnostic Centre"
            $table->string('category', 30)->default('hospital');
            $table->decimal('discount_percent', 5, 2)->nullable(); // e.g. 20.00
            $table->string('discount_text')->nullable();     // e.g. "সকল টেস্টে" / "ডাক্তারের ফি-তে ১০%"
            $table->text('details')->nullable();             // how to claim, conditions
            $table->string('address')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('website')->nullable();
            $table->string('logo_path')->nullable();
            $table->date('valid_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};
