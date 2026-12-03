<?php

namespace Database\Factories;

use App\Models\CandidateProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

class ResumeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'candidate_profile_id' => CandidateProfile::factory(),
            'original_name' => 'resume.pdf',
            'file_path' => 'resumes/test-resume.pdf',
            'file_size' => 1024,
            'is_current' => true,
            'uploaded_at' => now(),
        ];
    }
}
