<?php

namespace App\Http\Requests\Admin;

use App\Models\LegalReference;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLegalReferenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var LegalReference|null $reference */
        $reference = $this->route('legalReference');

        return $reference !== null && ($this->user()?->can('update', $reference) ?? false);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'legal_service_id' => ['required', 'integer', 'exists:legal_services,id'],
            'title' => ['required', 'string', 'max:220'],
            'regulation_number' => ['nullable', 'string', 'max:120'],
            'year' => ['nullable', 'integer', 'min:1800', 'max:'.((int) date('Y') + 1)],
            'summary' => ['nullable', 'string', 'max:1000'],
            'external_url' => ['nullable', 'url', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'legal_service_id.required' => 'Layanan atau artikel hukum terkait wajib dipilih.',
            'title.required' => 'Judul peraturan atau dasar hukum wajib diisi.',
            'year.integer' => 'Tahun peraturan harus berupa angka.',
            'external_url.url' => 'Tautan rujukan harus berupa URL yang valid.',
        ];
    }
}
