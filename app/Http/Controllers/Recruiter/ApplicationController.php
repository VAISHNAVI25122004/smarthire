<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Company;
use App\Models\JobPosting;
use App\Services\ApplicationStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request, JobPosting $jobPosting): View
    {
        abort_unless($jobPosting->company_id === $this->company($request)->id, 403);

        return view('recruiter.applications.index', [
            'jobPosting' => $jobPosting,
            'applications' => $jobPosting->applications()
                ->with('candidateProfile.user', 'resume', 'interviews.scorecards.user')
                ->latest('applied_at')
                ->get(),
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

    private function company(Request $request): Company
    {
        $user = $request->user();

        abort_unless($user->isRecruiter(), 403);
        abort_if($user->company === null, 403, 'No company is linked to this account.');

        return $user->company;
    }
}
