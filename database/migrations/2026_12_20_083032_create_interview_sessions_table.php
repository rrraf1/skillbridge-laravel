<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interview_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('major', ['RPL', 'TKJ']);
            $table->enum('status', ['in_progress', 'completed'])->default('in_progress');
            $table->json('questions');
            $table->json('answers')->nullable();
            $table->decimal('overall_score', 5, 2)->nullable();
            $table->json('feedback_data')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_sessions');
    }
};