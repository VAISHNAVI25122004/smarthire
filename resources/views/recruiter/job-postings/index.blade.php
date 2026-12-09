@extends('layouts.recruiter')

@section('title', 'Job postings')
@section('header', 'Job postings')

@section('content')
    @php
        $active = $status ?: 'all';
        $tabs = [
            'all' => ['All jobs', $counts['all']],
            'published' => ['Published', $counts['published']],
            'draft' => ['Drafts', $counts['draft']],
            'closed' => ['Closed', $counts['closed']],
        ];
    @endphp

    <div class="max-w-7xl mx-auto space-y-6">
        <x-flash />

        @if ($errors->any())
            <p class="rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</p>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Job management</h2>
                <p class="text-sm text-slate-500">Create and manage {{ $company->name }} job postings</p>
            </div>
            <a href="{{ route('recruiter.job-postings.create') }}"
               class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                + Create job
            </a>
        </div>

        <div class="flex gap-6 border-b border-slate-200 text-sm overflow-x-auto">
            @foreach ($tabs as $key => [$label, $count])
                <a href="{{ route('recruiter.job-postings.index', $key === 'all' ? [] : ['status' => $key]) }}"
                   class="-mb-px whitespace-nowrap border-b-2 pb-3 {{ $active === $key ? 'border-blue-600 text-blue-600 font-medium' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                    {{ $label }} ({{ $count }})
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('recruiter.job-postings.index') }}" class="flex flex-wrap items-center gap-3">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input type="search" name="q" value="{{ $search }}" placeholder="Search jobs by title"
                   aria-label="Search jobs by title"
                   class="w-full sm:w-72 rounded-lg border-slate-300 text-sm">
            <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">Search</button>
            @if ($search !== '')
                <a href="{{ route('recruiter.job-postings.index', $status ? ['status' => $status] : []) }}" class="text-sm underline">Clear</a>
            @endif
        </form>

        <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">Job title</th>
                        <th class="px-4 py-3 font-medium">Location</th>
                        <th class="px-4 py-3 font-medium">Applicants</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium">Deadline</th>
                        <th class="px-4 py-3 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($jobs as $job)
                        @php
                            $badge = match ($job->status) {
                                'published' => 'bg-green-100 text-green-700',
                                'draft' => 'bg-amber-100 text-amber-700',
                                default => 'bg-slate-200 text-slate-700',
                            };
                        @endphp
                        <tr class="align-top">
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-900">{{ $job->title }}</p>
                                <p class="text-xs text-slate-500">{{ str_replace('_', ' ', $job->employment_type) }}</p>
                            </td>
                            <td class="px-4 py-3">{{ $job->location ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $job->applicants_count }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-1 text-xs font-medium capitalize {{ $badge }}">{{ $job->status }}</span>
                            </td>
                            <td class="px-4 py-3">{{ $job->application_deadline?->format('d M Y') ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap items-center gap-3">
                                    <a href="{{ route('recruiter.job-postings.applications', $job) }}" class="text-blue-600 hover:underline">Applicants</a>

                                    @if ($job->status !== 'closed')
                                        <a href="{{ route('recruiter.job-postings.edit', $job) }}" class="text-slate-700 hover:underline">Edit</a>
                                    @endif

                                    @if ($job->status === 'draft')
                                        <form method="POST" action="{{ route('recruiter.job-postings.publish', $job) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="text-green-700 hover:underline">Publish</button>
                                        </form>
                                    @endif

                                    @if ($job->status === 'published')
                                        <form method="POST" action="{{ route('recruiter.job-postings.close', $job) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="text-red-700 hover:underline">Close</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-slate-500">No jobs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $jobs->links() }}</div>
    </div>
@endsection