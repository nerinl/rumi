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
        Schema::create('interests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_profile_id')->constrained('roomie_profiles')->cascadeOnDelete();
            $table->foreignId('to_profile_id')->constrained('roomie_profiles')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['from_profile_id', 'to_profile_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interests');
    }
};
