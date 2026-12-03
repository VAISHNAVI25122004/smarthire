<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class JobPostingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'created_by' => User::factory()->state(['role' => 'recruiter', 'is_active' => true]),
            'title' => fake()->jobTitle(),
            'description' => fake()->paragraph(),
            'location' => 'Chennai',
            'employment_type' => 'full_time',
            'status' => 'published',
            'published_at' => now(),
            'eligible_batch_year' => null,
            'min_cgpa' => null,
            'eligible_branch' => null,
        ];
    }
}
