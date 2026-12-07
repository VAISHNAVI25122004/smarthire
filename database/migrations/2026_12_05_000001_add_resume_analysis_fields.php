<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resumes', function (Blueprint $table) {
            $table->longText('extracted_text')->nullable();
            $table->json('analysis')->nullable();
            $table->timestamp('analysed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('resumes', function (Blueprint $table) {
            $table->dropColumn(['extracted_text', 'analysis', 'analysed_at']);
        });
    }
};
