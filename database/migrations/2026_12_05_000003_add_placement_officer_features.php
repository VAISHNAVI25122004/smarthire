<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidate_profiles', function (Blueprint $table) {
            $table->timestamp('academic_verified_at')->nullable();
            $table->foreignId('academic_verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->text('body');
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');

        Schema::table('candidate_profiles', function (Blueprint $table) {
            $table->dropForeign(['academic_verified_by']);
            $table->dropColumn(['academic_verified_at', 'academic_verified_by']);
        });
    }
};
