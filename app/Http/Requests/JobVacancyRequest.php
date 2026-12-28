<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobVacancyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('company');
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('requirements_text') && ! $this->has('requirements')) {
            $requirements = collect(preg_split('/\R/', (string) $this->input('requirements_text')))
                ->map(fn(string $requirement) => trim($requirement))
                ->filter()
                ->values()
                ->all();

            $this->merge(['requirements' => $requirements]);
        }
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'requirements' => ['nullable', 'array', 'max:30'],
            'requirements.*' => ['string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'salary_range' => ['nullable', 'string', 'max:100'],
            'major_required' => ['required', 'in:RPL,TKJ,all'],
            'deadline_at' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Posisi pekerjaan wajib diisi.',
            'description.required' => 'Deskripsi pekerjaan wajib diisi.',
            'requirements.max' => 'Maksimal 30 kualifikasi dapat ditambahkan.',
            'location.required' => 'Lokasi pekerjaan wajib diisi.',
            'major_required.in' => 'Jurusan yang dibutuhkan tidak valid.',
            'deadline_at.after_or_equal' => 'Batas lamaran tidak boleh sebelum hari ini.',
        ];
    }
}
