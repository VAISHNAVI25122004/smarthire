<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->enum('status', [
                'applied', 'shortlisted', 'interview', 'selected', 'offered',
                'accepted', 'declined', 'expired', 'rejected', 'withdrawn',
            ])->default('applied')->change();
        });

        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->unique()->constrained('applications')->cascadeOnDelete();
            $table->string('package', 100);
            $table->date('joining_date')->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamp('expires_at');
            $table->timestamp('responded_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['status', 'expires_at']);
        });

        // Expiry is done by the system, so there is no user to record.
        Schema::table('application_status_histories', function (Blueprint $table) {
            $table->foreignId('changed_by')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('application_status_histories')->whereNull('changed_by')->delete();

        DB::table('applications')
            ->whereIn('status', ['offered', 'accepted', 'declined', 'expired'])
            ->update(['status' => 'selected']);

        Schema::dropIfExists('offers');

        Schema::table('application_status_histories', function (Blueprint $table) {
            $table->foreignId('changed_by')->nullable(false)->change();
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->enum('status', [
                'applied', 'shortlisted', 'interview', 'selected', 'rejected', 'withdrawn',
            ])->default('applied')->change();
        });
    }
};
