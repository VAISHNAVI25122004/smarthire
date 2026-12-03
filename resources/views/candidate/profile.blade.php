<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Profile</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow sm:rounded-lg">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('candidate.profile.update') }}">
                @csrf
                @method('PATCH')

                <div>
                    <x-input-label for="phone" :value="__('Phone')" />
                    <x-text-input id="phone" name="phone" class="block mt-1 w-full" :value="old('phone', $profile->phone)" />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="headline" :value="__('Headline')" />
                    <x-text-input id="headline" name="headline" class="block mt-1 w-full" :value="old('headline', $profile->headline)" />
                    <x-input-error :messages="$errors->get('headline')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="experience_years" :value="__('Years of experience (0 to 50)')" />
                    <x-text-input id="experience_years" name="experience_years" type="number" min="0" max="50" class="block mt-1 w-full" :value="old('experience_years', $profile->experience_years)" required />
                    <x-input-error :messages="$errors->get('experience_years')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="skills" :value="__('Skills (comma separated)')" />
                    <textarea id="skills" name="skills" rows="3" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('skills', $profile->skills) }}</textarea>
                    <x-input-error :messages="$errors->get('skills')" class="mt-2" />
                </div>

                <div class="flex justify-end mt-6">
                    <x-primary-button>{{ __('Save') }}</x-primary-button>
                </div>
            </form>

            <p class="mt-6 text-sm"><a class="underline" href="{{ route('candidate.resumes.index') }}">Manage resumes</a></p>
        </div>
    </div>
</x-app-layout>