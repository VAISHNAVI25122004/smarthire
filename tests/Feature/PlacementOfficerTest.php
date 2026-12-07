<?php

namespace Tests\Feature;

use App\Models\CandidateProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlacementOfficerTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        return User::factory()->create(['role' => $role, 'is_active' => true]);
    }

    private function completeProfile(): CandidateProfile
    {
        return CandidateProfile::factory()->create([
            'college_name' => 'Test College',
            'branch' => 'Computer Science',
            'graduation_year' => 2027,
            'cgpa' => 8.00,
        ]);
    }

    public function test_officer_can_verify_a_complete_academic_record(): void
    {
        $profile = $this->completeProfile();

        $this->actingAs($this->userWithRole('placement_officer'))
            ->patch(route('officer.verifications.verify', $profile))
            ->assertSessionHas('success', 'Academic record verified.');

        $this->assertNotNull($profile->fresh()->academic_verified_at);
    }

    public function test_incomplete_academic_record_cannot_be_verified(): void
    {
        $profile = CandidateProfile::factory()->create([
            'college_name' => null,
            'branch' => null,
            'graduation_year' => null,
            'cgpa' => null,
        ]);

        $this->actingAs($this->userWithRole('placement_officer'))
            ->patch(route('officer.verifications.verify', $profile))
            ->assertSessionHas('error');

        $this->assertNull($profile->fresh()->academic_verified_at);
    }

    public function test_candidate_cannot_open_the_verification_page(): void
    {
        $this->actingAs($this->userWithRole('candidate'))
            ->get(route('officer.verifications.index'))
            ->assertForbidden();
    }

    public function test_recruiter_cannot_open_the_officer_dashboard(): void
    {
        $this->actingAs($this->userWithRole('recruiter'))
            ->get(route('officer.dashboard'))
            ->assertForbidden();
    }

    public function test_announcement_from_officer_is_shown_to_candidates(): void
    {
        $this->actingAs($this->userWithRole('placement_officer'))
            ->post(route('officer.announcements.store'), [
                'title' => 'Drive reminder',
                'body' => 'Please check your profile.',
            ])
            ->assertSessionHas('success', 'Announcement published.');

        $this->actingAs($this->userWithRole('candidate'))
            ->get(route('candidate.announcements.index'))
            ->assertSee('Drive reminder');
    }
}
