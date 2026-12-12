@extends('layouts.candidate')

@section('title', 'My Offers')
@section('header', 'My Offers')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">
        @if (session('success'))
            <div class="p-3 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 text-sm">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="p-3 rounded-lg bg-rose-50 text-rose-800 border border-rose-200 text-sm">{{ session('error') }}</div>
        @endif

        <div>
            <h2 class="text-2xl font-semibold text-slate-900">My Offers</h2>
            <p class="text-sm text-slate-500">Your placement offers.</p>
        </div>

        @if ($hasAccepted)
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-6 text-center">
                <p class="text-lg font-semibold text-slate-900">Congratulations!</p>
                <p class="text-sm text-slate-600">You have accepted an offer. Best wishes for your new journey!</p>
            </div>
        @endif

        <div class="space-y-4">
            @forelse ($offers as $offer)
                @php
                    $job = $offer->application->jobPosting;
                    $company = $job->company->name;
                    $isOpen = $offer->status === 'pending' && $offer->expires_at?->isFuture();
                    [$label, $pill] = match (true) {
                        $offer->status === 'accepted' => ['Accepted', 'bg-emerald-100 text-emerald-800'],
                        $isOpen => ['Awaiting response', 'bg-amber-100 text-amber-800'],
                        $offer->status === 'declined' => ['Declined', 'bg-rose-100 text-rose-800'],
                        $offer->status === 'pending' => ['Expired', 'bg-slate-200 text-slate-700'],
                        default => [ucfirst($offer->status), 'bg-slate-100 text-slate-700'],
                    };
                @endphp

                <article class="bg-white rounded-xl border border-slate-200 p-5">
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-slate-100 font-semibold text-slate-700" aria-hidden="true">
                            {{ strtoupper(substr($company, 0, 1)) }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-slate-900">{{ $company }}</p>
                            <p class="text-sm text-slate-500">{{ $job->title }}</p>
                        </div>

                        <div class="text-sm">
                            <p class="text-xs text-slate-500">Package</p>
                            <p class="font-semibold text-slate-900">{{ $offer->package }}</p>
                        </div>

                        <div class="text-sm">
                            <p class="text-xs text-slate-500">Joining date</p>
                            <p class="font-medium text-slate-900">{{ $offer->joining_date?->format('M d, Y') ?? 'To be confirmed' }}</p>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-medium {{ $pill }}">{{ $label }}</span>
                    </div>

                    <details class="mt-4 border-t border-slate-100 pt-4">
                        <summary class="inline-block cursor-pointer list-none rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">View Offer</summary>

                        <div class="mt-4 space-y-3 text-sm text-slate-700">
                            @if ($offer->status === 'pending')
                                <p>Respond by {{ $offer->expires_at->format('M d, Y, H:i') }}</p>
                            @elseif ($offer->responded_at)
                                <p>Responded on {{ $offer->responded_at->format('M d, Y') }}</p>
                            @endif

                            @if ($isOpen)
                                <div class="flex gap-3">
                                    <form method="POST" action="{{ route('candidate.applications.offer.respond', $offer->application) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="response" value="accepted">
                                        <button class="rounded-md bg-slate-900 px-4 py-2 text-sm text-white">Accept</button>
                                    </form>

                                    <form method="POST" action="{{ route('candidate.applications.offer.respond', $offer->application) }}"
                                          onsubmit="return confirm('Decline this offer? This cannot be undone.');">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="response" value="declined">
                                        <button class="rounded-md border border-slate-300 px-4 py-2 text-sm">Decline</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </details>
                </article>
            @empty
                <div class="bg-white rounded-xl border border-slate-200 p-5 text-sm text-slate-500">
                    No offers yet. Offers from recruiters will appear here.
                </div>
            @endforelse
        </div>
    </div>
@endsection