<?php

namespace App\Http\Requests\Admin;

use App\Models\LegalCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateLegalCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var LegalCategory|null $category */
        $category = $this->route('legalCategory');

        return $category !== null && ($this->user()?->can('update', $category) ?? false);
    }

    protected function prepareForValidation(): void
    {
        $slugSource = trim((string) $this->input('slug', ''));
        if ($slugSource === '' && $this->filled('name')) {
            $slugSource = (string) $this->input('name');
        }

        if ($slugSource !== '') {
            $this->merge(['slug' => Str::slug($slugSource)]);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var LegalCategory $category */
        $category = $this->route('legalCategory');

        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => [
                'required',
                'string',
                'max:140',
                Rule::unique('legal_categories', 'slug')->ignore($category->id),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama kategori hukum wajib diisi.',
            'slug.unique' => 'Slug kategori sudah digunakan.',
        ];
    }
}
