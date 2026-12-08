<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Applicants: {{ $jobPosting->title }}
            <a href="{{ route('recruiter.job-postings.questions', $jobPosting) }}" class="ms-4 text-sm underline">Question bank</a>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="p-3 bg-red-100 text-red-800 rounded">{{ $errors->first() }}</div>
            @endif

            <form method="GET" action="{{ route('recruiter.job-postings.applications', $jobPosting) }}"
                  class="bg-white shadow sm:rounded-lg p-4 flex flex-wrap gap-3 items-end text-sm">
                <div>
                    <label for="filter-status" class="block text-xs text-gray-600">Status</label>
                    <select id="filter-status" name="status" class="border-gray-300 rounded-md text-sm">
                        <option value="">All</option>
                        @foreach (['applied', 'shortlisted', 'interview', 'selected', 'offered', 'accepted', 'declined', 'expired', 'rejected', 'withdrawn'] as $option)
                            <option value="{{ $option }}" @selected(($filters['status'] ?? null) === $option)>{{ ucfirst($option) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter-stage" class="block text-xs text-gray-600">Stage</label>
                    <select id="filter-stage" name="stage" class="border-gray-300 rounded-md text-sm">
                        <option value="">All</option>
                        @foreach ($jobPosting->stages as $stage)
                            <option value="{{ $stage->id }}" @selected((int) ($filters['stage'] ?? 0) === $stage->id)>{{ $stage->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter-branch" class="block text-xs text-gray-600">Branch</label>
                    <input id="filter-branch" type="text" name="branch" value="{{ $filters['branch'] ?? '' }}"
                           placeholder="e.g. Information Technology" class="border-gray-300 rounded-md text-sm">
                </div>

                <div>
                    <label for="filter-sort" class="block text-xs text-gray-600">Sort by</label>
                    <select id="filter-sort" name="sort" class="border-gray-300 rounded-md text-sm">
                        <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>Latest applied</option>
                        <option value="match" @selected(($filters['sort'] ?? null) === 'match')>Best match</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button class="px-3 py-1 bg-gray-800 text-white rounded-md text-sm">Filter</button>
                    <a href="{{ route('recruiter.job-postings.applications', $jobPosting) }}" class="px-3 py-1 underline text-sm self-center">Clear</a>
                </div>
            </form>

            <form id="bulk-update" method="POST" action="{{ route('recruiter.job-postings.applications.bulk', $jobPosting) }}"
                  class="bg-white shadow sm:rounded-lg p-4 flex flex-wrap gap-3 items-end text-sm">
                @csrf
                <div>
                    <label for="bulk-status" class="block text-xs text-gray-600">Bulk action on ticked applicants</label>
                    <select id="bulk-status" name="status" required class="border-gray-300 rounded-md text-sm">
                        <option value="shortlisted">Shortlist</option>
                        <option value="rejected">Reject</option>
                    </select>
                </div>
                <button class="px-3 py-1 bg-gray-800 text-white rounded-md text-sm">Apply to ticked</button>
                <p class="text-xs text-gray-500">Applicants whose current status doesn't allow this change are skipped.</p>
            </form>

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">
                                <input type="checkbox" id="select-all" aria-label="Select all applicants" class="rounded">
                            </th>
                            <th class="p-3">Candidate</th>
                            <th class="p-3">Headline</th>
                            <th class="p-3">Skills (self-declared)</th>
                            <th class="p-3">Resume analysis</th>
                            <th class="p-3">Resume</th>
                            <th class="p-3">Stage</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Change status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($applications as $application)
                            @php
                                // Offer statuses are set by the offer form below, not this dropdown.
                                $next = array_values(array_intersect(
                                    \App\Services\ApplicationStatusService::nextStatuses($application->status),
                                    ['shortlisted', 'interview', 'selected', 'rejected']
                                ));
                            @endphp
                            <tr class="border-t align-top">
                                <td class="p-3">
                                    <input type="checkbox" name="application_ids[]" value="{{ $application->id }}" form="bulk-update"
                                           class="bulk-check rounded"
                                           aria-label="Select {{ $application->candidateProfile->user->name }}">
                                </td>
                                <td class="p-3">
                                    {{ $application->candidateProfile->user->name }}

                                    @if (! empty($application->screening_answers))
                                        <div class="mt-2 space-y-1 text-xs text-gray-700">
                                            <p class="font-semibold">Screening answers</p>
                                            @foreach ($application->screening_answers as $answer)
                                                <div>{{ $answer['question'] }}: <span class="font-medium">{{ $answer['answer'] }}</span></div>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="p-3">{{ $application->candidateProfile->headline ?? '—' }}</td>
                                <td class="p-3">{{ $application->candidateProfile->skills ?? '—' }}</td>
                                <td class="p-3">
                                    @php
                                        // The candidate's current resume, where their skill corrections are saved.
                                        // Falls back to the applied resume if there is no current one.
                                        $analysisResume = $application->current_resume ?? $application->resume;
                                        $match = app(\App\Services\JobMatchService::class)->compare($jobPosting, $analysisResume);
                                    @endphp

                                    @if ($match)
                                        <div class="mb-2 text-xs">
                                            <span class="font-semibold">Match: {{ $match['percent'] }}% ({{ count($match['matched']) }} of {{ $match['required'] }} required skills)</span>
                                            @if ($match['missing'])
                                                <span class="text-gray-500"> · Missing: {{ implode(', ', $match['missing']) }}</span>
                                            @endif
                                        </div>
                                    @endif

                                    @php($timelineGaps = $analysisResume?->analysis['timeline']['gaps'] ?? [])
                                    @if ($timelineGaps)
                                        <div class="mb-2 text-xs text-amber-700">
                                            Gaps:
                                            @foreach ($timelineGaps as $gap)
                                                {{ $gap['from'] }} to {{ $gap['to'] }} ({{ $gap['months'] }} months)@if (! $loop->last), @endif
                                            @endforeach
                                        </div>
                                    @endif

                                    @if (! $analysisResume)
                                        —
                                    @else
                                        @include('skills.partials.corrections', [
                                            'resume' => $analysisResume,
                                            'storeRoute' => route('recruiter.resumes.skills.store', $analysisResume),
                                        ])
                                    @endif
                                </td>
                                <td class="p-3">
                                    @if ($application->current_resume ?? $application->resume)
                                        <a class="underline" href="{{ route('resumes.download', $application->current_resume ?? $application->resume) }}">Download</a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="p-3">
                                    <div class="text-sm mb-1">{{ $application->recruitmentStage?->name ?? 'Not staged' }}</div>
                                    @if (in_array($application->status, ['applied', 'shortlisted', 'interview', 'selected'], true))
                                        <form method="POST" action="{{ route('recruiter.applications.move-stage', $application) }}" class="flex gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="stage_id" class="border-gray-300 rounded-md text-sm"
                                                    aria-label="Move {{ $application->candidateProfile->user->name }} to stage">
                                                @foreach ($jobPosting->stages as $stage)
                                                    <option value="{{ $stage->id }}" @selected((int) $application->recruitment_stage_id === $stage->id)>{{ $stage->name }}</option>
                                                @endforeach
                                            </select>
                                            <button class="px-3 py-1 bg-gray-800 text-white rounded-md text-sm">Move</button>
                                        </form>
                                    @endif
                                </td>
                                <td class="p-3 capitalize">{{ $application->status }}</td>
                                <td class="p-3">
                                    @if ($next)
                                        <form method="POST" action="{{ route('recruiter.applications.update-status', $application) }}" class="flex gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="border-gray-300 rounded-md text-sm"
                                                    aria-label="New status for {{ $application->candidateProfile->user->name }}">
                                                @foreach ($next as $option)
                                                    <option value="{{ $option }}">{{ ucfirst($option) }}</option>
                                                @endforeach
                                            </select>
                                            <button class="px-3 py-1 bg-gray-800 text-white rounded-md text-sm">Save</button>
                                        </form>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>

                            <tr class="bg-gray-50">
                                <td colspan="9" class="p-4">
                                    <div class="grid gap-6 md:grid-cols-2">
                                        <div>
                                            <h4 class="font-semibold mb-2">Interview rounds</h4>
                                            @forelse ($application->interviews as $interview)
                                                <div class="mb-4 border rounded p-3 bg-white">
                                                    <div class="font-medium">
                                                        {{ $interview->round_name }} · {{ $interview->scheduled_at->format('d M Y, H:i') }}
                                                        · {{ ucfirst($interview->mode) }}
                                                        @if ($interview->location) — {{ $interview->location }} @endif
                                                        · <span class="capitalize">{{ $interview->status }}</span>
                                                    </div>

                                                    @if ($interview->questions)
                                                        <ul class="mt-2 list-disc ml-5 text-xs text-gray-700">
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
                                                                           class="border-gray-300 rounded-md text-sm">
                                                                    <select name="mode" class="border-gray-300 rounded-md text-sm"
                                                                            aria-label="Interview mode for {{ $interview->round_name }}">
                                                                        <option value="online" @selected($interview->mode === 'online')>Online</option>
                                                                        <option value="onsite" @selected($interview->mode === 'onsite')>Onsite</option>
                                                                    </select>
                                                                    <input name="location" value="{{ $interview->location }}" placeholder="Link or room (optional)"
                                                                           aria-label="Link or room for {{ $interview->round_name }}"
                                                                           class="border-gray-300 rounded-md text-sm">
                                                                    <button class="px-3 py-1 bg-gray-800 text-white rounded-md text-sm justify-self-start">Save new time</button>
                                                                </form>
                                                            </details>

                                                            <form method="POST" action="{{ route('recruiter.interviews.cancel', $interview) }}"
                                                                  onsubmit="return confirm('Cancel this interview? The candidate will be notified.');">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button class="text-xs underline text-red-700">Cancel interview</button>
                                                            </form>
                                                        </div>
                                                    @endif

                                                    @forelse ($interview->scorecards as $card)
                                                        <div class="text-xs text-gray-700 mt-1">
                                                            {{ $card->user->name }}: {{ $card->rating }}/5, {{ str_replace('_', ' ', $card->recommendation) }}
                                                            @if ($card->notes) — {{ $card->notes }} @endif
                                                        </div>
                                                    @empty
                                                        <div class="text-xs text-gray-500 mt-1">No scorecards yet.</div>
                                                    @endforelse

                                                    <form method="POST" action="{{ route('recruiter.interviews.scorecard', $interview) }}" class="mt-3 grid gap-2 md:grid-cols-4">
                                                        @csrf
                                                        <select name="rating" class="border-gray-300 rounded-md text-sm" required
                                                                aria-label="Rating out of 5 for {{ $interview->round_name }}">
                                                            @for ($i = 1; $i <= 5; $i++)
                                                                <option value="{{ $i }}">{{ $i }}/5</option>
                                                            @endfor
                                                        </select>
                                                        <select name="recommendation" class="border-gray-300 rounded-md text-sm" required
                                                                aria-label="Recommendation for {{ $interview->round_name }}">
                                                            <option value="strong_yes">Strong yes</option>
                                                            <option value="yes">Yes</option>
                                                            <option value="no">No</option>
                                                            <option value="strong_no">Strong no</option>
                                                        </select>
                                                        <input name="notes" placeholder="Notes (optional)"
                                                               aria-label="Scorecard notes for {{ $interview->round_name }}"
                                                               class="border-gray-300 rounded-md text-sm md:col-span-2">
                                                        <button class="px-3 py-1 bg-gray-800 text-white rounded-md text-sm justify-self-start md:col-span-4">Save scorecard</button>
                                                    </form>
                                                </div>
                                            @empty
                                                <p class="text-gray-500">No interview rounds yet.</p>
                                            @endforelse
                                        </div>

                                        <div>
                                            <h4 class="font-semibold mb-2">Schedule a round</h4>
                                            @if (in_array($application->status, ['shortlisted', 'interview'], true))
                                                <form method="POST" action="{{ route('recruiter.applications.interviews.store', $application) }}" class="grid gap-2">
                                                    @csrf
                                                    <input name="round_name" placeholder="Round name, e.g. Technical 1" required
                                                           aria-label="Round name"
                                                           class="border-gray-300 rounded-md text-sm">
                                                    <input type="datetime-local" name="scheduled_at" required
                                                           aria-label="Round date and time"
                                                           class="border-gray-300 rounded-md text-sm">
                                                    <select name="mode" class="border-gray-300 rounded-md text-sm"
                                                            aria-label="Round mode">
                                                        <option value="online">Online</option>
                                                        <option value="onsite">Onsite</option>
                                                    </select>
                                                    <input name="location" placeholder="Link or room (optional)"
                                                           aria-label="Round link or room"
                                                           class="border-gray-300 rounded-md text-sm">

                                                    @if ($jobPosting->interviewQuestions->isNotEmpty())
                                                        <fieldset class="grid gap-1 text-sm">
                                                            <legend class="text-xs text-gray-600">Questions for this round</legend>
                                                            @foreach ($jobPosting->interviewQuestions as $bankQuestion)
                                                                <label class="flex items-start gap-2">
                                                                    <input type="checkbox" name="question_ids[]" value="{{ $bankQuestion->id }}" class="mt-1 rounded">
                                                                    <span>{{ $bankQuestion->question }}</span>
                                                                </label>
                                                            @endforeach
                                                        </fieldset>
                                                    @endif

                                                    <button class="px-3 py-1 bg-gray-800 text-white rounded-md text-sm justify-self-start">Schedule</button>
                                                </form>
                                            @else
                                                <p class="text-gray-500">Rounds can be scheduled once the candidate is shortlisted.</p>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="mt-6 border-t pt-4">
                                        <h4 class="font-semibold mb-2">Offer</h4>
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
                                                       class="border-gray-300 rounded-md text-sm">
                                                <input type="date" name="joining_date"
                                                       aria-label="Joining date"
                                                       class="border-gray-300 rounded-md text-sm">
                                                <input type="datetime-local" name="expires_at" required
                                                       aria-label="Offer expiry date and time"
                                                       class="border-gray-300 rounded-md text-sm">
                                                <button class="px-3 py-1 bg-gray-800 text-white rounded-md text-sm justify-self-start">Release offer</button>
                                            </form>
                                        @else
                                            <p class="text-gray-500 text-sm">Offers can be released once the candidate is selected.</p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="p-3" colspan="9">
                                    {{ collect($filters)->filter()->isEmpty() ? 'No applications yet.' : 'No applications match these filters.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $applications->links() }}</div>
        </div>
    </div>

    <script>
        document.getElementById('select-all')?.addEventListener('change', function () {
            document.querySelectorAll('.bulk-check').forEach(function (box) {
                box.checked = this.checked;
            }, this);
        });
    </script>
</x-app-layout>