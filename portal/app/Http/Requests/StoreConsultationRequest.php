<?php

namespace App\Http\Requests;

use App\Models\LegalService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'legal_service_id' => [
                'nullable',
                'integer',
                Rule::exists('legal_services', 'id')
                    ->where('type', LegalService::TYPE_SERVICE)
                    ->where('status', LegalService::STATUS_PUBLISHED),
            ],
            'applicant_name' => ['required', 'string', 'max:120'],
            'applicant_email' => ['required', 'string', 'email', 'max:150'],
            'applicant_phone' => ['required', 'string', 'max:30'],
            'topic' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'min:20', 'max:3000'],
            'preferred_schedule' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'legal_service_id.exists' => 'Layanan bantuan hukum yang dipilih tidak tersedia.',
            'applicant_name.required' => 'Nama lengkap pemohon wajib diisi.',
            'applicant_name.max' => 'Nama lengkap maksimal 120 karakter.',
            'applicant_email.required' => 'Alamat email pemohon wajib diisi.',
            'applicant_email.email' => 'Format alamat email tidak valid.',
            'applicant_phone.required' => 'Nomor telepon/WhatsApp wajib diisi.',
            'topic.required' => 'Topik atau pokok permasalahan wajib diisi.',
            'description.required' => 'Uraian singkat permasalahan wajib diisi.',
            'description.min' => 'Uraian permasalahan minimal 20 karakter agar tim klinik dapat menelaah awal.',
            'preferred_schedule.date' => 'Format tanggal usulan konsultasi tidak valid.',
            'preferred_schedule.after_or_equal' => 'Tanggal usulan konsultasi tidak boleh sebelum hari ini.',
        ];
    }
}
