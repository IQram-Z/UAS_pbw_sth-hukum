<?php

namespace Tests\Feature;

use App\Models\ConsultationRequest;
use App\Models\LegalCategory;
use App\Models\LegalReference;
use App\Models\LegalService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_displays_published_services_and_articles_without_drafts(): void
    {
        $category = LegalCategory::query()->create([
            'name' => 'Hukum Perdata',
            'slug' => 'hukum-perdata',
        ]);
        $author = User::factory()->admin()->create();

        LegalService::query()->create([
            'legal_category_id' => $category->id,
            'author_id' => $author->id,
            'type' => LegalService::TYPE_SERVICE,
            'title' => 'Layanan Terbit Kontrak',
            'slug' => 'layanan-terbit-kontrak',
            'summary' => 'Ringkasan layanan terbit.',
            'content' => 'Prosedur layanan terbit.',
            'service_type' => 'Konsultasi Hukum',
            'availability_status' => LegalService::AVAILABILITY_AVAILABLE,
            'status' => LegalService::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        LegalService::query()->create([
            'legal_category_id' => $category->id,
            'author_id' => $author->id,
            'type' => LegalService::TYPE_ARTICLE,
            'title' => 'Artikel Draf Rahasia',
            'slug' => 'artikel-draf-rahasia',
            'summary' => 'Ringkasan draf.',
            'content' => 'Isi draf.',
            'status' => LegalService::STATUS_DRAFT,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Layanan Terbit Kontrak')
            ->assertDontSee('Artikel Draf Rahasia');
    }

    public function test_public_services_directory_filters_and_slug_detail_work(): void
    {
        $catPerdata = LegalCategory::query()->create(['name' => 'Hukum Perdata', 'slug' => 'hukum-perdata']);
        $catPidana = LegalCategory::query()->create(['name' => 'Hukum Pidana', 'slug' => 'hukum-pidana']);

        $service = LegalService::query()->create([
            'legal_category_id' => $catPerdata->id,
            'type' => LegalService::TYPE_SERVICE,
            'title' => 'Bantuan Mediasi Kontrak',
            'slug' => 'bantuan-mediasi-kontrak',
            'summary' => 'Pendampingan mediasi perdata.',
            'content' => 'Langkah mediasi kontrak.',
            'service_type' => 'Pendampingan Non-Litigasi',
            'availability_status' => LegalService::AVAILABILITY_AVAILABLE,
            'status' => LegalService::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        LegalReference::query()->create([
            'legal_service_id' => $service->id,
            'title' => 'KUHPerdata Buku III',
            'regulation_number' => 'Pasal 1338',
            'year' => 1847,
        ]);

        LegalService::query()->create([
            'legal_category_id' => $catPidana->id,
            'type' => LegalService::TYPE_SERVICE,
            'title' => 'Konsultasi Pidana Umum',
            'slug' => 'konsultasi-pidana-umum',
            'summary' => 'Layanan pidana.',
            'content' => 'Prosedur pidana.',
            'service_type' => 'Konsultasi Hukum',
            'availability_status' => LegalService::AVAILABILITY_CLOSED,
            'status' => LegalService::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        $this->get('/layanan?kategori=hukum-perdata&ketersediaan=tersedia')
            ->assertOk()
            ->assertSee('Bantuan Mediasi Kontrak')
            ->assertDontSee('Konsultasi Pidana Umum');

        $this->get('/layanan/bantuan-mediasi-kontrak')
            ->assertOk()
            ->assertSee('Bantuan Mediasi Kontrak')
            ->assertSee('KUHPerdata Buku III');
    }

    public function test_public_articles_index_filters_by_year_and_category_and_slug_detail_works(): void
    {
        $category = LegalCategory::query()->create(['name' => 'Hukum Pidana', 'slug' => 'hukum-pidana']);

        LegalService::query()->create([
            'legal_category_id' => $category->id,
            'type' => LegalService::TYPE_ARTICLE,
            'title' => 'Kajian Keadilan Restoratif 2026',
            'slug' => 'kajian-keadilan-restoratif-2026',
            'summary' => 'Ringkasan 2026.',
            'content' => 'Isi artikel 2026.',
            'status' => LegalService::STATUS_PUBLISHED,
            'published_at' => '2026-05-10 10:00:00',
        ]);

        LegalService::query()->create([
            'legal_category_id' => $category->id,
            'type' => LegalService::TYPE_ARTICLE,
            'title' => 'Kajian Lama 2024',
            'slug' => 'kajian-lama-2024',
            'summary' => 'Ringkasan 2024.',
            'content' => 'Isi artikel 2024.',
            'status' => LegalService::STATUS_PUBLISHED,
            'published_at' => '2024-03-10 10:00:00',
        ]);

        $this->get('/artikel?tahun=2026')
            ->assertOk()
            ->assertSee('Kajian Keadilan Restoratif 2026')
            ->assertDontSee('Kajian Lama 2024');

        $this->get('/artikel/kajian-keadilan-restoratif-2026')
            ->assertOk()
            ->assertSee('Kajian Keadilan Restoratif 2026');

        // Type mismatch must return 404
        $this->get('/layanan/kajian-keadilan-restoratif-2026')->assertNotFound();
    }

    public function test_public_can_submit_consultation_request_and_view_profile(): void
    {
        $category = LegalCategory::query()->create(['name' => 'Hukum Perdata', 'slug' => 'hukum-perdata']);
        $service = LegalService::query()->create([
            'legal_category_id' => $category->id,
            'type' => LegalService::TYPE_SERVICE,
            'title' => 'Konsultasi Perdata',
            'slug' => 'konsultasi-perdata',
            'summary' => 'Ringkasan.',
            'content' => 'Isi.',
            'status' => LegalService::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        $this->get('/konsultasi')->assertOk()->assertSee('Permohonan Konsultasi Hukum');
        $this->get('/profil')->assertOk()->assertSee('Profil Klinik Bantuan Hukum');

        $response = $this->post('/konsultasi', [
            'legal_service_id' => $service->id,
            'applicant_name' => 'Rina Kartika',
            'applicant_email' => 'rina@example.com',
            'applicant_phone' => '081234500000',
            'topic' => 'Konsultasi sengketa sewa rumah',
            'description' => 'Memerlukan telaah awal mengenai pengakhiran sepihak perjanjian sewa rumah.',
            'preferred_schedule' => now()->addDays(3)->toDateString(),
        ]);

        $response->assertRedirect('/konsultasi')->assertSessionHas('success');

        $this->assertDatabaseHas('consultation_requests', [
            'applicant_email' => 'rina@example.com',
            'topic' => 'Konsultasi sengketa sewa rumah',
            'status' => ConsultationRequest::STATUS_PENDING,
        ]);
    }
}
