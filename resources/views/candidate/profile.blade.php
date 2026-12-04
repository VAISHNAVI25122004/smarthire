<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Profile</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow sm:rounded-lg">
            <x-flash />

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

                <fieldset class="mt-6 border border-gray-200 rounded-md p-4">
                    <legend class="px-1 text-sm font-medium text-gray-700">Education</legend>

                    <div>
                        <x-input-label for="college_name" :value="__('College name')" />
                        <x-text-input id="college_name" name="college_name" class="block mt-1 w-full" :value="old('college_name', $profile->college_name)" />
                        <x-input-error :messages="$errors->get('college_name')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="branch" :value="__('Branch')" />
                        <select id="branch" name="branch" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">Select a branch</option>
                            @foreach (config('campus.branches') as $branch)
                                <option value="{{ $branch }}" @selected(old('branch', $profile->branch) === $branch)>{{ $branch }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('branch')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="graduation_year" :value="__('Graduation year')" />
                        <x-text-input id="graduation_year" name="graduation_year" type="number" min="2000" max="2100" class="block mt-1 w-full" :value="old('graduation_year', $profile->graduation_year)" placeholder="e.g. 2027" />
                        <x-input-error :messages="$errors->get('graduation_year')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="cgpa" :value="__('CGPA (out of 10)')" />
                        <x-text-input id="cgpa" name="cgpa" type="number" step="0.01" min="0" max="10" class="block mt-1 w-full" :value="old('cgpa', $profile->cgpa)" placeholder="e.g. 7.8" />
                        <x-input-error :messages="$errors->get('cgpa')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="twelfth_percentage" :value="__('12th percentage')" />
                        <x-text-input id="twelfth_percentage" name="twelfth_percentage" type="number" step="0.01" min="0" max="100" class="block mt-1 w-full" :value="old('twelfth_percentage', $profile->twelfth_percentage)" placeholder="e.g. 85.5" />
                        <x-input-error :messages="$errors->get('twelfth_percentage')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="backlogs" :value="__('Active backlogs (arrears)')" />
                        <x-text-input id="backlogs" name="backlogs" type="number" min="0" max="20" class="block mt-1 w-full" :value="old('backlogs', $profile->backlogs)" required />
                        <x-input-error :messages="$errors->get('backlogs')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="academic_gap_years" :value="__('Academic gap (years)')" />
                        <x-text-input id="academic_gap_years" name="academic_gap_years" type="number" min="0" max="10" class="block mt-1 w-full" :value="old('academic_gap_years', $profile->academic_gap_years)" required />
                        <x-input-error :messages="$errors->get('academic_gap_years')" class="mt-2" />
                    </div>
                </fieldset>

                <div class="flex justify-end mt-6">
                    <x-primary-button>{{ __('Save') }}</x-primary-button>
                </div>
            </form>

            <p class="mt-6 text-sm"><a class="underline" href="{{ route('candidate.resumes.index') }}">Manage resumes</a></p>
        </div>
    </div>
</x-app-layout>