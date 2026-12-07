<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CandidateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isCandidate();
    }

    public function rules(): array
    {
        return [
            'phone' => ['nullable', 'string', 'max:20'],
            'headline' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['required', 'integer', 'between:0,50'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'college_name' => ['nullable', 'string', 'max:150'],
            'branch' => ['nullable', 'string', Rule::in(config('campus.branches'))],
            'graduation_year' => ['nullable', 'integer', 'between:2000,2100'],
            'cgpa' => ['nullable', 'numeric', 'between:0,10'],
            'twelfth_percentage' => ['nullable', 'numeric', 'between:0,100'],
            'backlogs' => ['required', 'integer', 'between:0,20'],
            'academic_gap_years' => ['required', 'integer', 'between:0,10'],
        ];
    }
}
