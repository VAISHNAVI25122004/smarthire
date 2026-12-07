<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SessionControlsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['session.driver' => 'database']);
    }

    private function fakeSession(string $id, int $userId): void
    {
        DB::table('sessions')->insert([
            'id' => $id,
            'user_id' => $userId,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Test',
            'payload' => '',
            'last_activity' => time(),
        ]);
    }

    public function test_user_sees_only_their_own_sessions(): void
    {
        $user = User::factory()->create(['role' => 'candidate', 'is_active' => true]);
        $other = User::factory()->create(['role' => 'candidate', 'is_active' => true]);
        $this->fakeSession('own-session-1', $user->id);
        $this->fakeSession('other-session-1', $other->id);

        $this->actingAs($user)->get(route('sessions.index'))
            ->assertOk()
            ->assertSee('Active sessions');

        $this->assertDatabaseHas('sessions', ['id' => 'own-session-1']);
    }

    public function test_logout_others_requires_correct_password(): void
    {
        $user = User::factory()->create(['role' => 'candidate', 'is_active' => true]);
        $this->fakeSession('own-session-2', $user->id);

        $this->actingAs($user)
            ->post(route('sessions.logout-others'), ['password' => 'wrong-password'])
            ->assertSessionHasErrors('password');

        $this->assertDatabaseHas('sessions', ['id' => 'own-session-2']);
    }

    public function test_logout_others_removes_only_this_users_other_sessions(): void
    {
        $user = User::factory()->create(['role' => 'candidate', 'is_active' => true]);
        $other = User::factory()->create(['role' => 'candidate', 'is_active' => true]);
        $this->fakeSession('own-session-3', $user->id);
        $this->fakeSession('other-session-3', $other->id);

        $this->actingAs($user)
            ->post(route('sessions.logout-others'), ['password' => 'password'])
            ->assertRedirect();

        $this->assertDatabaseMissing('sessions', ['id' => 'own-session-3']);
        $this->assertDatabaseHas('sessions', ['id' => 'other-session-3']);
    }
}
