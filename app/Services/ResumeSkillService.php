<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Resume;
use App\Models\SkillCorrection;
use App\Models\User;
use Illuminate\Support\Collection;

class ResumeSkillService
{
    /**
     * The skill list after corrections. Recruiter corrections win over candidate ones,
     * and the latest correction for each skill is used.
     */
    public function effectiveSkills(Resume $resume): Collection
    {
        $analysed = collect($resume->analysis['skills'] ?? [])
            ->keyBy(fn ($item) => mb_strtolower($item['skill']));

        $corrections = SkillCorrection::where('resume_id', $resume->id)
            ->latest('id')
            ->get()
            ->groupBy(fn ($row) => mb_strtolower($row->skill));

        $keys = $analysed->keys()->merge($corrections->keys())->unique();

        return $keys->map(function ($key) use ($analysed, $corrections) {
            $base = $analysed->get($key);
            $rows = $corrections->get($key, collect());
            $pick = $rows->firstWhere('actor_role', 'recruiter') ?? $rows->first();

            return [
                'skill' => $base['skill'] ?? $pick->skill,
                'evidence' => $base['evidence'] ?? [],
                'status' => $pick?->action === 'remove' ? 'removed' : 'included',
                'set_by' => $pick?->actor_role,
                'reason' => $pick?->reason,
            ];
        })->values();
    }

    public function record(Resume $resume, User $user, string $skill, string $action, ?string $reason = null): SkillCorrection
    {
        $correction = SkillCorrection::create([
            'resume_id' => $resume->id,
            'user_id' => $user->id,
            'actor_role' => $user->role,
            'skill' => $skill,
            'action' => $action,
            'reason' => $reason,
        ]);

        AuditLog::record('resume.skill_'.$action, $resume, [
            'skill' => $skill,
            'by' => $user->role,
            'reason' => $reason,
        ]);

        return $correction;
    }
}