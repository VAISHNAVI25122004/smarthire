<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\JobPosting;
use App\Models\User;
use App\Services\InterviewService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PolicyAccessTest extends TestCase
{
    use RefreshDatabase;

    /** @return array{recruiter: User, outsider: User, application: Application} */
    private function applicationAt(string $status): array
    {
        $company = Company::factory()->create(['status' => 'approved']);
        $recruiter = User::factory()->create(['role' => 'recruiter', 'company_id' => $company->id]);
        $job = JobPosting::factory()->create(['company_id' => $company->id, 'status' => 'published']);

        $otherCompany = Company::factory()->create(['status' => 'approved']);
        $outsider = User::factory()->create(['role' => 'recruiter', 'company_id' => $otherCompany->id]);

        $candidate = User::factory()->create(['role' => 'candidate']);
        $profile = CandidateProfile::factory()->create(['user_id' => $candidate->id]);

        $application = Application::create([
            'job_posting_id' => $job->id,
            'candidate_profile_id' => $profile->id,
            'status' => $status,
            'applied_at' => now(),
        ]);

        return compact('recruiter', 'outsider', 'application');
    }

    public function test_recruiter_from_another_company_cannot_release_an_offer(): void
    {
        ['outsider' => $outsider, 'application' => $application] = $this->applicationAt('selected');

        $this->actingAs($outsider)
            ->post(route('recruiter.applications.offer.store', $application), [
                'package' => '6.5 LPA',
                'expires_at' => now()->addDays(3)->format('Y-m-d H:i:s'),
            ])
            ->assertForbidden();

        $this->assertSame('selected', $application->fresh()->status);
        $this->assertDatabaseCount('offers', 0);
    }

    public function test_recruiter_from_another_company_cannot_reschedule_an_interview(): void
    {
        ['recruiter' => $recruiter, 'outsider' => $outsider, 'application' => $application] = $this->applicationAt('shortlisted');

        $interview = app(InterviewService::class)->schedule($application, [
            'round_name' => 'Technical 1',
            'scheduled_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'mode' => 'online',
            'location' => null,
        ], $recruiter);

        $this->actingAs($outsider)
            ->patch(route('recruiter.interviews.reschedule', $interview), [
                'scheduled_at' => now()->addDays(4)->format('Y-m-d H:i:s'),
                'mode' => 'online',
            ])
            ->assertForbidden();
    }
}
