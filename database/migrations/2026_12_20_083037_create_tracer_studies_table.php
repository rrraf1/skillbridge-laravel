<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracer_studies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('school_id')->constrained('school_profiles')->cascadeOnDelete();
            $table->string('full_name');
            $table->enum('major', ['RPL', 'TKJ']);
            $table->unsignedSmallInteger('graduation_year');
            $table->enum('employment_status', ['employed', 'seeking', 'continuing_education', 'entrepreneur']);
            $table->string('company_name')->nullable();
            $table->string('role')->nullable();
            $table->unsignedBigInteger('monthly_salary')->nullable();
            $table->text('feedback_for_school')->nullable();
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracer_studies');
    }
};