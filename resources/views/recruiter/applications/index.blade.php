@extends('layouts.recruiter')

@section('title', 'Applicants')
@section('header', 'Applicants')

@section('content')
    <div class="max-w-6xl mx-auto space-y-6">
        @if (session('success'))
            <div class="p-3 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 text-sm">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="p-3 rounded-lg bg-rose-50 text-rose-800 border border-rose-200 text-sm">{{ $errors->first() }}</div>
        @endif

        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Applicants: {{ $jobPosting->title }}</h2>
                <p class="text-sm text-slate-500">{{ $applications->total() }} {{ Str::plural('applicant', $applications->total()) }}</p>
            </div>
            <a href="{{ route('recruiter.job-postings.questions', $jobPosting) }}"
               class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50">Question bank</a>
        </div>

        <form method="GET" action="{{ route('recruiter.job-postings.applications', $jobPosting) }}"
              class="bg-white rounded-xl border border-slate-200 p-4 flex flex-wrap gap-3 items-end text-sm">
            <div>
                <label for="filter-status" class="block text-xs text-slate-600">Status</label>
                <select id="filter-status" name="status" class="border-slate-300 rounded-lg text-sm">
                    <option value="">All</option>
                    @foreach (['applied', 'shortlisted', 'interview', 'selected', 'offered', 'accepted', 'declined', 'expired', 'rejected', 'withdrawn'] as $option)
                        <option value="{{ $option }}" @selected(($filters['status'] ?? null) === $option)>{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-stage" class="block text-xs text-slate-600">Stage</label>
                <select id="filter-stage" name="stage" class="border-slate-300 rounded-lg text-sm">
                    <option value="">All</option>
                    @foreach ($jobPosting->stages as $stage)
                        <option value="{{ $stage->id }}" @selected((int) ($filters['stage'] ?? 0) === $stage->id)>{{ $stage->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-branch" class="block text-xs text-slate-600">Branch</label>
                <input id="filter-branch" type="text" name="branch" value="{{ $filters['branch'] ?? '' }}"
                       placeholder="e.g. Information Technology" class="border-slate-300 rounded-lg text-sm">
            </div>

            <div>
                <label for="filter-sort" class="block text-xs text-slate-600">Sort by</label>
                <select id="filter-sort" name="sort" class="border-slate-300 rounded-lg text-sm">
                    <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>Latest applied</option>
                    <option value="match" @selected(($filters['sort'] ?? null) === 'match')>Best match</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm">Filter</button>
                <a href="{{ route('recruiter.job-postings.applications', $jobPosting) }}" class="px-3 py-2 underline text-sm self-center">Clear</a>
            </div>
        </form>

        <form id="bulk-update" method="POST" action="{{ route('recruiter.job-postings.applications.bulk', $jobPosting) }}"
              class="bg-white rounded-xl border border-slate-200 p-4 flex flex-wrap gap-3 items-end text-sm">
            @csrf
            <label class="flex items-center gap-2 pb-2">
                <input type="checkbox" id="select-all" aria-label="Select all applicants" class="rounded">
                <span>Select all on this page</span>
            </label>
            <div>
                <label for="bulk-status" class="block text-xs text-slate-600">Bulk action on ticked applicants</label>
                <select id="bulk-status" name="status" required class="border-slate-300 rounded-lg text-sm">
                    <option value="shortlisted">Shortlist</option>
                    <option value="rejected">Reject</option>
                </select>
            </div>
            <button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm">Apply to ticked</button>
            <p class="text-xs text-slate-500">Applicants whose current status doesn't allow this change are skipped.</p>
        </form>

        <div class="space-y-4">
            @forelse ($applications as $application)
                @php
                    $name = $application->candidateProfile->user->name;
                    $match = $application->match;
                    $percent = $match['percent'] ?? null;
                    $analysisResume = $application->current_resume ?? $application->resume;
                    $timelineGaps = $analysisResume?->analysis['timeline']['gaps'] ?? [];
                    // Offer statuses are set by the offer form below, not this dropdown.
                    $next = array_values(array_intersect(
                        \App\Services\ApplicationStatusService::nextStatuses($application->status),
                        ['shortlisted', 'interview', 'selected', 'rejected']
                    ));
                    $barClass = $percent === null ? 'bg-slate-300' : ($percent >= 70 ? 'bg-emerald-500' : ($percent >= 40 ? 'bg-amber-500' : 'bg-rose-500'));
                    $statusClass = match ($application->status) {
                        'shortlisted' => 'bg-violet-100 text-violet-800',
                        'interview' => 'bg-amber-100 text-amber-800',
                        'selected', 'offered', 'accepted' => 'bg-emerald-100 text-emerald-800',
                        'rejected', 'declined', 'expired' => 'bg-rose-100 text-rose-800',
                        'withdrawn' => 'bg-slate-200 text-slate-700',
                        default => 'bg-blue-100 text-blue-800',
                    };
                @endphp

                <article class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
                    {{-- Header: selection, name, status and stage --}}
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <input type="checkbox" name="application_ids[]" value="{{ $application->id }}" form="bulk-update"
                                   class="bulk-check mt-1 rounded" aria-label="Select {{ $name }}">
                            <div>
                                <h3 class="font-semibold text-slate-900">{{ $name }}</h3>
                                <p class="text-sm text-slate-500">{{ $application->candidateProfile->headline ?? '—' }}</p>
                                <p class="text-xs text-slate-500 mt-1">Applied {{ $application->applied_at?->diffForHumans() ?? '—' }}</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 text-sm">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium capitalize {{ $statusClass }}">{{ $application->status }}</span>
                            <span class="px-2.5 py-1 rounded-full text-xs bg-slate-100 text-slate-700">{{ $application->recruitmentStage?->name ?? 'Not staged' }}</span>
                        </div>
                    </div>

                    {{-- AI match and candidate details --}}
                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="rounded-lg bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-600">AI match</p>
                            @if ($match)
                                <div class="flex items-center gap-3 mt-2">
                                    <span class="text-2xl font-semibold text-slate-900">{{ $percent }}%</span>
                                    <div class="flex-1 h-2 rounded-full bg-slate-200 overflow-hidden">
                                        <div class="h-2 rounded-full {{ $barClass }}" style="width: {{ $percent }}%"></div>
                                    </div>
                                </div>
                                <p class="text-xs text-slate-600 mt-2">{{ count($match['matched']) }} of {{ $match['required'] }} required skills</p>
                                @if ($match['missing'])
                                    <div class="flex flex-wrap gap-1 mt-2">
                                        @foreach ($match['missing'] as $missingSkill)
                                            <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 text-xs">Missing: {{ $missingSkill }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            @else
                                <p class="text-sm text-slate-500 mt-2">No match score yet.</p>
                            @endif

                            @if ($timelineGaps)
                                <p class="mt-3 text-xs text-amber-700">
                                    Gaps:
                                    @foreach ($timelineGaps as $gap)
                                        {{ $gap['from'] }} to {{ $gap['to'] }} ({{ $gap['months'] }} months)@if (! $loop->last), @endif
                                    @endforeach
                                </p>
                            @endif
                        </div>

                        <div class="rounded-lg bg-slate-50 p-4 text-sm space-y-3">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-600">Skills (self-declared)</p>
                                <p class="mt-1">{{ $application->candidateProfile->skills ?? '—' }}</p>
                            </div>

                            @if (! empty($application->screening_answers))
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-600">Screening answers</p>
                                    <div class="mt-1 space-y-1 text-xs text-slate-700">
                                        @foreach ($application->screening_answers as $answer)
                                            <div>{{ $answer['question'] }}: <span class="font-medium">{{ $answer['answer'] }}</span></div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div>
                                @if ($application->current_resume ?? $application->resume)
                                    <a class="underline text-blue-600" href="{{ route('resumes.download', $application->current_resume ?? $application->resume) }}">Download resume</a>
                                @else
                                    <span class="text-slate-500">No resume</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Stage and status actions --}}
                    <div class="flex flex-wrap items-end gap-6 border-t border-slate-100 pt-4">
                        @if (in_array($application->status, ['applied', 'shortlisted', 'interview', 'selected'], true))
                            <form method="POST" action="{{ route('recruiter.applications.move-stage', $application) }}" class="flex gap-2 items-end">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <p class="text-xs text-slate-600 mb-1">Stage</p>
                                    <select name="stage_id" class="border-slate-300 rounded-lg text-sm"
                                            aria-label="Move {{ $name }} to stage">
                                        @foreach ($jobPosting->stages as $stage)
                                            <option value="{{ $stage->id }}" @selected((int) $application->recruitment_stage_id === $stage->id)>{{ $stage->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button class="px-3 py-2 rounded-lg bg-slate-900 text-white text-sm">Move</button>
                            </form>
                        @endif

                        @if ($next)
                            <form method="POST" action="{{ route('recruiter.applications.update-status', $application) }}" class="flex gap-2 items-end">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <p class="text-xs text-slate-600 mb-1">Change status</p>
                                    <select name="status" class="border-slate-300 rounded-lg text-sm"
                                            aria-label="New status for {{ $name }}">
                                        @foreach ($next as $option)
                                            <option value="{{ $option }}">{{ ucfirst($option) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button class="px-3 py-2 rounded-lg bg-slate-900 text-white text-sm">Save</button>
                            </form>
                        @endif
                    </div>

                    {{-- Resume analysis and skill corrections --}}
                    @if ($analysisResume)
                        <details class="rounded-lg border border-slate-200">
                            <summary class="cursor-pointer px-4 py-3 text-sm font-medium text-slate-800">Resume analysis and skill corrections</summary>
                            <div class="p-4 text-sm">
                                @include('skills.partials.corrections', [
                                    'resume' => $analysisResume,
                                    'storeRoute' => route('recruiter.resumes.skills.store', $analysisResume),
                                ])
                            </div>
                        </details>
                    @endif

                    {{-- Interviews, scorecards, scheduling and offer --}}
                    <details class="rounded-lg border border-slate-200">
                        <summary class="cursor-pointer px-4 py-3 text-sm font-medium text-slate-800">Interviews, scorecards and offer</summary>
                        <div class="p-4 space-y-6">
                            <div class="grid gap-6 md:grid-cols-2">
                                <div>
                                    <h4 class="font-semibold text-slate-900 mb-2">Interview rounds</h4>
                                    @forelse ($application->interviews as $interview)
                                        <div class="mb-4 border border-slate-200 rounded-lg p-3 bg-white">
                                            <div class="font-medium text-sm">
                                                {{ $interview->round_name }} · {{ $interview->scheduled_at->format('d M Y, H:i') }}
                                                · {{ ucfirst($interview->mode) }}
                                                @if ($interview->location) — {{ $interview->location }} @endif
                                                · <span class="capitalize">{{ $interview->status }}</span>
                                            </div>

                                            @if ($interview->questions)
                                                <ul class="mt-2 list-disc ml-5 text-xs text-slate-700">
                                                    @foreach ($interview->questions as $askedQuestion)
                                                        <li>{{ $askedQuestion }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif

                                            @if ($interview->status === 'scheduled')
                                                <div class="mt-2 flex flex-wrap items-start gap-6">
                                                    <details class="text-xs">
                                                        <summary class="cursor-pointer underline">Reschedule</summary>
                                                        <form method="POST" action="{{ route('recruiter.interviews.reschedule', $interview) }}" class="mt-2 grid gap-2">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="datetime-local" name="scheduled_at" required
                                                                   aria-label="New date and time for {{ $interview->round_name }}"
                                                                   class="border-slate-300 rounded-lg text-sm">
                                                            <select name="mode" class="border-slate-300 rounded-lg text-sm"
                                                                    aria-label="Interview mode for {{ $interview->round_name }}">
                                                                <option value="online" @selected($interview->mode === 'online')>Online</option>
                                                                <option value="onsite" @selected($interview->mode === 'onsite')>Onsite</option>
                                                            </select>
                                                            <input name="location" value="{{ $interview->location }}" placeholder="Link or room (optional)"
                                                                   aria-label="Link or room for {{ $interview->round_name }}"
                                                                   class="border-slate-300 rounded-lg text-sm">
                                                            <button class="px-3 py-1 bg-slate-900 text-white rounded-lg text-sm justify-self-start">Save new time</button>
                                                        </form>
                                                    </details>

                                                    <form method="POST" action="{{ route('recruiter.interviews.cancel', $interview) }}"
                                                          onsubmit="return confirm('Cancel this interview? The candidate will be notified.');">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button class="text-xs underline text-rose-700">Cancel interview</button>
                                                    </form>
                                                </div>
                                            @endif

                                            @forelse ($interview->scorecards as $card)
                                                <div class="text-xs text-slate-700 mt-1">
                                                    {{ $card->user->name }}: {{ $card->rating }}/5, {{ str_replace('_', ' ', $card->recommendation) }}
                                                    @if ($card->notes) — {{ $card->notes }} @endif
                                                </div>
                                            @empty
                                                <div class="text-xs text-slate-500 mt-1">No scorecards yet.</div>
                                            @endforelse

                                            <form method="POST" action="{{ route('recruiter.interviews.scorecard', $interview) }}" class="mt-3 grid gap-2 md:grid-cols-4">
                                                @csrf
                                                <select name="rating" class="border-slate-300 rounded-lg text-sm" required
                                                        aria-label="Rating out of 5 for {{ $interview->round_name }}">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <option value="{{ $i }}">{{ $i }}/5</option>
                                                    @endfor
                                                </select>
                                                <select name="recommendation" class="border-slate-300 rounded-lg text-sm" required
                                                        aria-label="Recommendation for {{ $interview->round_name }}">
                                                    <option value="strong_yes">Strong yes</option>
                                                    <option value="yes">Yes</option>
                                                    <option value="no">No</option>
                                                    <option value="strong_no">Strong no</option>
                                                </select>
                                                <input name="notes" placeholder="Notes (optional)"
                                                       aria-label="Scorecard notes for {{ $interview->round_name }}"
                                                       class="border-slate-300 rounded-lg text-sm md:col-span-2">
                                                <button class="px-3 py-1 bg-slate-900 text-white rounded-lg text-sm justify-self-start md:col-span-4">Save scorecard</button>
                                            </form>
                                        </div>
                                    @empty
                                        <p class="text-slate-500 text-sm">No interview rounds yet.</p>
                                    @endforelse
                                </div>

                                <div>
                                    <h4 class="font-semibold text-slate-900 mb-2">Schedule a round</h4>
                                    @if (in_array($application->status, ['shortlisted', 'interview'], true))
                                        <form method="POST" action="{{ route('recruiter.applications.interviews.store', $application) }}" class="grid gap-2">
                                            @csrf
                                            <input name="round_name" placeholder="Round name, e.g. Technical 1" required
                                                   aria-label="Round name"
                                                   class="border-slate-300 rounded-lg text-sm">
                                            <input type="datetime-local" name="scheduled_at" required
                                                   aria-label="Round date and time"
                                                   class="border-slate-300 rounded-lg text-sm">
                                            <select name="mode" class="border-slate-300 rounded-lg text-sm"
                                                    aria-label="Round mode">
                                                <option value="online">Online</option>
                                                <option value="onsite">Onsite</option>
                                            </select>
                                            <input name="location" placeholder="Link or room (optional)"
                                                   aria-label="Round link or room"
                                                   class="border-slate-300 rounded-lg text-sm">

                                            @if ($jobPosting->interviewQuestions->isNotEmpty())
                                                <fieldset class="grid gap-1 text-sm">
                                                    <legend class="text-xs text-slate-600">Questions for this round</legend>
                                                    @foreach ($jobPosting->interviewQuestions as $bankQuestion)
                                                        <label class="flex items-start gap-2">
                                                            <input type="checkbox" name="question_ids[]" value="{{ $bankQuestion->id }}" class="mt-1 rounded">
                                                            <span>{{ $bankQuestion->question }}</span>
                                                        </label>
                                                    @endforeach
                                                </fieldset>
                                            @endif

                                            <button class="px-3 py-1 bg-slate-900 text-white rounded-lg text-sm justify-self-start">Schedule</button>
                                        </form>
                                    @else
                                        <p class="text-slate-500 text-sm">Rounds can be scheduled once the candidate is shortlisted.</p>
                                    @endif
                                </div>
                            </div>

                            <div class="border-t border-slate-100 pt-4">
                                <h4 class="font-semibold text-slate-900 mb-2">Offer</h4>
                                @if ($application->offer)
                                    <p class="text-sm">
                                        {{ $application->offer->package }}
                                        @if ($application->offer->joining_date) · Joining {{ $application->offer->joining_date->format('d M Y') }} @endif
                                        · Expires {{ $application->offer->expires_at->format('d M Y, H:i') }}
                                        · <span class="capitalize">{{ $application->offer->status }}</span>
                                    </p>
                                @elseif ($application->status === 'selected')
                                    <form method="POST" action="{{ route('recruiter.applications.offer.store', $application) }}" class="grid gap-2 md:grid-cols-4">
                                        @csrf
                                        <input name="package" placeholder="Package, e.g. 6.5 LPA" required
                                               aria-label="Offer package"
                                               class="border-slate-300 rounded-lg text-sm">
                                        <input type="date" name="joining_date"
                                               aria-label="Joining date"
                                               class="border-slate-300 rounded-lg text-sm">
                                        <input type="datetime-local" name="expires_at" required
                                               aria-label="Offer expiry date and time"
                                               class="border-slate-300 rounded-lg text-sm">
                                        <button class="px-3 py-1 bg-slate-900 text-white rounded-lg text-sm justify-self-start">Release offer</button>
                                    </form>
                                @else
                                    <p class="text-slate-500 text-sm">Offers can be released once the candidate is selected.</p>
                                @endif
                            </div>
                        </div>
                    </details>
                </article>
            @empty
                <div class="bg-white rounded-xl border border-slate-200 p-5 text-sm text-slate-500">
                    {{ collect($filters)->filter()->isEmpty() ? 'No applications yet.' : 'No applications match these filters.' }}
                </div>
            @endforelse
        </div>

        <div>{{ $applications->links() }}</div>
    </div>

    <script>
        document.getElementById('select-all')?.addEventListener('change', function () {
            document.querySelectorAll('.bulk-check').forEach(function (box) {
                box.checked = this.checked;
            }, this);
        });
    </script>
@endsection