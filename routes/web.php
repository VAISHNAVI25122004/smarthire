<?php

use App\Http\Controllers\Admin\CompanyController as AdminCompanyController;
use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Candidate\ApplicationController as CandidateApplicationController;
use App\Http\Controllers\Candidate\CandidateProfileController;
use App\Http\Controllers\Candidate\ResumeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobListingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Recruiter\ApplicationController as RecruiterApplicationController;
use App\Http\Controllers\Recruiter\AnalyticsController as RecruiterAnalyticsController;
use App\Http\Controllers\Recruiter\CompanyController as RecruiterCompanyController;
use App\Http\Controllers\Recruiter\InterviewController as RecruiterInterviewController;
use App\Http\Controllers\Recruiter\JobPostingController as RecruiterJobPostingController;
use App\Http\Controllers\ResumeDownloadController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public job listing (no login)
Route::get('/jobs', [JobListingController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{jobPosting}', [JobListingController::class, 'show'])->name('jobs.show');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::get('/companies', [AdminCompanyController::class, 'index'])->name('companies.index');
        Route::patch('/companies/{company}', [AdminCompanyController::class, 'updateStatus'])->name('companies.update-status');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}', [AdminUserController::class, 'updateStatus'])->name('users.update-status');
        Route::get('/audit-log', [AdminAuditLogController::class, 'index'])->name('audit-log.index');
    });

Route::middleware(['auth', 'role:recruiter'])
    ->prefix('recruiter')
    ->name('recruiter.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'recruiter'])->name('dashboard');
        Route::get('/pending', [DashboardController::class, 'pending'])->name('pending');
        Route::get('/analytics', [RecruiterAnalyticsController::class, 'index'])->name('analytics.index');

        Route::get('/company', [RecruiterCompanyController::class, 'edit'])->name('company.edit');
        Route::patch('/company', [RecruiterCompanyController::class, 'update'])->name('company.update');

        Route::get('/job-postings', [RecruiterJobPostingController::class, 'index'])->name('job-postings.index');
        Route::get('/job-postings/create', [RecruiterJobPostingController::class, 'create'])->name('job-postings.create');
        Route::post('/job-postings', [RecruiterJobPostingController::class, 'store'])->name('job-postings.store');
        Route::get('/job-postings/{jobPosting}/edit', [RecruiterJobPostingController::class, 'edit'])->name('job-postings.edit');
        Route::patch('/job-postings/{jobPosting}', [RecruiterJobPostingController::class, 'update'])->name('job-postings.update');
        Route::patch('/job-postings/{jobPosting}/publish', [RecruiterJobPostingController::class, 'publish'])->name('job-postings.publish');
        Route::patch('/job-postings/{jobPosting}/close', [RecruiterJobPostingController::class, 'close'])->name('job-postings.close');

        Route::get('/job-postings/{jobPosting}/applications', [RecruiterApplicationController::class, 'index'])->name('job-postings.applications');
        Route::patch('/applications/{application}/status', [RecruiterApplicationController::class, 'updateStatus'])->name('applications.update-status');
        Route::post('/applications/{application}/interviews', [RecruiterInterviewController::class, 'store'])->name('applications.interviews.store');
        Route::post('/interviews/{interview}/scorecard', [RecruiterInterviewController::class, 'scorecard'])->name('interviews.scorecard');
    });

Route::middleware(['auth', 'role:candidate'])
    ->prefix('candidate')
    ->name('candidate.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'candidate'])->name('dashboard');

        Route::get('/profile', [CandidateProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [CandidateProfileController::class, 'update'])->name('profile.update');

        Route::get('/resumes', [ResumeController::class, 'index'])->name('resumes.index');
        Route::post('/resumes', [ResumeController::class, 'store'])->name('resumes.store')->middleware('throttle:10,1');

        Route::get('/applications', [CandidateApplicationController::class, 'index'])->name('applications.index');
        Route::post('/jobs/{jobPosting}/apply', [CandidateApplicationController::class, 'apply'])->name('jobs.apply')->middleware('throttle:10,1');
        Route::patch('/applications/{application}/withdraw', [CandidateApplicationController::class, 'withdraw'])->name('applications.withdraw');
    });

// Shared by admin, recruiter (with an application to the candidate), and the candidate.
// The controller checks access on every request.
Route::middleware('auth')->group(function () {
    Route::get('/resumes/{resume}/download', [ResumeDownloadController::class, 'show'])->name('resumes.download');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
