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
use App\Services\JobMatchService;


class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $profile = CandidateProfile::firstOrCreate(['user_id' => $request->user()->id]);

        $filters = $request->validate([
            'status' => ['nullable', 'string', 'max:30'],
            'job' => ['nullable', 'integer'],
        ]);

        $applications = $profile->applications()
            ->with('jobPosting.company', 'interviews', 'offer', 'recruitmentStage')
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['job'] ?? null, fn ($q, $job) => $q->where('job_posting_id', $job))
            ->latest('applied_at')
            ->get();

        $currentResume = $profile->resumes()->where('is_current', true)->first();
        $matcher = app(JobMatchService::class);

        foreach ($applications as $application) {
            $match = $currentResume ? $matcher->compare($application->jobPosting, $currentResume) : null;
            $application->match_percent = $match['percent'] ?? null;
        }

        $jobOptions = $profile->applications()
            ->with('jobPosting:id,title')
            ->get()
            ->pluck('jobPosting')
            ->filter()
            ->unique('id')
            ->sortBy('title')
            ->values();

        return view('candidate.applications', [
            'applications' => $applications,
            'filters' => $filters,
            'jobOptions' => $jobOptions,
            'statusOptions' => ['applied', 'shortlisted', 'interview', 'selected', 'offered', 'accepted', 'declined', 'expired', 'rejected', 'withdrawn'],
        ]);
    }

        /**
     * Everything that happened to the candidate's applications, in date order.
     */
    public function timeline(Request $request): View
    {
        $profile = CandidateProfile::firstOrCreate(['user_id' => $request->user()->id]);

        $applications = $profile->applications()
            ->with('jobPosting', 'statusHistories', 'interviews', 'offer')
            ->get();

        $events = collect();

        foreach ($applications as $application) {
            $job = $application->jobPosting?->title ?? 'Job';

            if ($application->applied_at) {
                $events->push(['at' => $application->applied_at, 'job' => $job, 'text' => 'Applied']);
            }

            foreach ($application->statusHistories as $history) {
                $from = $history->from_status ? ucfirst($history->from_status) : 'New';

                $events->push([
                    'at' => $history->created_at,
                    'job' => $job,
                    'text' => "Status changed from {$from} to ".ucfirst($history->to_status),
                ]);
            }

            foreach ($application->interviews as $interview) {
                $events->push([
                    'at' => $interview->scheduled_at,
                    'job' => $job,
                    'text' => "Interview: {$interview->round_name} ({$interview->mode}), {$interview->status}",
                ]);
            }

            if ($application->offer) {
                $events->push([
                    'at' => $application->offer->created_at,
                    'job' => $job,
                    'text' => "Offer: {$application->offer->package}, {$application->offer->status}",
                ]);
            }
        }

        $events = $events
            ->filter(fn (array $event) => $event['at'] !== null)
            ->sortBy('at')
            ->values();

        return view('candidate.timeline', ['events' => $events]);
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

        // The recruiter's screening questions must be answered before applying.
        $screening = $this->collectAnswers($request, $jobPosting);

        if ($screening['errors'] !== []) {
            return back()->withInput()->with('error', implode(' ', $screening['errors']));
        }

        $existing = $profile->applications()->where('job_posting_id', $jobPosting->id)->first();

        // Only one active application per drive. A withdrawn one can be reactivated.
        if ($existing && $existing->status !== 'withdrawn') {
            return back()->with('error', 'You have already applied to this job.');
        }

        // Record exactly what the candidate and the drive looked like at this moment.
        $snapshot = $jobPosting->eligibilitySnapshot($profile);
        $answers = $screening['answers'];

        try {
            $application = DB::transaction(function () use ($profile, $jobPosting, $resume, $existing, $request, $snapshot, $answers) {
                if ($existing) {
                    $from = $existing->status;

                    $existing->update([
                        'status' => 'applied',
                        'resume_id' => $resume->id,
                        'applied_at' => now(),
                        'eligibility_snapshot' => $snapshot,
                        'screening_answers' => $answers,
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
                    'screening_answers' => $answers,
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

        /**
     * Checks the candidate's answers to the drive's screening questions.
     * Returns the list of problems and, when there are none, the answers to save.
     *
     * @return array{errors: list<string>, answers: array<int, array{question: string, type: string, answer: string}>}
     */
    private function collectAnswers(Request $request, JobPosting $jobPosting): array
    {
        $input = $request->input('answers', []);
        $input = is_array($input) ? $input : [];

        $errors = [];
        $answers = [];

        foreach ($jobPosting->screeningQuestions as $question) {
            $raw = trim((string) ($input[$question->id] ?? ''));

            if ($raw === '') {
                if ($question->is_required) {
                    $errors[] = "Please answer: {$question->question}";
                }

                continue;
            }

            $valid = match ($question->type) {
                'yes_no' => in_array(strtolower($raw), ['yes', 'no'], true),
                'number' => is_numeric($raw) && (float) $raw >= 0 && (float) $raw <= 99.9,
                'choice' => in_array($raw, $question->options ?? [], true),
                default => mb_strlen($raw) <= 500,
            };

            if (! $valid) {
                $errors[] = "Check your answer to: {$question->question}";

                continue;
            }

            $answers[$question->id] = [
                'question' => $question->question,
                'type' => $question->type,
                'answer' => $question->type === 'yes_no' ? strtolower($raw) : $raw,
            ];
        }

        return ['errors' => $errors, 'answers' => $answers];
    }
}