<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchPatientBedRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('cpf')) {
            $this->merge([
                'cpf' => preg_replace('/\D/', '', (string) $this->query('cpf')),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'cpf' => ['required', 'string', 'digits:11'],
        ];
    }
}
