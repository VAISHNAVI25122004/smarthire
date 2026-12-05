<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class TwoFactorTest extends TestCase
{
    use RefreshDatabase;

    private string $secret;

    protected function setUp(): void
    {
        parent::setUp();

        // phpunit.xml turns enforcement off for other tests. These tests turn it back on.
        config(['security.two_factor_enforced' => true]);

        $this->secret = (new Google2FA())->generateSecretKey();
    }

    private function recruiter(bool $withTwoFactor = false): User
    {
        $user = User::factory()->create(['role' => 'recruiter']);

        if ($withTwoFactor) {
            $user->forceFill([
                'two_factor_secret' => $this->secret,
                'two_factor_confirmed_at' => now(),
                'two_factor_recovery_codes' => [Hash::make('ABCD-EFGH')],
            ])->save();
        }

        return $user;
    }

    private function currentCode(): string
    {
        return (new Google2FA())->getCurrentOtp($this->secret);
    }

    public function test_recruiter_without_two_factor_is_sent_to_setup(): void
    {
        $this->actingAs($this->recruiter())
            ->get(route('recruiter.dashboard'))
            ->assertRedirect(route('two-factor.setup'));
    }

    public function test_recruiter_with_two_factor_must_pass_the_challenge_first(): void
    {
        $this->actingAs($this->recruiter(true))
            ->get(route('recruiter.dashboard'))
            ->assertRedirect(route('two-factor.challenge'));
    }

    public function test_correct_code_unlocks_the_recruiter_area(): void
    {
        $user = $this->recruiter(true);

        $this->actingAs($user)
            ->post(route('two-factor.verify'), ['code' => $this->currentCode()])
            ->assertSessionHasNoErrors();

        // Passing the middleware means the controller ran. No company is linked here, so it sends the user to the pending page.
        $this->actingAs($user)
            ->get(route('recruiter.dashboard'))
            ->assertRedirect(route('recruiter.pending'));
    }

    public function test_wrong_code_is_rejected(): void
    {
        $user = $this->recruiter(true);

        $this->actingAs($user)
            ->post(route('two-factor.verify'), ['code' => '000000'])
            ->assertSessionHasErrors('code');

        $this->actingAs($user)
            ->get(route('recruiter.dashboard'))
            ->assertRedirect(route('two-factor.challenge'));
    }

    public function test_recovery_code_works_only_once(): void
    {
        $user = $this->recruiter(true);

        $this->actingAs($user)
            ->post(route('two-factor.verify'), ['recovery_code' => 'ABCD-EFGH'])
            ->assertSessionHasNoErrors();

        $this->assertCount(0, $user->fresh()->two_factor_recovery_codes);

        $this->actingAs($user)
            ->post(route('two-factor.verify'), ['recovery_code' => 'ABCD-EFGH'])
            ->assertSessionHasErrors('code');
    }

    public function test_setup_with_a_correct_code_enables_two_factor(): void
    {
        $user = $this->recruiter();

        $this->actingAs($user)
            ->withSession(['two_factor_setup_secret' => $this->secret])
            ->post(route('two-factor.confirm'), ['code' => $this->currentCode()])
            ->assertRedirect(route('two-factor.recovery-codes'));

        $this->assertTrue($user->fresh()->hasTwoFactorEnabled());
        $this->assertCount(10, $user->fresh()->two_factor_recovery_codes);
    }

    public function test_candidates_are_not_asked_for_two_factor(): void
    {
        $candidate = User::factory()->create(['role' => 'candidate']);

        $this->actingAs($candidate)
            ->get(route('candidate.dashboard'))
            ->assertOk();
    }
}