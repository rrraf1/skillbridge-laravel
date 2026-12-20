<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSchoolProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('school');
    }

    public function rules(): array
    {
        $schoolProfileId = $this->user()?->schoolProfile?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'school_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('school_profiles', 'school_name')->ignore($schoolProfileId),
            ],
            'npsn' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('school_profiles', 'npsn')->ignore($schoolProfileId),
            ],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}