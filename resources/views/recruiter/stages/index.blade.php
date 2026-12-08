<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Stages: {{ $jobPosting->title }}</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <x-flash />

        <div class="card">
            <h3 class="font-semibold mb-4">Current stages</h3>
            <ol class="space-y-3">
                @forelse ($stages as $stage)
                    <li class="flex flex-wrap items-center gap-3">
                        <span class="w-8 text-gray-500">{{ $stage->position }}.</span>
                        <form method="POST" action="{{ route('recruiter.stages.update', $stage) }}" class="flex gap-2">
                            @csrf
                            @method('PATCH')
                            <input name="name" value="{{ $stage->name }}" required maxlength="60"
                                   aria-label="Stage name for stage {{ $stage->position }}"
                                   class="rounded-md border-gray-300">
                            <button class="btn-secondary">Rename</button>
                        </form>
                        <form method="POST" action="{{ route('recruiter.stages.destroy', $stage) }}"
                              onsubmit="return confirm('Remove this stage?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-sm underline text-red-700">Remove</button>
                        </form>
                    </li>
                @empty
                    <li class="muted">No stages yet.</li>
                @endforelse
            </ol>
        </div>

        <div class="card">
            <h3 class="font-semibold mb-4">Add a stage</h3>
            <form method="POST" action="{{ route('recruiter.job-postings.stages.store', $jobPosting) }}" class="flex gap-2">
                @csrf
                <input name="name" placeholder="e.g. Group discussion" required maxlength="60"
                       aria-label="New stage name"
                       class="rounded-md border-gray-300">
                <button class="btn-primary">Add stage</button>
            </form>
        </div>
    </div>
</x-app-layout>