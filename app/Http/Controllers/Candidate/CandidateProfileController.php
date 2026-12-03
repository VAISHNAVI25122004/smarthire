<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\CandidateProfileRequest;
use App\Models\CandidateProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CandidateProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('candidate.profile', [
            'profile' => $this->profileFor($request),
        ]);
    }

    public function update(CandidateProfileRequest $request): RedirectResponse
    {
        $this->profileFor($request)->update($request->validated());

        return redirect()->route('candidate.profile.edit')
            ->with('success', 'Profile saved.');
    }

    /** Registration already creates a profile; this is a safety net. */
    private function profileFor(Request $request): CandidateProfile
    {
        return CandidateProfile::firstOrCreate(['user_id' => $request->user()->id]);
    }
}
