<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportsTest extends TestCase
{
    use RefreshDatabase;

    private function applicantFor(string $name): void
    {
        $company = Company::factory()->create(['status' => 'approved']);
        $job = JobPosting::factory()->create(['company_id' => $company->id, 'status' => 'published']);
        $candidate = User::factory()->create(['role' => 'candidate', 'name' => $name]);
        $profile = CandidateProfile::factory()->create(['user_id' => $candidate->id]);

        Application::create([
            'job_posting_id' => $job->id,
            'candidate_profile_id' => $profile->id,
            'status' => 'applied',
            'applied_at' => now(),
        ]);
    }

    public function test_officer_can_download_the_applicants_report(): void
    {
        $this->applicantFor('Asha Rao');
        $officer = User::factory()->create(['role' => 'placement_officer']);

        $response = $this->actingAs($officer)->get(route('officer.reports.applicants'));

        $response->assertOk();
        $this->assertStringContainsString('Asha Rao', $response->streamedContent());
    }

    public function test_officer_can_download_the_drive_summary(): void
    {
        $this->applicantFor('Asha Rao');
        $officer = User::factory()->create(['role' => 'placement_officer']);

        $response = $this->actingAs($officer)->get(route('officer.reports.placements'));

        $response->assertOk();
        $this->assertStringContainsString('Drive', $response->streamedContent());
    }

    public function test_spreadsheet_formulas_are_escaped_in_the_report(): void
    {
        $this->applicantFor('=HYPERLINK("http://example.com")');
        $officer = User::factory()->create(['role' => 'placement_officer']);

        $response = $this->actingAs($officer)->get(route('officer.reports.applicants'));

        $this->assertStringContainsString("'=HYPERLINK", $response->streamedContent());
    }

    public function test_candidate_cannot_download_reports(): void
    {
        $candidate = User::factory()->create(['role' => 'candidate']);

        $this->actingAs($candidate)
            ->get(route('officer.reports.applicants'))
            ->assertForbidden();
    }
}
