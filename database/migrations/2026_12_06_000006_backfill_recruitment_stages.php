<?php

use App\Models\JobPosting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        JobPosting::query()->each(fn (JobPosting $jobPosting) => $jobPosting->createDefaultStages());
    }

    public function down(): void
    {
        // Stages are kept on rollback so no applications lose their stage.
    }
};
