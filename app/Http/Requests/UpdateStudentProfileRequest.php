<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('student');
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('skills_text') && ! $this->has('skills')) {
            $skills = collect(explode(',', (string) $this->input('skills_text')))
                ->map(fn (string $s) => trim($s))
                ->filter()
                ->values()
                ->all();

            $this->merge(['skills' => $skills]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'school_id' => ['nullable', 'exists:school_profiles,id'],
            'major' => ['required', Rule::in(['RPL', 'TKJ'])],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['string', 'max:60'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'employment_status' => ['required', Rule::in(['student', 'seeking', 'employed', 'continuing_education', 'entrepreneur'])],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}