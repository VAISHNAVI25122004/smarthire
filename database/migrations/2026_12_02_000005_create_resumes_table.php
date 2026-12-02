<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resumes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_profile_id')
                  ->constrained('candidate_profiles')
                  ->cascadeOnDelete();
            $table->string('original_name');
            $table->string('file_path');
            $table->unsignedBigInteger('file_size');
            $table->boolean('is_current')->default(true);
            $table->timestamp('uploaded_at')->useCurrent();
            $table->timestamps();

            $table->index(['candidate_profile_id', 'is_current']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resumes');
    }
};