<?php

namespace Database\Seeders;

use App\Models\LegalCategory;
use Illuminate\Database\Seeder;

class LegalCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Hukum Perdata & Keluarga',
                'slug' => 'hukum-perdata-keluarga',
                'description' => 'Konsultasi dan kajian mengenai perikatan, sengketa kontrak, waris, serta hukum perkawinan.',
            ],
            [
                'name' => 'Hukum Pidana',
                'slug' => 'hukum-pidana',
                'description' => 'Pendampingan awal, hak tersangka/korban, serta analisis hukum acara pidana dan keadilan restoratif.',
            ],
            [
                'name' => 'Hukum Ketenagakerjaan',
                'slug' => 'hukum-ketenagakerjaan',
                'description' => 'Perselisihan hubungan industrial, perjanjian kerja, hak pekerja, dan pemutusan hubungan kerja.',
            ],
            [
                'name' => 'Hukum Tata Negara & Administrasi',
                'slug' => 'hukum-tata-negara-administrasi',
                'description' => 'Kajian konstitusi, pelayanan publik, serta sengketa keputusan tata usaha negara.',
            ],
            [
                'name' => 'Hukum Perlindungan Konsumen',
                'slug' => 'hukum-perlindungan-konsumen',
                'description' => 'Hak konsumen, sengketa transaksi elektronik, dan mekanisme penyelesaian di luar pengadilan.',
            ],
            [
                'name' => 'Hukum Agraria & Pertanahan',
                'slug' => 'hukum-agraria-pertanahan',
                'description' => 'Sertifikasi hak atas tanah, sengketa batas bidang tanah, sewa-menyewa lahan, dan pendaftaran hak.',
            ],
        ];

        foreach ($categories as $category) {
            LegalCategory::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
