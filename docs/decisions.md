# Design decisions

This file explains the main choices in SmartHire and why they were made.

## Role middleware plus explicit checks, not Laravel policies

Each route group uses a `role` middleware. Inside controllers, ownership is checked with `abort_unless` and `abort_if`. We tried Laravel Gate and policies first, but they produced confusing 403 errors during setup. Simple explicit checks are easy to read and explain.

## Status rules in a service class

Job and application status changes go through `JobPostingStatusService` and `ApplicationStatusService`. Each service holds the allowed transitions in one place. Application changes run inside a database transaction with `lockForUpdate`, so two recruiters cannot change the same application at once.

## Duplicate applications blocked by the database

A unique index on `applications (job_posting_id, candidate_profile_id)` makes a second application impossible, even if the code has a bug. The controller catches the duplicate error and shows a friendly message.

## Status history table

Every status change writes a row to `application_status_histories` with the old status, new status, and who made the change. This gives a full trail for each application. The table has no `updated_at` column, because history rows are never edited.

## Resumes kept private

Resumes are validated as PDF files up to 2 MB, then stored in `storage/app/private`. A controller streams them after an access check. Nothing is placed in `public/`, so resumes cannot be guessed from a URL.

## Admin cannot register

The registration form offers only candidate and recruiter. The server also rejects `admin` if someone edits the form. Admin accounts are created only by the seeder or an existing admin.

## Deactivation checked on every request

Deactivating a user sets `is_active` to false. The role middleware checks this flag on each request, so a deactivated user is blocked on their next page load, even if they are still logged in. Admins cannot deactivate their own account.

## Guests are sent to login

A logged-out visitor on a protected page is redirected to the login page, not shown a 403 error. A 403 is reserved for a logged-in user who has the wrong role or does not own the item.