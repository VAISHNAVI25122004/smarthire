<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Interview;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InterviewScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->isRecruiter() && $user->company, 403);

        $companyId = $user->company->id;

        $base = Interview::with(['application.candidateProfile.user', 'application.jobPosting', 'scorecards'])
            ->whereHas('application.jobPosting', fn ($q) => $q->where('company_id', $companyId));

        $upcoming = (clone $base)
            ->where('status', 'scheduled')
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->get();

        $awaitingScorecards = (clone $base)
            ->where('status', 'scheduled')
            ->where('scheduled_at', '<', now())
            ->whereDoesntHave('scorecards')
            ->orderBy('scheduled_at')
            ->get();

        $cancelled = (clone $base)
            ->where('status', 'cancelled')
            ->latest('scheduled_at')
            ->limit(20)
            ->get();

        return view('recruiter.interviews.index', compact('upcoming', 'awaitingScorecards', 'cancelled'));
    }
}