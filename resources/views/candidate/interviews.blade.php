@extends('layouts.candidate')

@section('title', 'My Interviews')
@section('header', 'My Interviews')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">
        <div>
            <h2 class="text-2xl font-semibold text-slate-900">My Interviews</h2>
            <p class="text-sm text-slate-500">Your scheduled interview rounds.</p>
        </div>

        <div class="flex flex-wrap gap-2 text-sm">
            @foreach (['upcoming' => 'Upcoming', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $key => $label)
                <a href="{{ request()->fullUrlWithQuery(['tab' => $key]) }}"
                   class="rounded-lg px-4 py-2 {{ $tab === $key ? 'bg-blue-600 text-white' : 'border border-slate-200 bg-white text-slate-700' }}">
                    {{ $label }} ({{ $counts[$key] }})
                </a>
            @endforeach
        </div>

        <div class="space-y-4">
            @forelse ($interviews as $interview)
                @php
                    $job = $interview->application->jobPosting;
                    $company = $job->company->name;
                    $isLink = $interview->location && Str::startsWith($interview->location, ['http://', 'https://']);
                    $pillClass = match (true) {
                        $interview->status === 'cancelled' => 'bg-slate-200 text-slate-700',
                        $tab === 'completed' => 'bg-slate-100 text-slate-700',
                        default => 'bg-blue-100 text-blue-800',
                    };
                    $pillLabel = match (true) {
                        $interview->status === 'cancelled' => 'Cancelled',
                        $tab === 'completed' => 'Completed',
                        default => 'Scheduled',
                    };
                @endphp

                <article class="bg-white rounded-xl border border-slate-200 p-5">
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-slate-100 font-semibold text-slate-700" aria-hidden="true">
                            {{ strtoupper(substr($company, 0, 1)) }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-slate-900">{{ $interview->round_name }}</p>
                            <p class="text-sm text-slate-500">{{ $company }} · {{ $job->title }}</p>
                        </div>

                        <div class="text-sm text-slate-700 sm:text-right">
                            <p class="font-medium">{{ $interview->scheduled_at->format('M d, Y') }}</p>
                            <p class="text-slate-500">{{ $interview->scheduled_at->format('h:i A') }} · {{ ucfirst($interview->mode) }}</p>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-medium {{ $pillClass }}">{{ $pillLabel }}</span>
                    </div>

                    <details class="mt-4 border-t border-slate-100 pt-4">
                        <summary class="inline-block cursor-pointer list-none rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">View Details</summary>

                        <div class="mt-4 space-y-3 text-sm text-slate-700">
                            <p>Job: {{ $job->title }} at {{ $company }}</p>

                            @if ($interview->status === 'cancelled')
                                <p class="text-rose-700">This round was cancelled. The recruiter will contact you about next steps.</p>
                            @elseif ($isLink)
                                <p>Join link: <a href="{{ $interview->location }}" target="_blank" rel="noopener" class="underline text-blue-600">Open meeting</a></p>
                            @elseif ($interview->location)
                                <p>Location: {{ $interview->location }}</p>
                            @else
                                <p>Location will be shared by the recruiter.</p>
                            @endif

                            @if (! empty($interview->questions))
                                <div>
                                    <p class="font-medium text-slate-900">Questions for this round</p>
                                    <ul class="mt-1 list-disc ml-5 text-slate-600">
                                        @foreach ($interview->questions as $question)
                                            <li>{{ $question }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </details>
                </article>
            @empty
                <div class="bg-white rounded-xl border border-slate-200 p-5 text-sm text-slate-500">
                    @if ($tab === 'upcoming')
                        No upcoming interviews. They appear here once a recruiter schedules a round for you.
                    @elseif ($tab === 'completed')
                        No completed interviews yet.
                    @else
                        No cancelled interviews.
                    @endif
                </div>
            @endforelse
        </div>
    </div>
@endsection