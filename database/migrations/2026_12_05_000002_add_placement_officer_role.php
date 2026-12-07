<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'recruiter', 'candidate', 'placement_officer'])
                ->default('candidate')
                ->change();
        });
    }

    public function down(): void
    {
        // Move any placement officers back to candidate before removing the value.
        DB::table('users')->where('role', 'placement_officer')->update(['role' => 'candidate']);

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'recruiter', 'candidate'])
                ->default('candidate')
                ->change();
        });
    }
};
