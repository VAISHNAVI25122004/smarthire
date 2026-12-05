<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Candidate Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            @if ($openOffers->isNotEmpty())
                <div class="flash-success flex flex-wrap justify-between items-center gap-2">
                    <span>You have {{ $openOffers->count() }} open {{ Str::plural('offer', $openOffers->count()) }} waiting for your response.</span>
                    <a href="{{ route('candidate.applications.index') }}" class="underline font-medium">Respond now</a>
                </div>
            @endif

            @if ($completion < 100)
                <div class="flash-warning flex flex-wrap justify-between items-center gap-2">
                    <span>Your profile is {{ $completion }}% complete.</span>
                    <a href="{{ route('candidate.profile.edit') }}" class="underline font-medium">Complete profile</a>
                </div>
            @endif

            <div class="grid gap-4 sm:grid-cols-3">
                <a href="{{ route('candidate.applications.index') }}" class="card block hover:shadow-md transition">
                    <p class="muted">Active applications</p>
                    <p class="text-3xl font-semibold mt-2">{{ $stats['active'] }}</p>
                </a>
                <a href="{{ route('candidate.applications.index') }}" class="card block hover:shadow-md transition">
                    <p class="muted">Shortlisted or in interview</p>
                    <p class="text-3xl font-semibold mt-2">{{ $stats['in_progress'] }}</p>
                </a>
                <a href="{{ route('candidate.applications.index') }}" class="card block hover:shadow-md transition">
                    <p class="muted">Selected or offered</p>
                    <p class="text-3xl font-semibold mt-2">{{ $stats['selected'] }}</p>
                </a>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div class="card">
                    <h3 class="font-semibold text-gray-900 mb-3">Upcoming interviews</h3>
                    @forelse ($upcomingInterviews as $row)
                        <div class="text-sm py-2 border-b border-gray-100 last:border-0">
                            <p class="font-medium">{{ $row['job'] }}</p>
                            <p class="muted">
                                {{ $row['interview']->round_name }} · {{ $row['interview']->scheduled_at->format('d M Y, H:i') }}
                                · {{ ucfirst($row['interview']->mode) }}
                            </p>
                        </div>
                    @empty
                        <p class="muted">No upcoming interviews.</p>
                    @endforelse
                </div>

                <div class="card">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="font-semibold text-gray-900">Announcements</h3>
                        <a href="{{ route('candidate.announcements.index') }}" class="underline text-sm">All announcements</a>
                    </div>
                    @forelse ($announcements as $announcement)
                        <div class="py-2 border-b border-gray-100 last:border-0">
                            <p class="text-sm font-medium">{{ $announcement->title }}</p>
                            <p class="muted">{{ $announcement->published_at->format('d M Y') }}</p>
                        </div>
                    @empty
                        <p class="muted">No announcements yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="card flex flex-wrap justify-between items-center gap-4">
                <div>
                    <p class="font-semibold text-gray-900">Find your next role</p>
                    <p class="muted">Browse open drives and check their eligibility.</p>
                </div>
                <a href="{{ route('jobs.index') }}" class="btn-primary">Browse jobs</a>
            </div>
        </div>
    </div>
</x-app-layout>