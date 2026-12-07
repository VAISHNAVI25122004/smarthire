<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessRulesTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role, bool $active = true): User
    {
        $companyId = $role === 'recruiter'
            ? Company::factory()->create()->id
            : null;

        return User::factory()->create([
            'role' => $role,
            'is_active' => $active,
            'company_id' => $companyId,
        ]);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get('/recruiter/job-postings')->assertRedirect(route('login'));
    }

    public function test_each_role_lands_on_an_open_dashboard(): void
    {
        foreach (['candidate', 'recruiter', 'placement_officer'] as $role) {
            $this->actingAs($this->userWithRole($role))
                ->followingRedirects()
                ->get(route('dashboard'))
                ->assertOk();
        }
    }

    public function test_candidate_cannot_open_recruiter_pages(): void
    {
        $this->actingAs($this->userWithRole('candidate'))
            ->get('/recruiter/job-postings')
            ->assertForbidden();
    }

    public function test_placement_officer_cannot_open_recruiter_pages(): void
    {
        $this->actingAs($this->userWithRole('placement_officer'))
            ->get('/recruiter/job-postings')
            ->assertForbidden();
    }

    public function test_recruiter_can_open_recruiter_pages(): void
    {
        $this->actingAs($this->userWithRole('recruiter'))
            ->get('/recruiter/job-postings')
            ->assertOk();
    }

    public function test_inactive_recruiter_is_blocked(): void
    {
        $this->actingAs($this->userWithRole('recruiter', false))
            ->get('/recruiter/job-postings')
            ->assertForbidden();
    }
}
