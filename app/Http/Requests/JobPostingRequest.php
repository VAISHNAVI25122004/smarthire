<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobPostingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Ownership is checked in the controller.
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'location' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['required', 'in:full_time,part_time,contract,internship'],
            'eligible_batch_year' => ['nullable', 'integer', 'between:2000,2100'],
            'min_cgpa' => ['nullable', 'numeric', 'between:0,10'],
            'eligible_branch' => ['nullable', 'string', 'max:100'],
        ];
    }
}
