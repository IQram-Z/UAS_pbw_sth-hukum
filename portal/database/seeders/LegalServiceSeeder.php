<?php

namespace Database\Seeders;

use App\Models\LegalCategory;
use App\Models\LegalReference;
use App\Models\LegalService;
use App\Models\User;
use Illuminate\Database\Seeder;

class LegalServiceSeeder extends Seeder
{
    public function run(): void
    {
        $categories = LegalCategory::query()->pluck('id', 'slug');
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first();
        $editor = User::query()->where('role', User::ROLE_EDITOR)->first() ?? $admin;

        $entries = [
            // === 10 LAYANAN BANTUAN HUKUM (memicu paginasi di /layanan) ===
            [
                'category_slug' => 'hukum-perdata-keluarga',
                'author_id' => $admin?->id,
                'type' => LegalService::TYPE_SERVICE,
                'title' => 'Konsultasi Sengketa Kontrak & Wanprestasi',
                'slug' => 'konsultasi-sengketa-kontrak-wanprestasi',
                'summary' => 'Layanan konsultasi hukum non-komersial bagi masyarakat terkait perjanjian tertulis, wanprestasi, dan upaya mediasi perdata.',
                'content' => "Klinik Bantuan Hukum STH menyediakan sesi konsultasi terstruktur bagi pemohon yang menghadapi permasalahan perjanjian atau wanprestasi.\n\nProsedur Layanan:\n1. Pemohon mengisi formulir permohonan konsultasi secara daring.\n2. Tim klinik memverifikasi kronologi dan dokumen perjanjian pendukung.\n3. Penjadwalan sesi konsultasi tatap muka atau daring bersama dosen pembimbing dan asisten klinik hukum.\n4. Pemberian telaah awal dan rekomendasi langkah penyelesaian non-litigasi.",
                'service_type' => 'Konsultasi Hukum',
                'availability_status' => LegalService::AVAILABILITY_AVAILABLE,
                'thumbnail_path' => 'legal-services/thumbnails/contract-signing.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => now()->subDays(20),
                'references' => [
                    [
                        'title' => 'Kitab Undang-Undang Hukum Perdata (Buku III tentang Perikatan)',
                        'regulation_number' => 'KUHPerdata Pasal 1320 & 1338',
                        'year' => 1847,
                        'summary' => 'Mengatur syarat sahnya perjanjian serta asas kebebasan berkontrak dan kekuatan mengikat perjanjian.',
                    ],
                    [
                        'title' => 'Undang-Undang tentang Bantuan Hukum',
                        'regulation_number' => 'UU No. 16 Tahun 2011',
                        'year' => 2011,
                        'summary' => 'Dasar penyelenggaraan bantuan hukum cuma-cuma bagi masyarakat kurang mampu.',
                    ],
                ],
            ],
            [
                'category_slug' => 'hukum-ketenagakerjaan',
                'author_id' => $editor?->id,
                'type' => LegalService::TYPE_SERVICE,
                'title' => 'Pendampingan Perselisihan Hubungan Industrial',
                'slug' => 'pendampingan-perselisihan-hubungan-industrial',
                'summary' => 'Bantuan telaah hak pekerja, perundingan bipartit, serta persiapan dokumen mediasi hubungan industrial.',
                'content' => "Layanan ini ditujukan bagi pekerja maupun serikat pekerja yang memerlukan pendampingan awal terkait perselisihan hak, upah, atau PHK.\n\nSyarat Pengajuan:\n- Salinan perjanjian kerja (PKWT/PKWTT) atau bukti hubungan kerja.\n- Kronologi tertulis permasalahan hubungan industrial.\n- Surat pemberitahuan atau risalah perundingan sebelumnya apabila ada.",
                'service_type' => 'Pendampingan Non-Litigasi',
                'availability_status' => LegalService::AVAILABILITY_LIMITED,
                'thumbnail_path' => 'legal-services/thumbnails/labor-mediation.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => now()->subDays(18),
                'references' => [
                    [
                        'title' => 'Undang-Undang tentang Penyelesaian Perselisihan Hubungan Industrial',
                        'regulation_number' => 'UU No. 2 Tahun 2004',
                        'year' => 2004,
                        'summary' => 'Mengatur tata cara perundingan bipartit, mediasi, konsiliasi, dan arbitrase hubungan industrial.',
                    ],
                ],
            ],
            [
                'category_slug' => 'hukum-pidana',
                'author_id' => $admin?->id,
                'type' => LegalService::TYPE_SERVICE,
                'title' => 'Konsultasi Hak Tersangka, Korban & Pendampingan Awal',
                'slug' => 'konsultasi-hak-tersangka-korban-pidana',
                'summary' => 'Informasi prosedur hukum acara pidana, hak atas bantuan hukum, serta mekanisme keadilan restoratif.',
                'content' => "Klinik Hukum STH memberikan edukasi dan konsultasi awal mengenai hak-hak prosedural pelapor, korban, maupun terlapor pada tahap penyelidikan.\n\nCatatan:\nKlinik Hukum STH tidak memungut biaya layanan dan tidak beroperasi sebagai pengganti sistem e-court resmi.",
                'service_type' => 'Konsultasi Hukum',
                'availability_status' => LegalService::AVAILABILITY_AVAILABLE,
                'thumbnail_path' => 'legal-services/thumbnails/courthouse-pillars.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => now()->subDays(16),
                'references' => [
                    [
                        'title' => 'Kitab Undang-Undang Hukum Acara Pidana',
                        'regulation_number' => 'UU No. 8 Tahun 1981',
                        'year' => 1981,
                        'summary' => 'Mengatur hak bantuan hukum bagi tersangka atau terdakwa di setiap tingkat pemeriksaan.',
                    ],
                ],
            ],
            [
                'category_slug' => 'hukum-perlindungan-konsumen',
                'author_id' => $editor?->id,
                'type' => LegalService::TYPE_SERVICE,
                'title' => 'Bantuan Penyusunan Surat Pengaduan & Somasi Konsumen',
                'slug' => 'bantuan-penyusunan-pengaduan-somasi-konsumen',
                'summary' => 'Pendampingan penyusunan kronologi dan dokumen pengaduan konsumen untuk penyelesaian sengketa di luar pengadilan.',
                'content' => "Pemohon dibantu menyusun surat pengaduan tertulis secara sistematis disertai rujukan pasal perlindungan konsumen yang relevan.\n\nTahapan:\n1. Pengumpulan bukti transaksi dan komunikasi.\n2. Telaah pelanggaran hak konsumen.\n3. Penyusunan draf pengaduan resmi atau rujukan ke BPSK.",
                'service_type' => 'Bantuan Penyusunan Dokumen',
                'availability_status' => LegalService::AVAILABILITY_AVAILABLE,
                'thumbnail_path' => 'legal-services/thumbnails/legal-consultation.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => now()->subDays(14),
                'references' => [
                    [
                        'title' => 'Undang-Undang tentang Perlindungan Konsumen',
                        'regulation_number' => 'UU No. 8 Tahun 1999',
                        'year' => 1999,
                        'summary' => 'Menjamin hak-hak dasar konsumen atas informasi yang benar, jelas, dan jujur serta mekanisme ganti rugi.',
                    ],
                ],
            ],
            [
                'category_slug' => 'hukum-perdata-keluarga',
                'author_id' => $admin?->id,
                'type' => LegalService::TYPE_SERVICE,
                'title' => 'Konsultasi Pembagian Harta Waris & Perwalian Anak',
                'slug' => 'konsultasi-pembagian-harta-waris-perwalian',
                'summary' => 'Telaah hak waris menurut KUHPerdata dan Kompilasi Hukum Islam serta panduan permohonan penetapan perwalian.',
                'content' => "Klinik Hukum STH membantu keluarga memahami kedudukan ahli waris, penetapan ahli waris, serta langkah musyawarah pembagian harta peninggalan agar terhindar dari konflik berkepanjangan.\n\nBerkas yang Dianjurkan:\n- Salinan kartu keluarga dan akta kematian pewaris.\n- Daftar ringkas harta peninggalan dan silsilah ahli waris.",
                'service_type' => 'Konsultasi Hukum',
                'availability_status' => LegalService::AVAILABILITY_AVAILABLE,
                'thumbnail_path' => 'legal-services/thumbnails/gavel-justice.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => now()->subDays(12),
                'references' => [
                    [
                        'title' => 'Kompilasi Hukum Islam (Buku II tentang Hukum Kewarisan)',
                        'regulation_number' => 'Inpres No. 1 Tahun 1991',
                        'year' => 1991,
                        'summary' => 'Pedoman pembagian waris dan perwalian bagi warga negara beragama Islam di peradilan agama.',
                    ],
                ],
            ],
            [
                'category_slug' => 'hukum-agraria-pertanahan',
                'author_id' => $editor?->id,
                'type' => LegalService::TYPE_SERVICE,
                'title' => 'Konsultasi Pendaftaran Tanah & Sengketa Batas Lahan',
                'slug' => 'konsultasi-pendaftaran-tanah-sengketa-batas',
                'summary' => 'Pendampingan informasi mengenai sertifikasi hak atas tanah, peralihan hak jual beli, serta mediasi sengketa batas.',
                'content' => "Tim hukum agraria STH memberikan penjelasan mengenai kelengkapan alas hak, prosedur pengecekan sertipikat, dan mekanisme mediasi pertanahan di tingkat kelurahan maupun kantor pertanahan.\n\nSyarat Awal:\n- Salinan bukti penguasaan atau sertipikat tanah (jika ada).\n- Kronologi singkat riwayat perolehan tanah.",
                'service_type' => 'Konsultasi Hukum',
                'availability_status' => LegalService::AVAILABILITY_AVAILABLE,
                'thumbnail_path' => 'legal-services/thumbnails/land-property.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => now()->subDays(10),
                'references' => [
                    [
                        'title' => 'Undang-Undang tentang Peraturan Dasar Pokok-Pokok Agraria',
                        'regulation_number' => 'UU No. 5 Tahun 1960',
                        'year' => 1960,
                        'summary' => 'Dasar hukum penguasaan, pemilikan, dan pendaftaran hak-hak atas tanah di Indonesia.',
                    ],
                ],
            ],
            [
                'category_slug' => 'hukum-tata-negara-administrasi',
                'author_id' => $admin?->id,
                'type' => LegalService::TYPE_SERVICE,
                'title' => 'Bantuan Penyusunan Keberatan Administratif Pelayanan Publik',
                'slug' => 'bantuan-penyusunan-keberatan-administratif',
                'summary' => 'Pendampingan penyusunan surat keberatan dan banding administratif atas keputusan pejabat tata usaha negara.',
                'content' => "Sebelum menempuh gugatan tata usaha negara, warga negara wajib menempuh upaya administratif. Klinik Hukum STH membantu menyusun surat keberatan yang jelas, terstruktur, dan tepat tenggang waktunya.\n\nDokumen Pendukung:\n- Salinan surat keputusan atau pemberitahuan resmi instansi terkait.\n- Bukti tanggal penerimaan keputusan untuk menghitung batas waktu upaya administratif.",
                'service_type' => 'Bantuan Penyusunan Dokumen',
                'availability_status' => LegalService::AVAILABILITY_LIMITED,
                'thumbnail_path' => 'legal-services/thumbnails/law-campus-facade.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => now()->subDays(8),
                'references' => [
                    [
                        'title' => 'Undang-Undang tentang Administrasi Pemerintahan',
                        'regulation_number' => 'UU No. 30 Tahun 2014',
                        'year' => 2014,
                        'summary' => 'Mengatur tenggang waktu dan prosedur keberatan serta banding administratif.',
                    ],
                ],
            ],
            [
                'category_slug' => 'hukum-ketenagakerjaan',
                'author_id' => $editor?->id,
                'type' => LegalService::TYPE_SERVICE,
                'title' => 'Telaah Perjanjian Kerja Waktu Tertentu (PKWT) & Upah',
                'slug' => 'telaah-perjanjian-kerja-pkwt-upah',
                'summary' => 'Pemeriksaan klausul kontrak kerja bagi pekerja pemula agar hak cuti, upah lembur, dan kompensasi sesuai regulasi.',
                'content' => "Layanan telaah dokumen kontrak kerja membantu calon pekerja memahami klausul penalti, jangka waktu kontrak, hak jaminan sosial, serta ketentuan uang kompensasi akhir kontrak.",
                'service_type' => 'Bantuan Penyusunan Dokumen',
                'availability_status' => LegalService::AVAILABILITY_AVAILABLE,
                'thumbnail_path' => 'legal-services/thumbnails/legal-research-center.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => now()->subDays(6),
                'references' => [
                    [
                        'title' => 'Peraturan Pemerintah tentang PKWT, Alih Daya, Waktu Kerja, dan PHK',
                        'regulation_number' => 'PP No. 35 Tahun 2021',
                        'year' => 2021,
                        'summary' => 'Mengatur ketentuan jangka waktu PKWT, uang kompensasi, dan hak-hak pekerja.',
                    ],
                ],
            ],
            [
                'category_slug' => 'hukum-perlindungan-konsumen',
                'author_id' => $admin?->id,
                'type' => LegalService::TYPE_SERVICE,
                'title' => 'Penyuluhan Hukum Literasi Transaksi Digital & Pinjaman Daring',
                'slug' => 'penyuluhan-hukum-transaksi-digital-pinjaman-daring',
                'summary' => 'Edukasi kelompok masyarakat mengenai perlindungan data pribadi, pinjaman ilegal, dan pelaporan pengaduan resmi.',
                'content' => "Klinik Hukum STH menyelenggarakan sesi penyuluhan hukum bagi komunitas warga terkait keamanan kontrak digital, pencegahan penyalahgunaan data pribadi, dan mekanisme pelaporan bila terjadi intimidasi penagihan.",
                'service_type' => 'Penyuluhan Hukum',
                'availability_status' => LegalService::AVAILABILITY_AVAILABLE,
                'thumbnail_path' => 'legal-services/thumbnails/digital-privacy.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => now()->subDays(4),
                'references' => [
                    [
                        'title' => 'Undang-Undang tentang Pelindungan Data Pribadi',
                        'regulation_number' => 'UU No. 27 Tahun 2022',
                        'year' => 2022,
                        'summary' => 'Menjamin hak subjek data pribadi atas persetujuan, kerahasiaan, dan penghapusan data.',
                    ],
                ],
            ],
            [
                'category_slug' => 'hukum-pidana',
                'author_id' => $editor?->id,
                'type' => LegalService::TYPE_SERVICE,
                'title' => 'Klinik Mediasi & Pendampingan Korban Kekerasan Dalam Rumah Tangga',
                'slug' => 'pendampingan-korban-kdrt-klinik-sth',
                'summary' => 'Konsultasi awal hak perlindungan korban, rujukan visum, serta koordinasi layanan perlindungan perempuan dan anak.',
                'content' => "Layanan ini menyediakan ruang konsultasi yang aman dan rahasia bagi korban untuk memahami hak perlindungan sementara, tata cara pelaporan, serta rujukan ke lembaga layanan terpadu.\n\nCatatan: Kuota sesi tatap muka dibuka secara berkala sesuai jadwal dosen pendamping.",
                'service_type' => 'Pendampingan Non-Litigasi',
                'availability_status' => LegalService::AVAILABILITY_CLOSED,
                'thumbnail_path' => 'legal-services/thumbnails/law-books-shelf.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => now()->subDays(2),
                'references' => [
                    [
                        'title' => 'Undang-Undang tentang Penghapusan Kekerasan dalam Rumah Tangga',
                        'regulation_number' => 'UU No. 23 Tahun 2004',
                        'year' => 2004,
                        'summary' => 'Mengatur hak korban atas perlindungan, layanan kesehatan, dan pendampingan hukum.',
                    ],
                ],
            ],

            // === 10 ARTIKEL HUKUM TERPUBLIKASI + 1 DRAF (memicu paginasi di /artikel) ===
            [
                'category_slug' => 'hukum-pidana',
                'author_id' => $admin?->id,
                'type' => LegalService::TYPE_ARTICLE,
                'title' => 'Implementasi Keadilan Restoratif dalam Penanganan Perkara Pidana Ringan',
                'slug' => 'implementasi-keadilan-restoratif-perkara-pidana-ringan',
                'summary' => 'Kajian normatif dan praktis mengenai syarat penerapan keadilan restoratif serta perlindungan hak korban di Indonesia.',
                'content' => "Pendekatan keadilan restoratif menempatkan pemulihan kerugian korban dan pemulihan relasi sosial sebagai tujuan utama penyelesaian perkara tertentu.\n\nDalam praktiknya, penerapan keadilan restoratif mensyaratkan kesepakatan sukarela antara pelaku dan korban, sifat tindak pidana yang memenuhi batasan regulasi, serta tidak adanya pengulangan tindak pidana.\n\nArtikel ini menguraikan tahapan verifikasi di tingkat penyidikan dan penuntutan serta peran pendamping hukum dalam memastikan posisi tawar korban tetap terlindungi secara adil.",
                'service_type' => null,
                'availability_status' => null,
                'thumbnail_path' => 'legal-services/thumbnails/legal-scales-books.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => '2026-11-18 09:00:00',
                'references' => [
                    [
                        'title' => 'Peraturan Kepolisian tentang Penanganan Tindak Pidana Berdasarkan Keadilan Restoratif',
                        'regulation_number' => 'Perpol No. 8 Tahun 2021',
                        'year' => 2021,
                        'summary' => 'Mengatur persyaratan materiil dan formil penyelesaian perkara pidana berbasis keadilan restoratif.',
                    ],
                ],
            ],
            [
                'category_slug' => 'hukum-perdata-keluarga',
                'author_id' => $editor?->id,
                'type' => LegalService::TYPE_ARTICLE,
                'title' => 'Kekuatan Pembuktian Perjanjian Elektronik dalam Sengketa Perdata',
                'slug' => 'kekuatan-pembuktian-perjanjian-elektronik-sengketa-perdata',
                'summary' => 'Analisis keabsahan kontrak elektronik, tanda tangan digital, dan alat bukti dokumen elektronik di hadapan hukum perdata.',
                'content' => "Perkembangan transaksi digital menuntut pemahaman yang tepat mengenai keabsahan perjanjian yang disepakati melalui media elektronik.\n\nSepanjang memenuhi syarat sah perjanjian menurut Pasal 1320 KUHPerdata serta integritas informasi elektronik dapat diverifikasi, dokumen elektronik memiliki kekuatan pembuktian yang sah sebagai perluasan alat bukti.\n\nMasyarakat disarankan menyimpan rekam jejak persetujuan, identitas para pihak, serta rincian kewajiban secara utuh untuk mencegah sengketa di kemudian hari.",
                'service_type' => null,
                'availability_status' => null,
                'thumbnail_path' => 'legal-services/thumbnails/contract-signing.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => '2026-10-05 10:00:00',
                'references' => [
                    [
                        'title' => 'Undang-Undang tentang Informasi dan Transaksi Elektronik beserta Perubahannya',
                        'regulation_number' => 'UU No. 11 Tahun 2008 jo. UU No. 1 Tahun 2024',
                        'year' => 2024,
                        'summary' => 'Mengakui informasi dan dokumen elektronik sebagai alat bukti hukum yang sah.',
                    ],
                ],
            ],
            [
                'category_slug' => 'hukum-tata-negara-administrasi',
                'author_id' => $admin?->id,
                'type' => LegalService::TYPE_ARTICLE,
                'title' => 'Asas-Asas Umum Pemerintahan yang Baik dalam Pelayanan Publik',
                'slug' => 'asas-asas-umum-pemerintahan-baik-pelayanan-publik',
                'summary' => 'Ulasan prinsip kepastian hukum, kecermatan, dan keterbukaan sebagai tolok ukur keabsahan keputusan administrasi.',
                'content' => "Asas-Asas Umum Pemerintahan yang Baik (AUPB) merupakan pedoman normatif bagi pejabat administrasi pemerintahan dalam menerbitkan keputusan dan melakukan tindakan pelayanan publik.\n\nPelanggaran terhadap asas kecermatan atau asas tidak menyalahgunakan kewenangan dapat menjadi dasar pengajuan keberatan administratif hingga gugatan tata usaha negara.",
                'service_type' => null,
                'availability_status' => null,
                'thumbnail_path' => 'legal-services/thumbnails/law-campus-facade.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => '2026-08-22 08:30:00',
                'references' => [
                    [
                        'title' => 'Undang-Undang tentang Administrasi Pemerintahan',
                        'regulation_number' => 'UU No. 30 Tahun 2014',
                        'year' => 2014,
                        'summary' => 'Merumuskan AUPB dan mekanisme upaya administratif atas keputusan pejabat pemerintahan.',
                    ],
                ],
            ],
            [
                'category_slug' => 'hukum-agraria-pertanahan',
                'author_id' => $editor?->id,
                'type' => LegalService::TYPE_ARTICLE,
                'title' => 'Kepastian Hukum Sertipikat Tanah Elektronik bagi Pemilik Hak',
                'slug' => 'kepastian-hukum-sertipikat-tanah-elektronik',
                'summary' => 'Tinjauan yuridis transformasi sertipikat analog ke dokumen elektronik serta mekanisme verifikasi keasliannya.',
                'content' => "Penerapan sertipikat tanah elektronik bertujuan meningkatkan keamanan data pertanahan dan menekan risiko pemalsuan dokumen fisik.\n\nPemilik hak tetap memiliki perlindungan hukum penuh sepanjang data yuridis dan data fisik tercatat secara akurat dalam sistem pendaftaran tanah nasional.",
                'service_type' => null,
                'availability_status' => null,
                'thumbnail_path' => 'legal-services/thumbnails/land-property.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => '2026-06-14 09:00:00',
                'references' => [
                    [
                        'title' => 'Peraturan Menteri ATR/BPN tentang Penyelenggaraan Sistem Elektronik Pendaftaran Tanah',
                        'regulation_number' => 'Permen ATR/BPN No. 3 Tahun 2023',
                        'year' => 2023,
                        'summary' => 'Mengatur penerbitan dokumen elektronik hasil kegiatan pendaftaran tanah.',
                    ],
                ],
            ],
            [
                'category_slug' => 'hukum-perlindungan-konsumen',
                'author_id' => $admin?->id,
                'type' => LegalService::TYPE_ARTICLE,
                'title' => 'Hak Konsumen atas Pelindungan Data Pribadi dalam Transaksi Daring',
                'slug' => 'hak-konsumen-pelindungan-data-pribadi-transaksi-daring',
                'summary' => 'Memahami persetujuan eksplisit, kewajiban pengendali data, dan upaya pengaduan saat terjadi kebocoran data.',
                'content' => "Setiap penyelenggara sistem elektronik yang mengumpulkan data konsumen wajib menyampaikan tujuan pemrosesan secara transparan serta menerapkan pengamanan teknis yang memadai.\n\nKonsumen berhak mengakses, memperbarui, menarik persetujuan, dan menuntut pemulihan apabila data pribadinya disalahgunakan.",
                'service_type' => null,
                'availability_status' => null,
                'thumbnail_path' => 'legal-services/thumbnails/digital-privacy.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => '2026-04-10 11:00:00',
                'references' => [
                    [
                        'title' => 'Undang-Undang tentang Pelindungan Data Pribadi',
                        'regulation_number' => 'UU No. 27 Tahun 2022',
                        'year' => 2022,
                        'summary' => 'Mengatur hak subjek data dan kewajiban pengendali data pribadi di Indonesia.',
                    ],
                ],
            ],
            [
                'category_slug' => 'hukum-ketenagakerjaan',
                'author_id' => $editor?->id,
                'type' => LegalService::TYPE_ARTICLE,
                'title' => 'Mekanisme Perundingan Bipartit sebagai Langkah Wajib Sengketa Kerja',
                'slug' => 'mekanisme-perundingan-bipartit-sengketa-kerja',
                'summary' => 'Panduan praktis penyusunan risalah bipartit dan tenggang waktu 30 hari kerja sebelum mediasi dinas ketenagakerjaan.',
                'content' => "Perundingan bipartit merupakan forum dialog langsung antara pekerja dan pengusaha untuk menyelesaikan perselisihan hubungan industrial secara musyawarah.\n\nPencatatan risalah perundingan yang ditandatangani para pihak menjadi dokumen kunci apabila perselisihan berlanjut ke tahap mediasi tripartit.",
                'service_type' => null,
                'availability_status' => null,
                'thumbnail_path' => 'legal-services/thumbnails/labor-mediation.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => '2025-11-20 09:00:00',
                'references' => [
                    [
                        'title' => 'Undang-Undang tentang Penyelesaian Perselisihan Hubungan Industrial',
                        'regulation_number' => 'UU No. 2 Tahun 2004',
                        'year' => 2004,
                        'summary' => 'Mewajibkan penyelesaian bipartit paling lama 30 hari kerja sebelum pencatatan sengketa.',
                    ],
                ],
            ],
            [
                'category_slug' => 'hukum-perdata-keluarga',
                'author_id' => $admin?->id,
                'type' => LegalService::TYPE_ARTICLE,
                'title' => 'Klausul Keadaan Memaksa (Force Majeure) dalam Perjanjian Sewa Usaha',
                'slug' => 'klausul-force-majeure-perjanjian-sewa-usaha',
                'summary' => 'Batas hukum penerapan keadaan memaksa dan prinsip renegosiasi beritikad baik antara pemilik dan penyewa.',
                'content' => "Keadaan memaksa tidak secara otomatis menghapus seluruh kewajiban kontraktual, melainkan memerlukan pembuktian adanya peristiwa di luar kendali para pihak yang menghalangi pemenuhan prestasi.\n\nPenyusunan klausul force majeure yang rinci sejak awal perjanjian mencegah sengketa berkepanjangan di kemudian hari.",
                'service_type' => null,
                'availability_status' => null,
                'thumbnail_path' => 'legal-services/thumbnails/legal-consultation.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => '2025-09-12 10:00:00',
                'references' => [],
            ],
            [
                'category_slug' => 'hukum-pidana',
                'author_id' => $editor?->id,
                'type' => LegalService::TYPE_ARTICLE,
                'title' => 'Peran Bantuan Hukum Cuma-Cuma dalam Menjamin Peradilan yang Adil',
                'slug' => 'peran-bantuan-hukum-cuma-cuma-peradilan-adil',
                'summary' => 'Refleksi akses keadilan bagi kelompok rentan dan sinergi klinik hukum perguruan tinggi dengan organisasi bantuan hukum.',
                'content' => "Hak atas bantuan hukum merupakan perwujudan asas persamaan di hadapan hukum yang dijamin konstitusi.\n\nKlinik hukum perguruan tinggi berperan penting memperluas literasi hukum, memberikan konsultasi awal, serta melatih kepekaan sosial calon sarjana hukum.",
                'service_type' => null,
                'availability_status' => null,
                'thumbnail_path' => 'legal-services/thumbnails/gavel-justice.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => '2025-05-04 08:00:00',
                'references' => [
                    [
                        'title' => 'Undang-Undang tentang Bantuan Hukum',
                        'regulation_number' => 'UU No. 16 Tahun 2011',
                        'year' => 2011,
                        'summary' => 'Menjamin hak masyarakat miskin memperoleh bantuan hukum litigasi dan non-litigasi.',
                    ],
                ],
            ],
            [
                'category_slug' => 'hukum-tata-negara-administrasi',
                'author_id' => $admin?->id,
                'type' => LegalService::TYPE_ARTICLE,
                'title' => 'Keterbukaan Informasi Publik dan Hak Warga Mengakses Dokumen Anggaran',
                'slug' => 'keterbukaan-informasi-publik-hak-warga',
                'summary' => 'Ringkasan kategori informasi berkala, serta-merta, dan dikecualikan dalam Undang-Undang Keterbukaan Informasi Publik.',
                'content' => "Setiap badan publik berkewajiban menyediakan informasi publik secara cepat, tepat waktu, dan sederhana.\n\nApabila permohonan informasi ditolak tanpa dasar pengecualian yang sah, pemohon dapat mengajukan keberatan kepada atasan PPID hingga sengketa informasi ke Komisi Informasi.",
                'service_type' => null,
                'availability_status' => null,
                'thumbnail_path' => 'legal-services/thumbnails/law-books-shelf.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => '2024-11-15 09:00:00',
                'references' => [
                    [
                        'title' => 'Undang-Undang tentang Keterbukaan Informasi Publik',
                        'regulation_number' => 'UU No. 14 Tahun 2008',
                        'year' => 2008,
                        'summary' => 'Mengatur hak setiap orang memperoleh informasi publik dan mekanisme penyelesaian sengketanya.',
                    ],
                ],
            ],
            [
                'category_slug' => 'hukum-agraria-pertanahan',
                'author_id' => $editor?->id,
                'type' => LegalService::TYPE_ARTICLE,
                'title' => 'Pencegahan Sengketa Jual Beli Tanah melalui Pengecekan Alas Hak',
                'slug' => 'pencegahan-sengketa-jual-beli-tanah-alas-hak',
                'summary' => 'Daftar periksa praktis sebelum menandatangani akta jual beli di hadapan PPAT agar transaksi aman secara hukum.',
                'content' => "Banyak sengketa pertanahan berawal dari transaksi di bawah tangan tanpa pengecekan status sertipikat dan riwayat penguasaan fisik lahan.\n\nCalon pembeli wajib memastikan kesesuaian identitas penjual, keabsahan sertipikat di kantor pertanahan, serta ketiadaan sita atau hak tanggungan.",
                'service_type' => null,
                'availability_status' => null,
                'thumbnail_path' => 'legal-services/thumbnails/courthouse-pillars.jpg',
                'status' => LegalService::STATUS_PUBLISHED,
                'published_at' => '2024-07-08 10:00:00',
                'references' => [],
            ],
            [
                'category_slug' => 'hukum-ketenagakerjaan',
                'author_id' => $editor?->id,
                'type' => LegalService::TYPE_ARTICLE,
                'title' => 'Draf Kajian: Perlindungan Pekerja Ekonomi Gig di Indonesia',
                'slug' => 'draf-kajian-perlindungan-pekerja-ekonomi-gig',
                'summary' => 'Naskah awal kajian hukum ketenagakerjaan mengenai status kemitraan dan perlindungan jaminan sosial pekerja platform digital.',
                'content' => 'Naskah ini masih dalam tahap penelaahan redaksi sebelum dipublikasikan pada indeks artikel hukum STH.',
                'service_type' => null,
                'availability_status' => null,
                'thumbnail_path' => null,
                'status' => LegalService::STATUS_DRAFT,
                'published_at' => null,
                'references' => [],
            ],
        ];

        foreach ($entries as $entry) {
            $categoryId = $categories[$entry['category_slug']] ?? null;
            if (! $categoryId) {
                continue;
            }

            $references = $entry['references'];
            unset($entry['category_slug'], $entry['references']);

            $service = LegalService::query()->updateOrCreate(
                ['slug' => $entry['slug']],
                array_merge($entry, ['legal_category_id' => $categoryId])
            );

            foreach ($references as $reference) {
                LegalReference::query()->updateOrCreate(
                    [
                        'legal_service_id' => $service->id,
                        'title' => $reference['title'],
                    ],
                    $reference
                );
            }
        }
    }
}
