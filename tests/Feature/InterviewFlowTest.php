<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\Interview;
use App\Models\JobPosting;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InterviewFlowTest extends TestCase
{
    use RefreshDatabase;

    private function applicationFor(string $status = 'applied'): Application
    {
        $job = JobPosting::factory()->create();
        $profile = CandidateProfile::factory()->create();
        Resume::factory()->create(['candidate_profile_id' => $profile->id]);

        $this->actingAs($profile->user)
            ->post(route('candidate.jobs.apply', $job));

        $application = Application::firstOrFail();
        $application->update(['status' => $status]);

        return $application;
    }

    private function recruiterFor(Application $application): User
    {
        return User::factory()->create([
            'role' => 'recruiter',
            'is_active' => true,
            'company_id' => $application->jobPosting->company_id,
        ]);
    }

    private function roundData(): array
    {
        return [
            'round_name' => 'Technical 1',
            'scheduled_at' => now()->addDays(3)->format('Y-m-d\TH:i'),
            'mode' => 'online',
        ];
    }

    public function test_recruiter_can_schedule_a_round_for_a_shortlisted_candidate(): void
    {
        $application = $this->applicationFor('shortlisted');

        $this->actingAs($this->recruiterFor($application))
            ->post(route('recruiter.applications.interviews.store', $application), $this->roundData())
            ->assertSessionHas('success', 'Interview scheduled.');

        $this->assertDatabaseHas('interviews', [
            'application_id' => $application->id,
            'round_name' => 'Technical 1',
        ]);
        $this->assertDatabaseHas('applications', ['id' => $application->id, 'status' => 'interview']);
    }

    public function test_round_cannot_be_scheduled_for_an_applied_candidate(): void
    {
        $application = $this->applicationFor('applied');

        $this->actingAs($this->recruiterFor($application))
            ->post(route('recruiter.applications.interviews.store', $application), $this->roundData())
            ->assertSessionHasErrors('round_name');

        $this->assertDatabaseCount('interviews', 0);
    }

    public function test_recruiter_from_another_company_cannot_schedule_a_round(): void
    {
        $application = $this->applicationFor('shortlisted');
        $otherRecruiter = User::factory()->create(['role' => 'recruiter', 'is_active' => true]);

        $this->actingAs($otherRecruiter)
            ->post(route('recruiter.applications.interviews.store', $application), $this->roundData())
            ->assertForbidden();

        $this->assertDatabaseCount('interviews', 0);
    }

    public function test_scorecard_is_saved_once_per_interviewer(): void
    {
        $application = $this->applicationFor('interview');
        $recruiter = $this->recruiterFor($application);

        $interview = Interview::create([
            'application_id' => $application->id,
            'round_name' => 'Technical 1',
            'scheduled_at' => now()->addDays(3),
            'mode' => 'online',
            'status' => 'scheduled',
        ]);

        $this->actingAs($recruiter)
            ->post(route('recruiter.interviews.scorecard', $interview), ['rating' => 4, 'recommendation' => 'yes']);

        $this->actingAs($recruiter)
            ->post(route('recruiter.interviews.scorecard', $interview), ['rating' => 5, 'recommendation' => 'strong_yes']);

        $this->assertDatabaseCount('interview_scorecards', 1);
        $this->assertDatabaseHas('interview_scorecards', [
            'interview_id' => $interview->id,
            'rating' => 5,
            'recommendation' => 'strong_yes',
        ]);
    }

    public function test_scorecard_cannot_be_added_to_a_cancelled_interview(): void
    {
        $application = $this->applicationFor('interview');
        $interview = Interview::create([
            'application_id' => $application->id,
            'round_name' => 'Technical 1',
            'scheduled_at' => now()->addDays(3),
            'mode' => 'online',
            'status' => 'cancelled',
        ]);

        $this->actingAs($this->recruiterFor($application))
            ->post(route('recruiter.interviews.scorecard', $interview), ['rating' => 3, 'recommendation' => 'no'])
            ->assertStatus(422);

        $this->assertDatabaseCount('interview_scorecards', 0);
    }
}
