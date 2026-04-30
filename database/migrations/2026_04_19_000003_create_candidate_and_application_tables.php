<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidate_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('title')->nullable();
            $table->string('location')->nullable();
            $table->enum('experience_level', ['junior', 'mid', 'senior'])->nullable();
            $table->json('skills')->nullable();
            $table->string('phone')->nullable();
            $table->string('resume_path')->nullable();
            $table->timestamps();
        });

        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained('job_listings')->cascadeOnDelete();
            $table->foreignId('candidate_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('tenant_id')->constrained('companies')->cascadeOnDelete();
            $table->enum('status', ['pending', 'viewed', 'shortlisted', 'rejected', 'auto_rejected', 'hired'])->default('pending');
            $table->unsignedInteger('match_score')->nullable();
            $table->json('match_breakdown')->nullable();
            $table->string('resume_path')->nullable();
            $table->timestamp('applied_at')->useCurrent();
            $table->timestamps();

            $table->unique(['job_id', 'candidate_id']);
        });

        Schema::create('application_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('screening_questions')->cascadeOnDelete();
            $table->text('answer');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_answers');
        Schema::dropIfExists('applications');
        Schema::dropIfExists('candidate_profiles');
    }
};
