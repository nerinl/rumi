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
        Schema::create('roomie_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->unsignedTinyInteger('age');
            $table->string('gender');
            $table->string('occupation');
            $table->string('occupation_detail', 80)->nullable();
            $table->text('bio')->nullable();
            $table->string('phone', 10);
            $table->string('schedule');
            $table->unsignedTinyInteger('cleanliness');
            $table->unsignedTinyInteger('parties');
            $table->unsignedTinyInteger('guests');
            $table->boolean('works_from_home');
            $table->boolean('has_pets');
            $table->boolean('accepts_pets');
            $table->boolean('smokes');
            $table->boolean('accepts_smokers');
            $table->string('roommate_gender_preference');
            $table->date('move_in_date');
            $table->unsignedInteger('budget_min')->nullable();
            $table->unsignedInteger('budget_max')->nullable();
            $table->foreignId('room_neighborhood_id')->nullable()->constrained('neighborhoods')->nullOnDelete();
            $table->unsignedInteger('room_rent')->nullable();
            $table->boolean('room_furnished')->nullable();
            $table->boolean('room_private_bathroom')->nullable();
            $table->text('room_description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roomie_profiles');
    }
};
