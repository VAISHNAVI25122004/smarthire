<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecruitmentStageTest extends TestCase
{
    use RefreshDatabase;

    /** @return array{recruiter: User, application: Application, job: JobPosting} */
    private function applicationAt(string $status): array
    {
        $company = Company::factory()->create(['status' => 'approved']);
        $recruiter = User::factory()->create(['role' => 'recruiter', 'company_id' => $company->id]);
        $job = JobPosting::factory()->create(['company_id' => $company->id, 'status' => 'published']);
        $candidate = User::factory()->create(['role' => 'candidate']);
        $profile = CandidateProfile::factory()->create(['user_id' => $candidate->id]);

        $application = Application::create([
            'job_posting_id' => $job->id,
            'candidate_profile_id' => $profile->id,
            'status' => $status,
            'applied_at' => now(),
        ]);

        return compact('recruiter', 'application', 'job');
    }

    public function test_recruiter_can_move_an_active_application_to_another_stage_of_the_same_drive(): void
    {
        ['recruiter' => $recruiter, 'application' => $application, 'job' => $job] = $this->applicationAt('applied');
        $target = $job->stages()->where('name', 'Assessment')->firstOrFail();

        $this->actingAs($recruiter)
            ->patch(route('recruiter.applications.move-stage', $application), ['stage_id' => $target->id])
            ->assertSessionHas('success');

        $this->assertSame($target->id, $application->fresh()->recruitment_stage_id);
        $this->assertDatabaseHas('application_stage_histories', [
            'application_id' => $application->id,
            'to_stage_id' => $target->id,
            'changed_by' => $recruiter->id,
        ]);
    }

    public function test_stage_from_another_drive_is_rejected(): void
    {
        ['recruiter' => $recruiter, 'application' => $application] = $this->applicationAt('applied');

        $otherJob = JobPosting::factory()->create(['company_id' => $recruiter->company_id, 'status' => 'published']);
        $foreignStage = $otherJob->stages()->firstOrFail();

        $this->actingAs($recruiter)
            ->patch(route('recruiter.applications.move-stage', $application), ['stage_id' => $foreignStage->id])
            ->assertSessionHasErrors('stage_id');

        $this->assertNull($application->fresh()->recruitment_stage_id);
        $this->assertDatabaseCount('application_stage_histories', 0);
    }

    public function test_withdrawn_application_cannot_be_moved(): void
    {
        ['recruiter' => $recruiter, 'application' => $application, 'job' => $job] = $this->applicationAt('withdrawn');
        $target = $job->stages()->firstOrFail();

        $this->actingAs($recruiter)
            ->patch(route('recruiter.applications.move-stage', $application), ['stage_id' => $target->id])
            ->assertSessionHasErrors('stage_id');

        $this->assertNull($application->fresh()->recruitment_stage_id);
        $this->assertDatabaseCount('application_stage_histories', 0);
    }

    public function test_moving_to_the_stage_the_candidate_is_already_in_is_rejected(): void
    {
        ['recruiter' => $recruiter, 'application' => $application, 'job' => $job] = $this->applicationAt('applied');
        $current = $job->stages()->where('name', 'Interview')->firstOrFail();
        $application->forceFill(['recruitment_stage_id' => $current->id])->save();

        $this->actingAs($recruiter)
            ->patch(route('recruiter.applications.move-stage', $application), ['stage_id' => $current->id])
            ->assertSessionHasErrors('stage_id');

        $this->assertDatabaseCount('application_stage_histories', 0);
    }

    public function test_recruiter_from_another_company_cannot_move_the_application(): void
    {
        ['application' => $application, 'job' => $job] = $this->applicationAt('applied');
        $target = $job->stages()->firstOrFail();

        $otherCompany = Company::factory()->create(['status' => 'approved']);
        $outsider = User::factory()->create(['role' => 'recruiter', 'company_id' => $otherCompany->id]);

        $this->actingAs($outsider)
            ->patch(route('recruiter.applications.move-stage', $application), ['stage_id' => $target->id])
            ->assertForbidden();

        $this->assertNull($application->fresh()->recruitment_stage_id);
    }
}
