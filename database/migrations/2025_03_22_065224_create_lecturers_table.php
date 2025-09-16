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
        Schema::create('lecturers', function (Blueprint $table) {
            $table->id();
            $table->string('lecturer_name');
            $table->string('lecturer_id')->nullable();
            $table->string('lecturer_email')->unique();
            $table->string('password');
            $table->string('room_num')->nullable();
            $table->string('contact_num')->nullable();
            $table->string('profile_picture')->default('avatar.webp');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lecturers');
    }
};
