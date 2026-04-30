<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->unsignedTinyInteger('ai_fit_score')->nullable()->after('match_score');
            $table->json('ai_strengths')->nullable()->after('ai_fit_score');
            $table->json('ai_concerns')->nullable()->after('ai_strengths');
            $table->string('ai_recommendation')->nullable()->after('ai_concerns');
            $table->text('ai_summary')->nullable()->after('ai_recommendation');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['ai_fit_score', 'ai_strengths', 'ai_concerns', 'ai_recommendation', 'ai_summary']);
        });
    }
};
