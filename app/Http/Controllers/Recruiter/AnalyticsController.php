<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\JobPosting;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    private const STATUSES = ['applied', 'shortlisted', 'interview', 'selected', 'offered', 'accepted', 'declined', 'expired', 'rejected', 'withdrawn'];

    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->isRecruiter() && $user->company_id !== null, 403);
        $companyId = $user->company_id;

        $applications = Application::query()
            ->whereHas('jobPosting', fn ($q) => $q->where('company_id', $companyId));

        $counts = (clone $applications)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $byStatus = collect(self::STATUSES)
            ->mapWithKeys(fn (string $status) => [$status => (int) ($counts[$status] ?? 0)]);

        $total = $byStatus->except('withdrawn')->sum();

        $acceptedOffers = Offer::with('application')
            ->whereHas('application.jobPosting', fn ($q) => $q->where('company_id', $companyId))
            ->where('status', 'accepted')
            ->get();

        $hired = $acceptedOffers->count();
        $placementRate = $total > 0 ? (int) round($hired / $total * 100) : 0;

        $avgDays = $acceptedOffers->isEmpty()
            ? null
            : (int) round($acceptedOffers->avg(fn (Offer $o) => $o->application->applied_at->diffInDays($o->updated_at)));

        $branchCounts = (clone $applications)
            ->with('candidateProfile:id,branch')
            ->get()
            ->map(fn (Application $a) => $a->candidateProfile?->branch ?: 'Not specified')
            ->countBy()
            ->sortDesc()
            ->take(6);

        $months = collect(range(5, 0))->map(fn (int $i) => now()->startOfMonth()->subMonths($i));

        $applicationsPerMonth = $months->map(fn ($m) => (clone $applications)
            ->where('status', '!=', 'withdrawn')
            ->whereBetween('applied_at', [$m, $m->copy()->endOfMonth()])
            ->count());
            
        $hiresPerMonth = $months->map(fn ($m) => $acceptedOffers
            ->filter(fn (Offer $o) => $o->updated_at->between($m, $m->copy()->endOfMonth()))
            ->count());

        $skills = JobPosting::where('company_id', $companyId)
            ->whereNotNull('required_skills')
            ->pluck('required_skills')
            ->flatten()
            ->filter(fn ($skill) => trim((string) $skill) !== '')
            ->countBy()
            ->sortDesc()
            ->take(5);

        return view('recruiter.analytics', [
            'byStatus' => $byStatus,
            'total' => $total,
            'hired' => $hired,
            'placementRate' => $placementRate,
            'avgDays' => $avgDays,
            'branchCounts' => $branchCounts,
            'monthLabels' => $months->map(fn ($m) => $m->format('M'))->values(),
            'applicationsPerMonth' => $applicationsPerMonth->values(),
            'hiresPerMonth' => $hiresPerMonth->values(),
            'skills' => $skills,
        ]);
    }
}