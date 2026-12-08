<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $jobPosting ? 'Edit Job' : 'New Job' }}
        </h2>
    </x-slot>

    @php
        $branches = config('campus.branches');
        $selectedBranches = old('eligible_branches', $jobPosting ? $jobPosting->allowedBranches() : []);
        $requiredSkillsText = old('required_skills', $jobPosting?->required_skills ? implode(', ', $jobPosting->required_skills) : '');
        $questionRows = old('questions', $jobPosting
            ? $jobPosting->screeningQuestions->map(fn ($q) => [
                'text' => $q->question,
                'type' => $q->type,
                'required' => $q->is_required,
                'options' => $q->options ? implode(', ', $q->options) : '',
            ])->values()->all()
            : []);
    @endphp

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
                    <x-input-label for="application_deadline" :value="__('Application deadline (optional)')" />
                    <x-text-input id="application_deadline" name="application_deadline" type="datetime-local" class="block mt-1 w-full"
                                  :value="old('application_deadline', $jobPosting?->application_deadline?->format('Y-m-d\TH:i'))" />
                    <x-input-error :messages="$errors->get('application_deadline')" class="mt-2" />
                </div>

                <fieldset class="mt-6 border border-gray-200 rounded-md p-4">
                    <legend class="px-1 text-sm font-medium text-gray-700">Eligibility (leave blank for no restriction)</legend>

                    <div>
                        <x-input-label for="eligible_batch_year" :value="__('Graduation batch year')" />
                        <x-text-input id="eligible_batch_year" name="eligible_batch_year" type="number" min="2000" max="2100" class="block mt-1 w-full"
                                      :value="old('eligible_batch_year', $jobPosting?->eligible_batch_year)" placeholder="e.g. 2027" />
                        <x-input-error :messages="$errors->get('eligible_batch_year')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="eligible_branches" :value="__('Branches (hold Ctrl to select several)')" />
                        <select id="eligible_branches" name="eligible_branches[]" multiple size="5" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                            @foreach ($branches as $branch)
                                <option value="{{ $branch }}" @selected(in_array($branch, $selectedBranches))>{{ $branch }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('eligible_branches')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="min_cgpa" :value="__('Minimum CGPA (out of 10)')" />
                        <x-text-input id="min_cgpa" name="min_cgpa" type="number" step="0.01" min="0" max="10" class="block mt-1 w-full"
                                      :value="old('min_cgpa', $jobPosting?->min_cgpa)" placeholder="e.g. 7.0" />
                        <x-input-error :messages="$errors->get('min_cgpa')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="min_twelfth_percentage" :value="__('Minimum 12th percentage')" />
                        <x-text-input id="min_twelfth_percentage" name="min_twelfth_percentage" type="number" step="0.01" min="0" max="100" class="block mt-1 w-full"
                                      :value="old('min_twelfth_percentage', $jobPosting?->min_twelfth_percentage)" placeholder="e.g. 75" />
                        <x-input-error :messages="$errors->get('min_twelfth_percentage')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="max_backlogs" :value="__('Maximum active backlogs allowed')" />
                        <x-text-input id="max_backlogs" name="max_backlogs" type="number" min="0" max="20" class="block mt-1 w-full"
                                      :value="old('max_backlogs', $jobPosting?->max_backlogs)" placeholder="e.g. 0 for none" />
                        <x-input-error :messages="$errors->get('max_backlogs')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="max_academic_gap_years" :value="__('Maximum academic gap (years)')" />
                        <x-text-input id="max_academic_gap_years" name="max_academic_gap_years" type="number" min="0" max="10" class="block mt-1 w-full"
                                      :value="old('max_academic_gap_years', $jobPosting?->max_academic_gap_years)" placeholder="e.g. 1" />
                        <x-input-error :messages="$errors->get('max_academic_gap_years')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="min_experience_years" :value="__('Minimum experience (years)')" />
                        <x-text-input id="min_experience_years" name="min_experience_years" type="number" step="0.5" min="0" max="99.9" class="block mt-1 w-full"
                                      :value="old('min_experience_years', $jobPosting?->min_experience_years)" placeholder="e.g. 0 for freshers, 2 for 2 years" />
                        <x-input-error :messages="$errors->get('min_experience_years')" class="mt-2" />
                    </div>
                </fieldset>

                <div class="mt-6">
                    <x-input-label for="required_skills" :value="__('Required skills (comma separated, optional)')" />
                    <x-text-input id="required_skills" name="required_skills" class="block mt-1 w-full"
                                  :value="$requiredSkillsText" placeholder="e.g. PHP, Laravel, MySQL" />
                    <p class="text-xs text-gray-500 mt-1">Used to show how well each applicant's skills match this job.</p>
                    <x-input-error :messages="$errors->get('required_skills')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="package_lpa" :value="__('Package (LPA, optional)')" />
                    <x-text-input id="package_lpa" name="package_lpa" type="number" step="0.01" min="0" max="9999.99" class="block mt-1 w-full"
                                  :value="old('package_lpa', $jobPosting?->package_lpa)" placeholder="e.g. 6.5" />
                    <x-input-error :messages="$errors->get('package_lpa')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="selection_process" :value="__('Selection process (optional)')" />
                    <textarea id="selection_process" name="selection_process" rows="4" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm"
                              placeholder="One step per line, e.g. Online test, Technical interview, HR round">{{ old('selection_process', $jobPosting?->selection_process) }}</textarea>
                    <x-input-error :messages="$errors->get('selection_process')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="benefits" :value="__('Benefits (optional)')" />
                    <textarea id="benefits" name="benefits" rows="4" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm"
                              placeholder="One per line, e.g. Health insurance, Paid leave, Sick leave">{{ old('benefits', $jobPosting?->benefits) }}</textarea>
                    <x-input-error :messages="$errors->get('benefits')" class="mt-2" />
                </div>

                <fieldset class="mt-6 border border-gray-200 rounded-md p-4">
                    <legend class="px-1 text-sm font-medium text-gray-700">Screening questions (candidates answer these before applying)</legend>
                    <p class="text-xs text-gray-500 mb-3">Leave a row blank to skip it. Up to 10 questions. For a dropdown, type the options separated by commas, e.g. "Below 3 LPA, 3 to 5 LPA, 5 to 8 LPA".</p>

                    @for ($i = 0; $i < 10; $i++)
                        @php($row = $questionRows[$i] ?? [])
                        <div class="mb-4 border-b border-gray-100 pb-4">
                            <label for="question-text-{{ $i }}" class="block text-sm text-gray-700">Question {{ $i + 1 }}</label>
                            <input id="question-text-{{ $i }}" type="text" name="questions[{{ $i }}][text]" maxlength="300"
                                   value="{{ $row['text'] ?? '' }}"
                                   placeholder="e.g. Are you willing to relocate?"
                                   class="block mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                            <div class="mt-2 flex flex-wrap items-center gap-4 text-sm">
                                <label for="question-type-{{ $i }}" class="flex items-center gap-2">
                                    Answer type
                                    <select id="question-type-{{ $i }}" name="questions[{{ $i }}][type]" class="border-gray-300 rounded-md text-sm">
                                        @foreach (\App\Models\ScreeningQuestion::TYPES as $value => $label)
                                            <option value="{{ $value }}" @selected(($row['type'] ?? 'yes_no') === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="questions[{{ $i }}][required]" value="1" class="rounded"
                                           @checked(! empty($row['required']))>
                                    Required
                                </label>
                            </div>
                            <div class="mt-2 text-sm">
                                <label for="question-options-{{ $i }}" class="block text-gray-700">Dropdown options (only for the Dropdown type)</label>
                                <input id="question-options-{{ $i }}" type="text" name="questions[{{ $i }}][options]"
                                       value="{{ $row['options'] ?? '' }}"
                                       placeholder="e.g. Below 3 LPA, 3 to 5 LPA, 5 to 8 LPA, 8+ LPA"
                                       class="block mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                            </div>
                        </div>
                    @endfor
                </fieldset>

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