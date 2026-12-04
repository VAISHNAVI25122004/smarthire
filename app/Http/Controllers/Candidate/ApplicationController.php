<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\JobPosting;
use App\Notifications\NewApplicationReceived;
use App\Services\ApplicationStatusService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $profile = CandidateProfile::firstOrCreate(['user_id' => $request->user()->id]);

        return view('candidate.applications', [
            'applications' => $profile->applications()
                ->with('jobPosting.company', 'interviews')
                ->latest('applied_at')
                ->get(),
        ]);
    }

    public function apply(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        if ($jobPosting->status !== 'published') {
            return back()->with('error', 'This position is closed.');
        }

        $profile = CandidateProfile::firstOrCreate(['user_id' => $request->user()->id]);

        if (! $profile->phone || ! $profile->headline || ! $profile->skills) {
            return back()->with('error', 'Complete your profile (phone, headline and skills) before applying.');
        }

        // Campus eligibility: batch year, branch and CGPA rules set by the recruiter.
        if ($problem = $jobPosting->eligibilityProblem($profile)) {
            return back()->with('error', $problem);
        }

        $resume = $profile->resumes()->where('is_current', true)->first();

        if (! $resume) {
            return back()->with('error', 'Upload a resume before applying.');
        }

        try {
            $application = DB::transaction(function () use ($profile, $jobPosting, $resume) {
                return $profile->applications()->create([
                    'job_posting_id' => $jobPosting->id,
                    'resume_id' => $resume->id,
                    'status' => 'applied',
                    'applied_at' => now(),
                ]);
            });
        } catch (UniqueConstraintViolationException $e) {
            // The unique (job, candidate) index caught a second apply.
            return back()->with('error', 'You have already applied to this job.');
        }

        // Tell the recruiter who posted the job. Queued, so the candidate doesn't wait.
        $jobPosting->creator?->notify(new NewApplicationReceived($application));

        return redirect()->route('candidate.applications.index')
            ->with('success', 'Application submitted.');
    }

    public function withdraw(Request $request, Application $application, ApplicationStatusService $statuses): RedirectResponse
    {
        $profile = CandidateProfile::firstOrCreate(['user_id' => $request->user()->id]);

        abort_unless($application->candidate_profile_id === $profile->id, 403);

        $statuses->transition($application, 'withdrawn', $request->user());

        return back()->with('success', 'Application withdrawn.');
    }
}