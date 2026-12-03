<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->unsignedSmallInteger('eligible_batch_year')->nullable();
            $table->decimal('min_cgpa', 4, 2)->nullable();
            $table->string('eligible_branch', 100)->nullable();
        });

        Schema::table('candidate_profiles', function (Blueprint $table) {
            $table->string('college_name', 150)->nullable();
            $table->string('branch', 100)->nullable();
            $table->unsignedSmallInteger('graduation_year')->nullable();
            $table->decimal('cgpa', 4, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropColumn(['eligible_batch_year', 'min_cgpa', 'eligible_branch']);
        });

        Schema::table('candidate_profiles', function (Blueprint $table) {
            $table->dropColumn(['college_name', 'branch', 'graduation_year', 'cgpa']);
        });
    }
};
