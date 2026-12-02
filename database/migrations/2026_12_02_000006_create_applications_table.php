<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_posting_id')->constrained('job_postings')->cascadeOnDelete();
            $table->foreignId('candidate_profile_id')
                  ->constrained('candidate_profiles')
                  ->cascadeOnDelete();
            $table->foreignId('resume_id')->nullable()->constrained('resumes')->nullOnDelete();
            $table->enum('status', [
                'applied', 'shortlisted', 'interview', 'selected', 'rejected', 'withdrawn',
            ])->default('applied');
            $table->timestamp('applied_at')->useCurrent();
            $table->timestamps();

            // Database-level guarantee: one application per candidate per job
            $table->unique(['job_posting_id', 'candidate_profile_id']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};