<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CandidateProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => 'candidate', 'is_active' => true]),
            'phone' => '9999999999',
            'headline' => 'Developer',
            'experience_years' => 0,
            'skills' => 'PHP, MySQL',
            'college_name' => 'Sample College',
            'branch' => 'Computer Science',
            'graduation_year' => 2027,
            'cgpa' => 8.00,
        ];
    }
}
