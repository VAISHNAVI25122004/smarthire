<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Http\Requests\InterviewRequest;
use App\Http\Requests\ScorecardRequest;
use App\Models\Application;
use App\Models\Interview;
use App\Services\InterviewService;
use Illuminate\Http\RedirectResponse;

class InterviewController extends Controller
{
    public function store(InterviewRequest $request, Application $application, InterviewService $interviews): RedirectResponse
    {
        $interviews->schedule($application, $request->validated(), $request->user());

        return back()->with('success', 'Interview scheduled.');
    }

    public function scorecard(ScorecardRequest $request, Interview $interview, InterviewService $interviews): RedirectResponse
    {
        $interviews->addScorecard($interview, $request->validated(), $request->user());

        return back()->with('success', 'Scorecard saved.');
    }
}