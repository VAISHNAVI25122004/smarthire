<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Company;
use App\Models\CandidateProfile;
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

        return view('recruiter.dashboard', ['company' => $company]);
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
        return view('candidate.dashboard', [
            'profile' => $request->user()->candidateProfile,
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