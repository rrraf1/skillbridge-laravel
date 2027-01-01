<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApplicationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('company');
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['reviewed', 'interviewing', 'hired', 'rejected'])],
            'reviewer_notes' => ['nullable', 'string', 'max:3000'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status lamaran wajib dipilih.',
            'status.in' => 'Status lamaran tidak valid.',
            'reviewer_notes.max' => 'Catatan review maksimal 3.000 karakter.',
        ];
    }
}
