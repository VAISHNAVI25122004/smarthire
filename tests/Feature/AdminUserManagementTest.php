<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_see_user_list(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        User::factory()->create(['role' => 'candidate', 'name' => 'Test Candidate', 'is_active' => true]);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Test Candidate');
    }

    public function test_recruiter_cannot_see_user_list(): void
    {
        $recruiter = User::factory()->create(['role' => 'recruiter', 'is_active' => true]);

        $this->actingAs($recruiter)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_admin_can_deactivate_another_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $candidate = User::factory()->create(['role' => 'candidate', 'is_active' => true]);

        $this->actingAs($admin)
            ->patch(route('admin.users.update-status', $candidate), ['is_active' => 0])
            ->assertRedirect();

        $this->assertFalse($candidate->fresh()->is_active);
    }

    public function test_admin_cannot_deactivate_own_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)
            ->patch(route('admin.users.update-status', $admin), ['is_active' => 0])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_deactivated_user_is_blocked(): void
    {
        $candidate = User::factory()->create(['role' => 'candidate', 'is_active' => false]);

        $this->actingAs($candidate)
            ->get(route('candidate.dashboard'))
            ->assertForbidden();
    }
}
