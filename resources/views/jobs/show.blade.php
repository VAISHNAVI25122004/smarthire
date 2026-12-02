<x-guest-layout>
    <h2 class="text-2xl font-semibold">{{ $jobPosting->title }}</h2>
    <p class="text-sm text-gray-600 mb-4">
        {{ $jobPosting->company->name }} · {{ $jobPosting->location ?? 'Location not specified' }} · {{ str_replace('_', ' ', $jobPosting->employment_type) }}
    </p>

    @if ($jobPosting->status === 'closed')
        <p class="mb-4 p-3 bg-yellow-100 text-yellow-800 rounded">This position is closed.</p>
    @endif

    <div class="bg-white shadow rounded-lg p-6 whitespace-pre-line">{{ $jobPosting->description }}</div>

    <a href="{{ route('jobs.index') }}" class="inline-block mt-4 underline">Back to all jobs</a>
</x-guest-layout>