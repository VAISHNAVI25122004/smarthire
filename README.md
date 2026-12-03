# SmartHire

SmartHire is a small applicant tracking system built with Laravel 13. Companies post jobs, candidates apply with a PDF resume, and recruiters move applicants through a hiring pipeline. An admin approves companies and manages user accounts.

## Features

- **Candidates:** create a profile, upload a PDF resume (kept private), apply to published jobs once, and withdraw while still in the applied stage.
- **Recruiters:** edit their company, create and publish jobs (only if the company is approved), close jobs, and move applicants through the pipeline. Every change is recorded in a history table.
- **Admin:** approve or reject companies, and search, filter, activate, or deactivate user accounts. Admin accounts cannot be created through registration.
- **Public:** browse published jobs with search and location and type filters.

## Application pipeline

Applied → Shortlisted → Interview → Selected. A candidate can withdraw only while the application is still Applied. Rejection is possible at any stage before Selected. Each status can only move one step forward.

## Tech stack

- PHP 8.3, Laravel 13, Laravel Breeze (Blade and Tailwind)
- MySQL 8
- Local development with Laragon on Windows

## Setup

```bash
git clone https://github.com/VAISHNAVI25122004/smarthire.git
cd smarthire
composer install
copy .env.example .env
php artisan key:generate
```

Create a database named `smarthire` in MySQL, then set the database values in `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smarthire
DB_USERNAME=root
DB_PASSWORD=
```

Then run:

```bash
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000.

## Demo accounts

All demo accounts use the password `password`.

| Role | Email | Notes |
|------|-------|-------|
| Admin | admin@smarthire.test | Approves companies, manages users |
| Recruiter | recruiter@smarthire.test | Demo Tech Pvt Ltd, approved |
| Recruiter | pending@smarthire.test | Pending Startup, awaiting approval |
| Candidate | candidate@smarthire.test | Profile set up, can apply |

## Running tests

```bash
php artisan test
```

## Security notes

- Resumes are stored in `storage/app/private`, not in `public/`. They can be downloaded only by the candidate who owns them, an admin, or a recruiter whose company has a job the candidate applied to.
- Access is checked in layers: login, then role, then ownership, then business rules.
- Duplicate applications are blocked by a unique database index, not only by code.
- The `.env` file is never committed to GitHub.

## Project structure

- `app/Http/Controllers/` — one folder per role (Admin, Recruiter, Candidate), plus shared controllers
- `app/Services/` — status rules for jobs and applications
- `app/Http/Middleware/RoleMiddleware.php` — the role check on each route group
- `routes/web.php` — all routes, grouped by role
- `resources/views/` — Blade pages, one folder per role
- `tests/Feature/` — feature tests
- `docs/decisions.md` — why the main design choices were made