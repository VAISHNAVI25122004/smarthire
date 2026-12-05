<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $company->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            @if ($stats['to_review'] > 0)
                <div class="flash-info flex flex-wrap justify-between items-center gap-2">
                    <span>{{ $stats['to_review'] }} new {{ Str::plural('application', $stats['to_review']) }} to review.</span>
                    <a href="{{ route('recruiter.job-postings.index') }}" class="underline font-medium">Open job postings</a>
                </div>
            @endif

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('recruiter.job-postings.index') }}" class="card block hover:shadow-md transition">
                    <p class="muted">Live drives</p>
                    <p class="text-3xl font-semibold mt-2">{{ $stats['live'] }}</p>
                </a>
                <a href="{{ route('recruiter.job-postings.index') }}" class="card block hover:shadow-md transition">
                    <p class="muted">Drafts</p>
                    <p class="text-3xl font-semibold mt-2">{{ $stats['drafts'] }}</p>
                </a>
                <div class="card">
                    <p class="muted">Applications this week</p>
                    <p class="text-3xl font-semibold mt-2">{{ $stats['this_week'] }}</p>
                </div>
                <div class="card">
                    <p class="muted">Offers awaiting response</p>
                    <p class="text-3xl font-semibold mt-2">{{ $stats['open_offers'] }}</p>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div class="card">
                    <h3 class="font-semibold text-gray-900 mb-3">Upcoming interviews</h3>
                    @forelse ($upcomingInterviews as $interview)
                        <div class="text-sm py-2 border-b border-gray-100 last:border-0">
                            <p class="font-medium">{{ $interview->application->candidateProfile->user->name }}</p>
                            <p class="muted">
                                {{ $interview->application->jobPosting->title }} · {{ $interview->round_name }}
                                · {{ $interview->scheduled_at->format('d M Y, H:i') }}
                            </p>
                        </div>
                    @empty
                        <p class="muted">No upcoming interviews.</p>
                    @endforelse
                </div>

                <div class="card">
                    <h3 class="font-semibold text-gray-900 mb-3">Recent applications</h3>
                    @forelse ($recentApplications as $application)
                        <div class="flex justify-between items-center gap-3 text-sm py-2 border-b border-gray-100 last:border-0">
                            <div>
                                <p class="font-medium">{{ $application->candidateProfile->user->name }}</p>
                                <p class="muted">
                                    <a href="{{ route('recruiter.job-postings.applications', $application->jobPosting) }}" class="underline">{{ $application->jobPosting->title }}</a>
                                    · {{ $application->applied_at->diffForHumans() }}
                                </p>
                            </div>
                            <x-status-badge :status="$application->status" />
                        </div>
                    @empty
                        <p class="muted">No applications yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="card flex flex-wrap justify-between items-center gap-4">
                <div>
                    <p class="font-semibold text-gray-900">Quick actions</p>
                    <p class="muted">Post a new drive or check how your pipeline is doing.</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('recruiter.job-postings.create') }}" class="btn-primary">New job</a>
                    <a href="{{ route('recruiter.analytics.index') }}" class="btn-secondary">Analytics</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>