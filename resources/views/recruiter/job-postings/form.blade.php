<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $jobPosting ? 'Edit Job' : 'New Job' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow sm:rounded-lg">
            <form method="POST"
                  action="{{ $jobPosting ? route('recruiter.job-postings.update', $jobPosting) : route('recruiter.job-postings.store') }}">
                @csrf
                @if ($jobPosting) @method('PATCH') @endif

                <div>
                    <x-input-label for="title" :value="__('Job title')" />
                    <x-text-input id="title" name="title" class="block mt-1 w-full" :value="old('title', $jobPosting?->title)" required />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="location" :value="__('Location')" />
                    <x-text-input id="location" name="location" class="block mt-1 w-full" :value="old('location', $jobPosting?->location)" />
                    <x-input-error :messages="$errors->get('location')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="employment_type" :value="__('Employment type')" />
                    <select id="employment_type" name="employment_type" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}" @selected(old('employment_type', $jobPosting?->employment_type ?? 'full_time') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('employment_type')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="description" :value="__('Description')" />
                    <textarea id="description" name="description" rows="8" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>{{ old('description', $jobPosting?->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div class="flex justify-end mt-6">
                    <x-primary-button>{{ __('Save') }}</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>