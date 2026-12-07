<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidate_profiles', function (Blueprint $table) {
            $table->unsignedTinyInteger('backlogs')->default(0);
            $table->decimal('twelfth_percentage', 5, 2)->nullable();
            $table->unsignedTinyInteger('academic_gap_years')->default(0);
        });

        Schema::table('job_postings', function (Blueprint $table) {
            $table->json('eligible_branches')->nullable();
            $table->unsignedTinyInteger('max_backlogs')->nullable();
            $table->decimal('min_twelfth_percentage', 5, 2)->nullable();
            $table->unsignedTinyInteger('max_academic_gap_years')->nullable();
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->json('eligibility_snapshot')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('candidate_profiles', function (Blueprint $table) {
            $table->dropColumn(['backlogs', 'twelfth_percentage', 'academic_gap_years']);
        });

        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropColumn(['eligible_branches', 'max_backlogs', 'min_twelfth_percentage', 'max_academic_gap_years']);
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn('eligibility_snapshot');
        });
    }
};
