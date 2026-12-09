<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Http\Requests\JobPostingRequest;
use App\Models\Company;
use App\Models\JobPosting;
use App\Models\ScreeningQuestion;
use App\Services\JobPostingStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Application;

class JobPostingController extends Controller
{
    public const TYPES = [
        'full_time' => 'Full time',
        'part_time' => 'Part time',
        'contract' => 'Contract',
        'internship' => 'Internship',
    ];

    public function __construct(private JobPostingStatusService $statuses) {}

    public function index(Request $request): View
    {
        $company = $this->company($request);
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $base = JobPosting::where('company_id', $company->id);

        $counts = [
            'all' => (clone $base)->count(),
            'published' => (clone $base)->where('status', 'published')->count(),
            'draft' => (clone $base)->where('status', 'draft')->count(),
            'closed' => (clone $base)->where('status', 'closed')->count(),
        ];

        $jobs = (clone $base)
            ->select('job_postings.*')
            ->when(in_array($status, ['draft', 'published', 'closed'], true), fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where('title', 'like', '%'.$search.'%'))
            ->addSelect([
                'applicants_count' => Application::selectRaw('count(*)')
                    ->whereColumn('job_posting_id', 'job_postings.id'),
            ])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('recruiter.job-postings.index', [
            'jobs' => $jobs,
            'company' => $company,
            'counts' => $counts,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->blockUnlessApproved($request)) {
            return $redirect;
        }

        return view('recruiter.job-postings.form', [
            'jobPosting' => null,
            'types' => self::TYPES,
        ]);
    }

    public function store(JobPostingRequest $request): RedirectResponse
    {
        if ($redirect = $this->blockUnlessApproved($request)) {
            return $redirect;
        }

        $company = $this->company($request);

        $jobPosting = $company->jobPostings()->create($this->jobData($request) + [
            'created_by' => $request->user()->id,
            'status' => 'draft',
        ]);

        $this->syncQuestions($jobPosting, $request);

        return redirect()->route('recruiter.job-postings.index')
            ->with('success', 'Job saved as a draft.');
    }

    public function edit(Request $request, JobPosting $jobPosting): View
    {
        $this->authorizeJob($request, $jobPosting);
        $this->abortIfClosed($jobPosting);

        return view('recruiter.job-postings.form', [
            'jobPosting' => $jobPosting,
            'types' => self::TYPES,
        ]);
    }

    public function update(JobPostingRequest $request, JobPosting $jobPosting): RedirectResponse
    {
        $this->authorizeJob($request, $jobPosting);
        $this->abortIfClosed($jobPosting);

        $jobPosting->update($this->jobData($request));
        $this->syncQuestions($jobPosting, $request);

        return redirect()->route('recruiter.job-postings.index')
            ->with('success', 'Job updated.');
    }

    public function publish(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        $this->authorizeJob($request, $jobPosting);

        if ($redirect = $this->blockUnlessApproved($request)) {
            return $redirect;
        }

        $this->statuses->transition($jobPosting, 'published', $request->user());

        return back()->with('success', 'Job published.');
    }

    public function close(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        $this->authorizeJob($request, $jobPosting);

        $this->statuses->transition($jobPosting, 'closed', $request->user());

        return back()->with('success', 'Job closed.');
    }

    /**
     * The validated job details, with the text fields cleaned up.
     */
    private function jobData(Request $request): array
    {
        $skills = collect(explode(',', (string) $request->input('required_skills', '')))
            ->map(fn (string $skill) => trim($skill))
            ->filter(fn (string $skill) => $skill !== '')
            ->map(fn (string $skill) => mb_substr($skill, 0, 100))
            ->unique(fn (string $skill) => mb_strtolower($skill))
            ->take(30)
            ->values()
            ->all();

        $lpa = $request->input('package_lpa');
        $experience = $request->input('min_experience_years');
        $selection = trim((string) $request->input('selection_process', ''));
        $benefits = trim((string) $request->input('benefits', ''));

        return $request->validated() + [
            'required_skills' => $skills !== [] ? $skills : null,
            'package_lpa' => is_numeric($lpa) ? round(max(0, min((float) $lpa, 9999.99)), 2) : null,
            'min_experience_years' => is_numeric($experience) ? round(max(0, min((float) $experience, 99.9)), 1) : null,
            'selection_process' => $selection !== '' ? mb_substr($selection, 0, 5000) : null,
            'benefits' => $benefits !== '' ? mb_substr($benefits, 0, 5000) : null,
        ];
    }

    /**
     * Replaces the job's screening questions with the rows from the form.
     * Blank rows are skipped. At most 10 questions are kept.
     */
    private function syncQuestions(JobPosting $jobPosting, Request $request): void
    {
        $rows = collect($request->input('questions', []))
            ->filter(fn ($row) => is_array($row) && trim((string) ($row['question'] ?? '')) !== '')
            ->take(10)
            ->values();

        $jobPosting->screeningQuestions()->delete();

        foreach ($rows as $index => $row) {
            $type = array_key_exists($row['type'] ?? '', ScreeningQuestion::TYPES) ? $row['type'] : 'yes_no';

            $options = $type === 'choice'
                ? collect(explode(',', (string) ($row['options'] ?? '')))
                    ->map(fn (string $option) => trim($option))
                    ->filter(fn (string $option) => $option !== '')
                    ->map(fn (string $option) => mb_substr($option, 0, 100))
                    ->unique(fn (string $option) => mb_strtolower($option))
                    ->take(20)
                    ->values()
                    ->all()
                : null;

            // A dropdown with no options can't be answered, so it becomes a short answer.
            if ($type === 'choice' && $options === []) {
                $type = 'text';
                $options = null;
            }

            $jobPosting->screeningQuestions()->create([
                'question' => mb_substr(trim($row['question']), 0, 300),
                'type' => $type,
                'options' => $options,
                'is_required' => ! empty($row['required']),
                'position' => $index + 1,
            ]);
        }
    }

    /** The recruiter's own company. Aborts with 403 for anyone else. */
    private function company(Request $request): Company
    {
        $user = $request->user();

        abort_unless($user->isRecruiter(), 403);

        abort_if($user->company === null, 403, 'No company is linked to this account.');

        return $user->company;
    }

    /** A recruiter can only touch jobs that belong to their company. */
    private function authorizeJob(Request $request, JobPosting $jobPosting): void
    {
        abort_unless($jobPosting->company_id === $this->company($request)->id, 403);
    }

    private function abortIfClosed(JobPosting $jobPosting): void
    {
        abort_if($jobPosting->status === 'closed', 403, 'Closed jobs cannot be edited.');
    }

    /** Pending or rejected companies cannot create or publish jobs. */
    private function blockUnlessApproved(Request $request): ?RedirectResponse
    {
        if ($this->company($request)->isApproved()) {
            return null;
        }

        return redirect()->route('recruiter.pending')
            ->with('error', 'Your company must be approved before you can create or publish jobs.');
    }
}