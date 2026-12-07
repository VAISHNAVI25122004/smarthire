<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResumeUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isCandidate();
    }

    public function rules(): array
    {
        return [
            'resume' => [
                'required',
                'file',
                'mimes:pdf',
                'mimetypes:application/pdf',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $handle = fopen($value->getRealPath(), 'rb');
                    $header = $handle ? fread($handle, 5) : '';
                    if ($handle) {
                        fclose($handle);
                    }

                    if ($header !== '%PDF-') {
                        $fail('The resume must be a valid PDF file.');
                    }
                },
            ],
        ];
    }
}
