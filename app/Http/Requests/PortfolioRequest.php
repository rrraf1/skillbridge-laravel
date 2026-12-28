<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PortfolioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('student') ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('tech_stack_text') && !$this->has('tech_stack')) {
            $items = collect(explode(',', (string)$this->input('tech_stack_text')))
                ->map(fn (string $s) => trim($s))
                ->filter()
                ->unique()
                ->values()
                ->all();

            $this->merge(['tech_stack' =>$items]);
        }
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:3000'],
            'tech_stack' => ['nullable', 'array', 'max:15'],
            'tech_stack.*' => ['string', 'max:50'],
            'project_url' => ['nullable', 'url:http,https', 'max:255'],
            'repo_url' => ['nullable', 'url:http,https', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul proyek wajib diisi.',
            'title.max' => 'Judul proyek maksimal 255 karakter.',
            'description.required' => 'Deskripsi proyek wajib diisi.',
            'description.max' => 'Deskripsi proyek maksimal 3.000 karakter.',
            'tech_stack.max' => 'Maksimal 15 teknologi pada tech stack.',
            'tech_stack.*.max' => 'Setiap nama teknologi maksimal 50 karakter.',
            'project_url.url' => 'Tautan demo harus berupa URL http/https yang valid.',
            'repo_url.url' => 'Tautan repositori harus berupa URL http/https yang valid.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar yang didukung hanya JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}