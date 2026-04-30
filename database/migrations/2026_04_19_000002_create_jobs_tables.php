<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('companies')->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('location');
            $table->enum('type', ['full_time', 'part_time', 'contract', 'internship']);
            $table->enum('experience_level', ['junior', 'mid', 'senior']);
            $table->unsignedInteger('salary_min')->nullable();
            $table->unsignedInteger('salary_max')->nullable();
            $table->string('category');
            $table->json('required_skills')->nullable();
            $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
            $table->timestamp('deadline')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('screening_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained('job_listings')->cascadeOnDelete();
            $table->foreignId('tenant_id')->constrained('companies')->cascadeOnDelete();
            $table->string('question', 500);
            $table->enum('type', ['multiple_choice', 'yes_no', 'open_text']);
            $table->json('options')->nullable();
            $table->string('correct_answer')->nullable();
            $table->string('ideal_answer')->nullable();
            $table->unsignedInteger('weight')->default(10);
            $table->timestamps();
        });

        Schema::create('auto_reject_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained('job_listings')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('screening_questions')->cascadeOnDelete();
            $table->enum('condition', ['equals', 'not_equals', 'less_than', 'greater_than']);
            $table->string('value');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auto_reject_rules');
        Schema::dropIfExists('screening_questions');
        Schema::dropIfExists('job_listings');
    }
};
