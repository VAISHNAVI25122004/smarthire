@extends('layouts.recruiter')

@section('title', 'Interviews')
@section('header', 'Interviews')

@section('content')
    <div class="max-w-6xl mx-auto space-y-6">
        @if (session('success'))
            <div class="p-3 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 text-sm">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="p-3 rounded-lg bg-rose-50 text-rose-800 border border-rose-200 text-sm">{{ $errors->first() }}</div>
        @endif

        <div>
            <h2 class="text-2xl font-semibold text-slate-900">Interview management</h2>
            <p class="text-sm text-slate-500">Upcoming rounds, scorecards waiting for you, and cancelled rounds.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-sm text-slate-500">Upcoming</p>
                <p class="text-2xl font-semibold text-slate-900 mt-1">{{ $upcoming->count() }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-sm text-slate-500">Scorecards waiting</p>
                <p class="text-2xl font-semibold text-slate-900 mt-1">{{ $awaitingScorecards->count() }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-sm text-slate-500">Cancelled</p>
                <p class="text-2xl font-semibold text-slate-900 mt-1">{{ $cancelled->count() }}</p>
            </div>
        </div>

        <section class="space-y-4">
            <h3 class="font-semibold text-slate-900">Upcoming rounds</h3>
            @forelse ($upcoming as $interview)
                @include('recruiter.interviews._card', ['interview' => $interview, 'mode' => 'upcoming'])
            @empty
                <p class="text-sm text-slate-500 bg-white rounded-xl border border-slate-200 p-5">No upcoming rounds.</p>
            @endforelse
        </section>

        <section class="space-y-4">
            <h3 class="font-semibold text-slate-900">Scorecards waiting</h3>
            @forelse ($awaitingScorecards as $interview)
                @include('recruiter.interviews._card', ['interview' => $interview, 'mode' => 'scorecard'])
            @empty
                <p class="text-sm text-slate-500 bg-white rounded-xl border border-slate-200 p-5">No scorecards are waiting.</p>
            @endforelse
        </section>

        <section class="space-y-4">
            <h3 class="font-semibold text-slate-900">Cancelled rounds</h3>
            @forelse ($cancelled as $interview)
                @include('recruiter.interviews._card', ['interview' => $interview, 'mode' => 'cancelled'])
            @empty
                <p class="text-sm text-slate-500 bg-white rounded-xl border border-slate-200 p-5">No cancelled rounds.</p>
            @endforelse
        </section>
    </div>
@endsection