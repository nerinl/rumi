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
        Schema::create('neighborhood_roomie_profile', function (Blueprint $table) {
            $table->foreignId('neighborhood_id')->constrained()->cascadeOnDelete();
            $table->foreignId('roomie_profile_id')->constrained()->cascadeOnDelete();
            $table->unique(['neighborhood_id', 'roomie_profile_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('neighborhood_roomie_profile');
    }
};
