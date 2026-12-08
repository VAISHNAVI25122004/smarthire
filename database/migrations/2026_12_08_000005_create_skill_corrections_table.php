<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skill_corrections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('actor_role', 20);
            $table->string('skill', 100);
            $table->string('action', 20); // keep, remove, add
            $table->string('reason', 500)->nullable();
            $table->timestamps();

            $table->index(['resume_id', 'skill']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skill_corrections');
    }
};