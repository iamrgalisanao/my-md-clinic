<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Creates the first administrator, who can then create other staff
     * accounts from /register (public self-registration is disabled).
     * Set SEED_ADMIN_EMAIL / SEED_ADMIN_PASSWORD to choose the credentials;
     * otherwise a random password is generated and printed once.
     */
    public function run(): void
    {
        $email = config('app.seed_admin.email');
        $configured = config('app.seed_admin.password');
        $password = $configured ?: Str::password(16);

        if (User::where('email', $email)->exists()) {
            $this->command->info("Admin {$email} already exists; skipping.");

            return;
        }

        User::factory()->admin()->create([
            'name' => 'Clinic Admin',
            'email' => $email,
            'password' => $password,
        ]);

        if (!$configured) {
            $this->command->warn("Created admin {$email} with password: {$password}");
        }
    }
}
