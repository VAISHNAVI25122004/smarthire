<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobPostingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Ownership is checked in the controller.
    }

    /** The old single-branch field is replaced by the multi-branch list. */
    protected function prepareForValidation(): void
    {
        $this->merge(['eligible_branch' => null]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'location' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['required', 'in:full_time,part_time,contract,internship'],
            'application_deadline' => ['nullable', 'date'],
            'eligible_batch_year' => ['nullable', 'integer', 'between:2000,2100'],
            'eligible_branches' => ['nullable', 'array'],
            'eligible_branches.*' => ['string', Rule::in(config('campus.branches'))],
            'eligible_branch' => ['nullable', 'string', 'max:100'],
            'min_cgpa' => ['nullable', 'numeric', 'between:0,10'],
            'min_twelfth_percentage' => ['nullable', 'numeric', 'between:0,100'],
            'max_backlogs' => ['nullable', 'integer', 'between:0,20'],
            'max_academic_gap_years' => ['nullable', 'integer', 'between:0,10'],
        ];
    }
}
