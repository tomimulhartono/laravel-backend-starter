<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD') ?: Str::password(24);

        $admin = User::forceCreate([
            'name' => 'Admin',
            'email' => env('ADMIN_EMAIL', 'admin@example.com'),
            'password' => $password,
            'email_verified_at' => now(),
            'roles' => 'ADMIN',
        ]);

        if (! env('ADMIN_PASSWORD')) {
            $this->command?->warn("Admin {$admin->email} dibuat dengan password acak: {$password}");
        }
    }
}
