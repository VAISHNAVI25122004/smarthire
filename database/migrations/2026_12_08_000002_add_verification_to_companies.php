<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('verification_document_path')->nullable();
            $table->timestamp('verification_submitted_at')->nullable();
            $table->timestamp('verified_until')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
        });

        // Companies already approved get one year of verification from today.
        DB::table('companies')
            ->where('status', 'approved')
            ->whereNull('verified_until')
            ->update(['verified_until' => now()->addYear()]);
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reviewed_by');
            $table->dropColumn([
                'verification_document_path',
                'verification_submitted_at',
                'verified_until',
                'reviewed_at',
                'rejection_reason',
            ]);
        });
    }
};