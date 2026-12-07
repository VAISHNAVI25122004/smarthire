<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\AuditLog;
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

        if ($jobPosting->application_deadline && $jobPosting->application_deadline->isPast()) {
            return back()->with('error', 'The application deadline for this drive has passed.');
        }

        $profile = CandidateProfile::firstOrCreate(['user_id' => $request->user()->id]);

        if (! $profile->phone || ! $profile->headline || ! $profile->skills) {
            return back()->with('error', 'Complete your profile (phone, headline and skills) before applying.');
        }

        // Campus eligibility: batch year, branch, CGPA, 12th, backlogs and academic gap rules.
        if ($problem = $jobPosting->eligibilityProblem($profile)) {
            return back()->with('error', $problem);
        }

        $resume = $profile->resumes()->where('is_current', true)->first();

        if (! $resume) {
            return back()->with('error', 'Upload a resume before applying.');
        }

        $existing = $profile->applications()->where('job_posting_id', $jobPosting->id)->first();

        // Only one active application per drive. A withdrawn one can be reactivated.
        if ($existing && $existing->status !== 'withdrawn') {
            return back()->with('error', 'You have already applied to this job.');
        }

        // Record exactly what the candidate and the drive looked like at this moment.
        $snapshot = $jobPosting->eligibilitySnapshot($profile);

        try {
            $application = DB::transaction(function () use ($profile, $jobPosting, $resume, $existing, $request, $snapshot) {
                if ($existing) {
                    $from = $existing->status;

                    $existing->update([
                        'status' => 'applied',
                        'resume_id' => $resume->id,
                        'applied_at' => now(),
                        'eligibility_snapshot' => $snapshot,
                    ]);

                    ApplicationStatusHistory::create([
                        'application_id' => $existing->id,
                        'from_status' => $from,
                        'to_status' => 'applied',
                        'changed_by' => $request->user()->id,
                    ]);

                    AuditLog::record('application.reapplied', $existing, [
                        'job_posting_id' => $jobPosting->id,
                    ]);

                    return $existing;
                }

                $created = $profile->applications()->create([
                    'job_posting_id' => $jobPosting->id,
                    'resume_id' => $resume->id,
                    'status' => 'applied',
                    'applied_at' => now(),
                    'eligibility_snapshot' => $snapshot,
                ]);

                AuditLog::record('application.applied', $created, [
                    'job_posting_id' => $jobPosting->id,
                ]);

                return $created;
            });
        } catch (UniqueConstraintViolationException $e) {
            // Two applies at the same moment: the second one is refused.
            return back()->with('error', 'You have already applied to this job.');
        }

        // Tell the recruiter who posted the job. Queued, so the candidate doesn't wait.
        $jobPosting->creator?->notify(new NewApplicationReceived($application));

        return redirect()->route('candidate.applications.index')
            ->with('success', $existing ? 'Application submitted again.' : 'Application submitted.');
    }

    public function withdraw(Request $request, Application $application, ApplicationStatusService $statuses): RedirectResponse
    {
        $profile = CandidateProfile::firstOrCreate(['user_id' => $request->user()->id]);

        abort_unless($application->candidate_profile_id === $profile->id, 403);

        $statuses->transition($application, 'withdrawn', $request->user());

        return back()->with('success', 'Application withdrawn.');
    }
}
