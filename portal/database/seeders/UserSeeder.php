<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = (string) env('SEED_ADMIN_EMAIL', 'admin@sth.ac.id');
        $adminPassword = (string) env('SEED_ADMIN_PASSWORD', '');
        $editorEmail = (string) env('SEED_EDITOR_EMAIL', 'editor@sth.ac.id');
        $editorPassword = (string) env('SEED_EDITOR_PASSWORD', '');

        $generatedNotice = false;

        if ($adminPassword === '') {
            $adminPassword = Str::random(24);
            $generatedNotice = true;
        }

        if ($editorPassword === '') {
            $editorPassword = Str::random(24);
            $generatedNotice = true;
        }

        User::query()->updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Dr. Ratna Kusuma, S.H., M.H.',
                'password' => $adminPassword,
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => $editorEmail],
            [
                'name' => 'Budi Santoso, S.H., M.Kn.',
                'password' => $editorPassword,
                'role' => User::ROLE_EDITOR,
                'email_verified_at' => now(),
            ]
        );

        if ($generatedNotice && $this->command) {
            $this->command->warn('SEED_ADMIN_PASSWORD / SEED_EDITOR_PASSWORD belum diisi di .env; password acak dibuat untuk akun seeder.');
        }
    }
}
