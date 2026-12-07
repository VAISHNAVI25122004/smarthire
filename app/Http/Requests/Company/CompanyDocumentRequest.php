<?php

namespace App\Http\Requests\Company;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

class CompanyDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization is checked in the controller.
    }

    public function rules(): array
    {
        return [
            'document' => [
                'required',
                'file',
                'mimes:pdf',
                'mimetypes:application/pdf',
                'max:2048',
                function (string $attribute, mixed $value, Closure $fail) {
                    $handle = fopen($value->getRealPath(), 'rb');
                    $header = $handle ? fread($handle, 5) : '';
                    if ($handle) {
                        fclose($handle);
                    }

                    if ($header !== '%PDF-') {
                        $fail('The document must be a valid PDF file.');
                    }
                },
            ],
        ];
    }
}