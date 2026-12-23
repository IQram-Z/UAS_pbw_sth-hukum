<?php

namespace Tests\Feature;

use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_login_page_and_public_registration_is_disabled(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk Portal Internal');
        $this->get('/register')->assertNotFound();
    }

    public function test_guest_is_redirected_from_admin_dashboard_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/pengguna')->assertRedirect('/login');
    }

    public function test_user_can_login_and_logout_with_valid_credentials(): void
    {
        $password = 'uji-sandi-sth-2026';
        $user = User::factory()->editor()->create([
            'password' => $password,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => $password,
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);

        $this->get('/admin')->assertOk()->assertSee('Ringkasan Portal Layanan & Artikel Hukum');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_repeated_failed_attempts(): void
    {
        $user = User::factory()->editor()->create();
        $throttleKey = strtolower($user->email).'|127.0.0.1';
        RateLimiter::clear($throttleKey);

        for ($i = 0; $i < LoginRequest::MAX_ATTEMPTS; $i++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'sandi-salah',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'sandi-salah',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan masuk',
            session('errors')->first('email')
        );
    }

    public function test_admin_can_access_user_management_while_editor_receives_403(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        $this->actingAs($admin)
            ->get('/admin/pengguna')
            ->assertOk()
            ->assertSee('Daftar Akun Internal');

        $this->actingAs($editor)
            ->get('/admin/pengguna')
            ->assertForbidden();
    }
}
