<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Company;
use App\Models\JobPosting;
use App\Models\Resume;
use App\Services\ApplicationStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request, JobPosting $jobPosting): View
    {
        abort_unless($jobPosting->company_id === $this->company($request)->id, 403);

        $filters = $request->validate([
            'status' => ['nullable', 'in:applied,shortlisted,interview,selected,offered,accepted,declined,expired,rejected,withdrawn'],
            'stage' => ['nullable', 'integer'],
            'branch' => ['nullable', 'string', 'max:100'],
        ]);

        $applications = $jobPosting->applications()
            ->with('candidateProfile.user', 'resume', 'interviews.scorecards.user', 'recruitmentStage')
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['stage'] ?? null, fn ($query, $stage) => $query->where('recruitment_stage_id', $stage))
            ->when($filters['branch'] ?? null, fn ($query, $branch) => $query->whereHas(
                'candidateProfile',
                fn ($profile) => $profile->where('branch', $branch)
            ))
            ->latest('applied_at')
            ->paginate(15)
            ->withQueryString();

        // The resume the candidate currently uses. Skill corrections made by the
        // candidate are saved against this resume, so the recruiter needs to see it.
        $applications->getCollection()->each(function (Application $application) {
            $profileId = $application->candidateProfile?->id;

            $application->current_resume = $profileId
                ? Resume::where('candidate_profile_id', $profileId)
                    ->where('is_current', true)
                    ->first()
                : null;
        });

        return view('recruiter.applications.index', [
            'jobPosting' => $jobPosting,
            'applications' => $applications,
            'filters' => $filters,
        ]);
    }

    public function updateStatus(Request $request, Application $application, ApplicationStatusService $statuses): RedirectResponse
    {
        abort_unless($application->jobPosting->company_id === $this->company($request)->id, 403);

        $data = $request->validate([
            'status' => ['required', 'in:shortlisted,interview,selected,rejected'],
        ]);

        $statuses->transition($application, $data['status'], $request->user());

        return back()->with('success', 'Status updated.');
    }

    public function bulkUpdate(Request $request, JobPosting $jobPosting, ApplicationStatusService $statuses): RedirectResponse
    {
        abort_unless($jobPosting->company_id === $this->company($request)->id, 403);

        $data = $request->validate([
            'application_ids' => ['required', 'array', 'min:1'],
            'application_ids.*' => ['integer'],
            'status' => ['required', 'in:shortlisted,rejected'],
        ]);

        $applications = $jobPosting->applications()
            ->whereIn('id', $data['application_ids'])
            ->get();

        $updated = 0;
        $skipped = 0;

        foreach ($applications as $application) {
            try {
                $statuses->transition($application, $data['status'], $request->user());
                $updated++;
            } catch (\Throwable $e) {
                // The status change is not allowed from this applicant's current status.
                $skipped++;
            }
        }

        return back()->with('success', "{$updated} updated, {$skipped} skipped.");
    }

    private function company(Request $request): Company
    {
        $user = $request->user();

        abort_unless($user->isRecruiter(), 403);
        abort_if($user->company === null, 403, 'No company is linked to this account.');

        return $user->company;
    }
}