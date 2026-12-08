<x-guest-layout>
    @php
        $candidate = auth()->check() && auth()->user()->isCandidate() ? auth()->user() : null;
        $profile = $candidate ? ($candidate->candidateProfile ?? new \App\Models\CandidateProfile()) : null;
        $existing = $profile && $profile->exists
            ? $profile->applications()->where('job_posting_id', $jobPosting->id)->first()
            : null;
        $alreadyApplied = $existing !== null;
        $withdrawn = $existing?->status === 'withdrawn';
        $deadlinePassed = $jobPosting->application_deadline?->isPast() ?? false;
        $eligibilityProblems = $profile ? $jobPosting->eligibilityProblems($profile) : [];
        $eligibilityProblem = $eligibilityProblems[0] ?? null;
        $canApply = $candidate && $jobPosting->status === 'published' && (! $alreadyApplied || $withdrawn) && ! $deadlinePassed && $eligibilityProblem === null;
        $branchList = $jobPosting->allowedBranches();
        $questions = $jobPosting->screeningQuestions;
        $hasRules = $jobPosting->eligible_batch_year
            || $branchList !== []
            || $jobPosting->min_cgpa !== null
            || $jobPosting->min_twelfth_percentage !== null
            || $jobPosting->max_backlogs !== null
            || $jobPosting->max_academic_gap_years !== null
            || $jobPosting->min_experience_years !== null;
        // The question-by-question screen opens when the candidate clicks Apply now.
        $applyMode = request()->boolean('apply') && $canApply && $questions->isNotEmpty();
    @endphp

    <h2 class="page-title">{{ $jobPosting->title }}</h2>
    <p class="muted mb-3">
        {{ $jobPosting->company->name }} · {{ $jobPosting->location ?? 'Location not specified' }} · {{ str_replace('_', ' ', $jobPosting->employment_type) }}
    </p>

    @if ($jobPosting->application_deadline)
        <p class="text-sm font-medium text-gray-800 mb-4">
            Apply by {{ $jobPosting->application_deadline->format('d M Y, H:i') }}
        </p>
    @endif

    <x-flash />

    @if ($jobPosting->status === 'closed')
        <div class="flash-warning">This position is closed.</div>
    @endif

    @if ($applyMode)
        <div class="mt-4">
            <p class="font-semibold text-sm">Your application</p>
            <p class="text-sm text-gray-600 mt-1">Answer the recruiter's questions one at a time, then submit your application.</p>
        </div>

        <form id="apply-steps" method="POST" action="{{ route('candidate.jobs.apply', $jobPosting) }}" novalidate class="mt-6">
            @csrf

            @foreach ($questions as $index => $question)
                <fieldset class="apply-step" data-step="{{ $index }}" @if ($index > 0) hidden @endif>
                    <p class="text-sm text-gray-500 mb-2">Question {{ $index + 1 }} of {{ $questions->count() }}</p>

                    <legend id="q-label-{{ $question->id }}" class="font-medium text-gray-800 mb-3">
                        {{ $question->question }}
                        @if ($question->is_required) <span class="text-red-600">*</span> @endif
                    </legend>

                    @if ($question->type === 'yes_no')
                        <div class="flex gap-6 text-sm">
                            <label class="flex items-center gap-2">
                                <input type="radio" name="answers[{{ $question->id }}]" value="yes"
                                       data-required="{{ $question->is_required ? 1 : 0 }}"
                                       @checked(old("answers.{$question->id}") === 'yes')>
                                Yes
                            </label>
                            <label class="flex items-center gap-2">
                                <input type="radio" name="answers[{{ $question->id }}]" value="no"
                                       data-required="{{ $question->is_required ? 1 : 0 }}"
                                       @checked(old("answers.{$question->id}") === 'no')>
                                No
                            </label>
                        </div>
                    @elseif ($question->type === 'number')
                        <input type="number" name="answers[{{ $question->id }}]" min="0" max="99.9" step="0.5"
                               value="{{ old("answers.{$question->id}") }}"
                               data-required="{{ $question->is_required ? 1 : 0 }}"
                               aria-labelledby="q-label-{{ $question->id }}"
                               placeholder="e.g. 2"
                               class="block w-full border-gray-300 rounded-md shadow-sm text-sm">
                    @elseif ($question->type === 'choice')
                          <select name="answers[{{ $question->id }}]"
                                  data-required="{{ $question->is_required ? 1 : 0 }}"
                                  aria-labelledby="q-label-{{ $question->id }}"
                                  class="block w-full border-gray-300 rounded-md shadow-sm text-sm">
                              <option value="">Select an option</option>
                              @foreach ($question->options ?? [] as $option)
                                  <option value="{{ $option }}" @selected(old("answers.{$question->id}") === $option)>{{ $option }}</option>
                              @endforeach
                          </select>
                    @else
                        <input type="text" name="answers[{{ $question->id }}]" maxlength="500"
                               value="{{ old("answers.{$question->id}") }}"
                               data-required="{{ $question->is_required ? 1 : 0 }}"
                               aria-labelledby="q-label-{{ $question->id }}"
                               class="block w-full border-gray-300 rounded-md shadow-sm text-sm">
                    @endif

                    <p class="step-error text-sm text-red-700 mt-2" role="alert" hidden></p>

                    <div class="mt-6 flex justify-between gap-3">
                        @if ($index > 0)
                            <button type="button" class="btn-secondary js-back">Back</button>
                        @else
                            <span></span>
                        @endif

                        @if ($loop->last)
                            <button type="submit" class="btn-primary">Submit application</button>
                        @else
                            <button type="button" class="btn-primary js-next">Next</button>
                        @endif
                    </div>
                </fieldset>
            @endforeach
        </form>

        <a href="{{ url()->current() }}" class="btn-secondary w-full mt-6">Back to job details</a>

        <script>
            (function () {
                const form = document.getElementById('apply-steps');
                if (!form) return;

                const steps = Array.from(form.querySelectorAll('.apply-step'));
                let current = 0;

                function showStep(index) {
                    steps.forEach((step, i) => { step.hidden = i !== index; });
                    current = index;
                    const first = steps[index].querySelector('input, select');
                    if (first) first.focus();
                }

                // Returns true when the step's answer is present (if required) and valid.
                function stepIsValid(step) {
                    const errorBox = step.querySelector('.step-error');
                    const fields = Array.from(step.querySelectorAll('input, select'));
                    const required = fields.some(field => field.dataset.required === '1');
                    let message = '';

                    if (required) {
                        const answered = fields.some(field => field.type === 'radio' ? field.checked : field.value.trim() !== '');
                        if (!answered) {
                            message = 'Please answer this question to continue.';
                        }
                    }

                    if (!message && fields.some(field => !field.checkValidity())) {
                        message = 'Please check your answer.';
                    }

                    errorBox.textContent = message;
                    errorBox.hidden = message === '';

                    return message === '';
                }

                form.addEventListener('click', function (event) {
                    if (event.target.closest('.js-next') && stepIsValid(steps[current])) {
                        showStep(current + 1);
                    }

                    if (event.target.closest('.js-back')) {
                        showStep(current - 1);
                    }
                });

                // Enter moves to the next question instead of submitting the form early.
                form.addEventListener('keydown', function (event) {
                    if (event.key === 'Enter' && event.target.tagName === 'INPUT' && current < steps.length - 1) {
                        event.preventDefault();
                        steps[current].querySelector('.js-next').click();
                    }
                });

                // Before submitting, every question must pass. If one fails, jump to it.
                form.addEventListener('submit', function (event) {
                    for (let i = 0; i < steps.length; i++) {
                        if (!stepIsValid(steps[i])) {
                            event.preventDefault();
                            showStep(i);
                            return;
                        }
                    }
                });
            })();
        </script>
    @else
        @if ($hasRules)
            <div class="flash-info mt-4">
                <p class="font-semibold">Who can apply</p>
                <ul class="list-disc ml-5 mt-1">
                    @if ($jobPosting->eligible_batch_year)
                        <li>Graduation batch: {{ $jobPosting->eligible_batch_year }}</li>
                    @endif
                    @if ($branchList !== [])
                        <li>Branch: {{ implode(', ', $branchList) }}</li>
                    @endif
                    @if ($jobPosting->min_cgpa !== null)
                        <li>Minimum CGPA: {{ $jobPosting->min_cgpa }}</li>
                    @endif
                    @if ($jobPosting->min_twelfth_percentage !== null)
                        <li>Minimum 12th percentage: {{ $jobPosting->min_twelfth_percentage }}%</li>
                    @endif
                    @if ($jobPosting->max_backlogs !== null)
                        <li>Active backlogs allowed: up to {{ $jobPosting->max_backlogs }}</li>
                    @endif
                    @if ($jobPosting->max_academic_gap_years !== null)
                        <li>Academic gap allowed: up to {{ $jobPosting->max_academic_gap_years }} year(s)</li>
                    @endif
                    @if ($jobPosting->min_experience_years !== null)
                        <li>Experience: at least {{ $jobPosting->min_experience_years }} year(s)</li>
                    @endif
                </ul>
            </div>
        @endif

        <div class="mt-4 space-y-4 text-sm">
            @if ($jobPosting->package_lpa !== null)
                <div>
                    <p class="font-semibold">Package</p>
                    <p class="text-gray-700">{{ $jobPosting->package_lpa }} LPA</p>
                </div>
            @endif

            @if ($jobPosting->required_skills)
                <div>
                    <p class="font-semibold">Skills required</p>
                    <p class="text-gray-700">{{ implode(', ', $jobPosting->required_skills) }}</p>
                </div>
            @endif

            @if ($jobPosting->selection_process)
                <div>
                    <p class="font-semibold">Selection process</p>
                    <div class="whitespace-pre-line text-gray-700">{{ $jobPosting->selection_process }}</div>
                </div>
            @endif

            @if ($jobPosting->benefits)
                <div>
                    <p class="font-semibold">Benefits</p>
                    <div class="whitespace-pre-line text-gray-700">{{ $jobPosting->benefits }}</div>
                </div>
            @endif
        </div>

        <div class="mt-6">
            <p class="font-semibold text-sm">About the role</p>
            <div class="whitespace-pre-line text-sm leading-relaxed text-gray-700 mt-1">{{ $jobPosting->description }}</div>
        </div>

        <div class="mt-6">
            @guest
                <a href="{{ route('login') }}" class="btn-primary w-full">Log in to apply</a>
            @else
                @if ($alreadyApplied && ! $withdrawn)
                    <div class="flash-success">You have already applied to this drive.</div>
                @elseif ($candidate && $deadlinePassed)
                    <div class="flash-error">The application deadline for this drive has passed.</div>
                @elseif ($canApply && $questions->isNotEmpty())
                    <a href="{{ url()->current() }}?apply=1" class="btn-primary w-full block text-center">Apply now</a>
                @elseif ($canApply)
                    <form method="POST" action="{{ route('candidate.jobs.apply', $jobPosting) }}">
                        @csrf
                        <button type="submit" class="btn-primary w-full">Apply now</button>
                    </form>
                @elseif ($candidate && $jobPosting->status === 'published' && $eligibilityProblems !== [])
                    <div class="flash-error">
                        <p class="font-semibold">You are not eligible for this drive:</p>
                        <ul class="list-disc ml-5 mt-1">
                            @foreach ($eligibilityProblems as $problem)
                                <li>{{ $problem }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endguest
        </div>

        <a href="{{ route('jobs.index') }}" class="btn-secondary w-full mt-3">Back to all jobs</a>
    @endif
</x-guest-layout>