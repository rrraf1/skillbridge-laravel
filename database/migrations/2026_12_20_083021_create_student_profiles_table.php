<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('school_id')->nullable()->constrained('school_profiles')->nullOnDelete();
            $table->enum('major', ['RPL', 'TKJ']);
            $table->string('province', 100);
            $table->string('city', 100);
            $table->json('skills')->nullable();
            $table->text('bio')->nullable();
            $table->enum('employment_status', ['student', 'seeking', 'employed', 'continuing_education', 'entrepreneur'])
                ->default('seeking');
            $table->unsignedInteger('xp')->default(0);
            $table->unsignedInteger('level')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};