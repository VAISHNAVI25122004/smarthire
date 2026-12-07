<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScorecardRequest extends FormRequest
{
    public function authorize(): bool
    {
        // The service checks that the recruiter's company owns the job.
        return true;
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'recommendation' => ['required', 'in:strong_yes,yes,no,strong_no'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
