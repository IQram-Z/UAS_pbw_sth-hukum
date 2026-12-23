<?php

namespace App\Http\Requests\Admin;

use App\Models\ConsultationRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var ConsultationRequest|null $consultation */
        $consultation = $this->route('consultationRequest');

        return $consultation !== null && ($this->user()?->can('update', $consultation) ?? false);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(array_keys(ConsultationRequest::statusLabels()))],
            'preferred_schedule' => ['nullable', 'date'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Status tindak lanjut wajib dipilih.',
            'status.in' => 'Status tindak lanjut tidak valid.',
            'preferred_schedule.date' => 'Format tanggal jadwal tidak valid.',
        ];
    }
}
