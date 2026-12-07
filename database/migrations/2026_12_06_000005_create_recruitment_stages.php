<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recruitment_stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_posting_id')->constrained()->cascadeOnDelete();
            $table->string('name', 60);
            $table->unsignedSmallInteger('position');
            $table->timestamps();
            $table->unique(['job_posting_id', 'position']);
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->foreignId('recruitment_stage_id')->nullable()->after('status')
                ->constrained('recruitment_stages')->nullOnDelete();
        });

        Schema::create('application_stage_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('from_stage_id')->nullable()->constrained('recruitment_stages')->nullOnDelete();
            $table->foreignId('to_stage_id')->nullable()->constrained('recruitment_stages')->nullOnDelete();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_stage_histories');

        Schema::table('applications', function (Blueprint $table) {
            $table->dropConstrainedForeignId('recruitment_stage_id');
        });

        Schema::dropIfExists('recruitment_stages');
    }
};
