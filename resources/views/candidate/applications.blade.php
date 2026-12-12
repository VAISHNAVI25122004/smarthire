@extends('layouts.candidate')

@section('title', 'My Applications')
@section('header', 'My Applications')

@section('content')
    @php
        $statusMeta = [
            'applied' => ['Under review', 'bg-amber-100 text-amber-800'],
            'shortlisted' => ['Shortlisted', 'bg-emerald-100 text-emerald-800'],
            'interview' => ['Interview', 'bg-blue-100 text-blue-800'],
            'selected' => ['Selected', 'bg-emerald-100 text-emerald-800'],
            'offered' => ['Offer received', 'bg-violet-100 text-violet-800'],
            'accepted' => ['Accepted', 'bg-emerald-100 text-emerald-800'],
            'declined' => ['Declined', 'bg-slate-200 text-slate-700'],
            'expired' => ['Expired', 'bg-slate-200 text-slate-700'],
            'rejected' => ['Rejected', 'bg-rose-100 text-rose-800'],
            'withdrawn' => ['Withdrawn', 'bg-slate-200 text-slate-700'],
        ];
    @endphp

    <div class="max-w-6xl mx-auto space-y-6">
        @if (session('success'))
            <div class="p-3 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 text-sm">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="p-3 rounded-lg bg-rose-50 text-rose-800 border border-rose-200 text-sm">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="p-3 rounded-lg bg-rose-50 text-rose-800 border border-rose-200 text-sm">{{ $errors->first() }}</div>
        @endif

        <div>
            <h2 class="text-2xl font-semibold text-slate-900">My Applications</h2>
            <p class="text-sm text-slate-500">Track your application status in real time.</p>
        </div>

        <form method="GET" action="{{ route('candidate.applications.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="search" id="application-search" placeholder="Search applications..."
                   aria-label="Search applications"
                   class="flex-1 min-w-[200px] rounded-lg border-slate-300 text-sm">

            <select name="status" aria-label="Filter by status" class="rounded-lg border-slate-300 text-sm">
                <option value="">All status</option>
                @foreach ($statusOptions as $option)
                    <option value="{{ $option }}" @selected(($filters['status'] ?? null) === $option)>{{ $statusMeta[$option][0] }}</option>
                @endforeach
            </select>

            <select name="job" aria-label="Filter by job" class="rounded-lg border-slate-300 text-sm">
                <option value="">All jobs</option>
                @foreach ($jobOptions as $job)
                    <option value="{{ $job->id }}" @selected((int) ($filters['job'] ?? 0) === $job->id)>{{ $job->title }}</option>
                @endforeach
            </select>

            <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">Filter</button>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-medium">Job title</th>
                        <th scope="col" class="px-5 py-3 font-medium">Company</th>
                        <th scope="col" class="px-5 py-3 font-medium">Applied on</th>
                        <th scope="col" class="px-5 py-3 font-medium">Match score</th>
                        <th scope="col" class="px-5 py-3 font-medium">Status</th>
                        <th scope="col" class="px-5 py-3 font-medium">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($applications as $application)
                        @php
                            [$label, $pill] = $statusMeta[$application->status] ?? [ucfirst($application->status), 'bg-slate-100 text-slate-700'];
                            if ($application->status === 'interview' && $application->interviews->where('status', 'scheduled')->isNotEmpty()) {
                                $label = 'Interview scheduled';
                            }
                            $score = $application->match_percent;
                            $scoreClass = $score === null ? 'text-slate-400' : ($score >= 70 ? 'text-emerald-600' : ($score >= 40 ? 'text-amber-600' : 'text-rose-600'));
                        @endphp

                        <tr class="application-row">
                            <td class="px-5 py-4 font-medium text-slate-900">{{ $application->jobPosting->title }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $application->jobPosting->company->name }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $application->applied_at?->format('d M Y') ?? '—' }}</td>
                            <td class="px-5 py-4 font-semibold {{ $scoreClass }}">{{ $score !== null ? $score.'%' : '—' }}</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-medium {{ $pill }}">{{ $label }}</span>
                            </td>
                            <td class="px-5 py-4 align-top">
                                <details>
                                    <summary class="cursor-pointer text-blue-600 underline list-none">View</summary>

                                    <div class="mt-3 w-72 space-y-3 rounded-xl border border-slate-200 bg-white p-4 text-sm">
                                        <p class="text-slate-700">Status: <span class="capitalize">{{ $application->status }}</span></p>

                                        @if ($application->recruitmentStage && $application->status !== 'withdrawn')
                                            <p class="text-slate-700">Current stage: {{ $application->recruitmentStage->name }}</p>
                                        @endif

                                        @if ($application->interviews->isNotEmpty())
                                            <div>
                                                <p class="font-medium text-slate-900">Interviews</p>
                                                @foreach ($application->interviews as $interview)
                                                    <p class="text-slate-600">
                                                        {{ $interview->round_name }} · {{ $interview->scheduled_at->format('d M Y, H:i') }} · {{ ucfirst($interview->mode) }}
                                                        @if ($interview->location) — {{ $interview->location }} @endif
                                                        · <span class="capitalize">{{ $interview->status }}</span>
                                                    </p>
                                                @endforeach
                                            </div>
                                        @endif

                                        @if ($application->offer)
                                            <div class="border-t border-slate-100 pt-3">
                                                <p class="font-medium text-slate-900">Offer</p>
                                                <p class="text-slate-600">
                                                    {{ $application->offer->package }}
                                                    @if ($application->offer->joining_date) · Joining {{ $application->offer->joining_date->format('d M Y') }} @endif
                                                    @if ($application->offer->status === 'pending') · Respond by {{ $application->offer->expires_at->format('d M Y, H:i') }} @endif
                                                </p>

                                                @if ($application->offer->status === 'pending' && $application->offer->expires_at->isFuture())
                                                    <div class="mt-2 flex gap-3">
                                                        <form method="POST" action="{{ route('candidate.applications.offer.respond', $application) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="response" value="accepted">
                                                            <button class="rounded-md bg-slate-900 px-3 py-1 text-sm text-white">Accept</button>
                                                        </form>

                                                        <form method="POST" action="{{ route('candidate.applications.offer.respond', $application) }}"
                                                              onsubmit="return confirm('Decline this offer? This cannot be undone.');">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="response" value="declined">
                                                            <button class="rounded-md border border-slate-300 px-3 py-1 text-sm">Decline</button>
                                                        </form>
                                                    </div>
                                                @else
                                                    <p class="capitalize text-slate-600">Offer {{ $application->offer->status }}</p>
                                                @endif
                                            </div>
                                        @endif

                                        @if ($application->status === 'applied')
                                            <form method="POST" action="{{ route('candidate.applications.withdraw', $application) }}" class="border-t border-slate-100 pt-3">
                                                @csrf
                                                @method('PATCH')
                                                <button class="underline text-slate-700">Withdraw application</button>
                                            </form>
                                        @endif
                                    </div>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-6 text-slate-600">
                                You have not applied to any jobs yet. <a class="underline" href="{{ route('jobs.index') }}">Browse jobs</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.getElementById('application-search')?.addEventListener('input', function () {
            const term = this.value.trim().toLowerCase();
            document.querySelectorAll('.application-row').forEach(function (row) {
                row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
            });
        });
    </script>
@endsection