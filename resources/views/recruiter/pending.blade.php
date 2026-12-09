@extends('layouts.recruiter')

@section('title', 'Pending tasks')
@section('header', 'Pending tasks')

@section('content')
    @php
        $total = $toReview->count() + $toSchedule->count() + $scorecardsDue->count() + $offersToRelease->count() + $draftJobs->count();
    @endphp

    <div class="max-w-6xl mx-auto space-y-6">
        <x-flash />

        @if ($company->status !== 'approved')
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                Your company is <strong>{{ $company->status }}</strong>. You can't publish jobs until it is approved.
                @if ($company->status === 'rejected' && $company->rejection_reason)
                    <p class="mt-1"><strong>Reason:</strong> {{ $company->rejection_reason }}</p>
                @endif
                <a href="{{ route('recruiter.company.edit') }}" class="mt-2 inline-block underline">Update company details</a>
            </div>
        @endif

        <div>
            <h2 class="text-2xl font-semibold text-slate-900">Pending tasks</h2>
            <p class="text-sm text-slate-500">{{ $total }} {{ Str::plural('task', $total) }} still need your attention.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-sm text-slate-500">To review</p>
                <p class="text-2xl font-semibold text-slate-900 mt-1">{{ $toReview->count() }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-sm text-slate-500">To schedule</p>
                <p class="text-2xl font-semibold text-slate-900 mt-1">{{ $toSchedule->count() }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-sm text-slate-500">Scorecards due</p>
                <p class="text-2xl font-semibold text-slate-900 mt-1">{{ $scorecardsDue->count() }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-sm text-slate-500">Offers to release</p>
                <p class="text-2xl font-semibold text-slate-900 mt-1">{{ $offersToRelease->count() }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-sm text-slate-500">Drafts to publish</p>
                <p class="text-2xl font-semibold text-slate-900 mt-1">{{ $draftJobs->count() }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="font-semibold text-slate-900 mb-3">Applications to review</h3>
            @forelse ($toReview as $application)
                <div class="flex flex-wrap items-center justify-between gap-3 py-3 border-b border-slate-100 last:border-0">
                    <div>
                        <p class="font-medium text-slate-900">{{ $application->candidateProfile->user->name }}</p>
                        <p class="text-sm text-slate-500">{{ $application->jobPosting->title }} · applied {{ $application->applied_at->diffForHumans() }}</p>
                    </div>
                    <a href="{{ route('recruiter.job-postings.applications', $application->jobPosting) }}" class="text-sm text-blue-600 hover:underline">Review</a>
                </div>
            @empty
                <p class="text-sm text-slate-500">No applications waiting for review.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="font-semibold text-slate-900 mb-3">Shortlisted, round not scheduled</h3>
            @forelse ($toSchedule as $application)
                <div class="flex flex-wrap items-center justify-between gap-3 py-3 border-b border-slate-100 last:border-0">
                    <div>
                        <p class="font-medium text-slate-900">{{ $application->candidateProfile->user->name }}</p>
                        <p class="text-sm text-slate-500">{{ $application->jobPosting->title }}</p>
                    </div>
                    <a href="{{ route('recruiter.job-postings.applications', $application->jobPosting) }}" class="text-sm text-blue-600 hover:underline">Schedule a round</a>
                </div>
            @empty
                <p class="text-sm text-slate-500">No shortlisted candidates waiting for a round.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="font-semibold text-slate-900 mb-3">Scorecards due</h3>
            @forelse ($scorecardsDue as $interview)
                <div class="flex flex-wrap items-center justify-between gap-3 py-3 border-b border-slate-100 last:border-0">
                    <div>
                        <p class="font-medium text-slate-900">{{ $interview->application->candidateProfile->user->name }}</p>
                        <p class="text-sm text-slate-500">
                            {{ $interview->application->jobPosting->title }} · {{ $interview->round_name }} · {{ $interview->scheduled_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                    <a href="{{ route('recruiter.job-postings.applications', $interview->application->jobPosting) }}" class="text-sm text-blue-600 hover:underline">Add scorecard</a>
                </div>
            @empty
                <p class="text-sm text-slate-500">No scorecards are due.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="font-semibold text-slate-900 mb-3">Selected, offer not released</h3>
            @forelse ($offersToRelease as $application)
                <div class="flex flex-wrap items-center justify-between gap-3 py-3 border-b border-slate-100 last:border-0">
                    <div>
                        <p class="font-medium text-slate-900">{{ $application->candidateProfile->user->name }}</p>
                        <p class="text-sm text-slate-500">{{ $application->jobPosting->title }}</p>
                    </div>
                    <a href="{{ route('recruiter.job-postings.applications', $application->jobPosting) }}" class="text-sm text-blue-600 hover:underline">Release offer</a>
                </div>
            @empty
                <p class="text-sm text-slate-500">No selected candidates waiting for an offer.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="font-semibold text-slate-900 mb-3">Draft jobs</h3>
            @forelse ($draftJobs as $job)
                <div class="flex flex-wrap items-center justify-between gap-3 py-3 border-b border-slate-100 last:border-0">
                    <p class="font-medium text-slate-900">{{ $job->title }}</p>
                    <div class="flex gap-4 text-sm">
                        <a href="{{ route('recruiter.job-postings.edit', $job) }}" class="text-slate-700 hover:underline">Edit</a>
                        @if ($company->status === 'approved')
                            <form method="POST" action="{{ route('recruiter.job-postings.publish', $job) }}">
                                @csrf
                                @method('PATCH')
                                <button class="text-green-700 hover:underline">Publish</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500">No draft jobs.</p>
            @endforelse
        </div>
    </div>
@endsection