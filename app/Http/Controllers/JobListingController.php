<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Recruiter\JobPostingController;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobListingController extends Controller
{
    public function index(Request $request): View
    {
        $jobs = JobPosting::query()
            ->published()
            ->with('company')
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->string('q').'%'))
            ->inLocation($request->string('location')->toString() ?: null)
            ->ofType($request->string('type')->toString() ?: null)
            ->latest('published_at')
            ->paginate(15)
            ->withQueryString();

        $locations = JobPosting::published()
            ->whereNotNull('location')
            ->distinct()
            ->orderBy('location')
            ->pluck('location');

        return view('jobs.index', [
            'jobs' => $jobs,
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
