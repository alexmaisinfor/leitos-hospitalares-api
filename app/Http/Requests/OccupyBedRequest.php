<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OccupyBedRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('cpf')) {
            $this->merge([
                'cpf' => preg_replace('/\D/', '', (string) $this->input('cpf')),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required_without:cpf', 'integer', 'exists:patients,id'],
            'cpf' => ['required_without:patient_id', 'string', 'digits:11', 'exists:patients,cpf'],
        ];
    }
}
