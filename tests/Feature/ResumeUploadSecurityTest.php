<?php

namespace Tests\Feature;

use App\Models\CandidateProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResumeUploadSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Queue::fake();
    }

    private function candidate(): User
    {
        $user = User::factory()->create(['role' => 'candidate', 'is_active' => true]);
        CandidateProfile::factory()->create(['user_id' => $user->id]);

        return $user;
    }

    public function test_renamed_text_file_is_rejected(): void
    {
        $file = UploadedFile::fake()->createWithContent('resume.pdf', 'this is plain text, not a pdf');

        $this->actingAs($this->candidate())
            ->post(route('candidate.resumes.store'), ['resume' => $file])
            ->assertSessionHasErrors('resume');
    }

    public function test_real_pdf_is_accepted(): void
    {
        $file = UploadedFile::fake()->createWithContent('resume.pdf', "%PDF-1.4\n1 0 obj\n<< >>\nendobj\n%%EOF");

        $this->actingAs($this->candidate())
            ->post(route('candidate.resumes.store'), ['resume' => $file])
            ->assertSessionHas('success', 'Resume uploaded.');
    }
}
