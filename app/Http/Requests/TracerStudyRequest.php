<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TracerStudyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('student');
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'graduation_year' => ['required', 'integer', 'min:1900', 'max:'.now()->year],
            'employment_status' => ['required', Rule::in(['employed', 'seeking', 'continuing_education', 'entrepreneur'])],
            'company_name' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'monthly_salary' => ['nullable', 'integer', 'min:0'],
            'feedback_for_school' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'graduation_year.required' => 'Tahun kelulusan wajib diisi.',
            'graduation_year.integer' => 'Tahun kelulusan harus berupa angka.',
            'graduation_year.max' => 'Tahun kelulusan tidak boleh melebihi tahun ini.',
            'employment_status.required' => 'Status pekerjaan wajib dipilih.',
            'employment_status.in' => 'Status pekerjaan tidak valid.',
            'monthly_salary.integer' => 'Gaji bulanan harus berupa angka.',
            'monthly_salary.min' => 'Gaji bulanan tidak boleh kurang dari nol.',
            'feedback_for_school.max' => 'Masukan untuk sekolah maksimal 5.000 karakter.',
        ];
    }
}
