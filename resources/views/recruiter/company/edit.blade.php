<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Company</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow sm:rounded-lg">
            <p class="mb-4 text-sm text-gray-600">
                Status: <strong class="capitalize">{{ $company->status }}</strong>
                @if ($company->status === 'rejected')
                    . Saving changes will resubmit this company for review.
                @endif
            </p>

            <form method="POST" action="{{ route('recruiter.company.update') }}">
                @csrf
                @method('PATCH')

                <div>
                    <x-input-label for="name" :value="__('Company name')" />
                    <x-text-input id="name" name="name" class="block mt-1 w-full" :value="old('name', $company->name)" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="website" :value="__('Website')" />
                    <x-text-input id="website" name="website" type="url" class="block mt-1 w-full" :value="old('website', $company->website)" />
                    <x-input-error :messages="$errors->get('website')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="description" :value="__('Description')" />
                    <textarea id="description" name="description" rows="4" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $company->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div class="flex justify-end mt-6">
                    <x-primary-button>{{ __('Save') }}</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>