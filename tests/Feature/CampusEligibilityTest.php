<?php

namespace Tests\Feature;

use App\Models\CandidateProfile;
use App\Models\JobPosting;
use App\Models\Resume;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CampusEligibilityTest extends TestCase
{
    use RefreshDatabase;

    private function candidateWithResume(array $profileAttributes = []): CandidateProfile
    {
        $profile = CandidateProfile::factory()->create($profileAttributes);
        Resume::factory()->create(['candidate_profile_id' => $profile->id]);

        return $profile;
    }

    public function test_student_from_wrong_batch_cannot_apply(): void
    {
        $job = JobPosting::factory()->create(['eligible_batch_year' => 2027]);
        $profile = $this->candidateWithResume(['graduation_year' => 2026]);

        $this->actingAs($profile->user)
            ->post(route('candidate.jobs.apply', $job))
            ->assertSessionHas('error', 'This drive is only open to the 2027 batch.');

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_student_from_wrong_branch_cannot_apply(): void
    {
        $job = JobPosting::factory()->create(['eligible_branch' => 'Electronics']);
        $profile = $this->candidateWithResume(['branch' => 'Computer Science']);

        $this->actingAs($profile->user)
            ->post(route('candidate.jobs.apply', $job))
            ->assertSessionHas('error', 'This drive is only open to Electronics students.');

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_student_below_minimum_cgpa_cannot_apply(): void
    {
        $job = JobPosting::factory()->create(['min_cgpa' => 7.50]);
        $profile = $this->candidateWithResume(['cgpa' => 6.20]);

        $this->actingAs($profile->user)
            ->post(route('candidate.jobs.apply', $job))
            ->assertSessionHas('error', 'This drive requires a minimum CGPA of 7.50.');

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_student_who_meets_all_rules_can_apply(): void
    {
        $job = JobPosting::factory()->create([
            'eligible_batch_year' => 2027,
            'eligible_branch' => 'Computer Science',
            'min_cgpa' => 7.50,
        ]);
        $profile = $this->candidateWithResume([
            'graduation_year' => 2027,
            'branch' => 'Computer Science',
            'cgpa' => 8.00,
        ]);

        $this->actingAs($profile->user)
            ->post(route('candidate.jobs.apply', $job))
            ->assertRedirect(route('candidate.applications.index'));

        $this->assertDatabaseCount('applications', 1);
    }

    public function test_job_without_rules_accepts_any_student(): void
    {
        $job = JobPosting::factory()->create();
        $profile = $this->candidateWithResume([
            'graduation_year' => 2019,
            'branch' => 'Mechanical',
            'cgpa' => 5.00,
        ]);

        $this->actingAs($profile->user)
            ->post(route('candidate.jobs.apply', $job))
            ->assertRedirect(route('candidate.applications.index'));

        $this->assertDatabaseCount('applications', 1);
    }

    public function test_job_page_shows_the_reason_a_student_is_not_eligible(): void
    {
        $job = JobPosting::factory()->create(['eligible_batch_year' => 2027]);
        $profile = $this->candidateWithResume(['graduation_year' => 2026]);

        $this->actingAs($profile->user)
            ->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee('This drive is only open to the 2027 batch.');
    }
}
