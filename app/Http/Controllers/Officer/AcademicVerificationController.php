<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CandidateProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AcademicVerificationController extends Controller
{
    public function index(): View
    {
        return view('officer.verifications.index', [
            'profiles' => CandidateProfile::with('user')->latest('updated_at')->paginate(20),
        ]);
    }

    public function verify(Request $request, CandidateProfile $profile): RedirectResponse
    {
        if (! $profile->college_name || ! $profile->branch || ! $profile->graduation_year || $profile->cgpa === null) {
            return back()->with('error', 'The candidate has not filled in college, branch, graduation year and CGPA yet.');
        }

        $profile->update([
            'academic_verified_at' => now(),
            'academic_verified_by' => $request->user()->id,
        ]);

        AuditLog::record('academics.verified', $profile, []);

        return back()->with('success', 'Academic record verified.');
    }

    public function unverify(Request $request, CandidateProfile $profile): RedirectResponse
    {
        $profile->update([
            'academic_verified_at' => null,
            'academic_verified_by' => null,
        ]);

        AuditLog::record('academics.unverified', $profile, []);

        return back()->with('success', 'Verification removed.');
    }
}
