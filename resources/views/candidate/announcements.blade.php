@extends('layouts.candidate')

@section('title', 'Announcements')
@section('header', 'Announcements')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">
        <div>
            <h2 class="text-2xl font-semibold text-slate-900">Announcements</h2>
            <p class="text-sm text-slate-500">Updates from your placement office and recruiters.</p>
        </div>

        <div class="space-y-4">
            @forelse ($announcements as $announcement)
                <article class="bg-white rounded-xl border border-slate-200 p-5">
                    <div class="flex items-start gap-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-800" aria-hidden="true">
                            {{ strtoupper(substr($announcement->creator->name, 0, 1)) }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <h3 class="font-semibold text-slate-900">{{ $announcement->title }}</h3>
                            <p class="text-xs text-slate-500">
                                {{ $announcement->published_at->format('d M Y, H:i') }} · {{ $announcement->creator->name }}
                            </p>
                            <p class="mt-3 whitespace-pre-line text-sm text-slate-700">{{ $announcement->body }}</p>
                        </div>
                    </div>
                </article>
            @empty
                <div class="bg-white rounded-xl border border-slate-200 p-5 text-sm text-slate-500">
                    No announcements yet.
                </div>
            @endforelse
        </div>

        <div>{{ $announcements->links() }}</div>
    </div>
@endsection