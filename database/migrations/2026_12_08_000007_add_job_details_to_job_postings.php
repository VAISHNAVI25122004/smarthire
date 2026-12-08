<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->decimal('package_lpa', 6, 2)->nullable()->after('required_skills');
            $table->text('selection_process')->nullable()->after('package_lpa');
            $table->text('benefits')->nullable()->after('selection_process');
        });
    }

    public function down(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropColumn(['package_lpa', 'selection_process', 'benefits']);
        });
    }
};