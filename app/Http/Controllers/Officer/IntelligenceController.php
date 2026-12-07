<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\Offer;

class IntelligenceController extends Controller
{
    public function index()
    {
        // Verified candidates per branch.
        $verified = CandidateProfile::whereNotNull('academic_verified_at')
            ->selectRaw('branch, count(*) as total')
            ->groupBy('branch')
            ->pluck('total', 'branch');

        // Verified candidates per branch who were selected, offered or accepted.
        $placed = Application::join('candidate_profiles', 'applications.candidate_profile_id', '=', 'candidate_profiles.id')
            ->whereNotNull('candidate_profiles.academic_verified_at')
            ->whereIn('applications.status', ['selected', 'offered', 'accepted'])
            ->selectRaw('candidate_profiles.branch, count(distinct candidate_profiles.id) as placed')
            ->groupBy('candidate_profiles.branch')
            ->pluck('placed', 'branch');

        $branches = $verified->keys()->sort()->values()->map(function (string $branch) use ($verified, $placed) {
            $total = (int) $verified[$branch];
            $done = (int) ($placed[$branch] ?? 0);

            return [
                'branch' => $branch,
                'verified' => $total,
                'placed' => $done,
                'rate' => $total > 0 ? round($done / $total * 100) : 0,
            ];
        });

        // Hiring by company.
        $companies = Company::query()
            ->leftJoin('job_postings', 'job_postings.company_id', '=', 'companies.id')
            ->leftJoin('applications', 'applications.job_posting_id', '=', 'job_postings.id')
            ->selectRaw("
                companies.name,
                count(applications.id) as applications,
                sum(case when applications.status in ('shortlisted','interview','selected','offered','accepted') then 1 else 0 end) as shortlisted,
                sum(case when applications.status in ('offered','accepted') then 1 else 0 end) as offers
            ")
            ->groupBy('companies.id', 'companies.name')
            ->orderByDesc('applications')
            ->get();

        // Offer summary.
        $offers = Offer::selectRaw('status, count(*) as total, avg(package) as avg_package')
            ->groupBy('status')
            ->get();

        return view('officer.intelligence', compact('branches', 'companies', 'offers'));
    }
}
