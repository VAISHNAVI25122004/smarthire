<?php

use App\Http\Controllers\Admin\CompanyController as AdminCompanyController;
use App\Http\Controllers\Recruiter\CompanyController as RecruiterCompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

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
    });

Route::middleware(['auth', 'role:recruiter'])
    ->prefix('recruiter')
    ->name('recruiter.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'recruiter'])->name('dashboard');
        Route::get('/pending', [DashboardController::class, 'pending'])->name('pending');
        Route::get('/company', [RecruiterCompanyController::class, 'edit'])->name('company.edit');
        Route::patch('/company', [RecruiterCompanyController::class, 'update'])->name('company.update');
    });

Route::middleware(['auth', 'role:candidate'])
    ->prefix('candidate')
    ->name('candidate.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'candidate'])->name('dashboard');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';