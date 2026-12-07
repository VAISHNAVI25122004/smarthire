<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    private const STATUSES = ['applied', 'shortlisted', 'interview', 'selected', 'rejected', 'withdrawn'];

    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->isRecruiter() && $user->company_id !== null, 403);

        $counts = Application::query()
            ->whereHas('jobPosting', fn ($q) => $q->where('company_id', $user->company_id))
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $byStatus = collect(self::STATUSES)
            ->mapWithKeys(fn (string $status) => [$status => (int) ($counts[$status] ?? 0)]);

        $drives = JobPosting::where('company_id', $user->company_id)
            ->withCount('applications')
            ->latest()
            ->get(['id', 'title', 'status']);

        return view('recruiter.analytics', compact('byStatus', 'drives'));
    }
}
