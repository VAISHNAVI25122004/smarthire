<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\JobPosting;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private const STATUSES = [
        'applied', 'shortlisted', 'interview', 'selected', 'offered',
        'accepted', 'declined', 'expired', 'rejected', 'withdrawn',
    ];

    public function index(): View
    {
        return view('officer.reports.index');
    }

    public function applicants(): StreamedResponse
    {
        AuditLog::record('report.downloaded', auth()->user(), ['report' => 'applicants']);

        $headers = [
            'Candidate', 'Email', 'College', 'Branch', 'Graduation year', 'CGPA',
            'Academic verified', 'Drive', 'Company', 'Status', 'Offer package', 'Offer status', 'Applied at',
        ];

        $rows = Application::with('candidateProfile.user', 'jobPosting.company', 'offer')
            ->orderBy('id')
            ->lazy()
            ->map(fn (Application $application) => [
                $application->candidateProfile->user->name,
                $application->candidateProfile->user->email,
                $application->candidateProfile->college_name,
                $application->candidateProfile->branch,
                $application->candidateProfile->graduation_year,
                $application->candidateProfile->cgpa,
                $application->candidateProfile->academic_verified_at ? 'Yes' : 'No',
                $application->jobPosting->title,
                $application->jobPosting->company->name,
                $application->status,
                $application->offer?->package,
                $application->offer?->status,
                $application->applied_at->format('Y-m-d H:i'),
            ]);

        return $this->csv('applicants-' . now()->format('Y-m-d') . '.csv', $headers, $rows);
    }

    public function placements(): StreamedResponse
    {
        AuditLog::record('report.downloaded', auth()->user(), ['report' => 'placements']);

        $headers = array_merge(['Drive', 'Company', 'Drive status'], self::STATUSES);

        $rows = JobPosting::with('company')
            ->orderBy('id')
            ->get()
            ->map(function (JobPosting $job) {
                $counts = $job->applications()
                    ->selectRaw('status, count(*) as total')
                    ->groupBy('status')
                    ->pluck('total', 'status');

                $perStatus = array_map(fn (string $status) => (int) ($counts[$status] ?? 0), self::STATUSES);

                return array_merge([$job->title, $job->company->name, $job->status], $perStatus);
            });

        return $this->csv('placements-' . now()->format('Y-m-d') . '.csv', $headers, $rows);
    }

    private function csv(string $filename, array $headers, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);

            foreach ($rows as $row) {
                fputcsv($out, array_map([$this, 'safe'], $row));
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /** Stops spreadsheet formula injection: text starting with = + - @ gets a leading apostrophe. */
    private function safe(mixed $value): mixed
    {
        if (is_string($value) && $value !== '' && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'" . $value;
        }

        return $value;
    }
}