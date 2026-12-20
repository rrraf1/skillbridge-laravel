<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_mission_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('module_id')->constrained('learning_modules')->cascadeOnDelete();
            $table->foreignId('mission_id')->nullable()->constrained('learning_missions')->cascadeOnDelete();
            $table->enum('progress_type', ['mission', 'module_quiz'])->default('mission');
            $table->enum('status', ['in_progress', 'completed'])->default('completed');
            $table->unsignedInteger('xp_earned')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'module_id', 'progress_type'], 'idx_ump_user_module_type');
            $table->unique(['user_id', 'mission_id'], 'uq_ump_user_mission');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_mission_progress');
    }
};