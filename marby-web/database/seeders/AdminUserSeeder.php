<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('marby.admin.email');

        if (User::query()->where('email', $email)->exists()) {
            $this->command?->info("Admin user {$email} already exists, skipped.");

            return;
        }

        $password = config('marby.admin.password') ?: Str::password(16, symbols: false);

        User::query()->create([
            'name' => config('marby.admin.name'),
            'email' => $email,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $this->command?->warn("Admin login: {$email}".(config('marby.admin.password') ? '' : " / {$password}  (change it after first login)"));
    }
}
