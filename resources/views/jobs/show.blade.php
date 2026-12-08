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
        $eligibilityProblems = $profile ? $jobPosting->eligibilityProblems($profile) : [];
        $eligibilityProblem = $eligibilityProblems[0] ?? null;
        $canApply = $candidate && $jobPosting->status === 'published' && (! $alreadyApplied || $withdrawn) && ! $deadlinePassed && $eligibilityProblem === null;
        $branchList = $jobPosting->allowedBranches();
        $hasRules = $jobPosting->eligible_batch_year
            || $branchList !== []
            || $jobPosting->min_cgpa !== null
            || $jobPosting->min_twelfth_percentage !== null
            || $jobPosting->max_backlogs !== null
            || $jobPosting->max_academic_gap_years !== null
            || $jobPosting->min_experience_years !== null;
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
                @if ($branchList !== [])
                    <li>Branch: {{ implode(', ', $branchList) }}</li>
                @endif
                @if ($jobPosting->min_cgpa !== null)
                    <li>Minimum CGPA: {{ $jobPosting->min_cgpa }}</li>
                @endif
                @if ($jobPosting->min_twelfth_percentage !== null)
                    <li>Minimum 12th percentage: {{ $jobPosting->min_twelfth_percentage }}%</li>
                @endif
                @if ($jobPosting->max_backlogs !== null)
                    <li>Active backlogs allowed: up to {{ $jobPosting->max_backlogs }}</li>
                @endif
                @if ($jobPosting->max_academic_gap_years !== null)
                    <li>Academic gap allowed: up to {{ $jobPosting->max_academic_gap_years }} year(s)</li>
                @endif
                @if ($jobPosting->min_experience_years !== null)
                    <li>Experience: at least {{ $jobPosting->min_experience_years }} year(s)</li>
                @endif
            </ul>
        </div>
    @endif

    <div class="mt-4 space-y-4 text-sm">
        @if ($jobPosting->package_lpa !== null)
            <div>
                <p class="font-semibold">Package</p>
                <p class="text-gray-700">{{ $jobPosting->package_lpa }} LPA</p>
            </div>
        @endif

        @if ($jobPosting->required_skills)
            <div>
                <p class="font-semibold">Skills required</p>
                <p class="text-gray-700">{{ implode(', ', $jobPosting->required_skills) }}</p>
            </div>
        @endif

        @if ($jobPosting->selection_process)
            <div>
                <p class="font-semibold">Selection process</p>
                <div class="whitespace-pre-line text-gray-700">{{ $jobPosting->selection_process }}</div>
            </div>
        @endif

        @if ($jobPosting->benefits)
            <div>
                <p class="font-semibold">Benefits</p>
                <div class="whitespace-pre-line text-gray-700">{{ $jobPosting->benefits }}</div>
            </div>
        @endif
    </div>

    <div class="mt-6">
        <p class="font-semibold text-sm">About the role</p>
        <div class="whitespace-pre-line text-sm leading-relaxed text-gray-700 mt-1">{{ $jobPosting->description }}</div>
    </div>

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
            @elseif ($candidate && $jobPosting->status === 'published' && $eligibilityProblems !== [])
                <div class="flash-error">
                    <p class="font-semibold">You are not eligible for this drive:</p>
                    <ul class="list-disc ml-5 mt-1">
                        @foreach ($eligibilityProblems as $problem)
                            <li>{{ $problem }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        @endguest
    </div>

    <a href="{{ route('jobs.index') }}" class="btn-secondary w-full mt-3">Back to all jobs</a>
</x-guest-layout>