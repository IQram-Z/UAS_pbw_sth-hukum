<?php

namespace App\Http\Requests\Admin;

use App\Models\LegalService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateLegalServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var LegalService|null $legalService */
        $legalService = $this->route('legalService');

        return $legalService !== null && ($this->user()?->can('update', $legalService) ?? false);
    }

    protected function prepareForValidation(): void
    {
        $slugSource = trim((string) $this->input('slug', ''));
        if ($slugSource === '' && $this->filled('title')) {
            $slugSource = (string) $this->input('title');
        }

        if ($slugSource !== '') {
            $this->merge([
                'slug' => Str::slug($slugSource),
            ]);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var LegalService $legalService */
        $legalService = $this->route('legalService');

        return [
            'legal_category_id' => ['required', 'integer', 'exists:legal_categories,id'],
            'type' => ['required', Rule::in([LegalService::TYPE_SERVICE, LegalService::TYPE_ARTICLE])],
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'required',
                'string',
                'max:220',
                Rule::unique('legal_services', 'slug')->ignore($legalService->id),
            ],
            'summary' => ['required', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'service_type' => ['nullable', 'string', 'max:80'],
            'availability_status' => [
                'nullable',
                Rule::in([
                    LegalService::AVAILABILITY_AVAILABLE,
                    LegalService::AVAILABILITY_LIMITED,
                    LegalService::AVAILABILITY_CLOSED,
                ]),
            ],
            'status' => ['required', Rule::in([LegalService::STATUS_DRAFT, LegalService::STATUS_PUBLISHED])],
            'published_at' => ['nullable', 'date'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'remove_thumbnail' => ['nullable', 'boolean'],
            'remove_attachment' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'legal_category_id.required' => 'Kategori bidang hukum wajib dipilih.',
            'title.required' => 'Judul wajib diisi.',
            'slug.unique' => 'Slug URL sudah digunakan oleh entri lain.',
            'summary.required' => 'Ringkasan konten wajib diisi.',
            'content.required' => 'Isi atau prosedur wajib diisi.',
            'thumbnail.image' => 'Gambar utama harus berupa berkas gambar (JPG, PNG, WEBP).',
            'thumbnail.max' => 'Ukuran gambar utama maksimal 2 MB.',
            'attachment.mimes' => 'Lampiran harus berupa berkas PDF, DOC, atau DOCX.',
            'attachment.max' => 'Ukuran lampiran maksimal 5 MB.',
        ];
    }
}
