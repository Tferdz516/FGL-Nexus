<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds the single initial administrator account for FGL Nexus.
 *
 * No roles/permissions system exists yet (out of scope for
 * FGL-TASK-006), so this simply provisions one User record that can
 * authenticate through the new login flow. Credentials are read from
 * the environment so a real password is never committed to the repo —
 * set ADMIN_EMAIL / ADMIN_PASSWORD in your .env before seeding in any
 * environment that matters, and rotate the password after first login.
 */
final class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@fglnexus.test');
        $password = env('ADMIN_PASSWORD', 'password');

        User::query()->firstOrCreate(
            ['email' => $email],
            [
                'name' => 'FGL Nexus Administrator',
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );
    }
}
