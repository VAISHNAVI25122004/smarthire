<x-guest-layout>
    <h2 class="text-2xl font-semibold">{{ $jobPosting->title }}</h2>
    <p class="text-sm text-gray-600 mb-4">
        {{ $jobPosting->company->name }} · {{ $jobPosting->location ?? 'Location not specified' }} · {{ str_replace('_', ' ', $jobPosting->employment_type) }}
    </p>

    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
    @endif

    @if ($jobPosting->status === 'closed')
        <p class="mb-4 p-3 bg-yellow-100 text-yellow-800 rounded">This position is closed.</p>
    @endif

    <div class="bg-white shadow rounded-lg p-6 whitespace-pre-line">{{ $jobPosting->description }}</div>

    <div class="mt-4">
        @guest
            <a class="underline" href="{{ route('login') }}">Log in to apply</a>
        @else
            @if (auth()->user()->isCandidate() && $jobPosting->status === 'published')
                <form method="POST" action="{{ route('candidate.jobs.apply', $jobPosting) }}">
                    @csrf
                    <button class="px-4 py-2 bg-gray-800 text-white rounded-md">Apply now</button>
                </form>
            @endif
        @endguest
    </div>

    <a href="{{ route('jobs.index') }}" class="inline-block mt-4 underline">Back to all jobs</a>
</x-guest-layout>