<?php

namespace Database\Seeders;

use App\Models\ConsultationRequest;
use App\Models\LegalService;
use App\Models\User;
use Illuminate\Database\Seeder;

class ConsultationRequestSeeder extends Seeder
{
    public function run(): void
    {
        $contractService = LegalService::query()
            ->where('slug', 'konsultasi-sengketa-kontrak-wanprestasi')
            ->first();

        $laborService = LegalService::query()
            ->where('slug', 'pendampingan-perselisihan-hubungan-industrial')
            ->first();

        $editor = User::query()->where('role', User::ROLE_EDITOR)->first();

        $requests = [
            [
                'legal_service_id' => $contractService?->id,
                'applicant_name' => 'Ahmad Fauzi',
                'applicant_email' => 'ahmad.fauzi@example.com',
                'applicant_phone' => '081234567890',
                'topic' => 'Konsultasi keterlambatan penyerahan objek perjanjian sewa',
                'description' => 'Mohon arahan mengenai langkah somasi dan penyelesaian musyawarah atas perjanjian sewa tempat usaha yang belum dipenuhi.',
                'preferred_schedule' => now()->addDays(4)->toDateString(),
                'status' => ConsultationRequest::STATUS_PENDING,
                'admin_notes' => null,
                'handled_by' => null,
            ],
            [
                'legal_service_id' => $laborService?->id,
                'applicant_name' => 'Siti Rahmawati',
                'applicant_email' => 'siti.rahmawati@example.com',
                'applicant_phone' => '081398765432',
                'topic' => 'Telaah surat pemutusan hubungan kerja dan hak pesangon',
                'description' => 'Memerlukan pendampingan telaah dokumen PHK sebelum menghadiri perundingan bipartit minggu depan.',
                'preferred_schedule' => now()->addDays(2)->toDateString(),
                'status' => ConsultationRequest::STATUS_SCHEDULED,
                'admin_notes' => 'Dijadwalkan sesi konsultasi daring pukul 10.00 WIB bersama tim klinik ketenagakerjaan.',
                'handled_by' => $editor?->id,
            ],
            [
                'legal_service_id' => $contractService?->id,
                'applicant_name' => 'Hendra Wijaya',
                'applicant_email' => 'hendra.wijaya@example.com',
                'applicant_phone' => '081511223344',
                'topic' => 'Penelaahan draf perjanjian kerja sama usaha kecil',
                'description' => 'Meminta masukan atas klausul pembagian tanggung jawab dan penyelesaian sengketa dalam draf perjanjian.',
                'preferred_schedule' => now()->subDays(5)->toDateString(),
                'status' => ConsultationRequest::STATUS_COMPLETED,
                'admin_notes' => 'Sesi konsultasi telah selesai dilaksanakan dan catatan telaah telah disampaikan kepada pemohon.',
                'handled_by' => $editor?->id,
            ],
            [
                'legal_service_id' => $laborService?->id,
                'applicant_name' => 'Dewi Lestari',
                'applicant_email' => 'dewi.lestari@example.com',
                'applicant_phone' => '081777889900',
                'topic' => 'Konsultasi kompensasi berakhirnya kontrak PKWT',
                'description' => 'Kontrak kerja selama 18 bulan telah berakhir namun uang kompensasi belum dibayarkan sesuai ketentuan PP 35/2021.',
                'preferred_schedule' => now()->addDays(1)->toDateString(),
                'status' => ConsultationRequest::STATUS_IN_PROGRESS,
                'admin_notes' => 'Sedang dalam tahap telaah dokumen kontrak dan slip gaji oleh asisten klinik.',
                'handled_by' => $editor?->id,
            ],
            [
                'legal_service_id' => $contractService?->id,
                'applicant_name' => 'Rahmat Hidayat',
                'applicant_email' => 'rahmat.hidayat@example.com',
                'applicant_phone' => '081900112233',
                'topic' => 'Permohonan pendaftaran gugatan e-court langsung',
                'description' => 'Meminta klinik hukum langsung mendaftarkan gugatan ke sistem e-court pengadilan negeri.',
                'preferred_schedule' => now()->addDays(6)->toDateString(),
                'status' => ConsultationRequest::STATUS_REJECTED,
                'admin_notes' => 'Di luar ruang lingkup layanan (klinik tidak mengoperasikan e-court); pemohon telah diarahkan ke Posbakum Pengadilan Negeri setempat.',
                'handled_by' => $editor?->id,
            ],
        ];

        foreach ($requests as $request) {
            ConsultationRequest::query()->updateOrCreate(
                [
                    'applicant_email' => $request['applicant_email'],
                    'topic' => $request['topic'],
                ],
                $request
            );
        }
    }
}
