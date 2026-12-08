<x-guest-layout>
    <h2 class="text-2xl font-semibold mb-4">Open positions</h2>

    <form method="GET" action="{{ route('jobs.index') }}" class="grid gap-3 md:grid-cols-4 mb-6">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by title"
               aria-label="Search jobs by title"
               class="border-gray-300 rounded-md">

        <select name="location" aria-label="Filter jobs by location" class="border-gray-300 rounded-md">
            <option value="">All locations</option>
            @foreach ($locations as $loc)
                <option value="{{ $loc }}" @selected(request('location') === $loc)>{{ $loc }}</option>
            @endforeach
        </select>

        <select name="type" aria-label="Filter jobs by employment type" class="border-gray-300 rounded-md">
            <option value="">All types</option>
            @foreach ($types as $value => $label)
                <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <button class="px-4 py-2 bg-gray-800 text-white rounded-md">Filter</button>
    </form>

    @forelse ($jobs as $job)
        <a href="{{ route('jobs.show', $job) }}" class="block bg-white shadow rounded-lg p-4 mb-3">
            <p class="font-semibold">{{ $job->title }}</p>
            <p class="text-sm text-gray-600">{{ $job->company->name }} · {{ $job->location ?? 'Location not specified' }} · {{ str_replace('_', ' ', $job->employment_type) }}</p>
        </a>
    @empty
        <p>No jobs match your search.</p>
    @endforelse

    <div class="mt-4">{{ $jobs->links() }}</div>
</x-guest-layout>