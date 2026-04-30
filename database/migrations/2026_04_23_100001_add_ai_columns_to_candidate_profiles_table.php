<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidate_profiles', function (Blueprint $table) {
            $table->json('ai_skills')->nullable()->after('skills');
            $table->unsignedSmallInteger('ai_experience_years')->nullable()->after('ai_skills');
            $table->json('ai_education')->nullable()->after('ai_experience_years');
            $table->timestamp('ai_parsed_at')->nullable()->after('ai_education');
        });
    }

    public function down(): void
    {
        Schema::table('candidate_profiles', function (Blueprint $table) {
            $table->dropColumn(['ai_skills', 'ai_experience_years', 'ai_education', 'ai_parsed_at']);
        });
    }
};
