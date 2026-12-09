@extends('layouts.recruiter')

@section('title', 'Overview')
@section('header', $company->name)

@section('content')
    @php
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
        $firstName = explode(' ', auth()->user()->name)[0];
    @endphp

    <div class="max-w-6xl mx-auto space-y-6">
        <x-flash />

        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">{{ $greeting }}, {{ $firstName }}</h2>
                <p class="text-sm text-slate-500">Here's what's happening with your recruitment today.</p>
            </div>
            <span class="text-sm text-slate-500 bg-white border border-slate-200 rounded-lg px-3 py-1.5">
                {{ now()->format('D, M j, Y') }}
            </span>
        </div>

        @if ($stats['to_review'] > 0)
            <div class="flash-info flex flex-wrap justify-between items-center gap-2">
                <span>{{ $stats['to_review'] }} new {{ Str::plural('application', $stats['to_review']) }} to review.</span>
                <a href="{{ route('recruiter.job-postings.index') }}" class="underline font-medium">Open job postings</a>
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('recruiter.job-postings.index') }}" class="bg-white rounded-xl border border-slate-200 p-5 hover:shadow-md transition">
                <p class="text-sm text-slate-500">Live drives</p>
                <p class="text-3xl font-semibold text-slate-900 mt-2">{{ $stats['live'] }}</p>
            </a>
            <a href="{{ route('recruiter.job-postings.index') }}" class="bg-white rounded-xl border border-slate-200 p-5 hover:shadow-md transition">
                <p class="text-sm text-slate-500">Drafts</p>
                <p class="text-3xl font-semibold text-slate-900 mt-2">{{ $stats['drafts'] }}</p>
            </a>
            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <p class="text-sm text-slate-500">Applications this week</p>
                <p class="text-3xl font-semibold text-slate-900 mt-2">{{ $stats['this_week'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <p class="text-sm text-slate-500">Offers awaiting response</p>
                <p class="text-3xl font-semibold text-slate-900 mt-2">{{ $stats['open_offers'] }}</p>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-2">
            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <h3 class="font-semibold text-slate-900 mb-3">Upcoming interviews</h3>
                @forelse ($upcomingInterviews as $interview)
                    <div class="flex items-center justify-between gap-3 py-3 border-b border-slate-100 last:border-0">
                        <div class="min-w-0">
                            <p class="font-medium text-slate-900 truncate">{{ $interview->application->candidateProfile->user->name }}</p>
                            <p class="text-sm text-slate-500 truncate">
                                {{ $interview->application->jobPosting->title }} · {{ $interview->round_name }}
                            </p>
                        </div>
                        <span class="text-sm text-slate-600 whitespace-nowrap">{{ $interview->scheduled_at->format('d M, H:i') }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No upcoming interviews.</p>
                @endforelse
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-slate-900">Recent applications</h3>
                    <a href="{{ route('recruiter.job-postings.index') }}" class="text-sm text-blue-600 hover:underline">View all</a>
                </div>
                @forelse ($recentApplications as $application)
                    <div class="flex items-center justify-between gap-3 py-3 border-b border-slate-100 last:border-0">
                        <div class="min-w-0">
                            <p class="font-medium text-slate-900 truncate">{{ $application->candidateProfile->user->name }}</p>
                            <p class="text-sm text-slate-500 truncate">
                                <a href="{{ route('recruiter.job-postings.applications', $application->jobPosting) }}" class="hover:underline">{{ $application->jobPosting->title }}</a>
                                · {{ $application->applied_at->diffForHumans() }}
                            </p>
                        </div>
                        <x-status-badge :status="$application->status" />
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No applications yet.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-wrap justify-between items-center gap-4">
            <div>
                <p class="font-semibold text-slate-900">Quick actions</p>
                <p class="text-sm text-slate-500">Post a new drive or check how your pipeline is doing.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('recruiter.job-postings.create') }}" class="btn-primary">New job</a>
                <a href="{{ route('recruiter.analytics.index') }}" class="btn-secondary">Analytics</a>
            </div>
        </div>
    </div>
@endsection