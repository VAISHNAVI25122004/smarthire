@php
    $candidate = $offer->application->candidateProfile->user->name;
    $job = $offer->application->jobPosting;
    $badge = match ($offer->status) {
        'accepted' => 'bg-emerald-100 text-emerald-800',
        'pending', 'offered' => 'bg-blue-100 text-blue-800',
        'declined' => 'bg-rose-100 text-rose-800',
        'expired' => 'bg-slate-200 text-slate-700',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp

<article class="bg-white rounded-xl border border-slate-200 p-5 space-y-3">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h3 class="font-semibold text-slate-900">{{ $candidate }}</h3>
            <p class="text-sm text-slate-500">{{ $job->title }}</p>
        </div>
        <div class="text-right text-sm">
            <p class="font-medium text-slate-900">{{ $offer->package }}</p>
            <p class="text-xs text-slate-500">Joining {{ $offer->joining_date?->format('d M Y') ?? 'not set' }}</p>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-3 text-sm text-slate-600">
        <span class="px-2.5 py-1 rounded-full text-xs font-medium capitalize {{ $badge }}">{{ $offer->status }}</span>
        @if ($group === 'open')
            <span>Expires {{ $offer->expires_at?->format('d M Y, H:i') }} ({{ $offer->expires_at?->diffForHumans() }})</span>
        @elseif ($offer->responded_at)
            <span>Responded {{ $offer->responded_at->diffForHumans() }}</span>
        @endif
    </div>

    <div class="pt-3 border-t border-slate-100 text-sm">
        <a href="{{ route('recruiter.job-postings.applications', $job) }}" class="underline text-blue-600">Open applicants</a>
    </div>
</article>