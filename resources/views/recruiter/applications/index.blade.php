<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Applicants: {{ $jobPosting->title }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="p-3 bg-red-100 text-red-800 rounded">{{ $errors->first() }}</div>
            @endif

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">Candidate</th>
                            <th class="p-3">Headline</th>
                            <th class="p-3">Skills (self-declared)</th>
                            <th class="p-3">Resume analysis</th>
                            <th class="p-3">Resume</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Change status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($applications as $application)
                            @php
                                $next = array_values(array_diff(
                                    \App\Services\ApplicationStatusService::nextStatuses($application->status),
                                    ['withdrawn']
                                ));
                            @endphp
                            <tr class="border-t align-top">
                                <td class="p-3">{{ $application->candidateProfile->user->name }}</td>
                                <td class="p-3">{{ $application->candidateProfile->headline ?? '—' }}</td>
                                <td class="p-3">{{ $application->candidateProfile->skills ?? '—' }}</td>
                                <td class="p-3">
                                    @if (! $application->resume)
                                        —
                                    @elseif ($application->resume->analysed_at === null)
                                        <span class="text-gray-500">Not analysed yet</span>
                                    @elseif (empty($application->resume->analysis['skills']))
                                        <span class="text-gray-500">No listed skills found in resume text</span>
                                    @else
                                        <ul class="space-y-2">
                                            @foreach ($application->resume->analysis['skills'] as $item)
                                                <li>
                                                    <span class="font-medium">{{ $item['skill'] }}</span>
                                                    <details class="text-xs text-gray-500">
                                                        <summary class="cursor-pointer">Evidence</summary>
                                                        <ul class="list-disc ml-4">
                                                            @foreach ($item['evidence'] as $line)
                                                                <li>{{ $line }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </details>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </td>
                                <td class="p-3">
                                    @if ($application->resume)
                                        <a class="underline" href="{{ route('resumes.download', $application->resume) }}">Download</a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="p-3 capitalize">{{ $application->status }}</td>
                                <td class="p-3">
                                    @if ($next)
                                        <form method="POST" action="{{ route('recruiter.applications.update-status', $application) }}" class="flex gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="border-gray-300 rounded-md text-sm">
                                                @foreach ($next as $option)
                                                    <option value="{{ $option }}">{{ ucfirst($option) }}</option>
                                                @endforeach
                                            </select>
                                            <button class="px-3 py-1 bg-gray-800 text-white rounded-md text-sm">Save</button>
                                        </form>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td class="p-3" colspan="7">No applications yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>