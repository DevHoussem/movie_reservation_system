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
        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('screen_id')->constrained()->cascadeOnDelete();
            $table->string('row',5);
            $table->unsignedSmallInteger('number');
            $table->string('type')->default('standard'); // e.g., standard, premium, VIP
            $table->timestamps();
            $table->unique(['screen_id', 'row', 'number']); // Ensure unique seat numbers within a screen
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
