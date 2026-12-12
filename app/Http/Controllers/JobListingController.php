<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Recruiter\JobPostingController;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;

class JobListingController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $profile = $user?->isCandidate() ? $user->candidateProfile : null;

        $tab = in_array($request->query('tab'), ['applied', 'upcoming', 'closed'], true) ? $request->query('tab') : 'all';

        $jobs = JobPosting::query()
            ->whereIn('status', ['published', 'closed'])
            ->with('company')
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->string('q').'%'))
            ->inLocation($request->string('location')->toString() ?: null)
            ->ofType($request->string('type')->toString() ?: null)
            ->latest('published_at')
            ->get();

        $appliedIds = $profile ? $profile->applications()->pluck('job_posting_id')->all() : [];

        $isApplied = fn (JobPosting $job) => in_array($job->id, $appliedIds, true);
        $isClosed = fn (JobPosting $job) => $job->status === 'closed'
            || ($job->application_deadline && Carbon::parse($job->application_deadline)->isPast());

        $statuses = $jobs->mapWithKeys(function (JobPosting $job) use ($isApplied, $isClosed) {
            $deadline = $job->application_deadline ? Carbon::parse($job->application_deadline) : null;

            return [$job->id => match (true) {
                $isApplied($job) => 'applied',
                $isClosed($job) => 'closed',
                $deadline !== null && $deadline->lte(now()->addDays(3)) => 'closing_soon',
                default => 'open',
            }];
        });

        $problems = $jobs->mapWithKeys(fn (JobPosting $job) => [
            $job->id => $profile ? $job->eligibilityProblem($profile) : null,
        ]);

        $counts = [
            'all' => $jobs->count(),
            'applied' => $jobs->filter($isApplied)->count(),
            'upcoming' => $jobs->filter(fn (JobPosting $job) => ! $isApplied($job) && ! $isClosed($job))->count(),
            'closed' => $jobs->filter($isClosed)->count(),
        ];

        $filtered = $jobs->filter(fn (JobPosting $job) => match ($tab) {
            'applied' => $isApplied($job),
            'upcoming' => ! $isApplied($job) && ! $isClosed($job),
            'closed' => $isClosed($job),
            default => true,
        })->values();

        $page = LengthAwarePaginator::resolveCurrentPage();
        $paginated = new LengthAwarePaginator(
            $filtered->forPage($page, 15)->values(),
            $filtered->count(),
            15,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $locations = JobPosting::published()
            ->whereNotNull('location')
            ->distinct()
            ->orderBy('location')
            ->pluck('location');

        return view('jobs.index', [
            'jobs' => $paginated,
            'statuses' => $statuses,
            'problems' => $problems,
            'counts' => $counts,
            'tab' => $tab,
            'isCandidate' => $profile !== null,
            'locations' => $locations,
            'types' => JobPostingController::TYPES,
        ]);
    }

    public function show(JobPosting $jobPosting): View
    {
        // Drafts are never public. Closed jobs stay viewable with a notice.
        abort_unless(in_array($jobPosting->status, ['published', 'closed'], true), 404);

        $jobPosting->load('company');

        return view('jobs.show', ['jobPosting' => $jobPosting]);
    }
}
