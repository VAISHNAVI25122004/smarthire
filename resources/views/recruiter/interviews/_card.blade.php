@php
    $name = $interview->application->candidateProfile->user->name;
    $job = $interview->application->jobPosting;
@endphp

<article class="bg-white rounded-xl border border-slate-200 p-5 space-y-3">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h3 class="font-semibold text-slate-900">{{ $interview->round_name }} · {{ $name }}</h3>
            <p class="text-sm text-slate-500">{{ $job->title }}</p>
        </div>
        <div class="text-right text-sm">
            <p class="font-medium text-slate-900">{{ $interview->scheduled_at->format('d M Y, H:i') }}</p>
            <p class="text-xs text-slate-500">{{ $interview->scheduled_at->diffForHumans() }}</p>
        </div>
    </div>

    <p class="text-sm text-slate-600">
        {{ ucfirst($interview->mode) }}@if ($interview->location) — {{ $interview->location }}@endif
        · <span class="capitalize">{{ $interview->status }}</span>
        · {{ $interview->scorecards->count() }} {{ Str::plural('scorecard', $interview->scorecards->count()) }}
    </p>

    @if ($mode === 'upcoming')
        <div class="flex flex-wrap items-start gap-6 pt-3 border-t border-slate-100 text-sm">
            <details>
                <summary class="cursor-pointer underline text-slate-800">Reschedule</summary>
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
                <button class="underline text-rose-700">Cancel interview</button>
            </form>

            <a href="{{ route('recruiter.job-postings.applications', $job) }}" class="underline text-blue-600">Open applicants</a>
        </div>
    @elseif ($mode === 'scorecard')
        <form method="POST" action="{{ route('recruiter.interviews.scorecard', $interview) }}" class="pt-3 border-t border-slate-100 grid gap-2 md:grid-cols-4 text-sm">
            @csrf
            <select name="rating" class="border-slate-300 rounded-lg text-sm" required
                    aria-label="Rating out of 5 for {{ $name }}">
                @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}">{{ $i }}/5</option>
                @endfor
            </select>
            <select name="recommendation" class="border-slate-300 rounded-lg text-sm" required
                    aria-label="Recommendation for {{ $name }}">
                <option value="strong_yes">Strong yes</option>
                <option value="yes">Yes</option>
                <option value="no">No</option>
                <option value="strong_no">Strong no</option>
            </select>
            <input name="notes" placeholder="Notes (optional)"
                   aria-label="Scorecard notes for {{ $name }}"
                   class="border-slate-300 rounded-lg text-sm md:col-span-2">
            <button class="px-3 py-1 bg-slate-900 text-white rounded-lg text-sm justify-self-start md:col-span-4">Save scorecard</button>
        </form>
    @else
        <div class="pt-3 border-t border-slate-100 text-sm">
            <a href="{{ route('recruiter.job-postings.applications', $job) }}" class="underline text-blue-600">Open applicants</a>
        </div>
    @endif
</article>