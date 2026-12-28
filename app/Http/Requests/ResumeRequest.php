<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResumeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('student') ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('skills_text') && ! $this->has('skills')) {
            $skills = collect(explode(',', (string) $this->input('skills_text')))
                ->map(fn (string $s) => trim($s))
                ->filter()
                ->unique()
                ->values()
                ->all();

            $this->merge(['skills' => $skills]);
        }

        $this->merge([
            'education' => $this->filterRows($this->input('education'), ['school', 'major', 'year']),
            'experience' => $this->filterRows($this->input('experience'), ['role', 'company', 'period', 'description']),
            'projects' => $this->filterRows($this->input('projects'), ['name', 'tech', 'description']),
        ]);
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'major' => ['required', Rule::in(['RPL', 'TKJ'])],
            'summary' => ['nullable', 'string', 'max:1500'],

            'skills' => ['nullable', 'array', 'max:20'],
            'skills.*' => ['string', 'max:50'],

            'education' => ['nullable', 'array', 'max:10'],
            'education.*.school' => ['required', 'string', 'max:150'],
            'education.*.major' => ['nullable', 'string', 'max:100'],
            'education.*.year' => ['nullable', 'string', 'max:50'],

            'experience' => ['nullable', 'array', 'max:10'],
            'experience.*.role' => ['required', 'string', 'max:150'],
            'experience.*.company' => ['nullable', 'string', 'max:150'],
            'experience.*.period' => ['nullable', 'string', 'max:80'],
            'experience.*.description' => ['nullable', 'string', 'max:1000'],

            'projects' => ['nullable', 'array', 'max:10'],
            'projects.*.name' => ['required', 'string', 'max:150'],
            'projects.*.tech' => ['nullable', 'string', 'max:200'],
            'projects.*.description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.max' => 'Nomor telepon maksimal 30 karakter.',
            'major.required' => 'Jurusan wajib dipilih.',
            'major.in' => 'Jurusan harus RPL atau TKJ.',
            'summary.max' => 'Ringkasan profil maksimal 1.500 karakter.',
            'skills.max' => 'Maksimal 20 keahlian.',
            'skills.*.max' => 'Setiap keahlian maksimal 50 karakter.',
            'education.max' => 'Maksimal 10 riwayat pendidikan.',
            'education.*.school.required' => 'Nama sekolah/institusi wajib diisi pada setiap baris pendidikan yang terisi.',
            'experience.max' => 'Maksimal 10 riwayat pengalaman.',
            'experience.*.role.required' => 'Posisi/peran wajib diisi pada setiap baris pengalaman yang terisi.',
            'projects.max' => 'Maksimal 10 proyek.',
            'projects.*.name.required' => 'Nama proyek wajib diisi pada setiap baris proyek yang terisi.',
        ];
    }

    private function filterRows(mixed $rows, array $keys): array
    {
        if (! is_array($rows)) {
            return [];
        }

        return collect($rows)
            ->filter(fn ($row) => is_array($row))
            ->map(function (array $row) use ($keys) {
                $clean = [];
                foreach ($keys as $key) {
                    $value = isset($row[$key]) ? trim((string) $row[$key]) : '';
                    $clean[$key] = $value !== '' ? $value : null;
                }

                return $clean;
            })
            ->filter(fn (array $row) => collect($row)->contains(fn (?string $v) => $v !== null))
            ->values()
            ->all();
    }
}