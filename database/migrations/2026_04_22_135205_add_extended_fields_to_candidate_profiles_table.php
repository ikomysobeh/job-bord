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
        Schema::table('candidate_profiles', function (Blueprint $table) {
            $table->text('bio')->nullable()->after('title');
            $table->unsignedInteger('expected_salary')->nullable()->after('phone');
            $table->string('linkedin_url')->nullable()->after('expected_salary');
            $table->string('github_url')->nullable()->after('linkedin_url');
            $table->string('portfolio_url')->nullable()->after('github_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('candidate_profiles', function (Blueprint $table) {
            $table->dropColumn(['bio', 'expected_salary', 'linkedin_url', 'github_url', 'portfolio_url']);
        });
    }
};
