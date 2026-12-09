<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Interview;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PendingTasksController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->isRecruiter() && $user->company, 403);

        $company = $user->company;
        $jobIds = JobPosting::where('company_id', $company->id)->pluck('id');

        $toReview = Application::with(['candidateProfile.user', 'jobPosting'])
            ->whereIn('job_posting_id', $jobIds)
            ->where('status', 'applied')
            ->oldest('applied_at')
            ->get();

        $toSchedule = Application::with(['candidateProfile.user', 'jobPosting'])
            ->whereIn('job_posting_id', $jobIds)
            ->where('status', 'shortlisted')
            ->whereDoesntHave('interviews')
            ->oldest('applied_at')
            ->get();

        $scorecardsDue = Interview::with(['application.candidateProfile.user', 'application.jobPosting'])
            ->whereHas('application', fn ($q) => $q->whereIn('job_posting_id', $jobIds))
            ->where('status', 'scheduled')
            ->where('scheduled_at', '<', now())
            ->whereDoesntHave('scorecards')
            ->orderBy('scheduled_at')
            ->get();

        $offersToRelease = Application::with(['candidateProfile.user', 'jobPosting'])
            ->whereIn('job_posting_id', $jobIds)
            ->where('status', 'selected')
            ->whereDoesntHave('offer')
            ->oldest('applied_at')
            ->get();

        $draftJobs = JobPosting::where('company_id', $company->id)
            ->where('status', 'draft')
            ->latest()
            ->get();

        return view('recruiter.pending', compact(
            'company', 'toReview', 'toSchedule', 'scorecardsDue', 'offersToRelease', 'draftJobs'
        ));
    }
}