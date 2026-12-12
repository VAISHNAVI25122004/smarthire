@extends('layouts.candidate')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
    @php
        $firstName = Str::before(auth()->user()->name, ' ');
        $ringCircumference = 251.2;
        $ringOffset = $ringCircumference * (1 - $completion / 100);
    @endphp

    <div class="max-w-6xl mx-auto space-y-6">
        <x-flash />

        @if ($openOffers->isNotEmpty())
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-900">
                <span>You have {{ $openOffers->count() }} open {{ Str::plural('offer', $openOffers->count()) }} waiting for your response.</span>
                <a href="{{ route('candidate.applications.index') }}" class="font-medium underline">Respond now</a>
            </div>
        @endif

        <div>
            <h2 class="text-2xl font-semibold text-slate-900">Welcome back, {{ $firstName }}</h2>
            <p class="text-sm text-slate-500">Your journey towards a great career continues.</p>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            <div class="bg-white rounded-xl border border-slate-200 p-5 flex items-center gap-5">
                <div class="relative h-24 w-24 shrink-0">
                    <svg viewBox="0 0 100 100" class="h-24 w-24 -rotate-90" aria-hidden="true">
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#e2e8f0" stroke-width="10"></circle>
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#2563eb" stroke-width="10" stroke-linecap="round"
                                stroke-dasharray="{{ $ringCircumference }}" stroke-dashoffset="{{ $ringOffset }}"></circle>
                    </svg>
                    <span class="absolute inset-0 flex items-center justify-center text-lg font-semibold text-slate-900">{{ $completion }}%</span>
                </div>
                <div>
                    <p class="font-semibold text-slate-900">Profile {{ $completion }}% complete</p>
                    <p class="text-sm text-slate-500">{{ $completion >= 100 ? 'Great! Your profile is complete.' : 'Finish your profile to get matched.' }}</p>
                    <a href="{{ route('candidate.profile.edit') }}"
                       class="mt-3 inline-block rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        {{ $completion >= 100 ? 'Edit profile' : 'Complete profile' }}
                    </a>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:col-span-2">
                <a href="{{ route('candidate.applications.index') }}" class="bg-white rounded-xl border border-slate-200 p-5 hover:shadow-md transition">
                    <p class="text-sm text-slate-500">Active applications</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['active'] }}</p>
                </a>
                <a href="{{ route('candidate.applications.index') }}" class="bg-white rounded-xl border border-slate-200 p-5 hover:shadow-md transition">
                    <p class="text-sm text-slate-500">Shortlisted or in interview</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['in_progress'] }}</p>
                </a>
                <a href="{{ route('candidate.applications.index') }}" class="bg-white rounded-xl border border-slate-200 p-5 hover:shadow-md transition">
                    <p class="text-sm text-slate-500">Selected or offered</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['selected'] }}</p>
                </a>
                <a href="{{ route('candidate.applications.index') }}" class="bg-white rounded-xl border border-slate-200 p-5 hover:shadow-md transition">
                    <p class="text-sm text-slate-500">Open offers</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $openOffers->count() }}</p>
                </a>
            </div>
        </div>

        <div class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 p-6 text-white">
            <p class="text-xl font-semibold">Let's get you placed</p>
            <p class="mt-1 text-sm text-blue-100">Browse open drives and check your eligibility for each one.</p>
            <a href="{{ route('jobs.index') }}" class="mt-4 inline-block rounded-lg bg-white px-4 py-2 text-sm font-medium text-blue-700 hover:bg-blue-50">Browse jobs</a>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <h3 class="font-semibold text-slate-900 mb-3">Upcoming interviews</h3>
                @forelse ($upcomingInterviews as $row)
                    <div class="py-3 border-b border-slate-100 last:border-0">
                        <p class="font-medium text-slate-900 text-sm">{{ $row['job'] }}</p>
                        <p class="text-xs text-slate-500">
                            {{ $row['interview']->round_name }} · {{ $row['interview']->scheduled_at->format('d M Y, H:i') }}
                            · {{ ucfirst($row['interview']->mode) }}
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No upcoming interviews.</p>
                @endforelse
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="font-semibold text-slate-900">Announcements</h3>
                    <a href="{{ route('candidate.announcements.index') }}" class="text-sm text-blue-600 underline">All announcements</a>
                </div>
                @forelse ($announcements as $announcement)
                    <div class="py-3 border-b border-slate-100 last:border-0">
                        <p class="text-sm font-medium text-slate-900">{{ $announcement->title }}</p>
                        <p class="text-xs text-slate-500">{{ $announcement->published_at->format('d M Y') }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No announcements yet.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection