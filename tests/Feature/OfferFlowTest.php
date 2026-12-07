<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\JobPosting;
use App\Models\Offer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OfferFlowTest extends TestCase
{
    use RefreshDatabase;

    /** @return array{recruiter: User, candidate: User, application: Application} */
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

        return compact('recruiter', 'candidate', 'application');
    }

    private function openOffer(Application $application, User $recruiter, array $overrides = []): Offer
    {
        return Offer::create($overrides + [
            'application_id' => $application->id,
            'package' => '5 LPA',
            'status' => 'pending',
            'expires_at' => now()->addDay(),
            'created_by' => $recruiter->id,
        ]);
    }

    public function test_recruiter_can_release_an_offer_to_a_selected_candidate(): void
    {
        ['recruiter' => $recruiter, 'application' => $application] = $this->applicationAt('selected');

        $this->actingAs($recruiter)
            ->post(route('recruiter.applications.offer.store', $application), [
                'package' => '6.5 LPA',
                'expires_at' => now()->addDays(3)->format('Y-m-d H:i:s'),
            ])
            ->assertSessionHas('success', 'Offer released.');

        $this->assertSame('offered', $application->fresh()->status);
        $this->assertDatabaseHas('offers', ['application_id' => $application->id, 'status' => 'pending']);
    }

    public function test_offer_cannot_be_released_to_a_shortlisted_candidate(): void
    {
        ['recruiter' => $recruiter, 'application' => $application] = $this->applicationAt('shortlisted');

        $this->actingAs($recruiter)
            ->post(route('recruiter.applications.offer.store', $application), [
                'package' => '6.5 LPA',
                'expires_at' => now()->addDays(3)->format('Y-m-d H:i:s'),
            ])
            ->assertSessionHasErrors('package');

        $this->assertDatabaseCount('offers', 0);
        $this->assertSame('shortlisted', $application->fresh()->status);
    }

    public function test_candidate_can_accept_an_open_offer(): void
    {
        ['recruiter' => $recruiter, 'candidate' => $candidate, 'application' => $application] = $this->applicationAt('offered');
        $this->openOffer($application, $recruiter);

        $this->actingAs($candidate)
            ->patch(route('candidate.applications.offer.respond', $application), ['response' => 'accepted'])
            ->assertSessionHas('success', 'Offer accepted.');

        $this->assertSame('accepted', $application->fresh()->status);
        $this->assertSame('accepted', $application->fresh()->offer->status);
    }

    public function test_another_candidate_cannot_respond_to_the_offer(): void
    {
        ['recruiter' => $recruiter, 'application' => $application] = $this->applicationAt('offered');
        $this->openOffer($application, $recruiter);

        $stranger = User::factory()->create(['role' => 'candidate']);
        CandidateProfile::factory()->create(['user_id' => $stranger->id]);

        $this->actingAs($stranger)
            ->patch(route('candidate.applications.offer.respond', $application), ['response' => 'accepted'])
            ->assertForbidden();

        $this->assertSame('offered', $application->fresh()->status);
    }

    public function test_expired_offer_cannot_be_accepted(): void
    {
        ['recruiter' => $recruiter, 'candidate' => $candidate, 'application' => $application] = $this->applicationAt('offered');
        $this->openOffer($application, $recruiter, ['expires_at' => now()->subHour()]);

        $this->actingAs($candidate)
            ->patch(route('candidate.applications.offer.respond', $application), ['response' => 'accepted'])
            ->assertSessionHasErrors('offer');

        $this->assertSame('offered', $application->fresh()->status);
    }

    public function test_offers_past_their_deadline_expire_automatically(): void
    {
        ['recruiter' => $recruiter, 'application' => $application] = $this->applicationAt('offered');
        $offer = $this->openOffer($application, $recruiter, ['expires_at' => now()->subHour()]);

        $this->artisan('offers:expire')->assertSuccessful();

        $this->assertSame('expired', $offer->fresh()->status);
        $this->assertSame('expired', $application->fresh()->status);
    }

    public function test_recruiter_cannot_set_an_offer_status_from_the_status_dropdown(): void
    {
        ['recruiter' => $recruiter, 'application' => $application] = $this->applicationAt('selected');

        $this->actingAs($recruiter)
            ->patch(route('recruiter.applications.update-status', $application), ['status' => 'offered'])
            ->assertSessionHasErrors('status');

        $this->assertSame('selected', $application->fresh()->status);
    }
}
