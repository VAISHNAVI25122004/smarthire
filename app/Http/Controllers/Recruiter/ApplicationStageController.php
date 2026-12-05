<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\RecruitmentStage;
use App\Services\ApplicationStageService;
use Illuminate\Http\Request;

class ApplicationStageController extends Controller
{
    public function move(Request $request, Application $application, ApplicationStageService $service)
    {
        $application->loadMissing('jobPosting');
        abort_unless($application->jobPosting->company_id === $request->user()->company_id, 403);

        $data = $request->validate(['stage_id' => ['required', 'integer', 'exists:recruitment_stages,id']]);

        $stage = RecruitmentStage::findOrFail($data['stage_id']);

        $service->move($application, $stage, $request->user());

        return back()->with('success', 'Candidate moved to ' . $stage->name . '.');
    }
}