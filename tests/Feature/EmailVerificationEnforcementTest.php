<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmailVerificationEnforcementTest extends TestCase
{
    use RefreshDatabase;

    public function test_unverified_candidate_is_sent_to_verification_notice(): void
    {
        $user = User::factory()->create([
            'role' => 'candidate',
            'is_active' => true,
            'email_verified_at' => null,
        ]);

        $this->actingAs($user)
            ->get(route('candidate.dashboard'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_verified_candidate_can_open_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'candidate',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('candidate.dashboard'))
            ->assertOk();
    }

    public function test_unverified_recruiter_cannot_open_recruiter_area(): void
    {
        $company = Company::factory()->create(['status' => 'approved']);
        $user = User::factory()->create([
            'role' => 'recruiter',
            'is_active' => true,
            'company_id' => $company->id,
            'email_verified_at' => null,
        ]);

        $this->actingAs($user)
            ->get(route('recruiter.dashboard'))
            ->assertRedirect(route('verification.notice'));
    }
}