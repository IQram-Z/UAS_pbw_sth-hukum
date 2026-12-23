<?php

namespace Tests\Feature;

use App\Models\ConsultationRequest;
use App\Models\LegalCategory;
use App\Models\LegalReference;
use App\Models\LegalService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_can_crud_legal_services_with_media_upload_and_publish_to_public(): void
    {
        Storage::fake('public');
        config(['filesystems.media_disk' => 'public']);

        $editor = User::factory()->editor()->create();
        $category = LegalCategory::query()->create([
            'name' => 'Hukum Perdata',
            'slug' => 'hukum-perdata',
        ]);

        // Use a valid 1x1 PNG binary so image validation works without GD extension
        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $thumbnail = UploadedFile::fake()->createWithContent('sampul.png', $tinyPng);
        $attachment = UploadedFile::fake()->create('panduan.pdf', 120, 'application/pdf');

        $this->actingAs($editor)
            ->post('/admin/layanan-artikel', [
                'legal_category_id' => $category->id,
                'type' => LegalService::TYPE_SERVICE,
                'title' => 'Layanan Mediasi Sengketa Waris',
                'slug' => '',
                'summary' => 'Ringkasan layanan mediasi sengketa waris.',
                'content' => 'Prosedur lengkap layanan mediasi sengketa waris.',
                'service_type' => 'Pendampingan Non-Litigasi',
                'availability_status' => LegalService::AVAILABILITY_AVAILABLE,
                'status' => LegalService::STATUS_PUBLISHED,
                'thumbnail' => $thumbnail,
                'attachment' => $attachment,
            ])
            ->assertRedirect('/admin/layanan-artikel')
            ->assertSessionHas('success');

        $service = LegalService::query()->where('slug', 'layanan-mediasi-sengketa-waris')->firstOrFail();
        $this->assertNotNull($service->thumbnail_path);
        $this->assertNotNull($service->attachment_path);
        Storage::disk('public')->assertExists($service->thumbnail_path);
        Storage::disk('public')->assertExists($service->attachment_path);

        // Published service must appear on public detail page
        $this->get('/layanan/layanan-mediasi-sengketa-waris')
            ->assertOk()
            ->assertSee('Layanan Mediasi Sengketa Waris');

        // Update & delete
        $this->actingAs($editor)
            ->put("/admin/layanan-artikel/{$service->id}", [
                'legal_category_id' => $category->id,
                'type' => LegalService::TYPE_SERVICE,
                'title' => 'Layanan Mediasi Waris Diperbarui',
                'slug' => 'layanan-mediasi-sengketa-waris',
                'summary' => 'Ringkasan diperbarui.',
                'content' => 'Prosedur diperbarui.',
                'service_type' => 'Konsultasi Hukum',
                'availability_status' => LegalService::AVAILABILITY_LIMITED,
                'status' => LegalService::STATUS_PUBLISHED,
            ])
            ->assertRedirect('/admin/layanan-artikel');

        $this->assertDatabaseHas('legal_services', [
            'id' => $service->id,
            'title' => 'Layanan Mediasi Waris Diperbarui',
        ]);

        $this->actingAs($editor)
            ->delete("/admin/layanan-artikel/{$service->id}")
            ->assertRedirect('/admin/layanan-artikel');

        $this->assertDatabaseMissing('legal_services', ['id' => $service->id]);
    }

    public function test_editor_can_crud_categories_references_and_update_consultations(): void
    {
        $editor = User::factory()->editor()->create();

        // Create category
        $this->actingAs($editor)
            ->post('/admin/kategori', [
                'name' => 'Hukum Lingkungan',
                'slug' => '',
                'description' => 'Kajian hukum lingkungan hidup.',
            ])
            ->assertRedirect('/admin/kategori');

        $category = LegalCategory::query()->where('slug', 'hukum-lingkungan')->firstOrFail();

        $service = LegalService::query()->create([
            'legal_category_id' => $category->id,
            'author_id' => $editor->id,
            'type' => LegalService::TYPE_SERVICE,
            'title' => 'Konsultasi Pencemaran Lingkungan',
            'slug' => 'konsultasi-pencemaran-lingkungan',
            'summary' => 'Ringkasan.',
            'content' => 'Prosedur.',
            'status' => LegalService::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        // Category in use cannot be deleted
        $this->actingAs($editor)
            ->delete("/admin/kategori/{$category->id}")
            ->assertRedirect('/admin/kategori')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('legal_categories', ['id' => $category->id]);

        // Create reference
        $this->actingAs($editor)
            ->post('/admin/referensi', [
                'legal_service_id' => $service->id,
                'title' => 'UU Perlindungan dan Pengelolaan Lingkungan Hidup',
                'regulation_number' => 'UU No. 32 Tahun 2009',
                'year' => 2009,
            ])
            ->assertRedirect('/admin/referensi');

        $reference = LegalReference::query()->where('regulation_number', 'UU No. 32 Tahun 2009')->firstOrFail();
        $this->assertSame($service->id, $reference->legal_service_id);

        // Update consultation follow-up
        $consultation = ConsultationRequest::query()->create([
            'legal_service_id' => $service->id,
            'applicant_name' => 'Dedi Pratama',
            'applicant_email' => 'dedi@example.com',
            'applicant_phone' => '081200001111',
            'topic' => 'Pengaduan limbah pabrik',
            'description' => 'Meminta pendampingan telaah hukum terkait pencemaran sungai.',
            'status' => ConsultationRequest::STATUS_PENDING,
        ]);

        $this->actingAs($editor)
            ->put("/admin/konsultasi/{$consultation->id}", [
                'status' => ConsultationRequest::STATUS_SCHEDULED,
                'preferred_schedule' => now()->addDays(5)->toDateString(),
                'admin_notes' => 'Jadwal konsultasi disetujui pukul 13.00 WIB.',
            ])
            ->assertRedirect("/admin/konsultasi/{$consultation->id}");

        $this->assertDatabaseHas('consultation_requests', [
            'id' => $consultation->id,
            'status' => ConsultationRequest::STATUS_SCHEDULED,
            'handled_by' => $editor->id,
        ]);
    }

    public function test_admin_can_crud_users_and_editor_receives_403_on_all_user_actions(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        // Editor must receive 403 on all user management routes
        $this->actingAs($editor)->get('/admin/pengguna')->assertForbidden();
        $this->actingAs($editor)->get('/admin/pengguna/create')->assertForbidden();
        $this->actingAs($editor)->post('/admin/pengguna', [
            'name' => 'Akun Ditolak',
            'email' => 'ditolak@sth.ac.id',
            'role' => User::ROLE_EDITOR,
            'password' => 'sandi-rahasia-123',
            'password_confirmation' => 'sandi-rahasia-123',
        ])->assertForbidden();
        $this->actingAs($editor)->get("/admin/pengguna/{$admin->id}/edit")->assertForbidden();
        $this->actingAs($editor)->delete("/admin/pengguna/{$admin->id}")->assertForbidden();

        // Admin can create, update, and delete another user
        $this->actingAs($admin)
            ->post('/admin/pengguna', [
                'name' => 'Editor Baru STH',
                'email' => 'editor.baru@sth.ac.id',
                'role' => User::ROLE_EDITOR,
                'password' => 'sandi-baru-2026',
                'password_confirmation' => 'sandi-baru-2026',
            ])
            ->assertRedirect('/admin/pengguna');

        $created = User::query()->where('email', 'editor.baru@sth.ac.id')->firstOrFail();

        $this->actingAs($admin)
            ->put("/admin/pengguna/{$created->id}", [
                'name' => 'Editor Baru Diperbarui',
                'email' => 'editor.baru@sth.ac.id',
                'role' => User::ROLE_ADMIN,
            ])
            ->assertRedirect('/admin/pengguna');

        $this->assertDatabaseHas('users', [
            'id' => $created->id,
            'name' => 'Editor Baru Diperbarui',
            'role' => User::ROLE_ADMIN,
        ]);

        // Admin cannot delete themselves (403 via UserPolicy)
        $this->actingAs($admin)->delete("/admin/pengguna/{$admin->id}")->assertForbidden();

        // Admin can delete other user
        $this->actingAs($admin)
            ->delete("/admin/pengguna/{$created->id}")
            ->assertRedirect('/admin/pengguna');

        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_all_admin_pages_render_without_blade_errors(): void
    {
        $admin = User::factory()->admin()->create();
        $category = LegalCategory::query()->create(['name' => 'Hukum Perdata', 'slug' => 'hukum-perdata']);
        $service = LegalService::query()->create([
            'legal_category_id' => $category->id,
            'author_id' => $admin->id,
            'type' => LegalService::TYPE_SERVICE,
            'title' => 'Layanan Uji Blade',
            'slug' => 'layanan-uji-blade',
            'summary' => 'Ringkasan.',
            'content' => 'Prosedur.',
            'status' => LegalService::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
        $reference = LegalReference::query()->create([
            'legal_service_id' => $service->id,
            'title' => 'UU Uji',
            'regulation_number' => 'UU No. 1 Tahun 2026',
            'year' => 2026,
        ]);
        $consultation = ConsultationRequest::query()->create([
            'legal_service_id' => $service->id,
            'applicant_name' => 'Pemohon Uji',
            'applicant_email' => 'pemohon@example.com',
            'applicant_phone' => '08123456789',
            'topic' => 'Topik Uji',
            'description' => 'Uraian singkat permasalahan untuk pengujian tampilan admin.',
            'status' => ConsultationRequest::STATUS_PENDING,
        ]);

        $routes = [
            '/admin',
            '/admin/layanan-artikel',
            '/admin/layanan-artikel/create',
            "/admin/layanan-artikel/{$service->id}/edit",
            '/admin/kategori',
            '/admin/kategori/create',
            "/admin/kategori/{$category->id}/edit",
            '/admin/referensi',
            '/admin/referensi/create',
            "/admin/referensi/{$reference->id}/edit",
            '/admin/konsultasi',
            "/admin/konsultasi/{$consultation->id}",
            '/admin/pengguna',
            '/admin/pengguna/create',
            "/admin/pengguna/{$admin->id}/edit",
        ];

        foreach ($routes as $uri) {
            $this->actingAs($admin)->get($uri)->assertOk();
        }
    }
}
