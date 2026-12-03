<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\JobPosting;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationFlowTest extends TestCase
{
    use RefreshDatabase;

    private function applyAs(CandidateProfile $profile, JobPosting $job): void
    {
        Resume::factory()->create(['candidate_profile_id' => $profile->id]);

        $this->actingAs($profile->user)
            ->post(route('candidate.jobs.apply', $job));
    }

    private function recruiterFor(JobPosting $job): User
    {
        return User::factory()->create([
            'role' => 'recruiter',
            'is_active' => true,
            'company_id' => $job->company_id,
        ]);
    }

    public function test_candidate_cannot_apply_to_the_same_job_twice(): void
    {
        $job = JobPosting::factory()->create();
        $profile = CandidateProfile::factory()->create();

        $this->applyAs($profile, $job);

        $this->actingAs($profile->user)
            ->post(route('candidate.jobs.apply', $job))
            ->assertSessionHas('error', 'You have already applied to this job.');

        $this->assertDatabaseCount('applications', 1);
    }

    public function test_candidate_can_withdraw_an_application(): void
    {
        $job = JobPosting::factory()->create();
        $profile = CandidateProfile::factory()->create();
        $this->applyAs($profile, $job);

        $application = Application::firstOrFail();

        $this->actingAs($profile->user)
            ->patch(route('candidate.applications.withdraw', $application))
            ->assertSessionHas('success', 'Application withdrawn.');

        $this->assertDatabaseHas('applications', ['id' => $application->id, 'status' => 'withdrawn']);
    }

    public function test_recruiter_moves_applicant_forward_and_history_is_recorded(): void
    {
        $job = JobPosting::factory()->create();
        $profile = CandidateProfile::factory()->create();
        $this->applyAs($profile, $job);

        $application = Application::firstOrFail();

        $this->actingAs($this->recruiterFor($job))
            ->patch(route('recruiter.applications.update-status', $application), ['status' => 'shortlisted'])
            ->assertSessionHas('success', 'Status updated.');

        $this->assertDatabaseHas('applications', ['id' => $application->id, 'status' => 'shortlisted']);
        $this->assertDatabaseCount('application_status_histories', 1);
    }

    public function test_recruiter_from_another_company_cannot_change_status(): void
    {
        $job = JobPosting::factory()->create();
        $profile = CandidateProfile::factory()->create();
        $this->applyAs($profile, $job);

        $application = Application::firstOrFail();
        $otherRecruiter = User::factory()->create(['role' => 'recruiter', 'is_active' => true]);

        $this->actingAs($otherRecruiter)
            ->patch(route('recruiter.applications.update-status', $application), ['status' => 'shortlisted'])
            ->assertForbidden();

        $this->assertDatabaseHas('applications', ['id' => $application->id, 'status' => 'applied']);
    }

    public function test_candidate_cannot_withdraw_another_candidates_application(): void
    {
        $job = JobPosting::factory()->create();
        $profile = CandidateProfile::factory()->create();
        $this->applyAs($profile, $job);

        $application = Application::firstOrFail();
        $stranger = CandidateProfile::factory()->create();

        $this->actingAs($stranger->user)
            ->patch(route('candidate.applications.withdraw', $application))
            ->assertForbidden();

        $this->assertDatabaseHas('applications', ['id' => $application->id, 'status' => 'applied']);
    }
}
