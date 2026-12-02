<?php

namespace Database\Seeders;

use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Platform admin
        User::create([
            'name' => 'Platform Admin',
            'email' => 'admin@smarthire.test',
            'password' => 'password',
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Approved company with a recruiter
        $approved = Company::create([
            'name' => 'Demo Tech Pvt Ltd',
            'website' => 'https://demotech.example',
            'description' => 'Demo company for testing.',
            'status' => 'approved',
        ]);

        $recruiter = User::create([
            'name' => 'Demo Recruiter',
            'email' => 'recruiter@smarthire.test',
            'password' => 'password',
            'role' => 'recruiter',
            'company_id' => $approved->id,
            'is_active' => true,
        ]);

        // Pending company with a recruiter
        $pending = Company::create([
            'name' => 'Pending Startup',
            'status' => 'pending',
        ]);

        User::create([
            'name' => 'Pending Recruiter',
            'email' => 'pending@smarthire.test',
            'password' => 'password',
            'role' => 'recruiter',
            'company_id' => $pending->id,
            'is_active' => true,
        ]);

        // Candidate with a profile
        $candidate = User::create([
            'name' => 'Demo Candidate',
            'email' => 'candidate@smarthire.test',
            'password' => 'password',
            'role' => 'candidate',
            'is_active' => true,
        ]);

        CandidateProfile::create([
            'user_id' => $candidate->id,
            'phone' => '9999999999',
            'headline' => 'Frontend Developer',
            'experience_years' => 2,
            'skills' => 'HTML, CSS, JavaScript, PHP, MySQL',
        ]);

        // Three published jobs and one draft for the approved company
        $jobs = [
            ['title' => 'Frontend Developer', 'location' => 'Chennai', 'employment_type' => 'full_time', 'status' => 'published'],
            ['title' => 'PHP Developer', 'location' => 'Bengaluru', 'employment_type' => 'full_time', 'status' => 'published'],
            ['title' => 'QA Intern', 'location' => 'Chennai', 'employment_type' => 'internship', 'status' => 'published'],
            ['title' => 'Backend Engineer', 'location' => 'Remote', 'employment_type' => 'contract', 'status' => 'draft'],
        ];

        foreach ($jobs as $job) {
            JobPosting::create($job + [
                'company_id' => $approved->id,
                'created_by' => $recruiter->id,
                'description' => 'Sample description for ' . $job['title'] . '.',
                'published_at' => $job['status'] === 'published' ? now() : null,
            ]);
        }
    }
}