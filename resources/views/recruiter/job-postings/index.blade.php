<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Job Postings</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ $errors->first() }}</div>
            @endif

            <div class="mb-4 flex justify-between items-center">
                <p class="text-sm text-gray-600">Company: <strong>{{ $company->name }}</strong> ({{ $company->status }})</p>
                <a href="{{ route('recruiter.job-postings.create') }}" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">New job</a>
            </div>

            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">Title</th>
                            <th class="p-3">Location</th>
                            <th class="p-3">Type</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jobs as $job)
                            <tr class="border-t">
                                <td class="p-3">{{ $job->title }}</td>
                                <td class="p-3">{{ $job->location ?? '—' }}</td>
                                <td class="p-3">{{ str_replace('_', ' ', $job->employment_type) }}</td>
                                <td class="p-3 capitalize">{{ $job->status }}</td>
                                <td class="p-3 flex gap-3">
                                    <a class="underline" href="{{ route('recruiter.job-postings.applications', $job) }}">Applicants</a>
                                    @if ($job->status !== 'closed')
                                        <a class="underline" href="{{ route('recruiter.job-postings.edit', $job) }}">Edit</a>
                                    @endif

                                    @if ($job->status === 'draft')
                                        <form method="POST" action="{{ route('recruiter.job-postings.publish', $job) }}">
                                            @csrf @method('PATCH')
                                            <button class="underline">Publish</button>
                                        </form>
                                    @endif

                                    @if ($job->status === 'published')
                                        <form method="POST" action="{{ route('recruiter.job-postings.close', $job) }}">
                                            @csrf @method('PATCH')
                                            <button class="underline">Close</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td class="p-3" colspan="5">No jobs yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $jobs->links() }}</div>
        </div>
    </div>
</x-app-layout>