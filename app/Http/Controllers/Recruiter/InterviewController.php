<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Http\Requests\InterviewRequest;
use App\Http\Requests\ScorecardRequest;
use App\Models\Application;
use App\Models\Interview;
use App\Services\InterviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InterviewController extends Controller
{
    public function store(InterviewRequest $request, Application $application, InterviewService $service): RedirectResponse
    {
        $service->schedule($application, $request->validated(), $request->user());

        // Save the questions picked from this job's bank onto the round just created.
        $questions = $this->selectedQuestions($request, $application);

        if ($questions !== []) {
            Interview::where('application_id', $application->id)
                ->latest('id')
                ->first()
                ?->update(['questions' => $questions]);
        }

        return back()->with('success', 'Interview scheduled.');
    }

    public function scorecard(ScorecardRequest $request, Interview $interview, InterviewService $service): RedirectResponse
    {
        abort_unless($request->user()->can('manage', $interview), 403);
        $service->addScorecard($interview, $request->validated(), $request->user());

        return back()->with('success', 'Scorecard saved.');
    }

    public function reschedule(Request $request, Interview $interview, InterviewService $service): RedirectResponse
    {
        abort_unless($request->user()->can('manage', $interview), 403);
        $data = $request->validate([
            'scheduled_at' => ['required', 'date', 'after:now'],
            'mode' => ['required', 'in:online,onsite'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        $service->reschedule($interview, $data, $request->user());

        return back()->with('success', 'Interview rescheduled.');
    }

    public function cancel(Request $request, Interview $interview, InterviewService $service): RedirectResponse
    {
        abort_unless($request->user()->can('manage', $interview), 403);
        $service->cancel($interview, $request->user());

        return back()->with('success', 'Interview cancelled.');
    }

    /**
     * The question texts the recruiter ticked, limited to this job's question bank.
     *
     * @return list<string>
     */
    private function selectedQuestions(Request $request, Application $application): array
    {
        $ids = collect($request->input('question_ids', []))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->all();

        if ($ids === []) {
            return [];
        }

        return $application->jobPosting->interviewQuestions()
            ->whereIn('id', $ids)
            ->pluck('question')
            ->values()
            ->all();
    }
}