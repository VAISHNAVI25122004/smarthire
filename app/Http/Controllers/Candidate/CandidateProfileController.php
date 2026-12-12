<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\CandidateProfileRequest;
use App\Models\CandidateProfile;
use App\Models\JobPosting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CandidateProfileController extends Controller
{
    /** Profile fields that count towards completion, plus a current resume. */
    private const COMPLETION_FIELDS = ['phone', 'headline', 'skills', 'college_name', 'branch', 'graduation_year', 'cgpa'];

    public function edit(Request $request): View
    {
        $profile = $this->profileFor($request);

        return view('candidate.profile', [
            'profile' => $profile,
            'completion' => $this->completionFor($profile),
            'skillGaps' => $this->skillGapsFor($profile),
        ]);
    }

    public function update(CandidateProfileRequest $request): RedirectResponse
    {
        $this->profileFor($request)->update($request->validated());

        return redirect()->route('candidate.profile.edit')
            ->with('success', 'Profile saved.');
    }

    /** Registration already creates a profile; this is a safety net. */
    private function profileFor(Request $request): CandidateProfile
    {
        return CandidateProfile::firstOrCreate(['user_id' => $request->user()->id]);
    }

    private function completionFor(CandidateProfile $profile): int
    {
        $filled = collect(self::COMPLETION_FIELDS)->filter(fn ($field) => filled($profile->{$field}))->count();
        $hasResume = $profile->resumes()->where('is_current', true)->exists();

        return (int) round((($filled + ($hasResume ? 1 : 0)) / (count(self::COMPLETION_FIELDS) + 1)) * 100);
    }

    /**
     * Skills that open jobs ask for but the candidate has not listed, most requested first.
     */
    private function skillGapsFor(CandidateProfile $profile)
    {
        $mine = collect(explode(',', (string) $profile->skills))
            ->map(fn ($skill) => Str::lower(trim($skill)))
            ->filter()
            ->values();

        return JobPosting::query()
            ->where('status', 'published')
            ->whereNotNull('required_skills')
            ->pluck('required_skills')
            ->flatten()
            ->map(fn ($skill) => Str::lower(trim((string) $skill)))
            ->filter()
            ->countBy()
            ->reject(fn ($count, $skill) => $mine->contains($skill))
            ->sortDesc()
            ->take(6)
            ->mapWithKeys(fn ($count, $skill) => [Str::title($skill) => $count]);
    }
}