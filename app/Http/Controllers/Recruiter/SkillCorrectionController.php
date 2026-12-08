<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use App\Services\ResumeSkillService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SkillCorrectionController extends Controller
{
    public function store(Request $request, Resume $resume, ResumeSkillService $skills): RedirectResponse
    {
        // The policy allows this only for recruiters whose company has a job the candidate applied to.
        abort_unless($request->user()->can('view', $resume), 403);

        $data = $request->validate([
            'skill' => ['required', 'string', 'max:100'],
            'action' => ['required', 'in:remove,keep,add'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $skills->record($resume, $request->user(), $data['skill'], $data['action'], $data['reason']);

        return back()->with('success', 'Skill list updated.');
    }
}