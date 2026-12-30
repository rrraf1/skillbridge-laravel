<?php

namespace App\Http\Requests\Admin;

use App\Models\Badge;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminBadgeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') === true;
    }

    protected function prepareForValidation(): void
    {
        $slugInput = trim((string) $this->input('slug'));
        $nameInput = trim((string) $this->input('name'));

        $this->merge([
            'name' => $nameInput,
            'slug' => Str::slug($slugInput !== '' ? $slugInput : $nameInput),
            'icon_name' => trim((string) $this->input('icon_name')),
            'requirement_type' => trim((string) $this->input('requirement_type')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Badge|null $badge */
        $badge = $this->route('badge');

        return [
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('badges', 'slug')->ignore($badge?->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'icon_name' => ['required', 'string', 'max:60'],
            'requirement_type' => ['required', 'string', 'max:60'],
            'requirement_count' => ['required', 'integer', 'min:1', 'max:10000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'slug' => 'slug badge',
            'name' => 'nama badge',
            'description' => 'deskripsi',
            'icon_name' => 'nama ikon',
            'requirement_type' => 'tipe syarat',
            'requirement_count' => 'jumlah syarat',
        ];
    }
}
