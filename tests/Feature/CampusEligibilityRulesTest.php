<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\JobPosting;
use App\Models\Resume;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CampusEligibilityRulesTest extends TestCase
{
    use RefreshDatabase;

    private function candidateWithResume(array $profileAttributes = []): CandidateProfile
    {
        $profile = CandidateProfile::factory()->create($profileAttributes);
        Resume::factory()->create(['candidate_profile_id' => $profile->id]);

        return $profile;
    }

    public function test_any_listed_branch_can_apply_to_a_multi_branch_drive(): void
    {
        $job = JobPosting::factory()->create(['eligible_branches' => ['Electronics', 'Electrical']]);
        $profile = $this->candidateWithResume(['branch' => 'Electrical']);

        $this->actingAs($profile->user)
            ->post(route('candidate.jobs.apply', $job))
            ->assertRedirect(route('candidate.applications.index'));

        $this->assertDatabaseCount('applications', 1);
    }

    public function test_unlisted_branch_cannot_apply_to_a_multi_branch_drive(): void
    {
        $job = JobPosting::factory()->create(['eligible_branches' => ['Electronics', 'Electrical']]);
        $profile = $this->candidateWithResume(['branch' => 'Computer Science']);

        $this->actingAs($profile->user)
            ->post(route('candidate.jobs.apply', $job))
            ->assertSessionHas('error', 'This drive is only open to Electronics, Electrical students.');

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_student_with_backlogs_above_limit_cannot_apply(): void
    {
        $job = JobPosting::factory()->create(['max_backlogs' => 0]);
        $profile = $this->candidateWithResume(['backlogs' => 1]);

        $this->actingAs($profile->user)
            ->post(route('candidate.jobs.apply', $job))
            ->assertSessionHas('error', 'This drive allows at most 0 active backlog(s).');

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_student_below_minimum_12th_percentage_cannot_apply(): void
    {
        $job = JobPosting::factory()->create(['min_twelfth_percentage' => 75]);
        $profile = $this->candidateWithResume(['twelfth_percentage' => 60]);

        $this->actingAs($profile->user)
            ->post(route('candidate.jobs.apply', $job))
            ->assertSessionHas('error', 'This drive requires at least 75.00% in 12th standard.');

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_student_with_academic_gap_above_limit_cannot_apply(): void
    {
        $job = JobPosting::factory()->create(['max_academic_gap_years' => 1]);
        $profile = $this->candidateWithResume(['academic_gap_years' => 2]);

        $this->actingAs($profile->user)
            ->post(route('candidate.jobs.apply', $job))
            ->assertSessionHas('error', 'This drive allows an academic gap of at most 1 year(s).');

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_application_stores_an_eligibility_snapshot(): void
    {
        $job = JobPosting::factory()->create([
            'eligible_branches' => ['Computer Science'],
            'min_cgpa' => 7.00,
        ]);
        $profile = $this->candidateWithResume([
            'branch' => 'Computer Science',
            'cgpa' => 8.10,
            'backlogs' => 0,
        ]);

        $this->actingAs($profile->user)
            ->post(route('candidate.jobs.apply', $job));

        $application = Application::firstOrFail();

        $this->assertSame('Computer Science', $application->eligibility_snapshot['candidate']['branch']);
        $this->assertSame(['Computer Science'], $application->eligibility_snapshot['rules']['branches']);
        $this->assertSame('7.00', $application->eligibility_snapshot['rules']['min_cgpa']);
    }
}
