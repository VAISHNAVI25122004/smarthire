@extends(auth()->check() && auth()->user()->isCandidate() ? 'layouts.candidate' : 'layouts.public')

@section('title', 'Job Postings')
@section('header', 'Job Postings')

@section('content')
    <div class="max-w-6xl mx-auto space-y-6">
        <div>
            <h2 class="text-2xl font-semibold text-slate-900">Job Postings</h2>
            <p class="text-sm text-slate-500">Explore the latest opportunities from top companies.</p>
        </div>

        <form method="GET" action="{{ route('jobs.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search jobs..."
                   aria-label="Search jobs by title"
                   class="flex-1 min-w-[200px] rounded-lg border-slate-300 text-sm">

            <details class="relative">
                <summary class="cursor-pointer list-none rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700">Filter</summary>
                <div class="absolute right-0 z-10 mt-2 w-64 space-y-3 rounded-xl border border-slate-200 bg-white p-4 shadow-lg">
                    <select name="location" aria-label="Filter jobs by location" class="w-full rounded-lg border-slate-300 text-sm">
                        <option value="">All locations</option>
                        @foreach ($locations as $loc)
                            <option value="{{ $loc }}" @selected(request('location') === $loc)>{{ $loc }}</option>
                        @endforeach
                    </select>
                    <select name="type" aria-label="Filter jobs by employment type" class="w-full rounded-lg border-slate-300 text-sm">
                        <option value="">All types</option>
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="w-full rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">Apply filters</button>
                </div>
            </details>

            <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Search</button>
        </form>

        @if ($isCandidate)
            <div class="flex flex-wrap gap-2 text-sm">
                @foreach (['all' => 'All Jobs', 'applied' => 'Applied', 'upcoming' => 'Upcoming', 'closed' => 'Closed'] as $key => $label)
                    <a href="{{ request()->fullUrlWithQuery(['tab' => $key, 'page' => null]) }}"
                       class="rounded-lg px-4 py-2 {{ $tab === $key ? 'bg-blue-600 text-white' : 'border border-slate-200 bg-white text-slate-700' }}">
                        {{ $label }} ({{ $counts[$key] }})
                    </a>
                @endforeach
            </div>
        @endif

        <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
            @forelse ($jobs as $job)
                @php
                    $state = $statuses[$job->id] ?? 'open';
                    $problem = $problems[$job->id] ?? null;
                    $deadline = $job->application_deadline ? \Illuminate\Support\Carbon::parse($job->application_deadline) : null;
                    $canApply = in_array($state, ['open', 'closing_soon'], true) && $problem === null;
                    $pillClass = match ($state) {
                        'applied' => 'bg-violet-100 text-violet-800',
                        'closed' => 'bg-slate-200 text-slate-700',
                        'closing_soon' => 'bg-amber-100 text-amber-800',
                        default => 'bg-emerald-100 text-emerald-800',
                    };
                    $pillLabel = match ($state) {
                        'applied' => 'Applied',
                        'closed' => 'Closed',
                        'closing_soon' => 'Closing soon',
                        default => 'Open',
                    };
                @endphp

                <div class="flex flex-wrap items-center gap-4 px-5 py-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-slate-100 font-semibold text-slate-700" aria-hidden="true">
                        {{ strtoupper(substr($job->company->name, 0, 1)) }}
                    </div>

                    <div class="min-w-0 flex-1">
                        <a href="{{ route('jobs.show', $job) }}" class="font-semibold text-slate-900 hover:underline">{{ $job->title }}</a>
                        <p class="text-xs text-slate-500">
                            {{ $job->company->name }} · {{ str_replace('_', ' ', $job->employment_type) }} · {{ $job->location ?? 'Location not specified' }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            @if ($job->package_lpa) {{ $job->package_lpa }} LPA @endif
                            @if ($deadline) · Apply by {{ $deadline->format('d M Y') }} @endif
                        </p>
                        @if ($isCandidate && $problem && in_array($state, ['open', 'closing_soon'], true))
                            <p class="mt-1 text-xs text-rose-700">{{ $problem }}</p>
                        @endif
                    </div>

                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $pillClass }}">{{ $pillLabel }}</span>

                    @if ($canApply)
                        @if ($isCandidate)
                            <form method="POST" action="{{ route('jobs.apply', $job) }}">
                                @csrf
                                <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Apply Now</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Apply Now</a>
                        @endif
                    @endif
                </div>
            @empty
                <p class="px-5 py-6 text-sm text-slate-500">No jobs match these filters.</p>
            @endforelse
        </div>

        <div>{{ $jobs->links() }}</div>
    </div>
@endsection