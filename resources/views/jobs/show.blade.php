<x-guest-layout>
    @php
        $candidate = auth()->check() && auth()->user()->isCandidate() ? auth()->user() : null;
        $profile = $candidate ? ($candidate->candidateProfile ?? new \App\Models\CandidateProfile()) : null;
        $existing = $profile && $profile->exists
            ? $profile->applications()->where('job_posting_id', $jobPosting->id)->first()
            : null;
        $alreadyApplied = $existing !== null;
        $withdrawn = $existing?->status === 'withdrawn';
        $deadlinePassed = $jobPosting->application_deadline?->isPast() ?? false;
        $eligibilityProblem = $profile ? $jobPosting->eligibilityProblem($profile) : null;
        $canApply = $candidate && $jobPosting->status === 'published' && (! $alreadyApplied || $withdrawn) && ! $deadlinePassed && $eligibilityProblem === null;
        $hasRules = $jobPosting->eligible_batch_year || $jobPosting->eligible_branch || $jobPosting->min_cgpa !== null;
    @endphp

    <h2 class="page-title">{{ $jobPosting->title }}</h2>
    <p class="muted mb-3">
        {{ $jobPosting->company->name }} · {{ $jobPosting->location ?? 'Location not specified' }} · {{ str_replace('_', ' ', $jobPosting->employment_type) }}
    </p>

    @if ($jobPosting->application_deadline)
        <p class="text-sm font-medium text-gray-800 mb-4">
            Apply by {{ $jobPosting->application_deadline->format('d M Y, H:i') }}
        </p>
    @endif

    <x-flash />

    @if ($jobPosting->status === 'closed')
        <div class="flash-warning">This position is closed.</div>
    @endif

    @if ($hasRules)
        <div class="flash-info">
            <p class="font-semibold">Who can apply</p>
            <ul class="list-disc ml-5 mt-1">
                @if ($jobPosting->eligible_batch_year)
                    <li>Graduation batch: {{ $jobPosting->eligible_batch_year }}</li>
                @endif
                @if ($jobPosting->eligible_branch)
                    <li>Branch: {{ $jobPosting->eligible_branch }}</li>
                @endif
                @if ($jobPosting->min_cgpa !== null)
                    <li>Minimum CGPA: {{ $jobPosting->min_cgpa }}</li>
                @endif
            </ul>
        </div>
    @endif

    <div class="whitespace-pre-line text-sm leading-relaxed text-gray-700">{{ $jobPosting->description }}</div>

    <div class="mt-6">
        @guest
            <a href="{{ route('login') }}" class="btn-primary w-full">Log in to apply</a>
        @else
            @if ($alreadyApplied && ! $withdrawn)
                <div class="flash-success">You have already applied to this drive.</div>
            @elseif ($candidate && $deadlinePassed)
                <div class="flash-error">The application deadline for this drive has passed.</div>
            @elseif ($canApply)
                <form method="POST" action="{{ route('candidate.jobs.apply', $jobPosting) }}">
                    @csrf
                    <button type="submit" class="btn-primary w-full">Apply now</button>
                </form>
            @elseif ($candidate && $jobPosting->status === 'published' && $eligibilityProblem)
                <div class="flash-error">{{ $eligibilityProblem }}</div>
            @endif
        @endguest
    </div>

    <a href="{{ route('jobs.index') }}" class="btn-secondary w-full mt-3">Back to all jobs</a>
</x-guest-layout>