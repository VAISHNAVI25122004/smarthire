# SmartHire: Campus Placement Portal

SmartHire is a campus placement portal built with Laravel 13, Blade and MySQL. Colleges run placement drives, students apply with eligibility checks, and recruiters move applicants through interview rounds and scorecards.

## Features

- **Three roles:** admin, recruiter and candidate. Admins approve companies and users. Recruiters manage their company's drives. Candidates build a profile and apply.
- **Campus eligibility:** drives can limit applicants by batch year, branch and minimum CGPA. Students see the reason when they're not eligible.
- **Applications:** one application per candidate per drive, status moves (applied, shortlisted, interview, selected, rejected, withdrawn) with a history of every change.
- **Resumes:** private PDF storage. A background job extracts the text and detects skills with supporting sentences. Recruiters and candidates can see the results.
- **Interviews:** recruiters schedule rounds for shortlisted candidates and record a scorecard (rating and recommendation) for each round. Candidates see their round details.
- **Notifications:** candidates are emailed when a recruiter moves their application forward. Recruiters are emailed when someone applies.
- **Audit log:** status changes, interview scheduling, scorecards and resume downloads are recorded. Admins can view the log.
- **Analytics:** recruiters see applications by status and applicants per drive.
- **Rate limiting:** resume uploads and applications are limited to 10 per minute per user.

## Tech stack

- PHP 8.3, Laravel 13, Blade with Breeze
- MySQL 8 (SQLite in-memory for tests)
- Queues with the database driver
- `smalot/pdfparser` for PDF text extraction
- GitHub Actions for CI (code style with Pint, then tests)

## Setup (Windows with Laragon)

1. Start Laragon and make sure MySQL is running.
2. Clone the repository and open a terminal in the project folder.
3. Install the PHP dependencies and create your settings file:
   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
4. In `.env`, set your database name and credentials:
   ```
   DB_DATABASE=smarthire
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Create the tables and sample data:
   ```bash
   php artisan migrate --seed
   ```
6. Build the front-end assets:
   ```bash
   npm install
   npm run build
   ```
7. Start the website:
   ```bash
   php artisan serve
   ```
   Then open `http://127.0.0.1:8000`.

## The queue worker (required)

Resume analysis, notifications and emails run in the background. Keep this running in a second terminal:

```bash
php artisan queue:work
```

Restart it after changing PHP code. Without it, resumes stay "Not analysed yet" and recruiters are not emailed.

## Email in development

`MAIL_MAILER=log` is set in `.env`, so emails are written to `storage/logs/laravel.log` instead of being sent. Search the log for `Subject:` to see them.

## Resume analysis

Resume skills are detected with simple, explainable rules, not an external AI service. The skill list and the words that count as evidence are in `config/skills.php`. Each detected skill includes up to three sentences from the resume as evidence. The analyser never rejects a candidate; it only reports what it finds.

## Running the tests

```bash
php artisan test
```

The tests use an in-memory SQLite database, so they don't touch your MySQL data. CI runs the same checks on every push.

## Security notes

- Resumes are stored in `storage/app/private`, not in the public folder. They can only be downloaded by the admin, the owning candidate, or a recruiter whose company has a drive the candidate applied to.
- Admin accounts can't be created through registration.
- `.env` must never be committed. It's listed in `.gitignore`.
- Every status change, interview action and resume download is recorded in the audit log.