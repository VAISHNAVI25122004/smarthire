<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\Interview;
use App\Models\JobPosting;
use App\Models\Offer;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** /dashboard: send each user to their own area. */
    public function index(Request $request)
    {
        return match ($request->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'recruiter' => redirect()->route('recruiter.dashboard'),
            'candidate' => redirect()->route('candidate.dashboard'),
            'placement_officer' => redirect()->route('officer.dashboard'),
            default => abort(403),
        };
    }

    public function admin()
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'pendingCompanies' => Company::where('status', 'pending')->count(),
        ]);
    }

    public function recruiter(Request $request)
    {
        $company = $request->user()->company;

        // Recruiters without an approved company cannot use the dashboard yet.
        if (! $company?->isApproved()) {
            return redirect()->route('recruiter.pending');
        }

        $jobIds = JobPosting::where('company_id', $company->id)->pluck('id');

        $applications = Application::whereIn('job_posting_id', $jobIds);

        return view('recruiter.dashboard', [
            'company' => $company,
            'stats' => [
                'live' => JobPosting::where('company_id', $company->id)->where('status', 'published')->count(),
                'drafts' => JobPosting::where('company_id', $company->id)->where('status', 'draft')->count(),
                'to_review' => (clone $applications)->where('status', 'applied')->count(),
                'this_week' => (clone $applications)->where('applied_at', '>=', now()->subDays(7))->count(),
                'open_offers' => Offer::where('status', 'pending')
                    ->whereHas('application', fn ($q) => $q->whereIn('job_posting_id', $jobIds))
                    ->count(),
            ],
            'upcomingInterviews' => Interview::where('status', 'scheduled')
                ->where('scheduled_at', '>=', now())
                ->whereHas('application', fn ($q) => $q->whereIn('job_posting_id', $jobIds))
                ->with('application.candidateProfile.user', 'application.jobPosting')
                ->orderBy('scheduled_at')
                ->take(5)
                ->get(),
            'recentApplications' => (clone $applications)
                ->with('candidateProfile.user', 'jobPosting')
                ->latest('applied_at')
                ->take(5)
                ->get(),
        ]);
    }

    public function pending(Request $request)
    {
        $company = $request->user()->company;

        if ($company?->isApproved()) {
            return redirect()->route('recruiter.dashboard');
        }

        return view('recruiter.pending', ['company' => $company]);
    }

    public function candidate(Request $request)
    {
        $profile = $request->user()->candidateProfile;

        $applications = $profile
            ? $profile->applications()->with('jobPosting.company', 'offer', 'interviews')->get()
            : collect();

        $active = $applications->where('status', '!=', 'withdrawn');

        $upcomingInterviews = $applications
            ->flatMap(fn ($application) => $application->interviews
                ->where('status', 'scheduled')
                ->filter(fn ($interview) => $interview->scheduled_at->isFuture())
                ->map(fn ($interview) => [
                    'interview' => $interview,
                    'job' => $application->jobPosting->title,
                ]))
            ->sortBy(fn ($row) => $row['interview']->scheduled_at)
            ->take(3)
            ->values();

        $openOffers = $applications->filter(fn ($application) => $application->offer?->status === 'pending'
            && $application->offer->expires_at->isFuture());

        // Profile completion: 7 profile fields plus a current resume.
        $fields = ['phone', 'headline', 'skills', 'college_name', 'branch', 'graduation_year', 'cgpa'];
        $filled = $profile ? collect($fields)->filter(fn ($field) => filled($profile->{$field}))->count() : 0;
        $hasResume = $profile && $profile->resumes()->where('is_current', true)->exists();
        $completion = (int) round((($filled + ($hasResume ? 1 : 0)) / (count($fields) + 1)) * 100);

        return view('candidate.dashboard', [
            'completion' => $completion,
            'stats' => [
                'active' => $active->count(),
                'in_progress' => $active->whereIn('status', ['shortlisted', 'interview'])->count(),
                'selected' => $active->whereIn('status', ['selected', 'offered', 'accepted'])->count(),
            ],
            'openOffers' => $openOffers,
            'upcomingInterviews' => $upcomingInterviews,
            'announcements' => Announcement::with('creator')->published()->latest('published_at')->take(3)->get(),
        ]);
    }

    public function placementOfficer()
    {
        return view('officer.dashboard', [
            'unverifiedCount' => CandidateProfile::whereNull('academic_verified_at')->count(),
            'announcementCount' => Announcement::count(),
        ]);
    }
}
