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

    <h2 class="text-2xl font-semibold">{{ $jobPosting->title }}</h2>
    <p class="text-sm text-gray-600 mb-2">
        {{ $jobPosting->company->name }} · {{ $jobPosting->location ?? 'Location not specified' }} · {{ str_replace('_', ' ', $jobPosting->employment_type) }}
    </p>
    @if ($jobPosting->application_deadline)
        <p class="text-sm font-medium mb-4">
            Apply by {{ $jobPosting->application_deadline->format('d M Y, H:i') }}
        </p>
    @endif

    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
    @endif

    @if ($jobPosting->status === 'closed')
        <p class="mb-4 p-3 bg-yellow-100 text-yellow-800 rounded">This position is closed.</p>
    @endif

    @if ($hasRules)
        <div class="mb-4 p-4 bg-blue-50 text-blue-900 rounded">
            <p class="font-semibold text-sm">Who can apply</p>
            <ul class="list-disc ml-5 text-sm mt-1">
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

    <div class="bg-white shadow rounded-lg p-6 whitespace-pre-line">{{ $jobPosting->description }}</div>

    <div class="mt-4">
        @guest
            <a class="underline" href="{{ route('login') }}">Log in to apply</a>
        @else
            @if ($alreadyApplied && ! $withdrawn)
                <p class="text-green-700 font-medium">You have already applied to this drive.</p>
            @elseif ($candidate && $deadlinePassed)
                <p class="text-red-700">The application deadline for this drive has passed.</p>
            @elseif ($canApply)
                <form method="POST" action="{{ route('candidate.jobs.apply', $jobPosting) }}">
                    @csrf
                    <button class="px-4 py-2 bg-gray-800 text-white rounded-md">Apply now</button>
                </form>
            @elseif ($candidate && $jobPosting->status === 'published' && $eligibilityProblem)
                <p class="text-red-700">{{ $eligibilityProblem }}</p>
            @endif
        @endguest
    </div>

    <a href="{{ route('jobs.index') }}" class="inline-block mt-4 underline">Back to all jobs</a>
</x-guest-layout>