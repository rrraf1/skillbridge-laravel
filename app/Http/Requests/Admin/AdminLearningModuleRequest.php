<?php

namespace App\Http\Requests\Admin;

use App\Models\LearningModule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminLearningModuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') === true;
    }

    protected function prepareForValidation(): void
    {
        $slugInput = trim((string) $this->input('slug'));
        $titleInput = trim((string) $this->input('title'));

        $this->merge([
            'title' => $titleInput,
            'slug' => Str::slug($slugInput !== '' ? $slugInput : $titleInput),
            'skill' => trim((string) $this->input('skill')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var LearningModule|null $module */
        $module = $this->route('module');

        return [
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('learning_modules', 'slug')->ignore($module?->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'major' => ['required', Rule::in(['RPL', 'TKJ'])],
            'skill' => ['required', 'string', 'max:100'],
            'points_xp_total' => ['required', 'integer', 'min:0', 'max:100000'],
            'order_index' => ['required', 'integer', 'min:1', 'max:10000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'slug' => 'slug modul',
            'title' => 'judul modul',
            'description' => 'deskripsi',
            'major' => 'jurusan',
            'skill' => 'kompetensi / skill',
            'points_xp_total' => 'total XP',
            'order_index' => 'urutan tampil',
        ];
    }
}
