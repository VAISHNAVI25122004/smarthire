<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\InterviewQuestion;
use App\Models\JobPosting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InterviewQuestionController extends Controller
{
    public function index(Request $request, JobPosting $jobPosting): View
    {
        $this->authorizeJob($request, $jobPosting);

        return view('recruiter.questions.index', [
            'jobPosting' => $jobPosting,
            'questions' => $jobPosting->interviewQuestions,
        ]);
    }

    public function store(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        $this->authorizeJob($request, $jobPosting);

        $data = $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'category' => ['nullable', 'string', 'max:30'],
        ]);

        $jobPosting->interviewQuestions()->create([
            'question' => $data['question'],
            'category' => $data['category'] ?? null,
            'position' => ($jobPosting->interviewQuestions()->max('position') ?? 0) + 1,
        ]);

        return back()->with('success', 'Question saved.');
    }

    public function destroy(Request $request, InterviewQuestion $interviewQuestion): RedirectResponse
    {
        $this->authorizeJob($request, $interviewQuestion->jobPosting);

        $interviewQuestion->delete();

        return back()->with('success', 'Question deleted.');
    }

    /** A recruiter can only manage questions for jobs in their own company. */
    private function authorizeJob(Request $request, JobPosting $jobPosting): void
    {
        $user = $request->user();

        abort_unless($user->isRecruiter(), 403);
        abort_unless($user->company !== null && $jobPosting->company_id === $user->company->id, 403);
    }
}