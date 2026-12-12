@extends('layouts.candidate')

@section('title', 'My Timeline')
@section('header', 'My Timeline')

@section('content')
    @php
        $grouped = $events->reverse()->groupBy(fn ($event) => $event['at']->format('d M Y'));

        $dotClass = fn (string $text) => match (true) {
            str_starts_with($text, 'Applied') => 'bg-blue-100 text-blue-700 ring-blue-200',
            str_starts_with($text, 'Interview') => 'bg-amber-100 text-amber-700 ring-amber-200',
            str_starts_with($text, 'Offer') => 'bg-violet-100 text-violet-700 ring-violet-200',
            default => 'bg-slate-100 text-slate-700 ring-slate-200',
        };
    @endphp

    <div class="max-w-3xl mx-auto space-y-6">
        <div>
            <h2 class="text-2xl font-semibold text-slate-900">My Timeline</h2>
            <p class="text-sm text-slate-500">Everything that has happened to your applications, newest first.</p>
        </div>

        @forelse ($grouped as $day => $dayEvents)
            <section class="space-y-3">
                <h3 class="text-sm font-semibold text-slate-600">{{ $day }}</h3>

                <div class="bg-white rounded-xl border border-slate-200 p-5">
                    <ol class="relative space-y-6 border-l-2 border-slate-100 pl-6">
                        @foreach ($dayEvents as $event)
                            <li class="relative">
                                <span class="absolute top-0.5 flex h-6 w-6 items-center justify-center rounded-full ring-4 ring-white {{ $dotClass($event['text']) }}" style="left: -37px" aria-hidden="true">
                                    <span class="h-2 w-2 rounded-full bg-current"></span>
                                </span>
                                <p class="text-xs text-slate-500">{{ $event['at']->format('H:i') }} · {{ $event['job'] }}</p>
                                <p class="text-sm font-medium text-slate-900">{{ $event['text'] }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-5 text-sm text-slate-500">
                No activity yet. Apply to a job to see your timeline here.
            </div>
        @endforelse
    </div>
@endsection