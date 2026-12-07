<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\JobPosting;
use App\Models\RecruitmentStage;
use Illuminate\Http\Request;

class RecruitmentStageController extends Controller
{
    public function index(Request $request, JobPosting $jobPosting)
    {
        $this->ensureOwnsDrive($request, $jobPosting);

        return view('recruiter.stages.index', [
            'jobPosting' => $jobPosting,
            'stages' => $jobPosting->stages()->get(),
        ]);
    }

    public function store(Request $request, JobPosting $jobPosting)
    {
        $this->ensureOwnsDrive($request, $jobPosting);

        $data = $request->validate(['name' => ['required', 'string', 'max:60']]);

        $position = (int) $jobPosting->stages()->max('position') + 1;

        $stage = $jobPosting->stages()->create(['name' => $data['name'], 'position' => $position]);

        AuditLog::record('recruitment_stage.created', $stage, ['drive' => $jobPosting->id]);

        return back()->with('success', 'Stage added.');
    }

    public function update(Request $request, RecruitmentStage $stage)
    {
        $this->ensureOwnsDrive($request, $stage->jobPosting);

        $data = $request->validate(['name' => ['required', 'string', 'max:60']]);

        $stage->update(['name' => $data['name']]);

        return back()->with('success', 'Stage renamed.');
    }

    public function destroy(Request $request, RecruitmentStage $stage)
    {
        $this->ensureOwnsDrive($request, $stage->jobPosting);

        if (Application::where('recruitment_stage_id', $stage->id)->exists()) {
            return back()->with('error', 'This stage has candidates in it, so it cannot be removed.');
        }

        $stage->delete();

        return back()->with('success', 'Stage removed.');
    }

    private function ensureOwnsDrive(Request $request, JobPosting $jobPosting): void
    {
        abort_unless($jobPosting->company_id === $request->user()->company_id, 403);
    }
}
