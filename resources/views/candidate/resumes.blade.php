<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Resumes</h2>
    </x-slot>

    @php
        $current = $resumes->firstWhere('is_current', true);
    @endphp

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('candidate.resumes.store') }}" enctype="multipart/form-data">
                    @csrf
                    <x-input-label for="resume" :value="__('Upload a new resume (PDF only, max 2 MB)')" />
                    <input id="resume" type="file" name="resume" accept="application/pdf" required class="mt-2 block w-full text-sm">
                    <x-input-error :messages="$errors->get('resume')" class="mt-2" />
                    <div class="flex justify-end mt-4">
                        <x-primary-button>{{ __('Upload') }}</x-primary-button>
                    </div>
                </form>
            </div>

            <div class="bg-white p-6 shadow sm:rounded-lg">
                <h3 class="font-semibold text-gray-800">Skills detected in your current resume</h3>
                <p class="text-sm text-gray-500 mt-1">
                    These are found automatically from your resume text. Recruiters see the same list.
                </p>

                <div class="mt-4 text-sm">
                    @if (! $current)
                        <p class="text-gray-500">Upload a resume to see detected skills.</p>
                    @elseif ($current->analysed_at === null)
                        <p class="text-gray-500">Analysis is still running. Refresh this page in a moment.</p>
                    @elseif (empty($current->analysis['skills']))
                        <p class="text-gray-500">No listed skills were found in your resume text.</p>
                    @else
                        <ul class="space-y-3">
                            @foreach ($current->analysis['skills'] as $item)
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
                </div>
            </div>

            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">File</th>
                            <th class="p-3">Uploaded</th>
                            <th class="p-3">Size</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Download</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($resumes as $resume)
                            <tr class="border-t">
                                <td class="p-3">{{ $resume->original_name }}</td>
                                <td class="p-3">{{ $resume->uploaded_at->format('d M Y, H:i') }}</td>
                                <td class="p-3">{{ round($resume->file_size / 1024) }} KB</td>
                                <td class="p-3">{{ $resume->is_current ? 'Current' : 'Previous' }}</td>
                                <td class="p-3"><a class="underline" href="{{ route('resumes.download', $resume) }}">Download</a></td>
                            </tr>
                        @empty
                            <tr><td class="p-3" colspan="5">No resumes uploaded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>