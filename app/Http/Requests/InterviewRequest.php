<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InterviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        // The service checks that the recruiter's company owns the job.
        return true;
    }

    public function rules(): array
    {
        return [
            'round_name' => ['required', 'string', 'max:100'],
            'scheduled_at' => ['required', 'date', 'after:now'],
            'mode' => ['required', 'in:online,onsite'],
            'location' => ['nullable', 'string', 'max:255'],
        ];
    }
}
