<?php

use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\CompanyController as AdminCompanyController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Candidate\AnnouncementController as CandidateAnnouncementController;
use App\Http\Controllers\Candidate\ApplicationController as CandidateApplicationController;
use App\Http\Controllers\Candidate\CandidateProfileController;
use App\Http\Controllers\Candidate\OfferController as CandidateOfferController;
use App\Http\Controllers\Candidate\ResumeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobListingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Officer\AcademicVerificationController as OfficerVerificationController;
use App\Http\Controllers\Officer\AnnouncementController as OfficerAnnouncementController;
use App\Http\Controllers\Officer\IntelligenceController;
use App\Http\Controllers\Officer\ReportController as OfficerReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Recruiter\AnalyticsController as RecruiterAnalyticsController;
use App\Http\Controllers\Recruiter\ApplicationController as RecruiterApplicationController;
use App\Http\Controllers\Recruiter\ApplicationStageController;
use App\Http\Controllers\Recruiter\CompanyController as RecruiterCompanyController;
use App\Http\Controllers\Recruiter\InterviewController as RecruiterInterviewController;
use App\Http\Controllers\Recruiter\JobPostingController as RecruiterJobPostingController;
use App\Http\Controllers\Recruiter\OfferController as RecruiterOfferController;
use App\Http\Controllers\Recruiter\RecruitmentStageController;
use App\Http\Controllers\ResumeDownloadController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Middleware\EnsureTwoFactor;
use Illuminate\Support\Facades\Route;
use App\Http\Requests\Company\CompanyDocumentRequest;   // Recruiter controller
use Illuminate\Http\Request;                            // Admin controller
use Illuminate\Support\Facades\Storage;                 // both controllers

Route::get('/', function () {
    return view('welcome');
});

// Public job listing (no login)
Route::get('/jobs', [JobListingController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{jobPosting}', [JobListingController::class, 'show'])->name('jobs.show');

Route::middleware('auth')->group(function () {
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'verified', 'role:admin', EnsureTwoFactor::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::get('/companies', [AdminCompanyController::class, 'index'])->name('companies.index');
        Route::patch('/companies/{company}', [AdminCompanyController::class, 'updateStatus'])->name('companies.update-status');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}', [AdminUserController::class, 'updateStatus'])->name('users.update-status');
        Route::get('/audit-log', [AdminAuditLogController::class, 'index'])->name('audit-log.index');

        Route::get('companies/{company}/document', [AdminCompanyController::class, 'downloadDocument'])->name('companies.document');
        Route::get('/data-requests', [\App\Http\Controllers\Admin\DataRequestController::class, 'index'])->name('data-requests.index');
        Route::patch('/data-requests/{dataRequest}', [\App\Http\Controllers\Admin\DataRequestController::class, 'update'])->name('data-requests.update');

        Route::get('/support-tickets', [\App\Http\Controllers\Admin\SupportTicketController::class, 'index'])->name('support-tickets.index');
        Route::patch('/support-tickets/{supportTicket}', [\App\Http\Controllers\Admin\SupportTicketController::class, 'reply'])->name('support-tickets.reply');

    });

Route::middleware(['auth', 'verified', 'role:recruiter', EnsureTwoFactor::class])
    ->prefix('recruiter')
    ->name('recruiter.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'recruiter'])->name('dashboard');
        Route::get('pending', \App\Http\Controllers\Recruiter\PendingTasksController::class)->name('pending');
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

        Route::get('job-postings/{jobPosting}/stages', [RecruitmentStageController::class, 'index'])->name('job-postings.stages');
        Route::post('job-postings/{jobPosting}/stages', [RecruitmentStageController::class, 'store'])->name('job-postings.stages.store');
        Route::patch('stages/{stage}', [RecruitmentStageController::class, 'update'])->name('stages.update');
        Route::delete('stages/{stage}', [RecruitmentStageController::class, 'destroy'])->name('stages.destroy');

        Route::get('/job-postings/{jobPosting}/questions', [\App\Http\Controllers\Recruiter\InterviewQuestionController::class, 'index'])->name('job-postings.questions');
        Route::post('/job-postings/{jobPosting}/questions', [\App\Http\Controllers\Recruiter\InterviewQuestionController::class, 'store'])->name('job-postings.questions.store');
        Route::delete('/interview-questions/{interviewQuestion}', [\App\Http\Controllers\Recruiter\InterviewQuestionController::class, 'destroy'])->name('interview-questions.destroy');

        Route::get('interviews', \App\Http\Controllers\Recruiter\InterviewScheduleController::class . '@index')->name('interviews.index');
        Route::get('offers', [\App\Http\Controllers\Recruiter\OfferManagementController::class, 'index'])->name('offers.index');

        Route::get('/job-postings/{jobPosting}/applications', [RecruiterApplicationController::class, 'index'])->name('job-postings.applications');
        Route::patch('/applications/{application}/status', [RecruiterApplicationController::class, 'updateStatus'])->name('applications.update-status');
        Route::post('/applications/{application}/interviews', [RecruiterInterviewController::class, 'store'])->name('applications.interviews.store');
        Route::post('/interviews/{interview}/scorecard', [RecruiterInterviewController::class, 'scorecard'])->name('interviews.scorecard');
        Route::patch('/interviews/{interview}/reschedule', [RecruiterInterviewController::class, 'reschedule'])->name('interviews.reschedule');
        Route::patch('/interviews/{interview}/cancel', [RecruiterInterviewController::class, 'cancel'])->name('interviews.cancel');
        Route::post('/applications/{application}/offer', [RecruiterOfferController::class, 'store'])->name('applications.offer.store');
        Route::patch('applications/{application}/stage', [ApplicationStageController::class, 'move'])->name('applications.move-stage');
        Route::post('/resumes/{resume}/skills', [\App\Http\Controllers\Recruiter\SkillCorrectionController::class, 'store'])->name('resumes.skills.store');

        Route::post('company/document', [RecruiterCompanyController::class, 'uploadDocument'])->name('company.document');
        Route::post('/job-postings/{jobPosting}/applications/bulk', [\App\Http\Controllers\Recruiter\ApplicationController::class, 'bulkUpdate'])->name('job-postings.applications.bulk');
    });

Route::middleware(['auth', 'verified', 'role:candidate'])
    ->prefix('candidate')
    ->name('candidate.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'candidate'])->name('dashboard');

        Route::get('/profile', [CandidateProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [CandidateProfileController::class, 'update'])->name('profile.update');

        Route::get('/resumes', [ResumeController::class, 'index'])->name('resumes.index');
        Route::post('/resumes', [ResumeController::class, 'store'])->name('resumes.store')->middleware('throttle:10,1');
        Route::post('/resumes/{resume}/skills', [\App\Http\Controllers\Candidate\SkillCorrectionController::class, 'store'])->name('resumes.skills.store');

        Route::get('/applications', [CandidateApplicationController::class, 'index'])->name('applications.index');
        Route::get('/interviews', [\App\Http\Controllers\Candidate\InterviewController::class, 'index'])->name('interviews.index');
        Route::get('/offers', [\App\Http\Controllers\Candidate\OfferListController::class, 'index'])->name('offers.index');
        Route::get('/timeline', [CandidateApplicationController::class, 'timeline'])->name('timeline');
        Route::get('/announcements', [CandidateAnnouncementController::class, 'index'])->name('announcements.index');
        Route::post('/jobs/{jobPosting}/apply', [CandidateApplicationController::class, 'apply'])->name('jobs.apply')->middleware('throttle:10,1');
        Route::patch('/applications/{application}/withdraw', [CandidateApplicationController::class, 'withdraw'])->name('applications.withdraw');
        Route::patch('/applications/{application}/offer', [CandidateOfferController::class, 'respond'])->name('applications.offer.respond');

        Route::get('/profile/photo', [\App\Http\Controllers\Candidate\ProfilePhotoController::class, 'show'])->name('profile.photo');
        Route::post('/profile/photo', [\App\Http\Controllers\Candidate\ProfilePhotoController::class, 'store'])->name('profile.photo.store');
        Route::delete('/profile/photo', [\App\Http\Controllers\Candidate\ProfilePhotoController::class, 'destroy'])->name('profile.photo.destroy');
    });

Route::middleware(['auth', 'verified', 'role:placement_officer'])
    ->prefix('officer')
    ->name('officer.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'placementOfficer'])->name('dashboard');
        Route::get('/intelligence', [IntelligenceController::class, 'index'])->name('intelligence');
        Route::get('/verifications', [OfficerVerificationController::class, 'index'])->name('verifications.index');
        Route::patch('/verifications/{profile}', [OfficerVerificationController::class, 'verify'])->name('verifications.verify');
        Route::delete('/verifications/{profile}', [OfficerVerificationController::class, 'unverify'])->name('verifications.unverify');
        Route::get('/announcements', [OfficerAnnouncementController::class, 'index'])->name('announcements.index');
        Route::post('/announcements', [OfficerAnnouncementController::class, 'store'])->name('announcements.store');
        Route::delete('/announcements/{announcement}', [OfficerAnnouncementController::class, 'destroy'])->name('announcements.destroy');
        Route::get('/reports', [OfficerReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/applicants.csv', [OfficerReportController::class, 'applicants'])->name('reports.applicants');
        Route::get('/reports/placements.csv', [OfficerReportController::class, 'placements'])->name('reports.placements');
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
    Route::post('/data-requests', [\App\Http\Controllers\DataRequestController::class, 'store'])->name('data-requests.store');
    Route::post('/support-tickets', [\App\Http\Controllers\SupportTicketController::class, 'store'])->name('support-tickets.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/two-factor/setup', [TwoFactorController::class, 'setup'])->name('two-factor.setup');
    Route::post('/two-factor/confirm', [TwoFactorController::class, 'confirm'])->name('two-factor.confirm')->middleware('throttle:5,1');
    Route::get('/two-factor/recovery-codes', [TwoFactorController::class, 'recoveryCodes'])->name('two-factor.recovery-codes');
    Route::get('/two-factor/challenge', [TwoFactorController::class, 'challenge'])->name('two-factor.challenge');
    Route::post('/two-factor/verify', [TwoFactorController::class, 'verify'])->name('two-factor.verify')->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/account/sessions', [SessionController::class, 'index'])->name('sessions.index');
    Route::post('/account/sessions/logout-others', [SessionController::class, 'logoutOthers'])->name('sessions.logout-others');
    Route::delete('/account/sessions/{id}', [SessionController::class, 'destroy'])->name('sessions.destroy');
});

require __DIR__.'/auth.php';
