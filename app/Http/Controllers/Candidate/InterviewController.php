<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use App\Models\Interview;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InterviewController extends Controller
{
    public function index(Request $request): View
    {
        $profile = CandidateProfile::firstOrCreate(['user_id' => $request->user()->id]);

        $tab = in_array($request->query('tab'), ['completed', 'cancelled'], true) ? $request->query('tab') : 'upcoming';

        $base = Interview::query()
            ->whereHas('application', fn ($q) => $q->where('candidate_profile_id', $profile->id))
            ->with('application.jobPosting.company');

        $upcoming = (clone $base)
            ->where('status', 'scheduled')
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->get();

        $completed = (clone $base)
            ->where('status', 'scheduled')
            ->where('scheduled_at', '<', now())
            ->orderByDesc('scheduled_at')
            ->get();

        $cancelled = (clone $base)
            ->where('status', 'cancelled')
            ->orderByDesc('scheduled_at')
            ->get();

        $interviews = match ($tab) {
            'completed' => $completed,
            'cancelled' => $cancelled,
            default => $upcoming,
        };

        return view('candidate.interviews', [
            'interviews' => $interviews,
            'tab' => $tab,
            'counts' => [
                'upcoming' => $upcoming->count(),
                'completed' => $completed->count(),
                'cancelled' => $cancelled->count(),
            ],
        ]);
    }
}