<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

/** First admin account; credentials come from .env (ADMIN_EMAIL, ADMIN_PASSWORD). */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('arsada.admin.email');
        $password = config('arsada.admin.password');

        if (blank($email) || blank($password)) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD kosong di .env — admin awal tidak dibuat.');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => config('arsada.admin.name'),
                'password' => $password,
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ],
        );
    }
}
