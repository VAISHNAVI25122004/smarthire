<?php

namespace App\Services;

use App\Models\JobPosting;
use App\Models\Resume;

class JobMatchService
{
    public function __construct(private ResumeSkillService $skills) {}

    /**
     * How well a resume's skills cover the job's required skills.
     * Returns null when the job lists no required skills or there is no resume.
     *
     * @return array{required: int, matched: list<string>, missing: list<string>, percent: int}|null
     */
    public function compare(JobPosting $jobPosting, ?Resume $resume): ?array
    {
        $required = collect($jobPosting->required_skills ?? []);

        if ($required->isEmpty() || $resume === null) {
            return null;
        }

        $have = $this->skills->effectiveSkills($resume)
            ->where('status', 'included')
            ->pluck('skill')
            ->map(fn (string $skill) => mb_strtolower($skill))
            ->all();

        $isHave = fn (string $skill) => in_array(mb_strtolower($skill), $have, true);

        $matched = $required->filter($isHave)->values()->all();

        return [
            'required' => $required->count(),
            'matched' => $matched,
            'missing' => $required->reject($isHave)->values()->all(),
            'percent' => (int) round(count($matched) / $required->count() * 100),
        ];
    }
}