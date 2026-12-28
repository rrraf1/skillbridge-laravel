<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitAssessmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('student') ?? false;
    }

    public function rules(): array
    {
        return [
       
            'answers' => ['nullable', 'array', 'max:50'],
            'answers.*' => ['nullable', 'integer', 'min:0', 'max:9'],
        ];
    }

    public function messages(): array
    {
        return [
            'answers.array' => 'Format jawaban tidak valid.',
            'answers.*.integer' => 'Pilihan jawaban tidak valid.',
            'answers.*.min' => 'Pilihan jawaban tidak valid.',
            'answers.*.max' => 'Pilihan jawaban tidak valid.',
        ];
    }
}