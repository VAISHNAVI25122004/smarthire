<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Question bank: {{ $jobPosting->title }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="p-3 bg-red-100 text-red-800 rounded">{{ $errors->first() }}</div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">Add a question</h3>
                <form method="POST" action="{{ route('recruiter.job-postings.questions.store', $jobPosting) }}" class="grid gap-3 md:grid-cols-3">
                    @csrf
                    <input name="question" required maxlength="500" placeholder="e.g. Explain how you would design a REST API"
                           aria-label="Interview question"
                           class="md:col-span-2 border-gray-300 rounded-md text-sm">
                    <input name="category" maxlength="30" placeholder="Category, e.g. Technical"
                           aria-label="Question category"
                           class="border-gray-300 rounded-md text-sm">
                    <button class="px-3 py-1 bg-gray-800 text-white rounded-md text-sm justify-self-start md:col-span-3">Save question</button>
                </form>
            </div>

            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">Saved questions</h3>

                @forelse ($questions as $question)
                    <div class="flex justify-between gap-4 border-b py-3 text-sm">
                        <div>
                            <p>{{ $question->question }}</p>
                            @if ($question->category)
                                <p class="text-xs text-gray-500">{{ $question->category }}</p>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('recruiter.interview-questions.destroy', $question) }}"
                              onsubmit="return confirm('Delete this question?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-xs underline text-red-700">Delete</button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No questions yet.</p>
                @endforelse
            </div>

            <a href="{{ route('recruiter.job-postings.applications', $jobPosting) }}" class="underline text-sm">Back to applicants</a>
        </div>
    </div>
</x-app-layout>