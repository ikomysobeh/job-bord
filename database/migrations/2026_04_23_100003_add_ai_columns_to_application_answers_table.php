<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('application_answers', function (Blueprint $table) {
            $table->unsignedTinyInteger('ai_score')->nullable()->after('answer');
            $table->text('ai_feedback')->nullable()->after('ai_score');
        });
    }

    public function down(): void
    {
        Schema::table('application_answers', function (Blueprint $table) {
            $table->dropColumn(['ai_score', 'ai_feedback']);
        });
    }
};
