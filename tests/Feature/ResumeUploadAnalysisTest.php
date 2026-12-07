<?php

namespace Tests\Feature;

use App\Jobs\AnalyseResume;
use App\Models\CandidateProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResumeUploadAnalysisTest extends TestCase
{
    use RefreshDatabase;

    public function test_uploading_a_resume_queues_its_analysis(): void
    {
        Storage::fake('local');
        Queue::fake();

        $profile = CandidateProfile::factory()->create();

        $this->actingAs($profile->user)
            ->post('/candidate/resumes', [
                'resume' => UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.4\n1 0 obj\n<< >>\nendobj\n%%EOF"),
            ])
            ->assertRedirect();

        Queue::assertPushed(AnalyseResume::class);
        $this->assertDatabaseHas('resumes', ['candidate_profile_id' => $profile->id]);
    }
}
