<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResumeDownloadController extends Controller
{
    public function show(Request $request, Resume $resume)
    {
        abort_unless($this->canView($request->user(), $resume), 403);
        abort_unless(Storage::disk('local')->exists($resume->file_path), 404);

        AuditLog::record('resume.downloaded', $resume, [
            'candidate_profile_id' => $resume->candidate_profile_id,
        ]);

        return Storage::disk('local')->download($resume->file_path, $resume->original_name);
    }

    /**
     * Admin: always. Candidate: only their own resume.
     * Recruiter: only if the candidate applied to one of their company's jobs.
     */
    private function canView(User $user, Resume $resume): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isCandidate()) {
            return $user->candidateProfile?->id === $resume->candidate_profile_id;
        }

        if ($user->isRecruiter() && $user->company_id !== null) {
            return Application::where('candidate_profile_id', $resume->candidate_profile_id)
                ->whereHas('jobPosting', fn ($q) => $q->where('company_id', $user->company_id))
                ->exists();
        }

        return false;
    }
}