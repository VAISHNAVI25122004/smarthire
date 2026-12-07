<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ApplicationStageHistory;
use App\Models\AuditLog;
use App\Models\RecruitmentStage;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ApplicationStageService
{
    // Stages only move while the application is still in progress.
    private const ACTIVE = ['applied', 'shortlisted', 'interview', 'selected'];

    public function move(Application $application, RecruitmentStage $stage, User $actor): void
    {
        if ((int) $stage->job_posting_id !== (int) $application->job_posting_id) {
            throw ValidationException::withMessages(['stage_id' => 'That stage belongs to another drive.']);
        }

        if (! in_array($application->status, self::ACTIVE, true)) {
            throw ValidationException::withMessages(['stage_id' => 'Only active applications can be moved between stages.']);
        }

        DB::transaction(function () use ($application, $stage, $actor) {
            $locked = Application::whereKey($application->id)->lockForUpdate()->firstOrFail();
            $from = $locked->recruitment_stage_id;

            if ((int) $from === $stage->id) {
                throw ValidationException::withMessages(['stage_id' => 'The candidate is already in that stage.']);
            }

            $locked->recruitment_stage_id = $stage->id;
            $locked->save();

            ApplicationStageHistory::create([
                'application_id' => $locked->id,
                'from_stage_id' => $from,
                'to_stage_id' => $stage->id,
                'changed_by' => $actor->id,
            ]);

            AuditLog::record('application.stage_changed', $locked, [
                'from' => $from,
                'to' => $stage->id,
            ]);
        });
    }
}
