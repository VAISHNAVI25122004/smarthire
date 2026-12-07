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
}
